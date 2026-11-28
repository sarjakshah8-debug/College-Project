
<?php
session_start();

// If visitor is already logged in
$isLoggedIn = isset($_SESSION['visitor_id']);
$visitorName = $_SESSION['visitor_name'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Moments | Share Your Memories</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-images"></i>
            Visitor Moments
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a href="#about" class="nav-link">About</a>
                </li>

                <li class="nav-item">
                    <a href="slideshow.php" class="nav-link">Live Slideshow</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="admin/login.php"
                       class="btn btn-outline-light btn-sm">
                        <i class="bi bi-person-lock"></i>
                        Admin Login
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6 hero-content">

                <span class="hero-tag">
                    <i class="bi bi-stars"></i>
                    Capture. Share. Remember.
                </span>

                <h1>
                    Every Visitor Has
                    <span>A Story</span>
                </h1>

                <p class="hero-description">
                    Share your special moments with us.
                    Upload your favourite photos and watch
                    them come alive on our big screen.
                </p>

                <div class="hero-features">

                    <div>
                        <i class="bi bi-cloud-arrow-up"></i>
                        Easy Photo Upload
                    </div>

                    <div>
                        <i class="bi bi-tv"></i>
                        Live TV Slideshow
                    </div>

                    <div>
                        <i class="bi bi-heart"></i>
                        Save Your Memories
                    </div>

                </div>

            </div>


            <!-- RIGHT SIDE FORM -->
            <div class="col-lg-6">

                <div class="visitor-card">

                    <div class="card-icon">
                        <i class="bi bi-camera-fill"></i>
                    </div>

                    <?php if ($isLoggedIn): ?>

                        <h3>Welcome Back!</h3>

                        <p class="text-muted">
                            Hello,
                            <?php echo htmlspecialchars($visitorName); ?>.
                            Ready to share more memories?
                        </p>

                        <a href="visitor/dashboard.php"
                           class="btn btn-primary w-100">
                            Go to Dashboard
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    <?php else: ?>

                        <h3>Welcome to Visitor Moments</h3>

                        <p class="text-muted">
                            Are you visiting us for the first time?
                        </p>

                        <!-- NEW VISITOR -->
                        <form action="register.php" method="POST">

                            <input type="hidden"
                                   name="visitor_type"
                                   value="new">

                            <div class="mb-3">

                                <label class="form-label">
                                    Your Full Name
                                </label>

                                <input type="text"
                                       name="visitor_name"
                                       class="form-control"
                                       placeholder="Enter your full name"
                                       maxlength="100"
                                       required>

                            </div>

                            <div class="form-check mb-3">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="consent"
                                       value="1"
                                       id="consent"
                                       required>

                                <label class="form-check-label small"
                                       for="consent">
                                    I agree that my uploaded photos may
                                    be displayed publicly on the event screen.
                                </label>

                            </div>

                            <button type="submit"
                                    class="btn btn-primary w-100">
                                Continue as New Visitor
                                <i class="bi bi-arrow-right"></i>
                            </button>

                        </form>

                        <div class="divider">
                            <span>OR</span>
                        </div>

                        <!-- RETURNING VISITOR -->
                        <form action="register.php" method="POST">

                            <input type="hidden"
                                   name="visitor_type"
                                   value="returning">

                            <div class="mb-3">

                                <label class="form-label">
                                    Returning Visitor Code
                                </label>

                                <input type="text"
                                       name="visitor_code"
                                       class="form-control"
                                       placeholder="Enter your visitor code"
                                       required>

                            </div>

                            <button type="submit"
                                    class="btn btn-outline-primary w-100">
                                Continue as Returning Visitor
                                <i class="bi bi-person-check"></i>
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ABOUT SECTION -->
<section class="about-section" id="about">

    <div class="container text-center">

        <h2>How It Works</h2>

        <p class="section-description">
            Sharing your memories is simple and easy.
        </p>

        <div class="row g-4 mt-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-person-plus"></i>

                    <h5>1. Enter Your Details</h5>

                    <p>
                        Register with your name or enter
                        your returning visitor code.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-cloud-upload"></i>

                    <h5>2. Upload Your Photos</h5>

                    <p>
                        Select your favourite pictures
                        and upload them securely.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-tv"></i>

                    <h5>3. Enjoy the Slideshow</h5>

                    <p>
                        Watch your approved photos
                        appear on the big screen.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer class="footer">

    <div class="container text-center">

        <h5>
            <i class="bi bi-images"></i>
            Visitor Moments
        </h5>

        <p>
            Every picture tells a story.
            Every visitor creates a memory.
        </p>

        <small>
            © <?php echo date("Y"); ?>
            Visitor Moments. All Rights Reserved.
        </small>

    </div>

</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
