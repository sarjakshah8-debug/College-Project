
<?php

require_once "../includes/auth.php";

$name = $_SESSION["visitor_name"];
$visitorCode = $_SESSION["visitor_code"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Visitor Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #f3f4ff;
            font-family: Arial, sans-serif;
        }

        .dashboard-card {
            max-width: 650px;
            margin: 80px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .visitor-code {
            background: #eeeaff;
            color: #6558d3;
            padding: 18px;
            border-radius: 10px;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 2px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="dashboard-card text-center">

        <h2 class="mb-3">
            Welcome, <?php echo htmlspecialchars($name); ?>!
        </h2>

        <p class="text-muted">
            Your registration was successful.
        </p>

        <hr>

        <h5>Your Unique Visitor Code</h5>

        <div class="visitor-code my-4"
             id="visitorCode">

            <?php echo htmlspecialchars($visitorCode); ?>

        </div>

        <button class="btn btn-outline-primary mb-4"
                onclick="copyCode()">

            Copy Visitor Code

        </button>

        <p class="text-danger small">
            Save this code safely. You will need it
            when you visit again.
        </p>

        <hr>

        <h4>Ready to Share Your Memories?</h4>

        <p class="text-muted">
            Upload your favourite photos to the slideshow.
        </p>

        <a href="upload-photos.php"
           class="btn btn-primary w-100 mb-3">

            Upload Photos

        </a>

        <a href="../slideshow.php"
           class="btn btn-outline-dark w-100 mb-3">

            View Slideshow

        </a>

        <a href="../logout.php"
           class="btn btn-outline-danger w-100">

            Logout

        </a>

    </div>

</div>

<script>

function copyCode() {

    const code = document.getElementById("visitorCode").innerText;

    navigator.clipboard.writeText(code);

    alert("Visitor code copied successfully!");

}

</script>

</body>
</html>
