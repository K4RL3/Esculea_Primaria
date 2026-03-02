<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $conn->real_escape_string($_POST['rol']);
    
    // Validar que el rol sea permitido
    if (!in_array($rol, ['Admin', 'Maestro'])) {
        die("Rol no válido");
    }
    
    $id_personal = !empty($_POST['id_personal']) ? intval($_POST['id_personal']) : "NULL";

    $sql = "INSERT INTO usuarios (username, password, rol, id_personal) 
            VALUES ('$username', '$password', '$rol', $id_personal)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Usuario guardado correctamente'); window.location.href='usuarios.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>