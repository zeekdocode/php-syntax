<?php

setcookie("fav_food", "pumpum ni belle", time() -0, "/");
setcookie("fav_drink", "ihi ni belle", time() + 86400 , "/");
setcookie("fav_dessert", "belle uy", time() + 86400 , "/");

// foreach ($_COOKIE as $key => $value) {

//     echo " {$key} equals {$value} <br>";
// }


if (isset($_COOKIE["fav_food"])){

echo " I'm going to eat my {$_COOKIE["fav_food"]} everydayyy";

}
else{

    echo "Dont have a favortie food";
}




?>