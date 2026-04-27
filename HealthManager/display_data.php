<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "health_monitor";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user_id_int from request (for example, from a GET request)
$user_id_int = intval($_GET['user_id_int']);

// Fetch data for the specified user
$sql = "SELECT * FROM patient_data WHERE user_id_int = $user_id_int";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Health Monitor ID</th>
                <th>Blood Pressure</th>
                <th>DIA</th>
                <th>Pulse</th>
                <th>Diet</th>
                <th>Feeling</th>
                <th>Pain Level</th>
                <th>Picture</th>
                <th>Timestamp</th>
                <th>User ID</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['health_monitor_id'] . "</td>
                <td>" . $row['blood_pressure'] . "</td>
                <td>" . $row['dia'] . "</td>
                <td>" . $row['pulse'] . "</td>
                <td>" . $row['diet'] . "</td>
                <td>" . $row['feeling'] . "</td>
                <td>" . $row['pain_level'] . "</td>
                <td>";
                if ($row['picture']) {
                    echo "<img src='data:image/jpeg;base64," . base64_encode($row['picture']) . "' width='100' />";
                } else {
                    echo "No picture";
                }
        echo   "</td>
                <td>" . $row['timestamp'] . "</td>
                <td>" . $row['user_id_int'] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>
