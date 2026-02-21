<!-- <?php
    echo"I love pizza<br>"; //to print anything using echo
    echo"It's really Good";
    //This is a Comment
    /* 
    This 
    is 
    a
    multi 
    line 
    comment
     */
?> -->

<!-- PHP ALSO CONTAIN HTML,CSS , JS AND PHP CODE -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br>
    <button>
        order a pizza
    </button>
</body>
</html> -->















<!-- LESSON 2 : VARIABLES AND DATATYPES-->
<!-- <?php
    //VARIABLES ARE TEHREUSABLE CONTAINERS USED TO STORE DATA OF STRING,FLOAT,BOOLEAN OR INTEGER
    //to create a variable we use $variable name
    //STRING
    $name = "Siva Kumar Allu";
    $food = "Pizza";
    $email = "sivakumar@gmail.com";

    //INTEGER
    $age = 21;
    $users = 2;
    $quantity = 4;

    //FLOAT
    $gpa = 8.9;
    $price = 5.99;
    $tax_rate = 5.1;

    //BOOLEAN  :: usaully for false : nothing is print , so we use it internally in an if statement or conditional statements
    $employed = true;
    $online = false;
    $for_sale = true;

    /* echo "<br>you are {$age} years old";
    echo "<br>There are {$users} users online";
    echo "<br>you would like to buy {$quantity} items";

    echo "<br>Hello {$name}";
    echo "<br> You like {$food}";
    echo "<br> your email is ($email}";

    echo "<br>Your GPA is : {$gpa}";
    echo "<br>Youe pizza is \${$price}";//we need an escape sequence to avoid $ symbol
    echo "<br> the sales tax rate is : {$tax_rate}%";

    echo "<br>Online Status is {$online}";
    */

    echo "<br> you have ordered {$quantity} x {$food}s";
    $total = $quantity * $price;
    echo"<br>Your total is {$total}";
?> -->
















<!-- LESSON 3 :  PHP ARTHEMATIC OPERATORS--> 
<!-- <?php
    //Arthematic operators
    // + - * / ** %

    /* $x = 10;
    $y = 3;
    $z = null; */

    //$z = $x + $y;
    //$z = $x - $y;
    //$z = $x * $y;
    //$z = $x / $y;
    //$z = $x ** $y;
    //$z = $x % $y;
    //echo $z;

    //Increment and decrement operators
    // ++ --

    /* $counter = 0;
    $counter = $counter + 1;
    $counter++;
    $counter+=3;
    $counter--;
    $counter-=3;
    echo $counter; */

    //Operator precedence
    // () ** * / % + -

    $total = 1 + 2 - 3 * 4 / 5 ** 6;
    echo $total;

?> -->















<!-- LESSSON 4 : $_GET AND $_POST -->
<!-- // $_GET, $ POST = special variables used to collect data from an HTML form
    //data is sent to the file in the action attribute of <form>
    // <form action="some_file.php" method="get">

    //$_GET = Data is appended to the url
    //        NOT SECURE
    //        char limit
    //        Bookmark is possible w/ values
    //        GET requests can be cached
    //        Better for a search page

    //$_POST = Data is packaged inside the body of the HTTP request
    //         MORE SECURE
    //         No data limit
    //         Cannot bookmark
    //         GET requests are not cached
    //         Better for submitting credentials */ 
-->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <form action="index.php" method="post">
        <label>username : </label><br>
        <input type="text" name="username"><br>
        <label for="password">PassWord : </label><br>
        <input type="password" name="password"><br>
        <input type="submit" value="Log in">
    </form>
    <form action="index.php" method="post">
        <label>Quantity : </label><br>
        <input type="text" name="quantity"><br>
        <input type="submit" value="total">
    </form>
</body>
</html> -->

<!-- <?php 
    /* echo "{$_GET["username"]} <br>";
    echo "{$_GET["password"]} <br>"; */
    /* echo "{$_POST["username"]} <br>";
    echo "{$_POST["password"]} <br>"; */
    $item = "pizza";
    $price = 5.99;
    $quantity = $_POST["quantity"];
    $total = null;

    $total = $price * $quantity;

    echo "you have ordered {$quantity} x {$item}/s";
    echo "<br> your total is : {$total}";
?> -->















<!-- PHP USEFUL MATH FUNCTIONS -->
<!--  <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="index.php" method="post">
        <label>x:</label>
        <input type="text" name="x"><br>
        <label>y:</label>
        <input type="text" name="y"><br>
        <label>z:</label>
        <input type="text" name="z"><br>
        <input type="submit" value="total">
    </form>
 </body>
 </html>
