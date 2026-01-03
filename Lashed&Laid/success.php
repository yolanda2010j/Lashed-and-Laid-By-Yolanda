<?php
include "db.php";
$booking_id = $_GET['booking_id'] ?? '';
$booking = null;

if($booking_id){
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE id=?");
    $stmt->bind_param("i",$booking_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if($booking){
        $update = $conn->prepare("UPDATE appointments SET status='Paid' WHERE id=?");
        $update->bind_param("i",$booking_id);
        $update->execute();
        $update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Success</title>
<style>
body{background:rgb(212,150,159);font-family:Poppins,sans-serif;margin:0;padding:0;}
.message-box{max-width:600px;background:#fff;margin:100px auto;padding:50px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.1);text-align:center;}
.message-box h2{color:#ff3399;font-size:32px;margin-bottom:20px;}
.message-box p{font-size:16px;color:#555;margin-bottom:30px;}
.btn{display:inline-block;padding:12px 30px;background:#e00db3;color:#fff;text-decoration:none;border-radius:30px;font-size:16px;transition:.3s ease;}
.btn:hover{background:#c9a24d;}
.booking-details{text-align:left;margin:20px auto;max-width:400px;background:#fefefe;padding:20px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.booking-details p{margin:8px 0;}
</style>
</head>
<body>
<div class="message-box">
<?php if($booking): ?>
<h2>✅ Payment Successful!</h2>
<p>Thank you, <?= htmlspecialchars($booking['client_name']) ?>.<br>
Your booking for <strong><?= htmlspecialchars($booking['service']) ?></strong> on <strong><?= htmlspecialchars($booking['date']) ?></strong> at <strong><?= htmlspecialchars($booking['time']) ?></strong> has been confirmed.</p>
<div class="booking-details">
<p><strong>Lashes:</strong> <?= htmlspecialchars($booking['lashes']) ?></p>
<p><strong>Total Paid:</strong> R<?= number_format($booking['total'],2) ?></p>
<p>Confirmation will be sent via email and SMS shortly.</p>
</div>
<a href="about.php" class="btn">Back to Home</a>
<?php else: ?>
<h2>❌ Booking not found</h2>
<p>We could not locate your booking. Please contact us directly.</p>
<a href="about.php" class="btn">Back to Home</a>
<?php endif; ?>
</div>
</body>
</html>
