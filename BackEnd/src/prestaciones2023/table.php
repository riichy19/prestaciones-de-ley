<?php
include 'conexion.php';

// Capturar los valores del filtro y búsqueda
$filterType = isset($_GET['filterType']) ? $_GET['filterType'] : '';
$searchValue = isset($_GET['searchValue']) ? $_GET['searchValue'] : '';

// Crear la consulta base
$sql = "SELECT * FROM prestacioneslaborales2023";

// Modificar la consulta según el filtro
if (!empty($filterType) && !empty($searchValue)) {
    if ($filterType == "numero") {
        $sql .= " WHERE id LIKE '%$searchValue%'";
    } elseif ($filterType == "nombres") {
        $sql .= " WHERE nombreCompleto LIKE '%$searchValue%'";
    }
}

// Ejecutar la consulta
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nombreCompleto'] . "</td>";
        
        // Generar los checkboxes con eventos para actualizar
        foreach (['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre', 'aguinaldo', 'primavacacional', 'utilidades'] as $mes) {
            echo "<td class='text-center'><input type='checkbox' class='update-checkbox' data-id='" . $row['id'] . "' data-field='$mes' " . ($row[$mes] ? "checked" : "") . "></td>";
        }
        
        echo "<td><button class='btn btn-primary' data-id='" . $row['id'] . "'>Editar</button></td>";
        echo "<td><button class='btn btn-danger'>Eliminar</button></td>";

        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='18' class='text-center'>No hay datos disponibles</td></tr>";
}

$conn->close();
?>
