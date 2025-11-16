<!DOCTYPE html>
<html lang="es" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <?php require_once('./html/head.php') ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php require_once('html/menu.php') ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php require_once('html/header.php') ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <div class="d-flex align-items-end row">
                                        <div class="col-sm-7">
                                            <div class="card-body">
                                                <h5 class="card-title text-primary">Bienvenido al Sistema de Biblioteca! 📚</h5>
                                                <p class="mb-4">
                                                    Gestiona autores, libros y préstamos de manera eficiente. Sistema sin login para acceso rápido.
                                                </p>
                                                <a href="libros/libros.views.php" class="btn btn-sm btn-outline-primary">Ver Catálogo de Libros</a>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 text-center text-sm-left">
                                            <div class="card-body pb-0 px-0 px-md-4">
                                                <img src="../public/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-user-circle bx-lg text-success"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Autores</span>
                                        <h3 class="card-title mb-2" id="total-autores">0</h3>
                                        <small class="text-success fw-semibold">Total registrados</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-book bx-lg text-info"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Libros</span>
                                        <h3 class="card-title mb-2" id="total-libros">0</h3>
                                        <small class="text-info fw-semibold">En catálogo</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-list-ul bx-lg text-warning"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Préstamos Activos</span>
                                        <h3 class="card-title mb-2" id="total-prestamos">0</h3>
                                        <small class="text-warning fw-semibold">Libros prestados</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <?php require_once('html/footer.php') ?>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <?php include_once('html/scripts.php') ?>

    <script>
        $(document).ready(function() {
            // Cargar estadísticas de autores
            $.get('../controllers/autores.controllers.php?op=todos', function(data) {
                const autores = JSON.parse(data);
                $('#total-autores').text(autores.length);
            });

            // Cargar estadísticas de libros
            $.get('../controllers/libros.controllers.php?op=todos', function(data) {
                const libros = JSON.parse(data);
                $('#total-libros').text(libros.length);
            });

            // Cargar estadísticas de préstamos activos
            $.get('../controllers/prestamos.controllers.php?op=todos', function(data) {
                const prestamos = JSON.parse(data);
                const activos = prestamos.filter(p => p.estado === 'prestado');
                $('#total-prestamos').text(activos.length);
            });
        });
    </script>
</body>

</html>