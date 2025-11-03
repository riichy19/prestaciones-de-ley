    // Función que se ejecuta cuando cambia el estado de un checkbox
    document.addEventListener('change', (event) => {
        if (event.target.classList.contains('update-checkbox')) {
            const id = event.target.dataset.id;
            const field = event.target.dataset.field;
            const isChecked = event.target.checked ? 1 : 0; // 1 para marcado, 0 para desmarcado

            // Enviar el cambio al servidor
            updateCheckboxState(id, field, isChecked);
        }
    });

    // Función para enviar la actualización al servidor
    function updateCheckboxState(id, field, isChecked) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "../../BackEnd/src/prestaciones2023/update_checkbox.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        // Enviar los datos al servidor
        xhr.send(`id=${id}&field=${field}&isChecked=${isChecked}`);
    }