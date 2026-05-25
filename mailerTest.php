<?php

// --------------------------
// 1. HONEYPOT (Anti-Spam)
// --------------------------
if (!empty($_POST['website'])) { 
    die("Spam detected.");
}

// --------------------------
// 2. Sanitize Input
// --------------------------
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$first_name = clean($_POST['first_name'] ?? '');
$last_name  = clean($_POST['last_name'] ?? '');
$email      = clean($_POST['email'] ?? '');
$phone      = clean($_POST['phone'] ?? '');
$message    = clean($_POST['message'] ?? '');
$agree      = isset($_POST['agree']) ? 1 : 0;

// --------------------------
// 3. Server-Side Validation
// --------------------------
if (empty($first_name) || empty($last_name) || empty($email) || empty($message)) {
    die("Required fields missing.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}

// --------------------------
// 4. Database Connection
// --------------------------
$servername = "localhost";
$username   = "u713075984_mhanzala";
$password   = "Kaflaglajoi21";
$dbname     = "u713075984_contact_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed.");
}

// --------------------------
// 5. Insert Into Database
// --------------------------
$stmt = $conn->prepare("
    INSERT INTO contacts (first_name, last_name, email, phone, message, agree)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("sssssi", 
    $first_name, 
    $last_name, 
    $email, 
    $phone, 
    $message, 
    $agree
);

$stmt->execute();
$stmt->close();

// --------------------------
// 6. Send Email Notification
// --------------------------
$to = "muhammadhanzala214@gmail.com";
$subject = "New Contact Form Submission On Xperts Global"; 

$body = "
You have received a new contact form message.

Name: $first_name $last_name
Email: $email
Phone: $phone

Message:
$message
";

$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";

$mail_sent = mail($to, $subject, $body, $headers);

// --------------------------
// 7. Response to the user
// --------------------------
if ($mail_sent) {
    echo "Thank you! Your message has been received.";
} else {
    echo "Message saved, but email could not be sent.";
}

$conn->close();
?>
