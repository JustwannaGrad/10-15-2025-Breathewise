<?php
// Include database connection
require_once 'db.php';

// Set headers for API response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow cross-origin requests (adjust for production)
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed. Use POST.']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
$required_fields = ['temperature', 'humidity', 'voc', 'co2', 'pm25', 'pm10'];
$errors = [];

foreach ($required_fields as $field) {
    if (!isset($input[$field]) || !is_numeric($input[$field])) {
        $errors[] = "$field is required and must be numeric.";
    }
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['error' => 'Validation failed', 'details' => $errors]);
    exit;
}

// Extract data
$temperature = (float) $input['temperature'];
$humidity = (float) $input['humidity'];
$voc = (int) $input['voc'];
$co2 = (int) $input['co2'];
$pm25 = (int) $input['pm25'];
$pm10 = (int) $input['pm10'];

// Insert into sensor_data table
try {
    $stmt = $pdo->prepare("INSERT INTO sensor_data (temperature, humidity, voc, co2, pm25, pm10) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$temperature, $humidity, $voc, $co2, $pm25, $pm10]);
    $sensor_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to insert sensor data: ' . $e->getMessage()]);
    exit;
}

// Check for threshold breaches and create notifications/SMS logs
$notifications = [];
$sms_logs = [];

// Example thresholds (adjust as needed)
if ($co2 > 1000) {
    $message = "High CO2 level detected: $co2 ppm";
    $notifications[] = $message;
    $sms_logs[] = ['message' => $message, 'phone_number' => '+1234567890']; // Replace with actual phone number
}

if ($pm25 > 35) {
    $message = "High PM2.5 level detected: $pm25 µg/m³";
    $notifications[] = $message;
    $sms_logs[] = ['message' => $message, 'phone_number' => '+1234567890']; // Replace with actual phone number
}

// Insert notifications
foreach ($notifications as $msg) {
    try {
        $stmt = $pdo->prepare("INSERT INTO notification (message) VALUES (?)");
        $stmt->execute([$msg]);
    } catch (PDOException $e) {
        // Log error but don't fail the whole request
        error_log("Failed to insert notification: " . $e->getMessage());
    }
}

// Insert SMS logs (assuming SMS sending is handled elsewhere)
foreach ($sms_logs as $sms) {
    try {
        $stmt = $pdo->prepare("INSERT INTO sms_logs (message, phone_number) VALUES (?, ?)");
        $stmt->execute([$sms['message'], $sms['phone_number']]);
    } catch (PDOException $e) {
        // Log error but don't fail the whole request
        error_log("Failed to insert SMS log: " . $e->getMessage());
    }
}

// Success response
http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Sensor data inserted successfully',
    'sensor_id' => $sensor_id,
    'notifications_created' => count($notifications),
    'sms_logs_created' => count($sms_logs)
]);
?>
