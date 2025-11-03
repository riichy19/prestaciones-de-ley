<?php
session_start();

// Incluir la conexión
include $_SERVER['DOCUMENT_ROOT'] . '/RecursosHumanos/BackEnd/Connection/Connection.php';

// Verificar si la conexión existe
if (!isset($conn)) {
    die('Error: La conexión a la base de datos no está definida.');
}

// Inicializar intentos de inicio de sesión si no existen
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

$username = $_POST['email'];
$userpassword = $_POST['password'];

// Verificar intentos fallidos
if ($_SESSION['login_attempts'] >= 10) {
    header("Location: ../../../index.html?error=2"); // Demasiados intentos
    exit();
}

$query = "SELECT * FROM usuario WHERE username = ? AND userpassword = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die('Error al preparar la consulta: ' . $conn->error);
}
$stmt->bind_param("ss", $username, $userpassword);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Usuario autenticado
    $row = $result->fetch_assoc();
    $_SESSION['nombreCompleto'] = $row['nombreCompleto'];
    $_SESSION['login_attempts'] = 0; // Reiniciar intentos
    header("Location: ../../../FrontEnd/routers/Directorio.php");
    exit();
} else {
    // Credenciales incorrectas
    $_SESSION['login_attempts']++;
    header("Location: ../../../index.html?error=1&attempts=" . $_SESSION['login_attempts']);
    exit();
}

$stmt->close();
$conn->close();
?>
