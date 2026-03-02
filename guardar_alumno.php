<?php
include("conexion.php");

// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar campos obligatorios
    $campos_requeridos = ['nombre', 'apellido', 'fecha_nacimiento', 'direccion', 'telefono', 'id_grupo'];
    foreach ($campos_requeridos as $campo) {
        if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
            echo "<script>
                    alert('Error: El campo " . ucfirst($campo) . " es obligatorio');
                    window.location.href='alumnos.php';
                  </script>";
            exit;
        }
    }
    
    // Obtener y limpiar datos
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = $conn->real_escape_string($_POST['direccion']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $id_grupo = intval($_POST['id_grupo']);
    
    // Validar fecha
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_nacimiento)) {
        echo "<script>
                alert('Error: Formato de fecha inválido');
                window.location.href='alumnos.php';
              </script>";
        exit;
    }
    
    // Verificar que el grupo existe
    $check_grupo = $conn->query("SELECT id_grupo FROM grupos WHERE id_grupo = $id_grupo");
    if ($check_grupo->num_rows == 0) {
        echo "<script>
                alert('Error: El grupo seleccionado no existe');
                window.location.href='alumnos.php';
              </script>";
        exit;
    }
    
    // Insertar alumno
    $sql = "INSERT INTO alumnos (nombre, apellido, fecha_nacimiento, direccion, telefono, id_grupo) 
            VALUES ('$nombre', '$apellido', '$fecha_nacimiento', '$direccion', '$telefono', $id_grupo)";
    
    if ($conn->query($sql)) {
        echo "<script>
                alert('✅ Alumno " . addslashes($nombre . ' ' . $apellido) . " guardado correctamente');
                window.location.href='alumnos.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al guardar: " . addslashes($conn->error) . "');
                window.location.href='alumnos.php';
              </script>";
    }
}

$conn->close();
?>