<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Fetch Active Cleaners
$cleaners = $conn->query("SELECT * FROM cleaners WHERE status = 'active'")->fetchAll();

// Handle Service Selection
$selected_cleaner_id = isset($_GET['cleaner_id']) ? (int) $_GET['cleaner_id'] : null;
$amount_map = ['house_cleaning' => 500, 'laundry' => 800, 'deep_cleaning' => 1500];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Cleaner - Maseno Mama Fua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Maseno Mama Fua</a>
            <div class="d-flex">
                <a href="dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Book a Cleaning Service</h2>
        <div class="row mt-4">
            <div class="col-md-8 mx-auto">
                <form action="api/stk_push.php" method="POST" class="card card-body shadow-sm">
                    <h4 class="mb-3">Booking Details</h4>

                    <div class="mb-3">
                        <label>Select Cleaner</label>
                        <select name="cleaner_id" class="form-select" required>
                            <option value="">-- Choose a Cleaner --</option>
                            <?php foreach ($cleaners as $cleaner): ?>
                                <option value="<?php echo $cleaner['cleaner_id']; ?>" <?php echo ($selected_cleaner_id == $cleaner['cleaner_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cleaner['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Service Type</label>
                        <select name="service_type" id="service_type" class="form-select" required
                            onchange="updateAmount()">
                            <option value="house_cleaning">House Cleaning (KES 500)</option>
                            <option value="laundry">Laundry Services (KES 800)</option>
                            <option value="deep_cleaning">Deep Cleaning (KES 1,500)</option>
                            <option value="negotiable">Custom / Negotiable (Discuss Price)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Amount to Pay (KES)</label>
                        <input type="text" name="amount" id="amount" class="form-control" value="500" readonly>
                    </div>

                    <div class="mb-3">
                        <label>Date & Time</label>
                        <input type="datetime-local" name="service_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Location Details (Hostel/Apartment & Room No)</label>
                        <textarea name="location_details" class="form-control" rows="3" required
                            placeholder="e.g. Tsunami Hostel, Room 12"></textarea>
                    </div>

                    <div class="alert alert-info">
                        <strong>Payment:</strong> You will receive an M-Pesa STK Push on your registered phone number to
                        complete the payment.
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">Pay & Book</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateAmount() {
            const service = document.getElementById('service_type').value;
            let amount = 0;
            if (service === 'house_cleaning') { amount = 300; readOnly = true; }
            else if (service === 'laundry') { amount = 400; readOnly = true; }
            else if (service === 'deep_cleaning') { amount = 550
		; readOnly = true; }
            else if (service === 'negotiable') { amount = ''; readOnly = false; } // Allow user input
            
            const amountInput = document.getElementById('amount');
            amountInput.value = amount;
            amountInput.readOnly = readOnly;
            if (!readOnly) amountInput.placeholder = "Enter agreed amount or 0 to discuss";
        }
    </script>
</body>

</html>