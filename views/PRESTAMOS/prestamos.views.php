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
                            <span class="text-muted fw-light">Gestión /</span> Préstamos
                        </h4>

                        <div class="card">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalPrestamo" onclick="cargarLibros()">
                                    <i class="bx bx-plus"></i> Nuevo Préstamo
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="tablaPrestamos">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Libro</th>
                                                <th>Usuario</th>
                                                <th>Fecha Préstamo</th>
                                                <th>Fecha Devolución</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="ListaPrestamos">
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

    <!-- Modal Préstamo -->
    <div class="modal fade" id="ModalPrestamo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Préstamo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form_prestamos" method="post">
                    <input type="hidden" name="id" id="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_libro" class="form-label">Libro</label>
                            <select name="id_libro" id="id_libro" class="form-control" required>
                                <option value="">Seleccione un libro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_usuario" class="form-label">Nombre del Usuario</label>
                            <input type="text" name="nombre_usuario" id="nombre_usuario" class="form-control" placeholder="Ingrese nombre completo" required>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_prestamo" class="form-label">Fecha de Préstamo</label>
                            <input type="date" name="fecha_prestamo" id="fecha_prestamo" class="form-control" required>
                        </div>

                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i> El libro será marcado como prestado y se reducirá la cantidad disponible.
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Registrar Préstamo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Devolución -->
    <div class="modal fade" id="ModalDevolucion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Devolución</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form_devolucion" method="post">
                    <input type="hidden" name="id_devolucion" id="id_devolucion">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="fecha_devolucion" class="form-label">Fecha de Devolución</label>
                            <input type="date" name="fecha_devolucion" id="fecha_devolucion" class="form-control" required>
                        </div>

                        <div class="alert alert-success">
                            <i class="bx bx-check-circle"></i> El libro será marcado como devuelto y se aumentará la cantidad disponible.
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Registrar Devolución</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require_once('../html/scripts2.php') ?>
    <script src="./prestamos.js"></script>
</body>

</html>