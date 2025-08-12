<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form action="isetemp.php" method="post">
  <label>username</label>
  <input type="text" name="username"><br>
  <label>password</label>
<input type="password" name="password"> <br>
<input type="submit" name="login" value="Login">
   </form> 
</body>
</html>

<!-- // //isset() = returnts true if a varaible is declared and not null
// //empty() = returns true if a variable is not declarted false null
// $username = null;

// if (isset($username)== false ) {


//     echo "there is a dont  have a value";
// }  else{

//     echo "username is filled";
// } -->
<?php

foreach ($_POST as $key => $value){

    echo"{$key} = {$value} <br>";
}
// if(isset($_POST["login"])) {

//     // echo"you login";
//   $username = $_POST["username"];
//   $password = $_POST["password"];

//   if(empty($username)){
//     echo "the username is empty";
//   }
//   elseif(empty($password)){
//     echo "password is empty";


//   } 
 
  
//   else{
// echo "hello {$username}<br>";
// echo "sucessfuly logged in";

//   }
// }

?>