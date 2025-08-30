<?php
include "conexion.php"; // tu conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];

    $stmt = $conn->prepare("SELECT clave FROM usuarios WHERE correo = ?");
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $clave = $row['clave'];

        // Mostramos la contraseña tal cual está guardada
        $mensaje = "Tu contraseña es: " . $clave;
        header("Location: recuperar.html?mensaje=" . urlencode($mensaje));
        exit();
    } else {
        $mensaje = "Correo no registrado.";
        header("Location: recuperar.html?mensaje=" . urlencode($mensaje));
        exit();
    }

    $stmt->close();
}
?>

