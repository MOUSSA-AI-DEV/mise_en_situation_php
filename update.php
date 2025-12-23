<?php
require_once "./config.php";
$id =$_GET["id"];
$name=$_GET["name"];
$prix=$_GET["prix"];
$description=$_GET["description"];
$quantiy=$_GET["quantity"];
$sql= "UPDATE products set VALUES ($name,$description,$prix,$qunatity) WHERE id=$id"//name =$name ...


"




?>
