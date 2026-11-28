
<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();

$stmt = $conn->query("
    SELECT
        v.id,
        v.name,
        v.visitor_code,
        v.created_at,
        COUNT(p.id) AS total_photos
    FROM visitors v
    LEFT JOIN photos p ON p.visitor_id = v.id
    GROUP BY v.id, v.name, v.visitor_code, v.created_at
    ORDER BY v.created_at DESC
");

$visitors = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Visitors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h2>Registered Visitors</h2>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Back to Dashboard
    </a>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Visitor Code</th>
                        <th>Total Photos</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($visitors as $visitor): ?>
                    <tr>
                        <td><?= (int)$visitor['id'] ?></td>
                        <td><?= htmlspecialchars($visitor['name']) ?></td>
                        <td>
                            <?= htmlspecialchars($visitor['visitor_code']) ?>
                        </td>
                        <td><?= (int)$visitor['total_photos'] ?></td>
                        <td><?= htmlspecialchars($visitor['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($visitors)): ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            No visitors registered yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