<?php 
    $x = $_POST["x"];
    $y = $_POST["y"];
    $z = $_POST["z"];

    $total = null;

    /* $total = abs($x);
    $total = round($x);
    $total = floor($x);
    $total = ceil($x); */
    //$total = pow($x,$y);
    //$total = sqrt($x);
    //$total = max($x,$y,$z);
    //$total = min($x,$y,$z);
    /* $total = max($x,$y,$z);
    $total = pi();
    $total = rand();//upto 2 billion */
    $total = rand(2,7);//Range from to to

    //echo $x;
    echo $total;
?> -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label for="radius">Radius : </label>
        <input type="text" name="radius"><br>
        <input type="submit" value="calculate">
    </form>
</body>
</html>

<?php
    $radius = $_POST["radius"];
    $circumfrence = null;
    $area = null;
    $volune = null;

    $circumfrence = 2 * pi() * $radius;
    $circumfrence = round($circumfrence , 2); //Upto two decimal places

    $area = pi() * pow($radius , 2);
    $area = round($area , 2);

    $volume = 4/3 * pi() * pow($radius , 3);
    $volume = round($volume , 2);

    echo "Circumfrence of circle is {$circumfrence}cm <br>";
    echo "Area of circle is {$area} cm^2 <br>";
    echo "Volume of circle is {$volume} cm^3 <br>";
?> -->















<!-- PHP IF STATEMENTS -->
<!-- //IF STATEMENT : IF SOME CONDITIONS IS TRUE , DO SOMETHING 
               ELSE : IF SOME CONDITION IS FALSE , DON'T DO IT  -->

<!-- <?php
    /* $age = 21;
    if($age >= 100)
    {
        echo "You enter this site";
    }
    elseif($age <= 0)
    {
        echo "That was not a valid age";
    }
    elseif($age >= 18)
    {
        echo "You are too old to Enter this site";
    }
    else
    {
        echo "You musu be 18+ to enter";
    } */

   /* $adult = true;
   if($adult == true)
   {
    echo "you may enter this site";
   } 
   else
   {
    echo "you must be an adult to enter this site";
   } */ 

   $hours = 50;
   $rate = 15;
   $weekly_pay = null;
   
   if($hours <= 0)
   {
        $weekly_pay = 0;
   } 
   elseif($hours <= 40)
   {
        $weekly_pay = $hours * $rate;
   }
   else
   {
        $weekly_pay = ($rate * 40) + (($hours - 40) * ($rate * 1.5));
   } 

   echo "you made \${$weekly_pay} this week";
?> -->















<!-- LOGICAL OPERATORS -->
<!-- 
    1. Logical operators : combined conditional statements.
    2. if(cond1 && cond2)

    1.a) && = if both are true then true
    1.b) || = if both are false then false
    1.c) !  = true is false , false is true
-->
<!-- <?php
    $temp = 25;
    $cloudy = true;

    if($temp >= 0 && $temp <= 30)
    {
        echo "The weather is good<br>";
    }
    else
    {
        echo "The weather is bad<br>";
    }

    if($temp >= 0 || $temp <= 30)
    {
        echo "The weather is Bad<br>";
    }
    else
    {
        echo "The weather is Good<br>";
    }

    if($cloudy)
    {
        echo "it's cloudy";
    } 
    else
    {
        echo "it's not cloudy";
    }

    if(!$cloudy)
    {
        echo "it's not cloudy";
    } 
    else
    {
        echo "it's cloudy";
    }
?> -->















<!-- SWITCH STATEMENTS -->
<!-- 
    SWITCH =  replacemnt to using many elseif statements , it is more efficent , less code to write
-->
<!-- <?php 
    $grade = "B";

    /* switch($grade)
    {
        case "A":
            echo "You did great";
            break;
        case "B":
            echo "You did good";
            break;
        case "c":
            echo "You did okay";
            break;
        case "D":
            echo "You did poorly";
            break;
        case "F":
            echo "You failed";
            break;
        default:
            echo "{$grade} is not valid";
    } */

    $date = date(2);
    $date = "Wednsday";

    switch($date)
    {
        case "Monday":
            echo "I hate mondays";
            break;
        case "Tuesday":
            echo "It is toco tuesday";
            break;
        case "Wednsday":
            echo "The half week is over";
            break;
        case "Thursday":
            echo "It almost weekend";
            break;
        case "Friday":
            echo "The weekend is here";
            break;
        case "Saturday":
            echo "Time to party";
            break;
        case "Sunday":
            echo "Time to rest";
            break;
        default:
            echo "you enter incorrect option";
    }
?> -->















<!-- PHP For Loops -->
<!-- FOR LOOP : REPEAR SAME CODE CERTAIN AMOUNT OF TIMES -->
<!DOCTYPE html>
<!-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>Enter a Number to count to : </label>
        <input type="text" name="counter">
        <button type="submit">start</button>
    </form>
