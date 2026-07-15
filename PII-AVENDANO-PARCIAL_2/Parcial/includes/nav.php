<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="?sec=home">Kanso</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "home" ? 'active' : '' ?>" aria-current="page" href="?sec=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "products" ? 'active' : '' ?>" aria-current="page" href="?sec=products">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "us" ? 'active' : '' ?>" aria-current="page" href="?sec=us">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "contact" ? 'active' : '' ?>" aria-current="page" href="?sec=contact">Contacto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "carrito" ? 'active' : '' ?>" aria-current="page" href="?sec=carrito">Carrito</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $seccion == "alumno" ? 'active' : '' ?>" aria-current="page" href="?sec=alumno">Alumno</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if (Autenticacion::estaLogueado()): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            Hola, <?php echo htmlspecialchars(Autenticacion::getNombreUsuario()); ?>
                        </span>
                    </li>
                    <?php if (Autenticacion::esAdmin()): ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-primary btn-sm me-2" href="admin/index.php">Panel Admin</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-secondary btn-sm" href="?sec=logout">Cerrar sesión</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="admin/index.php?sec=login">Iniciar sesión</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>