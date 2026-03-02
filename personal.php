<?php
require_once 'conexion.php';

// Verificar si hay usuarios (requisito para ver personal)
$result_usuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios");
$row_usuarios = $result_usuarios->fetch_assoc();
if ($row_usuarios['total'] == 0) {
    header("Location: index.php");
    exit;
}

// Obtener TODOS los usuarios con rol Maestro (para el desplegable)
$maestros = $conn->query("
    SELECT u.id_usuario, u.username, u.id_personal
    FROM usuarios u
    WHERE u.rol = 'Maestro'
    ORDER BY u.id_personal IS NOT NULL, u.username
");

// Obtener todos los registros de personal
$personal = $conn->query("
    SELECT p.*, u.username 
    FROM personal p 
    LEFT JOIN usuarios u ON p.id_personal = u.id_personal 
    ORDER BY p.id_personal DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Personal</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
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
        .pendiente {
            color: #f39c12;
            font-weight: bold;
        }
        .completado {
            color: #27ae60;
            font-weight: bold;
        }
        .formulario-completar {
            background: #f0fff4;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            border-left: 4px solid #1cc88a;
            display: none;
        }
        .btn-volver {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #4e73df;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="contenedor" style="width: 1000px; max-width: 95%;">
    <h1>Gestión de Personal</h1>
    
    <!-- SELECTOR DE MAESTROS -->
    <h2>Seleccionar Maestro</h2>
    <select id="selector_maestro" style="width: 100%; margin-bottom: 20px;">
        <option value="">-- Seleccionar un maestro --</option>
        <?php while($maestro = $maestros->fetch_assoc()): ?>
            <?php 
            $estado = $maestro['id_personal'] ? '✓ Ya registrado' : '📝 Pendiente';
            $disabled = $maestro['id_personal'] ? 'disabled' : '';
            ?>
            <option value="<?php echo $maestro['id_usuario']; ?>" <?php echo $disabled; ?>>
                <?php echo htmlspecialchars($maestro['username']); ?> (<?php echo $estado; ?>)
            </option>
        <?php endwhile; ?>
    </select>
    
    <!-- FORMULARIO QUE APARECE AL SELECCIONAR -->
    <div id="formulario_maestro" class="formulario-completar">
        <h3 style="margin-top: 0; color: #1cc88a;">Completar datos del maestro</h3>
        <form action="guardar_personal.php" method="POST" id="form_datos_maestro">
            <input type="hidden" name="id_usuario" id="id_usuario_seleccionado" value="">
            <input type="text" name="apellido" placeholder="Apellido" required>
    		<select name="cargo" required>
                <option value="">-- Seleccionar cargo --</option>
                <option value="Maestro">Maestro</option>
                <option value="Director">Director</option>
                <option value="Administrativo">Administrativo</option>
                <option value="Intendente">Intendente</option>
            </select>
            <input type="text" name="telefono" placeholder="Teléfono" required>
            <input type="email" name="email" placeholder="Email" required>
            
            <button type="submit">Guardar Datos del Maestro</button>
        </form>
    </div>
    
    <!-- Tabla de personal existente -->
    <h2>Personal Registrado</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cargo</th>
                <th>Teléfono</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($personal->num_rows > 0): ?>
                <?php while($row = $personal->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_personal']; ?></td>
                    <td>
                        <?php if ($row['username']): ?>
                            <span class="completado">@<?php echo htmlspecialchars($row['username']); ?></span>
                        <?php else: ?>
                            <span class="pendiente">Sin usuario</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['nombre'] ?: 'Pendiente'); ?></td>
                    <td><?php echo htmlspecialchars($row['apellido'] ?: 'Pendiente'); ?></td>
                    <td><?php echo htmlspecialchars($row['cargo'] ?: 'Maestro'); ?></td>
                    <td><?php echo htmlspecialchars($row['telefono'] ?: 'Pendiente'); ?></td>
                    <td><?php echo htmlspecialchars($row['email'] ?: 'Pendiente'); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center;">No hay personal registrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <br>
    <a href="index.php" class="btn-volver">← Volver al menú</a>
</div>

<script>
// Mostrar formulario al seleccionar maestro
document.getElementById('selector_maestro').addEventListener('change', function() {
    var formulario = document.getElementById('formulario_maestro');
    var idUsuario = document.getElementById('id_usuario_seleccionado');
    
    if (this.value) {
        idUsuario.value = this.value;
        formulario.style.display = 'block';
        
        // Limpiar campos al seleccionar nuevo maestro
        document.querySelector('input[name="apellido"]').value = '';
        document.querySelector('select[name="cargo"]').value = '';
        document.querySelector('input[name="telefono"]').value = '';
        document.querySelector('input[name="email"]').value = '';
    } else {
        formulario.style.display = 'none';
    }
});

// Validar antes de enviar
document.getElementById('form_datos_maestro').addEventListener('submit', function(event) {
    var apellido = document.querySelector('input[name="apellido"]').value.trim();
    var cargo = document.querySelector('select[name="cargo"]').value;
    var telefono = document.querySelector('input[name="telefono"]').value.trim();
    var email = document.querySelector('input[name="email"]').value.trim();
    
    if (apellido === '' || cargo === '' || telefono === '' || email === '' || fecha === '') {
        event.preventDefault();
        
        var mensaje = '❌ Campos obligatorios:\n';
        if (apellido === '') mensaje += '- Apellido\n';
        if (cargo === '') mensaje += '- Cargo\n';
        if (telefono === '') mensaje += '- Teléfono\n';
        if (email === '') mensaje += '- Email\n';
        
        alert(mensaje);
    }
});
</script>

</body>
</html>
<?php $conn->close(); ?>