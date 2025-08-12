<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="sanval.php"  method="post"> 
     Username: <br>
    <input type="text" name="username"><br>
    Age: <br>
    <input type="text" name="age"><br>
    Email: <br>
    <input type="text" name="email"><br>
    
    
    <input type="submit" name="login" value="login">


    </form>
</body>
</html>


<?php


if(isset($_POST["login"])) {



//    $username = filter_input ( INPUT_POST , "name", sanitize what ever) // get , post with three arguements name the type of filter
// //    $username = $_POST["username"];

//    echo "hello my  idol {$username}";

// $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);

$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
if(empty($email)){


echo "email is invalid ";

}
else {


echo "your email is {$email}";
}



}


?>