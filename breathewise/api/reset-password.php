<?php
include 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);
$key = $conn->real_escape_string($data['key']);
$email = $conn->real_escape_string($data['email']);
$password1 = $conn->real_escape_string($data['password1']);
$password2 = $conn->real_escape_string($data['password2']);

$check = mysqli_query($conn, "SELECT * FROM forget_password WHERE email='$email' and temp_key='$key'");

if (mysqli_num_rows($check) != 1) {
    echo json_encode([
        'success' => false,
        'message' => 'This url is invalid or already been used. Please verify and try again.'
    ]);
} elseif ($password2 == $password1) {
    $message_success = "New password has been set for " . $email;
    $password = password_hash($password1, PASSWORD_DEFAULT);

    // Destroy the key from table
    mysqli_query($conn, "DELETE FROM forget_password where email='$email' and temp_key='$key'");

    // Update password in database - check both users and admin tables
    $updated = false;

    // First try users table
    $sql = "UPDATE users SET password='$password' WHERE email='$email'";
    if ($conn->query($sql) === TRUE && $conn->affected_rows > 0) {
        $updated = true;
    } else {
        // If not found in users table, try admin table
        $sql = "UPDATE admin SET password='$password' WHERE email='$email'";
        if ($conn->query($sql) === TRUE && $conn->affected_rows > 0) {
            $updated = true;
        }
    }

    if ($updated) {
        echo json_encode([
            'success' => true,
            'message' => 'Password reset successfully. You can now login with your new password.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update password. Please try again.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Passwords do not match. Please verify your password.'
    ]);
}

$conn->close();
?>
