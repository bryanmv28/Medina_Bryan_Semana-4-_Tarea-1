<!DOCTYPE html>
<html lang="es" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template-free">

<head>
    <?php require_once('../html/head2.php') ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php require_once('../html/menu.php') ?>

            <div class="layout-page">
                <?php require_once('../html/header.php') ?>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4">
                            <span class="text-muted fw-light">Gestión /</span> Libros
                        </h4>

                        <div class="card">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalLibro" onclick="cargarAutores()">
                                    <i class="bx bx-plus"></i> Nuevo Libro
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="tablaLibros">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Título</th>
                                                <th>Autor</th>
                                                <th>ISBN</th>
                                                <th>Año</th>
                                                <th>Categoría</th>
                                                <th>Disponibles</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="ListaLibros">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php require_once('../html/footer.php') ?>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Modal Libro -->
    <div class="modal fade" id="ModalLibro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModal">Nuevo Libro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form_libros" method="post">
                    <input type="hidden" name="id" id="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="titulo" class="form-label">Título del Libro</label>
                                <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ingrese el título" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="id_autor" class="form-label">Autor</label>
                                <select name="id_autor" id="id_autor" class="form-control" required>
                                    <option value="">Seleccione un autor</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" name="isbn" id="isbn" class="form-control" placeholder="978-0000000000">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="año_publicacion" class="form-label">Año de Publicación</label>
                                <input type="number" name="año_publicacion" id="año_publicacion" class="form-control" min="1900" max="2100" placeholder="2024">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="categoria" class="form-label">Categoría</label>
                                <select name="categoria" id="categoria" class="form-control">
                                    <option value="">Seleccione categoría</option>
                                    <option value="Ficción">Ficción</option>
                                    <option value="No Ficción">No Ficción</option>
                                    <option value="Ciencia">Ciencia</option>
                                    <option value="Historia">Historia</option>
                                    <option value="Biografía">Biografía</option>
                                    <option value="Poesía">Poesía</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Cuentos">Cuentos</option>
                                    <option value="Romance">Romance</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="cantidad_disponible" class="form-label">Cantidad Disponible</label>
                                <input type="number" name="cantidad_disponible" id="cantidad_disponible" class="form-control" min="0" value="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require_once('../html/scripts2.php') ?>
    <script src="./libros.js"></script>
</body>

</html>