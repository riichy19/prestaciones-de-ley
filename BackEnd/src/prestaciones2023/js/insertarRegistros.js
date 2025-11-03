document.getElementById("formNuevoUsuario").addEventListener("submit", async function(e) {
    e.preventDefault(); // Evita que el formulario se envíe por defecto

    const nombreUsuario = document.getElementById("nombreUsuario").value;

    // Prepara los datos para enviarlos al servidor
    const formData = new FormData();
    formData.append("nombreUsuario", nombreUsuario);

    try {
        const response = await fetch("../../BackEnd/src/prestaciones2023/insertarUsuario.php", {
            method: "POST",
            body: formData,
        });

        const result = await response.json();

        if (result.success) {
            alert("Usuario insertado correctamente.");
            // Aquí puedes actualizar dinámicamente la tabla si es necesario
            const tablaDatos = document.getElementById("tablaDatosBody");
            const nuevaFila = document.createElement("tr");
            nuevaFila.innerHTML = `
                <td>${result.id}</td>
                <td>${nombreUsuario}</td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td class="text-center"><input type="checkbox" ></td>
                <td><button class='btn btn-primary'>Editar</button></td>
                <td><button class='btn btn-danger'>Eliminar</button> </td>

            `;
            tablaDatos.appendChild(nuevaFila);

            // Limpia el formulario y cierra el modal
            document.getElementById("formNuevoUsuario").reset();
            const modal = bootstrap.Modal.getInstance(document.getElementById("nuevoUsuarioModal"));
            modal.hide();

            // Muestra el modal de alerta
            mostrarModalAlerta("Usuario insertado correctamente.");
        } else {
            mostrarModalAlerta("Error al insertar el usuario: " + result.error);
        }
    } catch (error) {
        console.error("Error al insertar el usuario:", error);
        mostrarModalAlerta("Hubo un problema al insertar el usuario.");
    }
});

// Función para mostrar el modal con un mensaje
function mostrarModalAlerta(mensaje) {
    const alertaModalMensaje = document.getElementById("alertaModalMensaje");
    alertaModalMensaje.textContent = mensaje;
    const alertaModal = new bootstrap.Modal(document.getElementById("alertaModal"));
    alertaModal.show();
}