<!-- <?php 
    //COOKIES
    //Information about a user stored in a user's web browser. targeted advertisememts , browsing prefrences, and other non senstive data
    
    /* setcookie("fav_food" ,"pizza" , time() + (86400 * 2), "/"); //time for one day "Key , value , time , filepath" '/' for default filepath
    setcookie("fav_drink","Coffee", time() + (86000 * 4), "/");
    setcookie("fav_desert","Ice cream", time() + (86000 * 5), "/");
    foreach($_COOKIE as $key => $value)
    {
        echo "{$key} = {$value}<br>";
    }
    if(isset($_COOKIE["fav_food"]))
    {
        echo "Buy some {$_COOKIE["fav_food"]}";
    }
    else
    {
        echo "I don't know your fav food";
    } */




    


    
    //SESSION
    //It is a super global variable used to store information on a user to be used across multiple web pages
    //A user is assigned a session id eg:login credientials
    session_start();//starting a session
 ?>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    This is the Login Page 
    <br>
    <a href="home.php">This Goes to Home Page</a> <br>
    <form action="index.php" method="post">
        UserName : <br>
        <input type="text" name="username"> <br>
        PassWord : <br>
        <input type="text" name="password"> <br>
        <input type="submit" name="login" value="login"> <br>
    </form>
</body>
</html>

<?php
    //we can create key avlue pairs for sesssions
    /* $_SESSION["username"] = "BroCode";
    $_SESSION["password"] = "pizza123";

    echo $_SESSION["username"]. "<br>";
    echo $_SESSION["password"]. "<br>"; */

    if(isset($_POST["login"]))
    {
        if(!empty(["username"]) && !empty(["password"]))
        {
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["password"] = $_POST["password"];

            //echo $_SESSION["username"] . "<br>";
            //echo $_SESSION["password"] . "<br>";

            //This will jump into the home.php location
            header("Location: home.php");
        } 
        else
        {
            echo "missing Username/Password <br>";
        }
    }
?> -->















<!-- $_SERVER SUPER GLOBAL VARIABLE -->
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post"> <br> USE PHP SCRIPT AND PHP_SELF WITHOUT TYPING THE FILE NAME INSTEAD OF DEFAULT SELF NAME
        User Name : <br>
        <input type="text" name="username">
        <input type="submit">
    </form>
</body>
</html>
<?php
    //it is a sgv that contain headers, paths, and script locations.
    //The entries in this array are created by the web server.
    //Shows nearly everything you need to know about the current web page.

    // create $_SERVER[]; and access key value pairs;

    /* foreach($_SERVER as $key => $value)
    {
        echo "{$key} = {$value} <br>";
    } */

   //echo $_POST["username"];

   if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        echo "Hello";
    }
?> -->
















<!-- PASSWORD HASHING -->

<?php
    //Transforming senstive data(Password)
    //into letters , numbers, symbols,
    //via a mathematical process(similar to encryption)
    //Hides the orginal data from 3rd parties.

    $password =  "pizza123";

    $hash = password_hash($password, PASSWORD_DEFAULT); //the two arguments are password and hashing algorithm
    echo $hash ."<br>";

    if(password_verify("pizza123",$hash))
    {
        echo "You are logged in";
    }
    else
    {
        echo "Incorrect password";
    }
    
?>