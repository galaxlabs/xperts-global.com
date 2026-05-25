<?php
// ===============================
// 🛡️ CONFIGURATION
// ===============================
$recaptcha_secret = "6LfOKQgsAAAAAE8gqDWoHJKQryHW3NOCacKADUPX"; // Google reCAPTCHA secret key
$recipient_email  = "muhammadhanzala214@gmail.com"; // Your email

// ===============================
// 📨 FORM INPUTS
// ===============================
$first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''));
$last_name  = htmlspecialchars(trim($_POST['last_name'] ?? ''));
$email      = htmlspecialchars(trim($_POST['email'] ?? ''));
$phone      = htmlspecialchars(trim($_POST['phone'] ?? ''));
$message    = htmlspecialchars(trim($_POST['message'] ?? ''));
$agree      = isset($_POST['agree']) ? 1 : 0;
$recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

// ===============================
// ✅ CHECK REQUIRED FIELDS
// ===============================
if (empty($first_name) || empty($last_name) || empty($email) || empty($message)) {
    showAlertAndExit("Please fill in all required fields.");
}

if (empty($recaptcha_response)) {
    showAlertAndExit("Please complete the reCAPTCHA.");
}

// ===============================
// ✅ VERIFY reCAPTCHA
// ===============================
$verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
$response_data = json_decode($verify);

if (!$response_data->success) {
    showAlertAndExit("Captcha verification failed. Please try again.");
}

// ===============================
// --- Database connection (optional)
// ===============================
$servername = "localhost"; // usually localhost on Hostinger
$username   = "u713075984_mhanzala"; // your database username
$password   = "Kaflaglajoi21"; // your database password
$dbname     = "u713075984_contact_form"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if (!$conn->connect_error) {
    $stmt = $conn->prepare("INSERT INTO contacts (first_name, last_name, email, phone, message, agree) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $message, $agree);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// ===============================
// 📬 SEND EMAIL
// ===============================
$subject = "New Contact Form Submission";
$body = "
You have received a new message from your website contact form.

Name: $first_name $last_name
Email: $email
Phone: $phone

Message:
$message
";

$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";

if (mail($recipient_email, $subject, $body, $headers)) {
    showAlertAndExit("Thank you for contacting us!", true);
} else {
    showAlertAndExit("There was an error sending the email. Please try again later.");
}

// ===============================
// 🔔 HELPER FUNCTION
// ===============================
function showAlertAndExit($text, $success = false) {
    $color = $success ? 'green' : 'red';
    echo "<script>
        const alertBox = document.createElement('div');
        alertBox.textContent = '{$text}';
        alertBox.style.position = 'fixed';
        alertBox.style.top = '20px';
        alertBox.style.left = '50%';
        alertBox.style.transform = 'translateX(-50%)';
        alertBox.style.background = '{$color}';
        alertBox.style.color = 'white';
        alertBox.style.padding = '12px 20px';
        alertBox.style.borderRadius = '6px';
        alertBox.style.zIndex = '9999';
        alertBox.style.fontFamily = 'Arial, sans-serif';
        document.body.appendChild(alertBox);
        setTimeout(() => { alertBox.remove(); window.history.back(); }, 2000);
    </script>";
    exit;
}
?>
