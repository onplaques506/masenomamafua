<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$bookings = $conn->prepare("SELECT b.*, c.full_name as cleaner_name, c.phone_number as cleaner_phone 
                            FROM bookings b 
                            JOIN cleaners c ON b.cleaner_id = c.cleaner_id 
                            WHERE b.user_id = ? 
                            ORDER BY b.created_at DESC");
$bookings->execute([$user_id]);
$my_bookings = $bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Maseno Mama Fua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="padding-top: 80px;">
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">✨ Maseno Mama Fua</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <span class="navbar-text ms-auto me-3 fw-bold text-dark">Hi,
                    <?php echo htmlspecialchars($user_name); ?></span>
                <a href="book.php" class="btn btn-primary rounded-pill px-4 me-2">Book New Cleaner</a>
                <a href="logout.php" class="btn btn-outline-danger rounded-pill px-4">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="fw-bold mb-4">My Bookings history</h2>
        <?php if (count($my_bookings) > 0): ?>
            <div class="row g-4">
                <?php foreach ($my_bookings as $booking): ?>
                    <div class="col-md-6">
                        <div class="glass-card p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold"><?php echo htmlspecialchars($booking['cleaner_name']); ?></h5>
                                    <p class="text-muted small mb-2"><?php echo $booking['cleaner_phone']; ?></p>
                                </div>
                                <span
                                    class="badge rounded-pill bg-<?php echo ($booking['status'] == 'paid' || $booking['status'] == 'completed') ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </div>
                            <hr style="opacity:0.1">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted d-block">Service Date</small>
                                    <strong><?php echo format_date($booking['service_date']); ?></strong>
                                </div>
                                <div class="col-6 text-end">
                                    <small class="text-muted d-block">Amount</small>
                                    <strong class="text-primary">KES
                                        <?php echo number_format($booking['amount'], 2); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 glass-card">
                <h3>No bookings yet 🧹</h3>
                <p class="text-muted">Ready to get your room cleaned?</p>
                <a href="book.php" class="btn btn-primary rounded-pill mt-3">Book Your First Cleaner</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>