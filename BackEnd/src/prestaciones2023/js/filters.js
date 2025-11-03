document.getElementById('searchButton').addEventListener('click', function() {
    const filterType = document.getElementById('filterType').value;
    const searchValue = document.getElementById('searchValue').value;

    const xhr = new XMLHttpRequest();
    xhr.open('GET', `../../BackEnd/src/prestaciones2023/table.php?filterType=${filterType}&searchValue=${searchValue}`, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Actualiza la tabla con los resultados
            document.getElementById('tablaDatosBody').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
});