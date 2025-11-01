 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1); 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

$servername = "localhost";
$username = "root";
$password = "Sakshi@82";
$dbname = "ubidots";

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Threshold values
$tempThreshold = 25;      // example
$humidityThreshold = 70;  // example

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $temperature = isset($_POST['temperature']) ? floatval($_POST['temperature']) : null;
    $humidity = isset($_POST['humidity']) ? floatval($_POST['humidity']) : null;

    if ($temperature !== null && $humidity !== null) {
        $sql = "INSERT INTO Project_1 (temperature, humidity, timestamp) VALUES ($temperature, $humidity, NOW())";

        if ($conn->query($sql) === TRUE) {
            echo "Data inserted successfully!";

            // Check if threshold exceeded
            if ($temperature > $tempThreshold || $humidity > $humidityThreshold) {
                $to = "recipient@example.com";  // Replace with actual email
                $subject = "⚠ Alert: High Temperature or Humidity Detected";
                $message = "
                <html>
                <head>
                    <title>Real-Time Alert</title>
                </head>
                <body>
                    <h2>⚠ Sensor Alert Triggered</h2>
                    <p><strong>Temperature:</strong> {$temperature} °C</p>
                    <p><strong>Humidity:</strong> {$humidity} %</p>
                    <p><strong>Timestamp:</strong> " . date("Y-m-d H:i:s") . "</p>
                </body>
                </html>";

                // Always set content-type for HTML emails
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= 'From: <your_gmail@gmail.com>' . "\r\n";

                if (mail($to, $subject, $message, $headers)) {
                    echo " Email alert sent!";
                } else {
                    echo " Failed to send email.";
                }
            }
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "No valid temperature or humidity data received.";
    }
} else {
    echo "No data received. Please send a POST request.";
}

$conn->close();
?>
