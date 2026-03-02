<?php
include("conexion.php");

// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar que se recibieron los datos
    if (!isset($_POST['id_usuario']) || empty($_POST['id_usuario'])) {
        echo "<script>
                alert('Error: No se seleccionó un maestro');
                window.location.href='personal.php';
              </script>";
        exit;
    }
    
    // Obtener datos del formulario
    $id_usuario = intval($_POST['id_usuario']);
    $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
    $cargo = isset($_POST['cargo']) ? trim($_POST['cargo']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Validar campos requeridos (SIN FECHA)
    if (empty($apellido) || empty($cargo) || empty($telefono) || empty($email)) {
        echo "<script>
                alert('Error: Todos los campos son obligatorios');
                window.location.href='personal.php';
              </script>";
        exit;
    }
    
    // Escapar datos para SQL
    $apellido = $conn->real_escape_string($apellido);
    $cargo = $conn->real_escape_string($cargo);
    $telefono = $conn->real_escape_string($telefono);
    $email = $conn->real_escape_string($email);
    
    // OBTENER EL NOMBRE DESDE LA BASE DE DATOS
    $usuario = $conn->query("SELECT * FROM usuarios WHERE id_usuario = $id_usuario AND rol = 'Maestro'");
    
    if ($usuario->num_rows == 0) {
        echo "<script>
                alert('Error: Usuario no válido');
                window.location.href='personal.php';
              </script>";
        exit;
    }
    
    $user_data = $usuario->fetch_assoc();
    
    // Verificar que no tenga ya personal asignado
    if ($user_data['id_personal'] !== null && $user_data['id_personal'] != 0) {
        echo "<script>
                alert('Este maestro ya tiene un registro en personal');
                window.location.href='personal.php';
              </script>";
        exit;
    }
    
    // TOMAR EL NOMBRE DESDE LA BASE DE DATOS
    $nombre = $user_data['username']; // Usamos el username como nombre
    
    // Insertar en personal (SIN FECHA)
    $sql = "INSERT INTO personal (nombre, apellido, cargo, telefono, email) 
            VALUES ('$nombre', '$apellido', '$cargo', '$telefono', '$email')";
    
    if ($conn->query($sql)) {
        $id_personal = $conn->insert_id;
        
        // Actualizar usuario con el ID del personal
        $conn->query("UPDATE usuarios SET id_personal = $id_personal WHERE id_usuario = $id_usuario");
        
        echo "<script>
                alert('✅ Datos del maestro guardados correctamente');
                window.location.href='personal.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al guardar: " . addslashes($conn->error) . "');
                window.location.href='personal.php';
              </script>";
    }
}

$conn->close();
?>