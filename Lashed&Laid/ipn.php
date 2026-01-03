<?php

// Step 1: Read PayFast response
$data = $_POST;

// Step 2: Validate payment status
if ($data['payment_status'] == "COMPLETE") {

  $booking_id = $data['custom_str1'];
  $email = $data['email_address'];
  $amount = $data['amount_gross'];

  // Step 3: Mark booking as PAID (update DB ideally)
  // DEMO:
  file_put_contents("paid.txt", "$booking_id|PAID\n", FILE_APPEND);

  // Step 4: Send Email
  sendEmail($email, $booking_id);

  // Step 5: Send SMS
  sendSMS($data['cell_number'], $booking_id);
}

// ---- EMAIL FUNCTION ----
function sendEmail($to, $booking_id) {
  $subject = "Salon Booking Confirmed";
  $message = "Your booking ($booking_id) has been confirmed. We look forward to seeing you!";
  $headers = "From: salon@example.com";

  mail($to, $subject, $message, $headers);
}

// ---- SMS FUNCTION (Twilio Example) ----
function sendSMS($phone, $booking_id) {
  // Use Twilio / Clickatell / Africa's Talking
  // This is a demo placeholder
  file_put_contents("sms_log.txt",
  "SMS sent to $phone for booking $booking_id\n",
  FILE_APPEND);
}
