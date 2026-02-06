<?php
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$name  = $_POST['customer_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone_no'] ?? '';
$entry_id = uniqid('LF-');

// === Save entry to JSON ===
$jsonFile = 'entries.json';
$data = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : [];
$data[] = [
  'customer_name' => $name,
  'email' => $email,
  'phone' => $phone,
  'entry_id' => $entry_id,
  'status' => 'Pending',
  'submission_date' => date('Y-m-d H:i:s')
];
file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

// === Send email to admin ===
$mail = new PHPMailer(true);
try {
  $mail->isSMTP();
  $mail->Host       = 'smtp.hostinger.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = 'info@luckyfeckers.com.au';
  $mail->Password   = 'Luckyfeckers@1123'; // Change this later safely
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  $mail->setFrom('info@luckyfeckers.com.au', 'Lucky Feckers Competitions');
  $mail->addAddress('info@luckyfeckers.com.au', 'Admin');
  $mail->isHTML(true);
  $mail->Subject = '🎉 New Lucky Feckers Entry Received!';
  $mail->Body = "
    <h3>New Entry Submitted</h3>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Entry ID:</strong> $entry_id</p>
  ";
  $mail->send();
} catch (Exception $e) {}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Entry Submitted</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #0b3f30; color:#fff; text-align:center; padding-top:120px; }
.card { background:#fff; color:#000; border-radius:15px; max-width:480px; margin:auto; padding:40px 30px; box-shadow:0 4px 20px rgba(0,0,0,0.2); }
.btn-back { background-color:#f4b63a; border:none; font-weight:bold; }
.btn-back:hover { background-color:#e2a628; }
</style>
</head>
<body>
<div class="card">
  <h2 class="text-success fw-bold mb-3">✅ Entry Submitted!</h2>
  <p>Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>
  <p>Your Entry ID:</p>
  <h3 class="text-warning"><?php echo $entry_id; ?></h3>
  <p class="text-muted mt-3">We’ll notify you once approved. Good luck!</p>
  <a href="https://wa.me/61412345678?text=Hello,%20I%20have%20just%20filled%20out%20the%20form%20on%20your%20website.%20Can%20you%20please%20provide%20further%20details%20about%20the%20prize%20or%20next%20steps?" class="btn btn-back w-100 mt-3">Send to WhatsApp</a>

</div>
</body>
</html>
