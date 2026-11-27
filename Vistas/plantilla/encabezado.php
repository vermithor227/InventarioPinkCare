<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Pink Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-pink mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-heart-pulse-fill me-2"></i>Pink Care Inventario
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?c=producto&a=MostrarTodo">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?c=marca&a=MostrarTodo">Marcas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?c=venta&a=MostrarTodo">Ventas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?c=producto&a=Nuevo">Nuevo Producto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?c=usuario&a=Inicio">Usuario</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container flex-grow-1">
