<?php
include "conexion.php"; // tu conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $clave  = $_POST['clave'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ? AND clave = ?");
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("ss", $correo, $clave);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Usuario correcto → redirige a index.html
        echo "<script>window.location.href='index.html';</script>";
        exit();
    } else {
        echo "<p style='color:red; text-align:center; margin-top:20px;'>Correo o contraseña incorrecta.</p>";
    }

    $stmt->close();
}
?>


