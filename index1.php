<!DOCTYPE html>
<html lang="en">
<head> 


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubidots Data Visualization</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 0;
            margin: 0;
            background: linear-gradient(to right, #eef2f3, #8e9eab); 
            background-image: url('\neww.png'); 
            <button class="btn" onclick="downloadExcel()">Download Excel</button>


        }

        .container {
            max-width: 1200px;
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            padding: 40px;
            transition: transform 0.3s;
        }

        .container:hover {
           /* transform: scale(1.02);*/
        }
        header {
            background-color: #1338BE;
            
           
            color: white;
            padding: 30px; 
            padding: 60px 30px;
            text-align: center;
            font-size: 4.5rem; 
            background-image: url('\S.png'); 
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
       

        footer {
            background-color: #1338BE; 
            background-image: url('\Screenshot.png'); 
            color: white;
            padding: 10px;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center; 
            font-weight: bold;
            color: #1520A6;
            font-size: 2rem;
            transition: color 0.5s;
        }

        h2:hover {
            color: #1338BE;
        }

        table {
            margin-top: 30px;
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #007bff;
            color: white;
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #e1e1e1;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        canvas {
            margin-top: 30px;
            max-width: 100%;
            height: auto;
            transition: all 0.5s ease;
        }

        h3 {
            margin-top: 50px;
            text-align: center;
            color: #343a40;
        }

        .table-container {
            overflow-x: auto;
        }

        /* Glow effect for header and footer */
        header, footer {
            border: 2px solid #1338BE;
            border-radius: 10px;
            box-shadow: 0px 0px 20px rgba(19, 56, 190, 0.6); 
           
        }

        /* Smooth scroll for internal links */
        html {
            scroll-behavior: smooth;
        }

        /* Button styles */
        .btn {
            background-color: #1338BE;
            color: white;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: background-color 0.3s ease, transform 0.2s;
        }

        .btn:hover {
            background-color: #0f2c91;
            transform: scale(1.05);
        }

        /* Responsive for mobile */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1><b>Real Time Data Visualization Dashboard</b></h1>
    </header>

    <div class="container">
        <h2><b>Temperature and Humidity Data</b></h2>

        <div class="table-container">
            <table id="sensorData" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Temperature (°C)</th>
                        <th>Humidity (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Connect to MySQL database
                    $conn = new mysqli("localhost", "root", "Sakshi@82", "ubidots");

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Fetch data from the database
                    $sql = "SELECT timestamp, temperature, humidity FROM Project_1 ORDER BY timestamp DESC LIMIT 10";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['timestamp']}</td>
                                    <td>{$row['temperature']}</td>
                                    <td>{$row['humidity']}</td>
                                  </tr>";
                            // Store the data for JavaScript
                            $timestamps[] = $row['timestamp'];
                            $temperatures[] = $row['temperature'];
                            $humidities[] = $row['humidity'];
                        }
                    } else {
                        echo "<tr><td colspan='3'>No data available</td></tr>";
                    }

                    $conn->close();

                    // Pass PHP arrays to JavaScript
                    echo "<script>
                            var timestamps = " . json_encode($timestamps) . ";
                            var temperatures = " . json_encode($temperatures) . ";
                            var humidities = " . json_encode($humidities) . ";
                          </script>";
                    ?>
                </tbody>
            </table>
        </div>

        <h3>Temperature Line Chart</h3>
        <canvas id="temperatureLineChart"></canvas>

        <h3>Humidity Line Chart</h3>
        <canvas id="humidityLineChart"></canvas>

        <h3>Temperature and Humidity Bar Chart</h3>
        <canvas id="combinedBarChart"></canvas>
    </div>

    <footer>
        <p> 2024 Ubidots Real-Time Data Visualization </p>
    </footer>

    <script>
        $(document).ready(function() {
            // DataTable functionality with hover and paging
            const table = $('#sensorData').DataTable({
                paging: true,
                searching: false,
                info: true,
                responsive: false , 
                "order": [[0, "desc"]]  // Order by the first column (timestamp) in descending order
            
             
            });

            // Chart.js setup for clearer labels
            const chartOptions = {
                responsive: true,
                animation: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 18
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 18
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 20
                            }
                        }
                    }
                }
            };

            // Temperature Line Chart
            const tempLineCtx = document.getElementById('temperatureLineChart').getContext('2d');
            const temperatureLineChart = new Chart(tempLineCtx, {
                type: 'line',
                data: {
                    labels: timestamps,
                    datasets: [{
                        label: 'Temperature (°C)',
                        data: temperatures,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        fill: true,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

            // Humidity Line Chart
            const humLineCtx = document.getElementById('humidityLineChart').getContext('2d');
            const humidityLineChart = new Chart(humLineCtx, {
                type: 'line',
                data: {
                    labels: timestamps,
                    datasets: [{
                        label: 'Humidity (%)',
                        data: humidities,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        fill: true,
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });

            // Combined Bar Chart
            const combinedBarCtx = document.getElementById('combinedBarChart').getContext('2d');
            const combinedBarChart = new Chart(combinedBarCtx, {
                type: 'bar',
                data: {
                    labels: timestamps,
                    datasets: [{
                        label: 'Temperature (°C)',
                        data: temperatures,
                        backgroundColor: 'rgba(255, 99, 132, 0.8)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'Humidity (%)',
                        data: humidities,
                        backgroundColor: 'rgba(54, 162, 235, 0.8)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2
                    }]
                },
                options: chartOptions
            });
        }); 
         
         // Check if the browser supports service workers and notifications



    </script>
</body>
</html>

 