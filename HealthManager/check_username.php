<?php
require_once "config.php";

if(isset($_POST['username'])){
    $username = $_POST['username'];
    
    $sql = "SELECT id FROM users WHERE username = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "s", $param_username);
        $param_username = $username;
        
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_store_result($stmt);
            
            if(mysqli_stmt_num_rows($stmt) > 0){
                echo "<span style='color: red;'>Username already taken.</span>";
            } else{
                echo "<span style='color: green;'>Username available.</span>";
            }
        } else{
            echo "ERROR: Could not execute query.";
        }

        mysqli_stmt_close($stmt);
    }
    
    mysqli_close($link);
}
?>
