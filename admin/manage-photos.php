
<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['admin_csrf']) ||
        !hash_equals($_SESSION['admin_csrf'], $token)
    ) {
        die("Invalid request.");
    }

    $photoId = filter_input(INPUT_POST, 'photo_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if (!$photoId || !in_array($action, ['approve', 'reject', 'delete'], true)) {
        $message = "Invalid photo action.";
    } else {
        try {
            $stmt = $conn->prepare("
                SELECT id, photo_path
                FROM photos
                WHERE id = ?
            ");
            $stmt->execute([$photoId]);

            $photo = $stmt->fetch();

            if (!$photo) {
                $message = "Photo not found.";
            } elseif ($action === 'delete') {

                // Only delete files created by our upload system
                if (!preg_match(
                    '#^uploads/photos/[a-f0-9]{32}\.(jpg|png|webp)$#',
                    $photo['photo_path']
                )) {
                    throw new Exception("Invalid photo path.");
                }

                $delete = $conn->prepare(
                    "DELETE FROM photos WHERE id = ?"
                );
                $delete->execute([$photoId]);

                $filePath = dirname(__DIR__) . '/' . $photo['photo_path'];

                if (is_file($filePath)) {
                    unlink($filePath);
                }

                $message = "Photo deleted successfully.";

            } else {

                $newStatus = $action === 'approve' ? 'approved' : 'rejected';

                $update = $conn->prepare("
                    UPDATE photos
                    SET status = ?
                    WHERE id = ?
                ");

                $update->execute([$newStatus, $photoId]);

                $message = "Photo status updated successfully.";
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $message = "Unable to process this photo.";
        }
    }
}

$stmt = $conn->query("
    SELECT
        p.id,
        p.photo_name,
        p.photo_path,
        p.status,
        p.uploaded_at,
        v.name AS visitor_name
    FROM photos p
    INNER JOIN visitors v ON v.id = p.visitor_id
    ORDER BY p.uploaded_at DESC
");

$photos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Photos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .photo-thumbnail {
            width: 130px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">

    <h2>Manage Photos</h2>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Back to Dashboard
    </a>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="row g-3">

        <?php foreach ($photos as $photo): ?>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm p-3 h-100">

                    <img
                        src="../<?= htmlspecialchars($photo['photo_path']) ?>"
                        class="photo-thumbnail mb-3"
                        alt="Visitor photo"
                    >

                    <h6>
                        <?= htmlspecialchars($photo['photo_name']) ?>
                    </h6>

                    <p class="mb-1">
                        Visitor:
                        <?= htmlspecialchars($photo['visitor_name']) ?>
                    </p>

                    <p class="mb-2">
                        Status:
                        <strong>
                            <?= htmlspecialchars($photo['status']) ?>
                        </strong>
                    </p>

                    <small class="text-muted mb-3">
                        <?= htmlspecialchars($photo['uploaded_at']) ?>
                    </small>

                    <div class="d-flex gap-2 flex-wrap">

                        <?php if ($photo['status'] !== 'approved'): ?>
                            <form method="POST">
                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>">
                                <input type="hidden" name="photo_id"
                                       value="<?= (int)$photo['id'] ?>">
                                <input type="hidden" name="action"
                                       value="approve">

                                <button class="btn btn-success btn-sm">
                                    Approve
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if ($photo['status'] !== 'rejected'): ?>
                            <form method="POST">
                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>">
                                <input type="hidden" name="photo_id"
                                       value="<?= (int)$photo['id'] ?>">
                                <input type="hidden" name="action"
                                       value="reject">

                                <button class="btn btn-warning btn-sm">
                                    Reject
                                </button>
                            </form>
                        <?php endif; ?>

                        <form method="POST"
                              onsubmit="return confirm('Permanently delete this photo?');">

                            <input type="hidden" name="csrf_token"
                                   value="<?= htmlspecialchars($_SESSION['admin_csrf']) ?>">
                            <input type="hidden" name="photo_id"
                                   value="<?= (int)$photo['id'] ?>">
                            <input type="hidden" name="action"
                                   value="delete">

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>
            </div>

        <?php endforeach; ?>

        <?php if (empty($photos)): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    No photos have been uploaded yet.
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>
