<?php
require_once "./config.php";


$id =$_GET["id"];


$sql ="DELETE from product WHERE id =$id";
mysqli_querry($conn,$sql);

?>