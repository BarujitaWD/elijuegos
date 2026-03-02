<?php
$servername = "localhost";
$username = "root";
$password = "1234";
$dbname = "elijuegos_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
