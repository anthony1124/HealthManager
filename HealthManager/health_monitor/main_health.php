<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Monitor</title>
    <style>


        #colorDisplay {
            margin-top: 20px;
            width: 100px;
            height: 100px;
            border: 1px solid #000;
        }



    </style>

    
    <link href="../styles/user_registration.css" rel="stylesheet">


</head>
<body>

   <?php 

   $user_id_int =  $user_id_int=$_SESSION["id"]; 

   echo $user_id_int . "<br>"; 
   ?>


    <div class="container">
        <h2>Health Monitor</h2>
        <form id="healthForm">
            <div class="form-group">
                <label for="bloodPressure">Blood Pressure</label>
                <input type="text" id="bloodPressure" name="bloodPressure" required>
            </div>
            <div class="form-group">
                <label for="dia">DIA</label>
                <input type="text" id="dia" name="dia" required>
            </div>
            <div class="form-group">
                <label for="pulse">Pulse</label>
                <input type="text" id="pulse" name="pulse">
            </div>
            <div class="form-group">
                <label for="diet">Diet</label>
                <textarea id="diet" name="diet" rows="4"></textarea>
            </div>




            <div class="form-group">
                <label for="feeling">How are you feeling?</label>
                <textarea id="feeling" name="feeling" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label for="painLevel">Pain Level</label>
                <select id="painLevel" name="painLevel">
                    <option value="0">0 - No Pain</option>
                    <option value="1">1 - Mild Pain</option>
                    <option value="2">2 - Moderate Pain</option>
                    <option value="3">3 - Severe Pain</option>
                </select>
            </div>

    <div class="form-group">
        <label for="mood_adjective">Select your mood: </label>
        <select id="mood_adjective" name="mood_adjective">
            <option value="happy">Happy</option>
            <option value="sad">Sad</option>
            <option value="angry">Angry</option>
            <option value="excited">Excited</option>
            <option value="nervous">Nervous</option>
            <option value="relaxed">Relaxed</option>
            <option value="anxious">Anxious</option>
            <option value="bored">Bored</option>
            <option value="confident">Confident</option>
            <option value="curious">Curious</option>
            <option value="frustrated">Frustrated</option>
            <option value="hopeful">Hopeful</option>
            <option value="lonely">Lonely</option>
            <option value="surprised">Surprised</option>
        </select>
    </div>   


            <div class="form-group">
                <label for="medication_details">Please medication details at this time:</label>
                <textarea id="medication_details" name="medication_details" rows="4"></textarea>
            </div>    


            <div class="form-group">
                <label for="mood_details">Please describe any details about your mood:</label>
                <textarea id="mood_details" name="mood_details" rows="4"></textarea>
            </div>             


            <div class="form-group">
                <label for="picture">Take a Picture</label>
                <input type="file" id="picture" name="picture" accept="image/*" capture="user">
                <br>
            </div>


    <label for="colorwheel">What color best describes your mood?</label>
    <canvas id="colorWheel" width="200" height="200"></canvas>
    <input name="colorWheel" type="text" id="colorCode" placeholder="Selected Color Code" readonly>
    <div id="colorDisplay"></div>


<p>&nbsp;</p>

            <div class="form-group">
                <label for="pulse">Test Time</label>
                <input type="text" id="time_time" name="test_time">
            </div>

<label for="start">Date of Test:</label>

<p><input type="date" id="start" name="timestamp_results" value="" min="2023-01-01" max="2068-12-31" /></p>


            <button type="submit">Submit</button>
            <input type="hidden" name="user_id_int" value="<?php echo $user_id_int; ?>">




        </form>
        <div id="response"></div>
    </div>

    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function(){
            $("#healthForm").on('submit', function(e){
                e.preventDefault();

                var formData = new FormData(this);
                
                $.ajax({
                    url: 'submit.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response){
                        $("#response").html(response);
                    }
                });
            });
        });
    </script>


    <script src="../js/color-wheel.js"></script>

<p><a href="../welcome.php">Back to Main</a></p>
</body>
</html>
