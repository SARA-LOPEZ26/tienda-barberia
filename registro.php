<?php
include "conexion.php"; // tu conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $clave  = $_POST['clave']; // Se guarda tal cual el usuario la escribió

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, clave) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Error al preparar: " . $conn->error);
    }
    $stmt->bind_param("sss", $nombre, $correo, $clave);

    if ($stmt->execute()) {
        echo "<p class='mensaje'>Registro exitoso. <a href='login.html'>Iniciar sesión</a></p>";
    } else {
        echo "<p class='mensaje' style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

