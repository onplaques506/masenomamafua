<?php
require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name']);
    $id_number = sanitize_input($_POST['id_number']);
    $phone = sanitize_input($_POST['phone_number']);

    // Upload image
    $upload = upload_image($_FILES['profile_image']);
    if (isset($upload['error'])) {
        $error = $upload['error'];
    } else {
        $profile_image = $upload['success'];
        $stmt = $conn->prepare("INSERT INTO cleaners (full_name, id_number, phone_number, profile_image) VALUES (?, ?, ?, ?)");
        try {
            if ($stmt->execute([$full_name, $id_number, $phone, $profile_image])) {
                $message = 'Application submitted successfully! You are now registered.';
            } else {
                $error = 'Refused: Phone or ID might already be registered.';
            }
        } catch (Exception $e) {
            $error = 'Registration failed. Detail already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Cleaner - Maseno Mama Fua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-bg">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Join Our Team</h2>
                        <p class="text-muted">Register as a Cleaner and start earning.</p>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-success text-center"><?php echo $message; ?> <br> <a href="index.php">Go
                                Home</a></div>
                    <?php else: ?>

                        <?php if ($error): ?>
                            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Full Name</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>National ID Number</label>
                                <input type="text" name="id_number" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" placeholder="07..." required>
                            </div>
                            <div class="mb-3">
                                <label>Profile Picture (Passport/Selfie)</label>
                                <input type="file" name="profile_image" class="form-control" required accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg rounded-pill">Register Now</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>