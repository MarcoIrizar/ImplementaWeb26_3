<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    @yield('pestaña')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Cafetiz</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/presentacion') }}">Presentación</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/ordenarProductos') }}">Ordenar Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/administrarPedidos') }}">Administrar Pedidos</a>
                </li>
            </ul>
        </div>
    </div>
</nav>



<main class="container-fluid p-0 m-0 min-vh-100 d-flex flex-column">
    @yield('titulo')
    @yield('contenido')

    <div class="container text-center">
        <img src="{{ asset('img/sandwich.jpg') }}" alt="Imagen Cafetiz" class="img-fluid rounded shadow-sm" style="max-height: 300px;">
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
