<?php
include "db.php";

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['message']);
    if($stmt->execute()){
        $success = true;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Received | Lashed & Laid</title>
    <style>
        body { background-color: rgb(212, 150, 159); font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        .message-box {
            max-width: 500px; background-color: #fff; margin: 120px auto;
            padding: 50px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .message-box h2 { color: #ff3399; font-size: 32px; margin-bottom: 20px; }
        .message-box p { font-size: 16px; color: #555; margin-bottom: 30px; }
        .btn {
            display: inline-block; padding: 12px 30px; background: #e00db3; color: #fff;
            text-decoration: none; border-radius: 30px; font-size: 16px; transition: 0.3s ease;
        }
        .btn:hover { background: #e60073; }
    </style>
</head>
<body>
    <div class="message-box">
        <?php if ($success): ?>
            <h2>✅ Message Received</h2>
            <p>Thank you for contacting us.<br>We will respond via email shortly.</p>
            <a href="about.php" class="btn">Go to Home</a>
        <?php else: ?>
            <h2>❌ Something went wrong</h2>
            <p>Please go back and fill in all required fields.</p>
            <a href="about.php" class="btn">Back to Home</a>
        <?php endif; ?>
    </div>
</body>
</html>
