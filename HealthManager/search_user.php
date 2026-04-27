<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Health Data</title>
    <style>

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>

<link href="styles/user_registration.css" rel="stylesheet">


</head>
<body>
    <h2>Health Data for User</h2>
    <form id="userForm">
        <label for="userId">Enter User ID:</label>
        <input type="number" id="userId" name="user_id_int" required>
        <p>&nbsp;</p>
        <button type="submit">Submit</button>
        <p>&nbsp;</p>
    </form>
    <div id="dataDisplay"></div>

    <script src="js/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function(){
            $("#userForm").on('submit', function(e){
                e.preventDefault();
                var userId = $("#userId").val();
                $.ajax({
                    url: 'display_data.php',
                    type: 'GET',
                    data: { user_id_int: userId },
                    success: function(response){
                        $("#dataDisplay").html(response);
                    }
                });
            });
        });
    </script>
</body>
</html>
