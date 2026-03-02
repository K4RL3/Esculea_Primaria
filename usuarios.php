<?php
require_once 'conexion.php';

// Consulta simplificada - solo con personal
$sql = "
    SELECT 
        u.id_usuario,
        u.username,
        u.rol,
        u.id_personal,
        p.nombre AS nombre_personal,
        p.apellido AS apellido_personal
    FROM usuarios u
    LEFT JOIN personal p ON u.id_personal = p.id_personal
    ORDER BY u.id_usuario DESC
";

$usuarios = $conn->query($sql);

if (!$usuarios) {
    die("Error en la consulta: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Sistema Escuela</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Estilos para que la tabla se vea mejor */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #4e73df;
            color: white;
            padding: 12px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .btn-volver {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #4e73df;
            font-weight: bold;
        }
        .btn-volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="contenedor">
    <h1>Agregar Nuevo Usuario</h1>

    <form action="guardar_usuario.php" method="POST">
        <input type="text" name="username" placeholder="Nombre de usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        
        <select name="rol" id="rol_select" required>
            <option value="">-- Seleccionar rol --</option>
            <option value="Admin">Administrador</option>
            <option value="Personal">Maestro</option>
        </select>
      
        
        <button type="submit">Guardar Usuario</button>
    </form>

    <!-- Script para manejar la visibilidad del campo personal -->
    <script>
    document.getElementById('rol_select').addEventListener('change', function() {
        let personalField = document.getElementById('personal_field');
        if (this.value === 'Maestro') {
            personalField.style.display = 'block';
        } else {
            personalField.style.display = 'block'; // Siempre visible pero no requerido
        }
    });
    </script>

    <!-- Tabla de usuarios -->
    <h2>Usuarios Registrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Vinculado a</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($usuarios && $usuarios->num_rows > 0): ?>
                <?php while($row = $usuarios->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_usuario']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td>
                        <?php 
                        if ($row['rol'] == 'Admin') {
                            echo '<span class="rol-admin">Administrador</span>';
                        } else {
                            echo '<span class="rol-maestro">Personal</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php 
                        if ($row['id_personal'] && $row['nombre_personal']) {
                            echo "👤 " . htmlspecialchars($row['nombre_personal'] . ' ' . $row['apellido_personal']);
                        } else {
                            echo '<span class="sin-vinculacion">— Sin vinculación —</span>';
                        }
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No hay usuarios registrados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <br>
    <a href="index.php" class="btn-volver">Volver al menú</a>
</div>
</body>
</html>
<?php $conn->close(); ?>