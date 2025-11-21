<?php
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "prototype2";

// Establish connection
$conn = mysqli_connect($serverName, $userName, $password);

if (!$conn) {
    echo json_encode(["error" => "Failed to connect: " . mysqli_connect_error()]);
    exit();
}

// Check if the database exists
$dbCheck = mysqli_query($conn, "SHOW DATABASES LIKE '$dbName'");

if (mysqli_num_rows($dbCheck) == 0) {
    // Database doesn't exist, create it
    $createDbQuery = "CREATE DATABASE $dbName";
    if (mysqli_query($conn, $createDbQuery)) {
        echo json_encode(["message" => "Database created successfully."]);
    } else {
        echo json_encode(["error" => "Error creating database: " . mysqli_error($conn)]);
        exit();
    }
}

// Select the created or existing database
mysqli_select_db($conn, $dbName);

// Create the weather table if it doesn't exist
$tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'weather'");

if (mysqli_num_rows($tableCheck) == 0) {
    // Table doesn't exist, create it
    $createTableQuery = "
        CREATE TABLE weather (
            id INT AUTO_INCREMENT PRIMARY KEY,
            city VARCHAR(100),
            humidity INT,
            wind DECIMAL(5, 2),
            pressure INT
        )
    ";

    if (mysqli_query($conn, $createTableQuery)) {
        echo json_encode(["message" => "Weather table created successfully."]);
    } else {
        echo json_encode(["error" => "Error creating table: " . mysqli_error($conn)]);
        exit();
    }
}

// Get city name from query parameter
$cityName = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : "Biratnagar";  // Default city

// Query to get weather data for the specified city
$selectAllData = "SELECT * FROM weather WHERE city = '$cityName'";
$result = mysqli_query($conn, $selectAllData);
$rows = [];

if (mysqli_num_rows($result) == 0) {
    // No data for the city, fetch from OpenWeatherMap API
    $apiKey = 'e295396c5b7e53b547b77ec8159b8191'; // Replace with your actual API KEY
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$cityName&appid=$apiKey&units=metric";
    
    // Use file_get_contents to fetch weather data
    $response = @file_get_contents($url);
    if ($response === false) {
        echo json_encode(["error" => "Failed to retrieve weather data from OpenWeatherMap."]);
        exit();
    }

    // Decode the JSON response from OpenWeatherMap
    $data = json_decode($response, true);

    // Check if the API response is valid
    if (isset($data['cod']) && $data['cod'] == 200) {
        $humidity = $data['main']['humidity'];
        $wind = $data['wind']['speed'];
        $pressure = $data['main']['pressure'];

        // Insert the fetched data into the database
        $insertData = "INSERT INTO weather (city, humidity, wind, pressure) VALUES ('$cityName', '$humidity', '$wind', '$pressure')";
        if (!mysqli_query($conn, $insertData)) {
            echo json_encode(["error" => "Failed to insert data into database: " . mysqli_error($conn)]);
            exit();
        }

        // Prepare the response data
        $weatherData = [
            "city" => $cityName,
            "humidity" => $humidity,
            "wind" => $wind,
            "pressure" => $pressure
        ];

        echo json_encode([$weatherData]);
        exit();
    } else {
        // City not found
        echo json_encode(["error" => "City not found in OpenWeatherMap API."]);
        exit();
    }
}

// Fetch the data again after inserting
$result = mysqli_query($conn, $selectAllData);
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($rows);
?>
