document.addEventListener("DOMContentLoaded", function() {
    const tablaDatos = document.getElementById("tablaDatos"); // Asegúrate de usar el ID correcto para tu tabla

    tablaDatos.addEventListener("click", async function(e) {
        if (e.target.classList.contains("btn-danger")) { // Detecta el botón "Eliminar"
            const fila = e.target.closest("tr");
            const id = fila.querySelector("td").textContent; // El ID está en la primera celda

            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                try {
                    const response = await fetch("../../BackEnd/src/prestaciones2023/delate.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({ id: id }), // Enviar el ID en formato JSON
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert("Registro eliminado correctamente.");
                        fila.remove(); // Eliminar la fila de la tabla dinámicamente
                    } else {
                        alert("Error al eliminar el registro: " + result.error);
                    }
                } catch (error) {
                    console.error("Error al eliminar el registro:", error);
                    alert("Hubo un problema al eliminar el registro.");
                }
            }
        }
    });
});