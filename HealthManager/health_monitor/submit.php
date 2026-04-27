<?php 

session_start();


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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $blood_pressure = $_POST['bloodPressure'];
    $dia = $_POST['dia'];
    $pulse = $_POST['pulse'];
    $diet = $_POST['diet'];
    $feeling = $_POST['feeling'];
    $pain_level = $_POST['painLevel'];
    $user_id_int = $_POST['user_id_int'];
    $timestamp_results = $_POST['timestamp_results'];
    $colorWheel = $_POST['colorWheel']; 
    $test_time = $_POST['test_time']; 
    $mood_adjective = $_POST['mood_adjective'];
    $mood_details = $_POST['mood_details'];
    $medication_details = $_POST['medication_details'];    



    // Handle picture upload
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
        $picture = addslashes(file_get_contents($_FILES['picture']['tmp_name']));
    } else {
        $picture = null;
    }

    $sql = "INSERT INTO patient_data (blood_pressure, dia, pulse, diet, feeling, pain_level, picture, user_id_int, timestamp_results, colorWheel, test_time, mood_adjective, mood_details, medication_details)
            VALUES ('$blood_pressure', '$dia', '$pulse', '$diet', '$feeling', '$pain_level', '$picture', '$user_id_int', '$timestamp_results', '$colorWheel', '$test_time', '$mood_adjective', '$mood_details', '$medication_details')";

    if ($conn->query($sql) === TRUE) {
        echo "<br>Data submitted successfully!<br><br><a href=\"../welcome.php\">Main Screen</a><br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}



?>
