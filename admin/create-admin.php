
<?php
require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($username) > 50 || strlen($password) < 8) {
        $message = "Enter a username and a password of at least 8 characters.";
    } else {
        try {
            $database = new Database();
            $conn = $database->connect();

            $check = $conn->prepare(
                "SELECT id FROM admins WHERE username = ?"
            );
            $check->execute([$username]);

            if ($check->fetch()) {
                $message = "This username already exists.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("
                    INSERT INTO admins (username, password_hash)
                    VALUES (?, ?)
                ");

                $stmt->execute([$username, $hash]);

                $message = "Admin account created successfully. Delete create-admin.php now.";
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $message = "Unable to create admin account.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow p-4 mx-auto" style="max-width:450px;">
        <h3>Create Administrator</h3>

        <?php if ($message): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                       class="form-control" maxlength="50" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control" minlength="8" required>
            </div>

            <button class="btn btn-primary w-100">
                Create Admin
            </button>
        </form>
    </div>
</div>

</body>
</html>
