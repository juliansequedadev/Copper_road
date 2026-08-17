<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Copper Road</title>
    <link rel="icon" type="image/png" href="public/img/favicon.png">


    <!-- CSS -->
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/general.css">
    <link rel="stylesheet" href="public/css/catalogo.css">
</head>
<body>

<header class="header-banner">

    <!-- IZQUIERDA: LOGO + TÍTULO -->
    <div class="header-left">
        <span class="logo-tooltip" data-tooltip="Copper Road">
            <img src="public/img/logo.png"
                 alt="Copper Road"
                 class="header-logo">
        </span>
        <h1 class="header-title">Copper Road</h1>
    </div>

    <!-- DERECHA: MENÚ -->
    <nav class="header-nav">

        <?php if(isset($_SESSION['user']) && $_SESSION['user']->rol_id == 1): ?>
            <a href="index.php?c=admin&a=dashboard"
               class="nav-btn"
               data-tooltip="Panel Administrador">
                <img src="public/img/icon/menu.png" class="nav-icon">
                <span class="nav-text">Panel Admin</span>
            </a>
        <?php endif; ?>

        <?php if(isset($_SESSION['user']) && $_SESSION['user']->rol_id == 2): ?>
            <a href="index.php?c=empleado&a=dashboard"
               class="nav-btn"
               data-tooltip="Panel Empleado">
                <img src="public/img/icon/menu.png" class="nav-icon">
                <span class="nav-text">Panel</span>
            </a>
        <?php endif; ?>

        <a href="index.php?c=producto&a=catalogo"
           class="nav-btn"
           data-tooltip="Catálogo de Productos">
            <img src="public/img/icon/catalog.png" class="nav-icon">
            <span class="nav-text">Catálogo</span>
        </a>

        <a href="index.php?c=carrito&a=ver"
           class="nav-btn"
           data-tooltip="Ver Carrito">
            <img src="public/img/icon/cart-shoop.png" class="nav-icon">
            <span class="nav-text">Carrito</span>
        </a>

        <a href="index.php?c=factura&a=misFacturas"
           class="nav-btn"
           data-tooltip="Mis Compras">
            <img src="public/img/icon/shoop.png" class="nav-icon">
            <span class="nav-text">Compras</span>
        </a>

        <a href="index.php?c=auth&a=logout"
           class="nav-btn"
           data-tooltip="Cerrar Sesión"
           onclick="return confirm('¿Deseas cerrar sesión?')">
            <img src="public/img/icon/sign-out.png" class="nav-icon">
            <span class="nav-text">Salir</span>
        </a>

    </nav>
</header>

<main>
