<?php
header('Content-Type: application/json');

// Habilitar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../../Connection/Connection.php'; // Asegúrate de que esta ruta sea válida

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = $_POST['nombreUsuario'] ?? '';

    if (!empty($nombreUsuario)) {
        // Consulta para insertar datos
        $query = "INSERT INTO prestacioneslaborales2023 
                  (nombreCompleto, enero, febrero, marzo, abril, mayo, junio, julio, agosto, septiembre, octubre, noviembre, diciembre, aguinaldo, primavacacional, utilidades)
                  VALUES (?, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0)";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("s", $nombreUsuario);
            if ($stmt->execute()) {
                echo json_encode([
                    "success" => true,
                    "id" => $stmt->insert_id, // ID generado
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "error" => "Error al ejecutar la consulta: " . $stmt->error,
                ]);
            }
            $stmt->close();
        } else {
            echo json_encode([
                "success" => false,
                "error" => "Error al preparar la consulta: " . $conn->error,
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "error" => "El nombre del usuario no puede estar vacío.",
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "error" => "Método no permitido.",
    ]);
}
?>
