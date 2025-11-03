<?php
$servername = "localhost"; // o la IP del servidor
$username = "root"; // usuario por defecto en XAMPP
$password = "12345"; // tu contraseña de la base de datos
$dbname = "recursoshumanos"; // el nombre de tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}
echo "";
?>
