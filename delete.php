<?php
require_once "./config.php";


if (isset($id =$_GET["id"])){


$sql ="DELETE from product WHERE id =$id";
mysqli_querry($conn,$sql);
}
?>