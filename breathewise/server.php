<?php
header("Content-Type: application/json");

// --- DATABASE CONNECTION ---
$servername = "localhost";
$username = "root"; // change this if needed
$password = "";     // change this if needed
$dbname = "breathewise_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

// --- HELPER FUNCTION ---
function clean($data, $conn) {
    return mysqli_real_escape_string($conn, trim($data));
}

// --- HANDLE SENSOR DATA POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get sensor readings
    $temperature = isset($_POST['temperature']) ? clean($_POST['temperature'], $conn) : null;
    $humidity    = isset($_POST['humidity']) ? clean($_POST['humidity'], $conn) : null;
    $voc         = isset($_POST['voc']) ? clean($_POST['voc'], $conn) : null;
    $co2         = isset($_POST['co2']) ? clean($_POST['co2'], $conn) : null;
    $pm25        = isset($_POST['pm25']) ? clean($_POST['pm25'], $conn) : null;
    $pm10        = isset($_POST['pm10']) ? clean($_POST['pm10'], $conn) : null;

    // Optional flag from ESP32 to log SMS report
    $is_sms_report = isset($_POST['sms_report']) ? intval($_POST['sms_report']) : 0;

    // --- 1️⃣ SAVE SENSOR DATA EVERY SECOND ---
    $sql = "INSERT INTO sensor_data (temperature, humidity, voc, co2, pm25, pm10, timestamp)
            VALUES ('$temperature', '$humidity', '$voc', '$co2', '$pm25', '$pm10', NOW())";

    if ($conn->query($sql)) {
        $response = ["status" => "success", "message" => "Sensor data saved"];
    } else {
        $response = ["status" => "error", "message" => "Sensor insert failed"];
    }

    // --- 2️⃣ ONLY SAVE TO SMS LOGS WHEN FLAG IS SENT (every 5 mins) ---
    if ($is_sms_report === 1) {
        $msg = "5-Minute Air Quality Report\n"
             . "Temp: {$temperature}°C | Hum: {$humidity}%\n"
             . "CO₂: {$co2} ppm | VOC: {$voc} ppb\n"
             . "PM2.5: {$pm25} | PM10: {$pm10}\n"
             . "Timestamp: " . date('Y-m-d H:i:s');

        $sql_sms = "INSERT INTO sms_logs (message, created_at)
                    VALUES ('" . clean($msg, $conn) . "', NOW())";
        $conn->query($sql_sms);
        $response['sms_log'] = "SMS report logged";
    }

    echo json_encode($response);
    $conn->close();
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request"]);
$conn->close();
?>
