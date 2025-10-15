<?php
include 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);
$email_reg = $conn->real_escape_string($data['email']);

// Check if user exists in users table first
$details = $conn->query("SELECT id, first_name, email FROM users WHERE email='$email_reg'");

$user = null;
$table = 'users';

if (mysqli_num_rows($details) > 0) {
    $user = mysqli_fetch_assoc($details);
} else {
    // If not found in users table, check admin table
    $details = $conn->query("SELECT id, first_name, email FROM admin WHERE email='$email_reg'");
    if (mysqli_num_rows($details) > 0) {
        $user = mysqli_fetch_assoc($details);
        $table = 'admin';
    }
}

if ($user) {
    // Generating the random key
    $key = md5(time() + 123456789 % rand(4000, 55000000));

    // Insert this temporary key into database
    $sql_insert = mysqli_query($conn, "INSERT INTO forget_password(email, temp_key) VALUES('$email_reg', '$key')");

    if ($sql_insert) {
        // Sending email about update
        $to = $email_reg;
        $subject = 'BreatheWise - Password Reset';
        $msg = "Please copy the link and paste in your browser address bar" . "\r\n" . "http://localhost/breathewise/reset-password.php?key=" . $key . "&email=" . $email_reg;
        $headers = 'From: BreatheWise <noreply@breathewise.com>' . "\r\n";

        // Send email using PHP mail() function
        // Note: Configure your email server (sendmail/postfix) for this to work in production
        // For production, consider using services like SendGrid, Mailgun, etc.

        // Additional headers for better email delivery
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

        // Try to send email with error suppression and logging
        $mail_result = @mail($to, $subject, $msg, $headers);

        // Log the attempt for debugging
        error_log("Password reset email attempt: To: $to, Subject: $subject, Result: " . ($mail_result ? 'SUCCESS' : 'FAILED'));

        if ($mail_result) {
            echo json_encode([
                'success' => true,
                'message' => 'Please check your email inbox or spam folder and follow the steps',
                'user_role' => ($table === 'admin') ? 'admin' : 'user'
            ]);
        } else {
            // Email failed - show proper error message
            echo json_encode([
                'success' => false,
                'message' => 'Unable to send reset email. Please contact support or try again later.'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to generate reset key. Please try again.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Email address not found in our records'
    ]);
}

$conn->close();
?>
