<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone   = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $lashes  = trim($_POST['lashes'] ?? 'No Lashes');
    $date    = trim($_POST['date'] ?? '');
    $time    = trim($_POST['time'] ?? '');
    $amount  = floatval($_POST['amount'] ?? 0);

    if(!$name || !$email || !$phone || !$service || !$date || !$time || $amount <=0){
        die("❌ Invalid booking data");
    }

    // Save booking
    $stmt = $conn->prepare("INSERT INTO appointments (client_name,email,phone,service,lashes,date,time,total,status) VALUES (?,?,?,?,?,?,?,?,'Pending')");
    $stmt->bind_param("ssssssdd",$name,$email,$phone,$service,$lashes,$date,$time,$amount);
    $stmt->execute();
    $booking_id = $stmt->insert_id;
    $stmt->close();

    // PayFast sandbox
    $merchant_id = "10044583";
    $merchant_key = "wamxlgqe6i5tk";
    $return_url = "http://localhost/yolanda/success.php?booking_id=$booking_id";
    $cancel_url = "http://localhost/yolanda/cancel.php";
    $notify_url = "http://localhost/yolanda/ipn.php";

    $data = [
        'merchant_id'=>$merchant_id,
        'merchant_key'=>$merchant_key,
        'return_url'=>$return_url,
        'cancel_url'=>$cancel_url,
        'notify_url'=>$notify_url,
        'm_payment_id'=>$booking_id,
        'amount'=>number_format($amount,2,'.',''),
        'item_name'=>"Salon Booking - $service",
        'name_first'=>$name,
        'email_address'=>$email
    ];

    header("Location: https://sandbox.payfast.co.za/eng/process?".http_build_query($data));
    exit;
}
?>
