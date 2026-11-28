
<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();

$totalVisitors = $conn->query("
    SELECT COUNT(*) FROM visitors
")->fetchColumn();

$totalPhotos = $conn->query("
    SELECT COUNT(*) FROM photos
")->fetchColumn();

$approvedPhotos = $conn->query("
    SELECT COUNT(*) FROM photos WHERE status = 'approved'
")->fetchColumn();

$rejectedPhotos = $conn->query("
    SELECT COUNT(*) FROM photos WHERE status = 'rejected'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Visitor Moments Admin</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <h2>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></h2>
    <p class="text-muted">Website overview and management.</p>

    <div class="row g-3 mt-2">

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Total Visitors</h6>
                <h2><?= (int)$totalVisitors ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Total Photos</h6>
                <h2><?= (int)$totalPhotos ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Approved Photos</h6>
                <h2><?= (int)$approvedPhotos ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Rejected Photos</h6>
                <h2><?= (int)$rejectedPhotos ?></h2>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-4 mt-4">
        <h4>Management</h4>

        <div class="d-flex gap-2 flex-wrap mt-2">
            <a href="visitors.php" class="btn btn-primary">
                Manage Visitors
            </a>

            <a href="manage-photos.php" class="btn btn-success">
                Manage Photos
            </a>

            <a href="../slideshow.php" class="btn btn-dark">
                View Slideshow
            </a>
        </div>
    </div>

</div>

</body>
</html>
