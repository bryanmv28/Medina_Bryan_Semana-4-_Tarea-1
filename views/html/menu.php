<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="home.php" class="app-brand-link">
            <span class="app-brand-logo demo">
                <i class="bx bx-book-bookmark" style="font-size: 2.5rem; color: #696cff;"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">BIBLIOTECA</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item active">
            <a href="home.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        <!-- Gestión de Biblioteca -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Gestión de Biblioteca</span>
        </li>

        <li class="menu-item">
            <a href="autores/autores.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div data-i18n="Autores">Autores</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="libros/libros.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book"></i>
                <div data-i18n="Libros">Libros</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="prestamos/prestamos.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-ul"></i>
                <div data-i18n="Prestamos">Préstamos</div>
            </a>
        </li>
    </ul>
</aside>