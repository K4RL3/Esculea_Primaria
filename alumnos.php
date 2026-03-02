<?php
require_once 'conexion.php';

// Verificar si hay grupos (requisito para ver alumnos)
$result_grupos = $conn->query("SELECT COUNT(*) AS total FROM grupos");
$row_grupos = $result_grupos->fetch_assoc();
if ($row_grupos['total'] == 0) {
    header("Location: index.php");
    exit;
}

// Obtener lista de grupos para el select
$grupos = $conn->query("SELECT id_grupo, nombre, grado FROM grupos ORDER BY grado, nombre");

// Obtener todos los alumnos con el nombre del grupo
$alumnos = $conn->query("
    SELECT a.*, g.nombre AS nombre_grupo, g.grado AS grado_grupo
    FROM alumnos a 
    LEFT JOIN grupos g ON a.id_grupo = g.id_grupo 
    ORDER BY a.apellido, a.nombre
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Alumnos</title>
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
        .formulario-alumno {
            background: #f0fff4;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            border-left: 4px solid #1cc88a;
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
        small {
            display: block;
            color: #666;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="contenedor" style="width: 1000px; max-width: 95%;">
 
    <!-- Formulario para agregar alumno -->
    <div class="formulario-alumno">
        <h1 style="margin-top: 0; color: #1cc88a;">Registrar Nuevo Alumno</h1>
        
        <form action="guardar_alumno.php" method="POST" id="form_alumno">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre</label>
                <input type="text" name="nombre" placeholder="Nombre" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Apellido</label>
                <input type="text" name="apellido" placeholder="Apellido" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Dirección</label>
                <input type="text" name="direccion" placeholder="Dirección completa" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Teléfono</label>
                <input type="text" name="telefono" placeholder="Teléfono" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Grupo</label>
                <select name="id_grupo" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">-- Seleccionar grupo --</option>
                    <?php if ($grupos && $grupos->num_rows > 0): ?>
                        <?php while($grupo = $grupos->fetch_assoc()): ?>
                        <option value="<?php echo $grupo['id_grupo']; ?>">
                            <?php echo htmlspecialchars($grupo['nombre'] . ' (' . $grupo['grado'] . '° grado)'); ?>
                        </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="" disabled>No hay grupos disponibles</option>
                    <?php endif; ?>
                </select>
                <small>Selecciona el grupo al que pertenece el alumno</small>
            </div>
            
            <button type="submit" style="background: #1cc88a; color: white; padding: 10px; border: none; border-radius: 4px; width: 100%; font-weight: bold; cursor: pointer;">
                Guardar Alumno
            </button>
        </form>
    </div>
    
    <!-- Tabla de alumnos existentes -->
    <h2>Alumnos Registrados</h2>
    
    <?php if ($alumnos && $alumnos->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Fecha Nac.</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Grupo</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $alumnos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id_alumno']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['apellido'] . ' ' . $row['nombre']); ?></strong></td>
                <td><?php echo date('d/m/Y', strtotime($row['fecha_nacimiento'])); ?></td>
                <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                <td>
                    <?php if ($row['nombre_grupo']): ?>
                        <span style="color: #27ae60;">📚 <?php echo htmlspecialchars($row['nombre_grupo']); ?></span>
                    <?php else: ?>
                        <span style="color: #f39c12;">⚠️ Sin grupo</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="text-align: center; padding: 20px; background: #f8f9fc; border-radius: 5px;">
        No hay alumnos registrados aún. ¡Registra el primer alumno!
    </p>
    <?php endif; ?>
    
    <br>
    <a href="index.php" class="btn-volver">← Volver al menú principal</a>
</div>

<script>
// Validación antes de enviar
document.getElementById('form_alumno').addEventListener('submit', function(event) {
    var nombre = document.querySelector('input[name="nombre"]').value.trim();
    var apellido = document.querySelector('input[name="apellido"]').value.trim();
    var fecha = document.querySelector('input[name="fecha_nacimiento"]').value;
    var direccion = document.querySelector('input[name="direccion"]').value.trim();
    var telefono = document.querySelector('input[name="telefono"]').value.trim();
    var grupo = document.querySelector('select[name="id_grupo"]').value;
    
    if (nombre === '') {
        event.preventDefault();
        alert('❌ El nombre es obligatorio');
    }
    else if (apellido === '') {
        event.preventDefault();
        alert('❌ El apellido es obligatorio');
    }
    else if (fecha === '') {
        event.preventDefault();
        alert('❌ La fecha de nacimiento es obligatoria');
    }
    else if (direccion === '') {
        event.preventDefault();
        alert('❌ La dirección es obligatoria');
    }
    else if (telefono === '') {
        event.preventDefault();
        alert('❌ El teléfono es obligatorio');
    }
    else if (grupo === '') {
        event.preventDefault();
        alert('❌ Debes seleccionar un grupo');
    }
});
</script>

</body>
</html>
<?php $conn->close(); ?>