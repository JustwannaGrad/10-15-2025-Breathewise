<?php
/**
 * Get Recent Sensor Data API
 * Retrieves the most recent sensor data from the sensor_data table
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include database configuration
require_once 'config.php';

try {
    // Query for the most recent sensor data
    $sql = "SELECT temperature, humidity, voc, co2, pm25, pm10, timestamp
            FROM sensor_data
            ORDER BY timestamp DESC
            LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Format the data as expected by the dashboard
        $data = [
            'sensors' => [
                'temp' => [
                    'value' => floatval($row['temperature']),
                    'unit' => '°C',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ],
                'hum' => [
                    'value' => floatval($row['humidity']),
                    'unit' => '%',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ],
                'voc' => [
                    'value' => floatval($row['voc']),
                    'unit' => 'ppb',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ],
                'co2' => [
                    'value' => floatval($row['co2']),
                    'unit' => 'ppm',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ],
                'pm25' => [
                    'value' => floatval($row['pm25']),
                    'unit' => 'µg/m³',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ],
                'pm10' => [
                    'value' => floatval($row['pm10']),
                    'unit' => 'µg/m³',
                    'timestamp' => strtotime($row['timestamp']) * 1000
                ]
            ]
        ];

        echo json_encode([
            'success' => true,
            'data' => $data,
            'source' => 'database'
        ]);
    } else {
        // No data found, return simulated data as fallback
        echo json_encode([
            'success' => true,
            'data' => [
                'sensors' => [
                    'temp' => ['value' => 23.5, 'unit' => '°C', 'timestamp' => time() * 1000],
                    'hum' => ['value' => 48.0, 'unit' => '%', 'timestamp' => time() * 1000],
                    'voc' => ['value' => 180, 'unit' => 'ppb', 'timestamp' => time() * 1000],
                    'co2' => ['value' => 650, 'unit' => 'ppm', 'timestamp' => time() * 1000],
                    'pm25' => ['value' => 15.5, 'unit' => 'µg/m³', 'timestamp' => time() * 1000],
                    'pm10' => ['value' => 25.2, 'unit' => 'µg/m³', 'timestamp' => time() * 1000]
                ]
            ],
            'source' => 'simulated'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to retrieve sensor data: ' . $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
