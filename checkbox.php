<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="checkbox.php" method="post">
       <input type="checkbox" name="pizza" value="Pizza"> pizza<br>
       <input type="checkbox" name="puto" value="Puto"> puto<br>
       <input type="checkbox" name="hotdog" value="Hotdog"> hotdog<br>
       <input type="submit" name="submit">
    





    </form>
    
</body>
</html>



<?php 

if (isset($_POST["submit"])) {

   if(isset($_POST["pizza"])) {


    echo "you like pizza <br> ";
   }
   if(isset($_POST["puto"])) {


    echo "you like puto <br> ";
   }
   if(isset($_POST["hotdog"])) {


    echo "you like hotdog <br>";
   }

   if(empty($_POST["pizza"])) {


    echo "you dont like pizza <br> ";
   }
   if(empty($_POST["puto"])) {


    echo "you dontlike puto <br> ";
   }
   if(empty($_POST["hotdog"])) {


    echo "you dont like hotdog <br>";
   }


}






?>