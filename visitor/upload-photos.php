
<?php
require_once __DIR__ . '/../includes/auth.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['upload_message'] ?? null;
unset($_SESSION['upload_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photos - Visitor Moments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container py-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 650px;">

        <h2 class="mb-3">Upload Your Memories</h2>

        <p class="text-muted">
            Welcome, <?= htmlspecialchars($_SESSION['visitor_name']) ?>!
            Select the photos you want to share.
        </p>

        <?php if ($message): ?>
            <div class="alert alert-<?= htmlspecialchars($message['type']) ?>">
                <?= htmlspecialchars($message['text']) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-info">
            <strong>Upload rules:</strong>
            <ul class="mb-0">
                <li>Maximum 10 photos per upload.</li>
                <li>Maximum 5 MB per photo.</li>
                <li>Accepted formats: JPG, PNG and WEBP.</li>
                <li>By uploading, you confirm that you have permission
                    to share these photos.</li>
            </ul>
        </div>

        <form action="../api/upload-photo.php"
              method="POST"
              enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="mb-3">
                <label for="photos" class="form-label">
                    Choose your photos
                </label>

                <input type="file"
                       class="form-control"
                       id="photos"
                       name="photos[]"
                       accept=".jpg,.jpeg,.png,.webp"
                       multiple
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Upload Photos
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Back to Dashboard
            </a>
        </form>

        <hr>

        <a href="../slideshow.php">View Live Slideshow</a>

    </div>
</div>

</body>
</html>
