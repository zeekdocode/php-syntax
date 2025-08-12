<?php 

$username = "DingDong Dantes";
$phone = 123443534;
 $username = strtolower($username);
 $username = strtoupper($username);
 $username = trim($username);
 $username = str_pad($username, 20, "0");
 $phone = str_replace("-", " ", $phone);
 $username = strrev($username);
 $username = str_shuffle($username);
 $equals = strcmp($username, "bro code");
 $count = strlen($phone);
 $index = strpos($phone, "-");
 $firstname = substr($username, 0, 3);
 $lastname = substr($username, 4);
 $fullname = explode(" ", $username);
 $username = implode(" ", $username);

//  foreach ($fullname as $name){
//     echo "{$name} <br>";
//  }



echo $username;




?>