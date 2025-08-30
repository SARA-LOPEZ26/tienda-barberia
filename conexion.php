<?php
$servername = "localhost";
$username   = "root";    // usuario por defecto en XAMPP
$password   = "";        // contraseña por defecto en XAMPP
$dbname     = "rfbs";    // nombre de la base de datos que creamos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
