
<?php



$host = 'localhost';
$username = 'root';
$password = '';
$database = 'shop_db';

// $conn = new mysqli($host, $username, $password, $database);

// if ($conn->connect_error) {
//     die("Échec de la connexion: " . $conn->connect_error);
// }




// // Connexion MySQLi (Procédural)
$conn = mysqli_connect($host, $username, $password, $database);

// Vérification de la connexion
if (!$conn) {
    die("Échec de la connexion: " . mysqli_connect_error());
}
