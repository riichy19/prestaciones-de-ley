<?php
header('Content-Type: application/json');

// Habilitar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../../Connection/Connection.php'; // Asegúrate de que esta ruta sea válida

$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $data['id'] ?? null;
    $nombreCompleto = $data['nombreCompleto'] ?? null;

    if (!empty($id) && is_numeric($id) && !empty($nombreCompleto)) {
        // Consulta para actualizar el registro
        $query = "UPDATE prestacioneslaborales2023 SET nombreCompleto = ? WHERE id = ?";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("si", $nombreCompleto, $id);

            if ($stmt->execute()) {
                echo json_encode(["success" => true]);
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
            "error" => "Datos inválidos.",
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "error" => "Método no permitido.",
    ]);
}

$conn->close();
?>
