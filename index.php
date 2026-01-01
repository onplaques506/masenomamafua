<?php
require_once '../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maseno Mama Fua - Premium Cleaning Services</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                ✨ Maseno Mama Fua
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item ps-3">
                        <a class="btn btn-primary rounded-pill px-4" href="register.php">Book Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Experience the Joy of a Spotless Home</h1>
                    <p class="lead mb-4 text-muted">Reliable, vetted, and professional cleaners around Maseno
                        University. We take care of the mess so you can focus on your studies.</p>
                    <div class="d-flex gap-3">
                        <a href="register.php" class="btn btn-primary btn-lg rounded-pill px-5">Get Started</a>
                        <a href="#services" class="btn btn-outline-dark btn-lg rounded-pill px-5">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://cdn-icons-png.flaticon.com/512/2928/2928883.png" alt="Cleaning Illustration"
                        class="img-fluid floating-element" width="80%">
                </div>
            </div>
        </div>
    </header>

    <section id="services" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-6">Our Services</h2>
                <p class="text-muted">Tailored cleaning solutions for your needs</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card p-4 h-100 text-center">
                        <div class="display-4 mb-3">🏠</div>
                        <h4 class="mb-3">House Cleaning</h4>
                        <p class="text-muted">Standard daily cleaning including dusting, mopping, and vacuuming. Perfect
                            for students and faculty.</p>
                        <h5 class="text-primary mt-3">KES 500</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card p-4 h-100 text-center">
                        <div class="display-4 mb-3">👕</div>
                        <h4 class="mb-3">Laundry Service</h4>
                        <p class="text-muted">Wash, dry, and fold service. We treat your clothes with the utmost care
                            and hygiene.</p>
                        <h5 class="text-primary mt-3">KES 800</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card p-4 h-100 text-center">
                        <div class="display-4 mb-3">✨</div>
                        <h4 class="mb-3">Deep Cleaning</h4>
                        <p class="text-muted">Intensive cleaning for move-ins or end of semester. We scrub every corner.
                        </p>
                        <h5 class="text-primary mt-3">KES 1,500</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center mt-5" style="border-top: 1px solid rgba(0,0,0,0.05);">
        <div class="container">
            <p class="mb-3"><a href="cleaner_signup.php" class="btn btn-outline-primary btn-sm rounded-pill">Become a
                    Cleaner</a></p>
            <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> Maseno Mama Fua. Made with ❤️ around Maseno.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>