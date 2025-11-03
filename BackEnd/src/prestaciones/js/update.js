document.addEventListener("DOMContentLoaded", function() {
    const tablaDatos = document.getElementById("tablaDatos"); // Tabla donde se encuentra el botón Editar

    // Evento para el botón Editar
    tablaDatos.addEventListener("click", function(e) {
        if (e.target.classList.contains("btn-primary")) {
            const fila = e.target.closest("tr");
            const id = fila.querySelector("td").textContent; // ID del registro
            const nombre = fila.querySelectorAll("td")[1].textContent; // Nombre completo

            // Mostrar formulario modal
            const modal = document.getElementById("editModal");
            modal.querySelector("#editId").value = id;
            modal.querySelector("#editNombre").value = nombre;

            // Abre el modal
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
        }
    });

    // Enviar los datos actualizados al backend
    document.getElementById("saveChanges").addEventListener("click", async function() {
        const id = document.getElementById("editId").value;
        const nombre = document.getElementById("editNombre").value;

        if (!nombre.trim()) {
            alert("El nombre no puede estar vacío.");
            return;
        }

        try {
            const response = await fetch("../../BackEnd/src/prestaciones/update.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ id: id, nombreCompleto: nombre }),
            });

            const result = await response.json();

            if (result.success) {
                mostrarModalActualizar("Registro actualizado correctamente.");
                location.reload(); // Recargar la tabla (opcional)
            } else {
                mostrarModalActualizar("Error al actualizar el registro: " + result.error);
            }
        } catch (error) {
            console.error("Error al actualizar el registro:", error);
            mostrarModalActualizar("Hubo un problema al actualizar el registro.");
        }
    });
});

// Función para mostrar el modal de actualización
function mostrarModalAlerta(mensaje) {
    const alertaModalMensaje = document.getElementById("alertaActualizarModal");
    alertaModalMensaje.textContent = mensaje;
    const alertaModal = new bootstrap.Modal(document.getElementById("alertaActualizarMensaje"));
    alertaModal.show();
}