</body>
</html>
<?php
    /* for($i=0 ; $i<=5 ; $i++)
    {
        echo "{$i} - Hello <br>";
    } */

   $counter = $_POST["counter"];

   for($i=1;$i<=$counter;$i++)
   {
    echo $i."<br>";
   }
?> -->
















<!-- WHILE LOOP -->
<!-- Do some code infinetly while some condition remains true -->
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <input type="submit" name="stop" value="stop">
    </form>
</body>
</html>
<?php
    /* $counter = 0;
    while($counter <= 10)
    {
        echo $counter."<br>";
        $counter++;
    } */
   $seconds = 0;
   $running = true;

   /* while($running)
    {
        if(isset($_POST["stop"]))
        {
            $running = false;
        }
        //Wait 1 second
        $seconds++;
        echo $seconds."<br>";
    } */
?> -->















<!-- PHP ARRAYS -->
<!-- <?php 
    //ARRAY = "variable" which can hold more than one value at a time.
    /* $food_1 = "apple";
    $food_2 = "orange";
    $food_3 = "banana";
    $food_4 = "coocnut"; */

    //Array
    $foods = array("apple","orange","banana","coconut");
    /* echo $foods[0]."<br>";
    echo $foods[1]."<br>";
    echo $foods[2]."<br>";
    echo $foods[3]."<br>"; */

    $foods[0] = "pineapple";
    array_push($foods, "apple","Kiwi", "Lemons"); //Add elements at the end
    array_pop($foods); //Remove last element
    array_shift($foods); //remove first element
    $reversed_array = array_reverse($foods);
    echo count($foods);

    //for each loop
    foreach($foods as $food)
    {
        echo $food . "<br>";
    }

    foreach($reversed_array as $food)
    {
        echo $food . "<br>";
    }
?> -->















<!-- Associative Arrays -->
<!--  <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="index.php" method="post">
        <label>Enter a country :</label>
        <input type="text" name="country">
        <input type="submit" value="capital">
    </form>
 </body>
 </html>
<?php
    /* An array is made up of key=>value pairs */
    
    //countries => capitals
    //id => username
    //item => price

    $capitals = array("USA"=>"WashingTon DC",
                      "Japan"=>"Kyoto", 
                      "South Korea"=>"Seoul", 
                      "India"=>"New Delhi");
    
    $capital = $capitals[$_POST["country"]];
    echo $capital;

    //echo $capitals["USA"]."<br>";

    /* $capitals["USA"] = "California";
    $capitals["China"] = "Beijing";
    array_pop($capitals);
    array_shift($capitals); */
    
    //$capitals = array_flip($capitals);
    //$capitals = array_reverse($capitals);

    /* foreach($capitals as $key => $value)
    {
        echo "{$key} = {$value} <br>";
    }

    $keys = array_keys($capitals);
    foreach($keys as $key)
    {
        echo $key . "<br>";
    }

    $values = array_values($capitals);
    foreach($values as $value)
    {
        echo $value . "<br>";
    } */
?> -->















<!-- ISSET() AND EMPTY()-->
<!-- isset() = returns true if variable declared and not null
     empty() = returns true if variable not declared, false, null 
-->
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>UserName : </label>
        <input type="text" name="username">
        <br>
        <label>PassWord : </label>
        <input type="password" name="password">
        <br>
        <input type="submit" name="login" value="log in">
    </form>
</body>
</html>
<?php 
    //$username = "BroCode";
    
    //echo isset($username);

    /* if(isset($username))
    {
        echo "This variable is set";
    }
    else
    {
        echo "This Variable is not set";
    }

    if(empty($username))
    {
        echo "This variable is NOT set";
    }
    else
    {
        echo "This Variable is set";
    } */
    
    foreach($_POST as $key => $value)
    {
        echo "{$key} = {$value} <br>";
    }

    if(isset($_POST["login"]))
    {
        $username = $_POST["username"];
        $password = $_POST["password"];
        
        if(empty($username))
        {
            echo "User name is missing";
        }
        else if(empty($password))
        {
            echo "Password is missing";
        }
        else
        {
            echo "Hello {$username}";
        }
    }
?> -->
















<!-- RADIO BUTTONS -->
<!DOCTYPE html>
<!-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <input type="radio" name="credit_card" value="Visa">Visa <br>
        <input type="radio" name="credit_card" value="MasterCard">Master Card <br>
        <input type="radio" name="credit_card" value="American Express">American Express <br>
        <input type="submit" name="confirm" value="confirm">
    </form>
</body>
</html>

<?php
    if(isset($_POST["confirm"]))
    {
        $credit_card = null;
        if(isset($_POST["credit_card"]))
        {
            $credit_card = $_POST["credit_card"];
            echo "You seected {$credit_card}";
        }
        else
        {
            echo "Please make a selection";
        }
        
    }
