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

            // Abre el modal (esto asume que estás usando Bootstrap u otro framework con modales)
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
            const response = await fetch("../../BackEnd/src/prestaciones2023/update.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ id: id, nombreCompleto: nombre }),
            });

            const result = await response.json();

            if (result.success) {
                alert("Registro actualizado correctamente.");
                location.reload(); // Recargar la tabla (o actualizar dinámicamente)
            } else {
                alert("Error al actualizar el registro: " + result.error);
            }
        } catch (error) {
            console.error("Error al actualizar el registro:", error);
            alert("Hubo un problema al actualizar el registro.");
        }
    });
});