<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$product = trim($_POST['product'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($phone) || empty($email) || empty($message)) {
    echo "<script>
        alert('Failed! Please fill all required fields.');
        history.back();
    </script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
        alert('Failed! Please enter a valid email address.');
        history.back();
    </script>";
    exit;
}

$to = "perfectinks@gmail.com";

$subject = "New Enquiry - Perfect Inks Packaging Solutions";

$body = "
New Website Enquiry

Name: $name
Phone: $phone
Email: $email
Product: $product

Message:
$message
";

$headers  = "From: Perfect Inks Packaging Solutions <perfectinks@gmail.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {

    echo "<script>
        alert('Thank You! Your enquiry has been sent successfully.');
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 1000);
    </script>";

} else {

    echo "<script>
        alert('Failed! Something went wrong. Please try again.');
        history.back();
    </script>";
}

?>