?> -->















<!-- PHP CHECK BOXES -->
<!--  <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="index.php" method="post">
        <input type="checkbox" name="pizza" value="pizza"> Pizza <br>
        <input type="checkbox" name="hamburger" value="hamburger"> Hamburger <br>
        <input type="checkbox" name="hotdog" value="hotdog"> Hotdog <br>
        <input type="checkbox" name="taco" value="taco"> Taco <br>

        <input type="checkbox" name="foods[]" value="pizza"> Pizza <br>
        <input type="checkbox" name="foods[]" value="hamburger"> Hamburger <br>
        <input type="checkbox" name="foods[]" value="hotdog"> Hotdog <br>
        <input type="checkbox" name="foods[]" value="taco"> Taco <br>
        <input type="submit" name="submit" value="Submit">
    </form>
 </body>
 </html>

 <?php
    /* if(isset($_POST["submit"]))
    {
        if(isset($_POST["pizza"]))
        {
            echo "You like Pizza<br>";
        }
        if(isset($_POST["hamburger"]))
        {
            echo "You like hamburger<br>";
        }
        if(isset($_POST["hotdog"]))
        {
            echo "You like hotdog<br>";
        }
        if(isset($_POST["taco"]))
        {
            echo "You like taco<br>";
        }
    } */

        if(isset($_POST["submit"]))
        {
            $foods = $_POST["foods"];
            
            foreach($foods as $food)
            {
                echo $food."<br>";
            }
        }
    
 ?> -->















<!-- PHP FUNCTIONS -->
<!--  <?php
    //Functions = write some code one , reuse when you need it , type () after function name to invoke :: eg: add() subract() multiply() divide()


    /* function happy_birthday($firstname, $age)
    {
        echo "Happy Birthday to {$firstname}!<br>";
        echo "you are {$age} years old<br><br>";
    }
    happy_birthday("spongebob" , 20);
    happy_birthday("patrix", 30); */


    /* function is_even($num)
    {
        return $num % 2;
    }
    echo is_even(11); */

    function hypotenuse(float $a, float $b)
    {
        $c = sqrt($a**2 + $b**2);
        return $c;
    }

    echo hypotenuse(3,4);
 ?> -->

















<!-- PHP STRING FUNCTIONS ARE AWESOME -->
<!-- <?php
    $username = "Bro code";
    $phone = "333-554-789";
    $count = null;

    //$username = strtolower($username);
    //$username = strtoupper($username);
    //$username = trim($username);
    //$username = str_pad($username , 20, "0"); //Extending to 20 characters which specfic symbol
    //$username = strrev($username);
    //$username = str_shuffle($username);
    
    //$phone = str_replace("-","/",$phone);

    //$count = strlen($username);

    //$equals = strcmp($username,"Bro Code"); //return 0 or 1
    
    //$index = strpos($username," ");//first position of the value
    //$index = substr($username,0,3); //substring= string name , first index and last index
    //$index = substr($username,4); //substring= string name , first index and last index = last index

    //$fullname = explode(" ",$username);


    //echo $phone."<br>";
    //echo $username."<br>";
    //echo $count."<br>";
    //echo $equals."<br>";
    //echo $index."<br>";

    /* foreach($fullname as $name)
    {
        echo $name."<br>";
    } */
?> -->














<!-- PHP : How TO SANITIZE AND VALIDIATE INPUT -->
<!-- <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form action="index.php" method="post">
            <label>UserName : </label>
            <input type="text" name="username"><br>
            <label>Age : </label>
            <input type="text" name="username"><br>
            <label>Email : </label>
            <input type="text" name="email"><br>
            <input type="submit" name="login" value="Log In">
        </form>
    </body>
    </html>

<?php
    if(isset($_POST["login"]))
    {
        $username = filter_input(INPUT_POST, "username" , FILTER_SANITIZE_SPECIAL_CHARS);

        $age = filter_input(INPUT_POST, "age" , FILTER_SANITIZE_NUMBER_INT);
        //For validation
        $age = filter_input(INPUT_POST, "age" ,FILTER_VALIDATE_INT);//return empty or value

        $email = filter_input(INPUT_POST , "email", FILTER_SANITIZE_EMAIL);
        //for validation
        $email = filter_input(INPUT_POST, "email" , FILTER_VALIDATE_EMAIL);//returns empty or value

        echo "Hello {$username} <br>";
        echo "Hello {$age} <br>";
        echo "Hello {$email} <br>";
    }
  ?> -->















<!-- INCLUDE FUNCTION -->
<!-- <?php
    //include() = Copies the content of a file (php,html/text)
    //            and include it in your php file.
    //            selections of our website become reusale
    //            Changes only need to be made in one place

    include("header.html");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php
    include("footer.html");
?> -->














