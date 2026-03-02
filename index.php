<?php
// Incluir la conexión a la base de datos
require_once 'conexion.php';

// Inicializar variables
$total_usuarios = 0;
$total_personal = 0;
$total_grupos = 0;

// Consultar cantidad de usuarios
$result = $conn->query("SELECT COUNT(*) AS total FROM usuarios");
if ($result) {
    $row = $result->fetch_assoc();
    $total_usuarios = $row['total'];
}

// Consultar cantidad de personal
$result = $conn->query("SELECT COUNT(*) AS total FROM personal");
if ($result) {
    $row = $result->fetch_assoc();
    $total_personal = $row['total'];
}

// Consultar cantidad de grupos
$result = $conn->query("SELECT COUNT(*) AS total FROM grupos");
if ($result) {
    $row = $result->fetch_assoc();
    $total_grupos = $row['total'];
}

// Cerrar conexión (opcional, porque PHP la cierra automáticamente)
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Escuela Primaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor menu">
    <h1>Sistema Escuela Primaria</h1>

    <!-- Usuarios siempre visible -->
    <a href="usuarios.php" class="btn-menu">Usuarios</a>

    <!-- Personal solo si hay usuarios -->
    <?php if ($total_usuarios > 0): ?>
        <a href="personal.php" class="btn-menu">Personal</a>
    <?php endif; ?>

    <!-- Grupos solo si hay personal -->
    <?php if ($total_personal > 0): ?>
        <a href="grupos.php" class="btn-menu">Grupos</a>
    <?php endif; ?>

    <!-- Alumnos solo si hay grupos -->
    <?php if ($total_grupos > 0): ?>
        <a href="alumnos.php" class="btn-menu">Alumnos</a>
    <?php endif; ?>
</div>

</body>
</html>