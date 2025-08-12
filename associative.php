<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="associative.php" method="post">
        <label>Enter a counttry   </label>
      <input type="text" name="country">
      <input type="submit">
       



    </form>
</body>
</html>


<?php 

$capitals = array("USA" => "washington",
                   "Japan"=>"kyoto",
                    "South Korea"=>"seoul",
                     "India"=>"new deli");
 
$capital = $capitals [$_POST["country"]];

 echo "The capital of the given cvountry is {$capital}";
 

// echo $capitals["Japan"];
// $capitals["USA"] = "lasvega";
// $capitals ["Chian"] = "bejeng";
// array_pop($capitals);
//array_shift($capitals);

// foreach ($capitals as $key => $value){

//     echo "{$key} main city {$value} <br>";
// }

// $keys = array_keys($capitals);
// foreach($keys as $key){
//     echo"{$key} <br>";
// // }
// $values = array_values($capitals);


// foreach($values as $value) {

//     echo "{$value}<br>";
// }



?>