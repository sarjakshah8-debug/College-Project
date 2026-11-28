
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Check visitor login
if (empty($_SESSION['visitor_id'])) {
    header("Location: ../index.php");
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../visitor/upload-photos.php");
    exit;
}

// Verify CSRF token
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    $_SESSION['upload_message'] = [
        'type' => 'danger',
        'text' => 'Invalid request. Please try again.'
    ];

    header("Location: ../visitor/upload-photos.php");
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();

    $visitorId = (int) $_SESSION['visitor_id'];

    // Confirm that visitor consent is still active
    $consentStmt = $conn->prepare("
        SELECT id FROM consents
        WHERE visitor_id = ?
        AND consent_given = 1
        AND revoked_at IS NULL
    ");

    $consentStmt->execute([$visitorId]);

    if (!$consentStmt->fetch()) {
        throw new Exception("Active photo-sharing consent is required.");
    }

    // Check uploaded files
    if (
        !isset($_FILES['photos']) ||
        !is_array($_FILES['photos']['name'])
    ) {
        throw new Exception("Please select at least one photo.");
    }

    $totalFiles = count($_FILES['photos']['name']);

    if ($totalFiles < 1 || $totalFiles > 10) {
        throw new Exception("You can upload between 1 and 10 photos.");
    }

    // Allowed image MIME types and their extensions
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $uploadDirectory = dirname(__DIR__) . '/uploads/photos/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $uploadedCount = 0;
    $errors = [];

    for ($i = 0; $i < $totalFiles; $i++) {

        $originalName = $_FILES['photos']['name'][$i];
        $temporaryPath = $_FILES['photos']['tmp_name'][$i];
        $fileSize = (int) $_FILES['photos']['size'][$i];
        $uploadError = $_FILES['photos']['error'][$i];

        // Check PHP upload errors
        if ($uploadError !== UPLOAD_ERR_OK) {
            $errors[] = basename($originalName) . ': Upload failed.';
            continue;
        }

        // Check that this is a genuine uploaded file
        if (!is_uploaded_file($temporaryPath)) {
            $errors[] = basename($originalName) . ': Invalid file.';
            continue;
        }

        // Maximum size: 5 MB
        if ($fileSize <= 0 || $fileSize > 5 * 1024 * 1024) {
            $errors[] = basename($originalName) . ': File must be under 5 MB.';
            continue;
        }

        // Detect actual MIME type, not just the file extension
        $mimeType = $finfo->file($temporaryPath);

        if (!isset($allowedTypes[$mimeType])) {
            $errors[] = basename($originalName) . ': Only JPG, PNG and WEBP are allowed.';
            continue;
        }

        // Confirm that the file contains valid image data
        if (getimagesize($temporaryPath) === false) {
            $errors[] = basename($originalName) . ': Invalid image file.';
            continue;
        }

        // Generate a unique, unpredictable filename
        $extension = $allowedTypes[$mimeType];
        $newFileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $destination = $uploadDirectory . $newFileName;
        $relativePath = 'uploads/photos/' . $newFileName;

        if (!move_uploaded_file($temporaryPath, $destination)) {
            $errors[] = basename($originalName) . ': Could not save the file.';
            continue;
        }

        try {
            // Automatically approve valid, consented photos
            $stmt = $conn->prepare("
                INSERT INTO photos
                (visitor_id, photo_name, photo_path, mime_type, file_size, status)
                VALUES (?, ?, ?, ?, ?, 'approved')
            ");

            $safeOriginalName = substr(basename($originalName), 0, 255);

            $stmt->execute([
                $visitorId,
                $safeOriginalName,
                $relativePath,
                $mimeType,
                $fileSize
            ]);

            $uploadedCount++;

        } catch (Throwable $e) {
            // Remove image if database insertion fails
            if (file_exists($destination)) {
                unlink($destination);
            }

            error_log($e->getMessage());
            $errors[] = basename($originalName) . ': Could not save photo details.';
        }
    }

    if ($uploadedCount > 0 && empty($errors)) {
        $type = 'success';
        $text = $uploadedCount . ' photo(s) uploaded successfully!';
    } elseif ($uploadedCount > 0) {
        $type = 'warning';
        $text = $uploadedCount . ' photo(s) uploaded. Some files could not be uploaded: '
              . implode(' ', $errors);
    } else {
        $type = 'danger';
        $text = 'No photos were uploaded. ' . implode(' ', $errors);
    }

    $_SESSION['upload_message'] = [
        'type' => $type,
        'text' => $text
    ];

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['upload_message'] = [
        'type' => 'danger',
        'text' => 'Something went wrong. Please try again.'
    ];
}

header("Location: ../visitor/upload-photos.php");
exit;
