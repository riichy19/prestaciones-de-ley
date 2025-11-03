<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $field = $_POST['field'];
    $value = $_POST['value'];

    // Validar los datos
    if (!empty($id) && !empty($field) && in_array($field, ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre', 'aguinaldo', 'primavacacional', 'utilidades'])) {
        $stmt = $conn->prepare("UPDATE prestacioneslaborales2024 SET $field = ? WHERE id = ?");
        $stmt->bind_param("ii", $value, $id);
        
        if ($stmt->execute()) {
            echo "Registro actualizado correctamente";
        } else {
            echo "Error al actualizar el registro";
        }
        $stmt->close();
    } else {
        echo "Datos inválidos";
    }
}

$conn->close();
?>
