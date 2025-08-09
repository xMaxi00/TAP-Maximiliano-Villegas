<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "tap";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_errno) {
    die("Conexión fallida: " . $conn->connect_errno);
}
// Puedes comentar o quitar esta línea para no mostrar en la página:
//echo "Conectado correctamente!";
?>

