<?php
session_start();



if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}



        $user_id_int=$_SESSION["id"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

<link href="styles/user_registration.css" rel="stylesheet">  

</head>
<body>
    <div>
        <h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to our site.


      

        </h1>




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
$user_id_int =  $user_id_int=$_SESSION["id"];

// Fetch data for the specified user
$sql = "SELECT * FROM patient_data WHERE user_id_int = $user_id_int";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Test time</th>
                <th>Blood Pressure</th>
                <th>DIA</th>
                <th>Pulse</th>
                <th>Diet</th>
                <th>Feeling</th>
                <th>Pain Level</th>
                <th>Picture</th>
                <th style=\"width: 100px;\">Date Stamp</th>
                <th style=\"width: 200px;\">Medication Details</th>
                <th>Mood Adjective</th>
                <th>Mood Details</th>
                <th>Mood Color</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['test_time'] . "</td>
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
                <td>" . $row['timestamp_results'] . "</td>
                <td valign=\"top\">" . $row['medication_details'] . "</td>
                <td>" . $row['mood_adjective'] . "</td>
                <td>" . $row['mood_details'] . "</td>
                <td>" ?>



<style type=text/css>


.colorWheel {


background-color: <?php echo $row['colorWheel']; ?>;

}



</style>

<?php
echo "
                <div class=\"colorWheel\" style=\"background-color:" . $row['colorWheel'] . "\">" . $row['colorWheel'] . "</div></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>





            <div id="container form-group">
                <form action="health_monitor/main_health.php" method="post" />

                <button><input type="submit" value="Log Health"></button>

                <input type="hidden" name="user_id_int" value="<?php echo $user_id_int; ?>" />

                </form>

            </div>



        <p>
            <a href="logout.php">Sign Out</a>
        </p>
    </div>
</body>
</html>
