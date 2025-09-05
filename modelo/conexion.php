<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "bd_capacitacion";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
