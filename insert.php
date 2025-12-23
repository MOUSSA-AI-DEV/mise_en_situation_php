<?php
require_once "./config.php";


$name=$_post["name"];
$description=$_post["description"];
$price=$_post["price"];
$qunatity=$_post["quantity"];
 $sql ="INSERT INTO products ('name','description','price','quantity') VALUES ($name,$description,$price,$qunatity)";
 mysqli_querry($conn,$sql)




?>