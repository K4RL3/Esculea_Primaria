<?php
require_once 'conexion.php';

// Verificar si hay personal (requisito para ver grupos)
$result_personal = $conn->query("SELECT COUNT(*) AS total FROM personal");
$row_personal = $result_personal->fetch_assoc();
if ($row_personal['total'] == 0) {
    header("Location: index.php");
    exit;
}

// Obtener lista de maestros para el select (solo los que tienen cargo 'Maestro')
$maestros = $conn->query("
    SELECT id_personal, nombre, apellido 
    FROM personal 
    WHERE cargo = 'Maestro' 
    ORDER BY nombre, apellido
");

// Obtener todos los grupos con el nombre del maestro
$grupos = $conn->query("
    SELECT g.*, p.nombre AS nombre_maestro, p.apellido AS apellido_maestro
    FROM grupos g
    LEFT JOIN personal p ON g.id_maestro = p.id_personal
    ORDER BY g.grado, g.nombre
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Grupos</title>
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
        .formulario-grupo {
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
        .sin-asignar {
            color: #f39c12;
            font-style: italic;
        }
        .asignado {
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="contenedor" style="width: 800px; max-width: 95%;">

    
    <!-- Formulario para agregar grupo -->
    <div class="formulario-grupo">
        <h1 style="margin-top: 0; color: #1cc88a;">Registrar Nuevo Grupo</h1>
        
        <form action="guardar_grupo.php" method="POST" id="form_grupo">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre del Grupo</label>
                <input type="text" name="nombre" placeholder="Ej. Lobos, Tigres, Delfines" required 
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Grado</label>
                <select name="grado" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">-- Seleccionar grado --</option>
                    <option value="1">1° Primer Grado</option>
                    <option value="2">2° Segundo Grado</option>
                    <option value="3">3° Tercer Grado</option>
                    <option value="4">4° Cuarto Grado</option>
                    <option value="5">5° Quinto Grado</option>
                    <option value="6">6° Sexto Grado</option>
                </select>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Maestro Responsable</label>
                <select name="id_maestro" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">-- Sin asignar --</option>
                    <?php if ($maestros && $maestros->num_rows > 0): ?>
                        <?php while($maestro = $maestros->fetch_assoc()): ?>
                        <option value="<?php echo $maestro['id_personal']; ?>">
                            <?php echo htmlspecialchars($maestro['nombre'] . ' ' . $maestro['apellido']); ?>
                        </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="" disabled>No hay maestros registrados</option>
                    <?php endif; ?>
                </select>
                <small style="display: block; color: #666; margin-top: 5px;">Selecciona el maestro encargado del grupo</small>
            </div>
            
            <button type="submit" style="background: #1cc88a; color: white; padding: 10px; border: none; border-radius: 4px; width: 100%; font-weight: bold; cursor: pointer;">
                Guardar Grupo
            </button>
        </form>
    </div>
    
    <!-- Tabla de grupos existentes -->
    <h2>Grupos Registrados</h2>
    
    <?php if ($grupos && $grupos->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Grupo</th>
                <th>Grado</th>
                <th>Maestro Responsable</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $grupos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id_grupo']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['nombre']); ?></strong></td>
                <td><?php echo $row['grado']; ?>° Grado</td>
                <td>
                    <?php if ($row['id_maestro'] && $row['nombre_maestro']): ?>
                        <span class="asignado">
                            👨‍🏫 <?php echo htmlspecialchars($row['nombre_maestro'] . ' ' . $row['apellido_maestro']); ?>
                        </span>
                    <?php else: ?>
                        <span class="sin-asignar">⚠️ Sin maestro asignado</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="text-align: center; padding: 20px; background: #f8f9fc; border-radius: 5px;">
        No hay grupos registrados aún. ¡Crea el primer grupo!
    </p>
    <?php endif; ?>
    
    <br>
    <a href="index.php" class="btn-volver">← Volver al menú principal</a>
</div>

<script>
// Validación antes de enviar
document.getElementById('form_grupo').addEventListener('submit', function(event) {
    var nombre = document.querySelector('input[name="nombre"]').value.trim();
    var grado = document.querySelector('select[name="grado"]').value;
    
    if (nombre === '') {
        event.preventDefault();
        alert('❌ El nombre del grupo es obligatorio');
    }
    else if (grado === '') {
        event.preventDefault();
        alert('❌ Debes seleccionar un grado');
    }
});
</script>

</body>
</html>
<?php $conn->close(); ?>