<?php
include 'conexion.php';

// Verificar si se recibieron los parámetros necesarios
if (isset($_POST['id']) && isset($_POST['field']) && isset($_POST['isChecked'])) {
    $id = $_POST['id'];
    $field = $_POST['field'];
    $isChecked = $_POST['isChecked'];

    // Escapar valores para evitar inyecciones SQL
    $id = $conn->real_escape_string($id);
    $field = $conn->real_escape_string($field);
    $isChecked = (int)$isChecked;

    // Preparar la consulta para actualizar el estado
    $sql = "UPDATE prestacioneslaborales2023 SET $field = $isChecked WHERE id = $id";

    // Ejecutar la consulta
    if ($conn->query($sql) === TRUE) {
        echo "Actualización exitosa";
    } else {
        echo "Error al actualizar el estado: " . $conn->error;
    }

    // Cerrar la conexión
    $conn->close();
}
?>
