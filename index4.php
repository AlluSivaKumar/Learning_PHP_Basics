<!-- HOW TO CONNECT TO MYSQL DATABASE -->
<?php
    //1.MySqli Extension
    //PDO (PHP Data Objects)
    include("database.php");

    $username = "SquidWard2";
    $password = "Carline25";
    $hash = password_hash($password , PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (user, password)  
            VALUES
            ('spongboob2' , 'pineapple12'),
            ('$username' , '$hash')
            ";
    try
    {
        mysqli_query($connection, $sql);
        echo "User is now registered";
    }
    catch(mysqli_sql_exception)
    {
        echo "User is not registered"; 
    }
    

    mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Hello <br>
</body>
</html>