<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/check.css">
    <script src="../../BackEnd/src/prestaciones/js/insertarRegistros.js" defer></script>
    <script src="../../BackEnd/src/prestaciones/js/delete.js" defer></script>
    <script src="../../BackEnd/src/prestaciones/js/update.js" defer></script>
    <script src="../../BackEnd/src/prestaciones/js/filters.js" defer></script>
    <script src="../../BackEnd/src/prestaciones/js/updatebox.js" defer></script>
    <script src="../../BackEnd/src/prestaciones/js/filtroInsert.js" defer></script>
    <title>UNIPARTS</title>
</head>

<body>

    <div class="container mt-5 pt-5">

        <div class="d-flex justify-content-start mb-4">
            <!-- Filtro por Nombre -->
            <form class="d-flex justify-content-start mb-4" id="filterForm">
                <select id="filterType" class="form-select me-2 w-auto" name="filterType"
                    aria-label="Filtrar por Nombre">
                    <option selected value="">Seleccione el filtro</option>
                    <option value="nombres">Nombre o apellido</option>
                    <option value="numero">N°</option>
                </select>
                <input id="searchValue" type="text" name="searchValue" class="form-control me-2 w-auto"
                    placeholder="buscar">
                <button id="searchButton" class="btn btn-primary me-2" type="button"><i>Buscar</i></button>

            </form>
            <button class="d-flex justify-content-start mb-4 btn btn-success me-2" data-bs-toggle="modal"
                data-bs-target="#nuevoUsuarioModal"><i>Nuevo usuario</i></button>
            <a href='../../BackEnd/src/prestaciones/GenerarExcel.php'
                class='btn btn-success d-flex justify-content-start mb-4 me-5'><i>Archivo Excel</i></a>
        </div>

        <!-- MENSAJE DE ALERTA AL INSERTAR-->
        <div class="modal fade" id="alertaModal" tabindex="-1" aria-labelledby="alertaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title d-flex align-items-center" id="alertaModalLabel">
                            <i class="bi bi-check-circle-fill me-2"></i> Información
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <i class="bi bi-check-circle-fill text-success display-4"></i>
                        <p class="mt-3 fs-5" id="alertaModalMensaje"></p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>

        <!--BARRA DE NAVEGACION, ES EL MENU -->
        <nav class="navbar navbar-dark bg-dark fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="../../FrontEnd/Routers/Directorio.php">UNIPARTS S.A de C.V</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar"
                    aria-labelledby="offcanvasDarkNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Menú</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page"
                                    href="../../FrontEnd/Routers/Directorio.php">Inicio</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="prestacionesDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Prestaciones laborales
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="prestacionesDropdown">
                                    <li><a class="dropdown-item" href="./prestaciones-laborares.php">prestaciones
                                            2025</a></li>
                                    <li><a class="dropdown-item" href="./prestaciones2024.php">prestaciones 2024</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./prestaciones2023.php">prestaciones 2023</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="../../index.html">Cerrar sesión</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- TABLA CON Bootstrap -->
        <h2 class="text-center mb-4">Prestaciones laborales del 2025</h2>
        <div class="table-responsive">
            <table id="tablaDatos" class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>N°</th>
                        <th>Nombre completo</th>
                        <th>Enero</th>
                        <th>Febrero</th>
                        <th>Marzo</th>
                        <th>Abril</th>
                        <th>Mayo</th>
                        <th>Junio</th>
                        <th>Julio</th>
                        <th>Agosto</th>
                        <th>Septiembre</th>
                        <th>Octubre</th>
                        <th>Noviembre</th>
                        <th>Diciembre</th>
                        <th>Aguinaldo</th>
                        <th>Prima Vacacional</th>
                        <th>Utilidades</th>
                        <th></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaDatosBody">
                    <!-- Aquí se incluirán dinámicamente las filas desde el archivo PHP -->
                    <?php include '../../BackEnd/src/prestaciones/table.php'; ?>
                </tbody>
            </table>

            <!-- VENTANA MODAL -->
            <div class="modal fade" id="nuevoUsuarioModal" tabindex="-1" aria-labelledby="nuevoUsuarioModalLabel"
                aria-hidden="true" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="nuevoUsuarioModalLabel">Nuevo Usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formNuevoUsuario">
                                <div class="mb-3">
                                    <label for="nombreUsuario" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombreUsuario"
                                        placeholder="Ingresa el nombre del usuario" required>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary" form="formNuevoUsuario">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Editar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editForm">
                                <input type="hidden" id="editId">
                                <div class="mb-3">
                                    <label for="editNombre" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control" id="editNombre" required>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" id="saveChanges">Guardar Cambios</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>