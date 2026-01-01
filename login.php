<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
if ($auth->isLoggedIn()) {
    if ($auth->isAdmin()) {
        redirect('admin/index.php');
    }
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitize_input($_POST['phone_number']);
    $password = $_POST['password'];

    $result = $auth->loginClient($phone, $password);
    if (isset($result['success'])) {
        redirect('dashboard.php');
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Maseno Mama Fua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">Welcome Back</h3>
                        <p class="text-muted">Login to manage your bookings</p>
                    </div>

                    <?php if (isset($_GET['registered'])): ?>
                        <div class="alert alert-success rounded-pill px-4">Account created! Please login.</div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-pill px-4 text-center"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label ms-2 text-muted small">Phone Number</label>
                            <input type="tel" name="phone_number" class="form-control" placeholder="07..." required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label ms-2 text-muted small">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Login</button>

                        <div class="text-center mt-4">
                            <p class="text-muted">Don't have an account? <a href="register.php"
                                    class="text-primary text-decoration-none fw-bold">Register</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>