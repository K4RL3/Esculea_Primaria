<?php
include("conexion.php");

// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar campos obligatorios
    if (!isset($_POST['nombre']) || empty($_POST['nombre'])) {
        echo "<script>alert('Error: El nombre del grupo es obligatorio'); window.location.href='grupos.php';</script>";
        exit;
    }
    
    if (!isset($_POST['grado']) || $_POST['grado'] === '') {
        echo "<script>alert('Error: Debes seleccionar un grado'); window.location.href='grupos.php';</script>";
        exit;
    }
    
    // Obtener y limpiar datos
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $grado = intval($_POST['grado']);
    
    // Validar grado (1-6)
    if ($grado < 1 || $grado > 6) {
        echo "<script>alert('Error: Grado no válido (debe ser 1-6)'); window.location.href='grupos.php';</script>";
        exit;
    }
    
    // Procesar id_maestro (puede ser NULL)
    if (isset($_POST['id_maestro']) && !empty($_POST['id_maestro'])) {
        $id_maestro = intval($_POST['id_maestro']);
        
        // Verificar que el maestro existe y es realmente un maestro
        $check = $conn->query("SELECT id_personal FROM personal WHERE id_personal = $id_maestro AND cargo = 'Maestro'");
        if ($check->num_rows == 0) {
            echo "<script>alert('Error: El maestro seleccionado no es válido'); window.location.href='grupos.php';</script>";
            exit;
        }
        $id_maestro_sql = $id_maestro;
    } else {
        $id_maestro_sql = "NULL";
    }
    
    // Insertar grupo
    $sql = "INSERT INTO grupos (nombre, grado, id_maestro) VALUES ('$nombre', $grado, $id_maestro_sql)";
    
    if ($conn->query($sql)) {
        echo "<script>
                alert('✅ Grupo \"$nombre\" guardado correctamente');
                window.location.href='grupos.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al guardar: " . addslashes($conn->error) . "');
                window.location.href='grupos.php';
              </script>";
    }
}

$conn->close();
?>