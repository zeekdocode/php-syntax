<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="testing.css">
</head>
<body>
    <form action="testing.php" method="post">
    <label> quantity: </label><br>
    <input type="text" name="quantity"> 
    <input type="submit" name="total">
    </form>
</body>
</html>


<?php 

$item = "pizza";
$price = 5.99;
$quantity = $_POST["quantity"];
$total = null;

$total = $quantity * $price;

echo "Your order are {$quantity}  {$item}/s <br>";
echo  "Your total is \${$total}";





?>