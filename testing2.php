<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="testing.css">
</head>
<body>
    <form action="testing2.php" method="post">
       <label >X</label>
       <input type="text" name="x">
       <label >X</label>
       <input type="text" name="x">
       <label >X</label>
       <input type="text" name="x">
       <input type="submit" value="total"> 






    </form>
</body>
</html>



<?php  


$x = $_POST ["x"]; 
$y = $_POST ["y"]; 
$z = $_POST ["z"]; 
$total = null;

$total = abs($x); // absolute
$total = round($x); // round off
$total = floor($x); // floor round off
$total = ceil($x); // ceiling round off
$total = sqrt($x); // sqaure root
$total = pow($x, $y, ); // to the power
$total = max($x, $y, $z); // max of each number
$total = min($x, $y, $z);// min of each number
$total = pi(); // pei
$total = ran(1, 4); // ranmdomizers











echo $total;




?>