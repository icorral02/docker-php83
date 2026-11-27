<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

$totalLibros = contarLibros();
$categorias = obtenerCategorias();
$autores = obtenerAutores();

$categoriaSeleccionada = $_GET['categoria'] ?? '';
$busqueda = trim($_GET['busqueda'] ?? '');

$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);
$pagina = ($pagina && $pagina > 0) ? $pagina : 1;

$librosPorPagina = 5;
$totalResultados = contarLibrosFiltrados($busqueda, $categoriaSeleccionada);
$totalPaginas = (int) ceil($totalResultados / $librosPorPagina);

if ($totalPaginas > 0 && $pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}

$offset = ($pagina - 1) * $librosPorPagina;

$libros = obtenerLibrosPaginados(
    $busqueda,
    $categoriaSeleccionada,
    $librosPorPagina,
    $offset
);

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Librarium | Catálogo de libros</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        :root {
            --fondo: #F7F3EB;
            --superficie: #FFFEFA;
            --texto: #332B25;
            --secundario: #82796F;
            --acento: #A45C43;
            --acento-hover: #854832;
            --borde: #E8E0D5;
        }

        body {
            background-color: var(--fondo);
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2, h3, .brand {
            font-family: 'Playfair Display', serif;
        }

        .navbar {
            background-color: var(--superficie);
            border-bottom: 1px solid var(--borde);
        }

        .brand {
            color: var(--texto);
            font-size: 1.7rem;
            font-weight: 700;
            text-decoration: none;
        }

        .brand span {
            color: var(--acento);
        }

        .nav-link-custom {
            color: var(--secundario);
            text-decoration: none;
            font-size: .9rem;
        }

        .nav-link-custom:hover {
            color: var(--acento);
        }

        .hero {
            padding: 85px 0 65px;
            text-align: center;
        }

        .hero-label {
            color: var(--acento);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: .75rem;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.3rem);
            font-weight: 600;
            margin: 15px 0;
        }

        .hero p {
            color: var(--secundario);
            max-width: 550px;
            margin: 0 auto 30px;
            line-height: 1.8;
        }

        .search-box {
            max-width: 650px;
            margin: auto;
            background: var(--superficie);
            padding: 8px;
            border: 1px solid var(--borde);
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(51, 43, 37, .04);
        }

        .search-box input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            padding: 12px;
        }

        .btn-editorial {
            background-color: var(--acento);
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
        }

        .btn-editorial:hover {
            background-color: var(--acento-hover);
            color: white;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: var(--secundario);
            font-size: .9rem;
        }

        .filter-select {
            background-color: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--texto);
        }

        .book-card {
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            transition: transform .25s, box-shadow .25s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(51, 43, 37, .09);
        }

        .book-cover {
            height: 235px;
            background: #E9DFD0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            position: relative;
        }

        .book-cover-inner {
            width: 145px;
            height: 195px;
            padding: 18px 13px;
            background: #A45C43;
            color: #FFF9EF;
            box-shadow: 5px 5px 0 rgba(51, 43, 37, .16);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            border-left: 5px solid rgba(0,0,0,.15);
        }

        .book-cover-inner h3 {
            font-size: 1rem;
            line-height: 1.35;
            margin: 0;
        }

        .book-cover-inner small {
            font-size: .65rem;
            letter-spacing: 1px;
        }

        .cover-2 { background: #52645B; }
        .cover-3 { background: #B18A55; }
        .cover-4 { background: #525B75; }
        .cover-5 { background: #875D70; }

        .book-info {
            padding: 20px;
        }

        .category-tag {
            display: inline-block;
            color: var(--acento);
            background: #F3E8DF;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            line-height: 1.4;
            min-height: 54px;
        }

        .book-author {
            color: var(--secundario);
            font-size: .85rem;
        }

        .book-year {
            color: var(--secundario);
            font-size: .8rem;
            margin-top: 12px;
        }

        .book-actions {
            border-top: 1px solid var(--borde);
            padding-top: 14px;
            margin-top: 15px;
            display: flex;
            gap: 8px;
        }

        .btn-outline-editorial {
            border: 1px solid var(--borde);
            color: var(--texto);
            background: transparent;
            border-radius: 7px;
        }

        .btn-outline-editorial:hover {
            background: var(--fondo);
        }

        .pagination .page-link {
            color: var(--acento);
            background: var(--superficie);
            border-color: var(--borde);
            margin: 0 3px;
            border-radius: 7px !important;
        }

        .pagination .active .page-link {
            background: var(--acento);
            border-color: var(--acento);
            color: white;
        }

        .admin-section {
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 30px;
        }

        .form-control, .form-select {
            border-color: var(--borde);
            padding: 11px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--acento);
            box-shadow: 0 0 0 .2rem rgba(164, 92, 67, .12);
        }

        footer {
            background: #332B25;
            color: #E9DFD0;
            padding: 35px 0;
            margin-top: 90px;
        }

        footer p {
            color: #C1B6A8;
            font-size: .85rem;
            margin: 5px 0 0;
        }

        @media (max-width: 576px) {
            .hero {
                padding: 60px 0 45px;
            }

            .book-cover {
                height: 205px;
            }

            .book-cover-inner {
                transform: scale(.9);
            }

            .admin-section {
                padding: 20px;
            }
        }

    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container py-2">

        <a class="brand" href="/index.php">
            Librarium<span>.</span>
        </a>

        <div class="d-flex align-items-center gap-3">

            <?php if (usuarioAutenticado()): ?>

                <span class="nav-link-custom d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i>
                    <?php echo e($_SESSION['nombre_usuario']); ?>
                </span>

                <a href="/auth/logout.php" class="nav-link-custom">
                    Cerrar sesión
                </a>

            <?php else: ?>

                <a href="/auth/login.php" class="nav-link-custom">
                    <i class="bi bi-person me-1"></i>
                    Acceso administrativo
                </a>

            <?php endif; ?>

        </div>

    </div>
</nav>


<!-- HERO -->
<header class="hero">

    <div class="container">

        <span class="hero-label">Un espacio para descubrir</span>

        <h1>Un mundo entre páginas.</h1>

        <p>
            Explora nuestra colección de libros, descubre nuevas ideas
            y encuentra tu próxima lectura.
        </p>

        <form action="/index.php" method="GET" class="search-box">

            <div class="row g-2 align-items-center">

                <div class="col">

                    <div class="input-group">

                        <span class="input-group-text bg-transparent border-0">
                            <i class="bi bi-search text-secondary"></i>
                        </span>

                        <input
                            type="text"
                            name="busqueda"
                            class="form-control"
                            placeholder="¿Qué libro estás buscando?"
                            value="<?php echo e($busqueda); ?>"
                        >

                    </div>

                </div>

                <?php if ($categoriaSeleccionada !== ''): ?>
                    <input type="hidden" name="categoria" value="<?php echo e($categoriaSeleccionada); ?>">
                <?php endif; ?>

                <div class="col-auto">
                    <button type="submit" class="btn btn-editorial">
                        Buscar
                    </button>
                </div>

            </div>

        </form>

    </div>

</header>


<main class="container pb-5">

    <!-- MENSAJE DE REGISTRO -->
    <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>

        <div class="alert alert-success border-0">
            <i class="bi bi-check-circle me-2"></i>
            ¡El libro fue registrado correctamente!
        </div>

    <?php endif; ?>


    <!-- CATÁLOGO -->
    <section id="catalogo">

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">

            <div>
                <span class="hero-label">Nuestra colección</span>
                <h2 class="section-title mt-2">Explora los libros</h2>
                <p class="section-subtitle mb-0">
                    <?php echo $totalLibros; ?> libros disponibles en el catálogo.
                </p>
            </div>

            <form action="/index.php" method="GET" class="d-flex flex-wrap gap-2">

                <input
                    type="hidden"
                    name="busqueda"
                    value="<?php echo e($busqueda); ?>"
                >

                <select name="categoria" class="form-select filter-select" onchange="this.form.submit()">

                    <option value="">Todas las categorías</option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option
                            value="<?php echo e($categoria['id_categoria']); ?>"
                            <?php echo ($categoriaSeleccionada == $categoria['id_categoria']) ? 'selected' : ''; ?>
                        >
                            <?php echo e($categoria['nombre']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <?php if ($busqueda !== '' || $categoriaSeleccionada !== ''): ?>
                    <a href="/index.php" class="btn btn-outline-editorial">
                        Limpiar
                    </a>
                <?php endif; ?>

            </form>

        </div>


        <?php if (!empty($libros)): ?>

            <div class="row g-4">

                <?php foreach ($libros as $indice => $libro): ?>

                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                        <article class="book-card">

                            <div class="book-cover">

                                <div class="book-cover-inner <?php echo 'cover-' . (($indice % 5) + 1); ?>">

                                    <small>LIBRARIUM</small>

                                    <h3>
                                        <?php echo e($libro['titulo']); ?>
                                    </h3>

                                    <small>
                                        <?php echo e($libro['autor']); ?>
                                    </small>

                                </div>

                            </div>

                            <div class="book-info">

                                <span class="category-tag">
                                    <?php echo e($libro['categoria']); ?>
                                </span>

                                <h3 class="book-title">
                                    <?php echo e($libro['titulo']); ?>
                                </h3>

                                <p class="book-author mb-0">
                                    <i class="bi bi-person me-1"></i>
                                    <?php echo e($libro['autor']); ?>
                                </p>

                                <p class="book-year">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?php echo e($libro['anio_publicacion'] ?? 'Año no disponible'); ?>
                                </p>

                                <?php if (usuarioAutenticado()): ?>

                                    <div class="book-actions">

                                        <a
                                            href="/libros/editar.php?id=<?php echo urlencode($libro['id_libro']); ?>"
                                            class="btn btn-sm btn-outline-editorial flex-fill"
                                        >
                                            <i class="bi bi-pencil me-1"></i>
                                            Editar
                                        </a>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger flex-fill btn-eliminar"
                                            data-id="<?php echo e($libro['id_libro']); ?>"
                                            data-titulo="<?php echo e($libro['titulo']); ?>"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminar"
                                        >
                                            <i class="bi bi-trash me-1"></i>
                                            Eliminar
                                        </button>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- RESULTADOS -->
            <div class="text-center mt-4">

                <p class="section-subtitle">
                    Mostrando <?php echo count($libros); ?>
                    de <?php echo $totalResultados; ?> resultados.
                </p>

            </div>


            <!-- PAGINACIÓN -->
            <?php if ($totalPaginas > 1): ?>

                <nav aria-label="Paginación del catálogo" class="mt-4">

                    <ul class="pagination justify-content-center">

                        <?php if ($pagina > 1): ?>

                            <li class="page-item">

                                <a class="page-link" href="?<?php echo e(http_build_query([
                                    'busqueda' => $busqueda,
                                    'categoria' => $categoriaSeleccionada,
                                    'pagina' => $pagina - 1
                                ])); ?>">
                                    <i class="bi bi-chevron-left"></i>
                                    Anterior
                                </a>

                            </li>

                        <?php endif; ?>


                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

                            <li class="page-item <?php echo ($i == $pagina) ? 'active' : ''; ?>">

                                <a class="page-link" href="?<?php echo e(http_build_query([
                                    'busqueda' => $busqueda,
                                    'categoria' => $categoriaSeleccionada,
                                    'pagina' => $i
                                ])); ?>">
                                    <?php echo $i; ?>
                                </a>

                            </li>

                        <?php endfor; ?>


                        <?php if ($pagina < $totalPaginas): ?>

                            <li class="page-item">

                                <a class="page-link" href="?<?php echo e(http_build_query([
                                    'busqueda' => $busqueda,
                                    'categoria' => $categoriaSeleccionada,
                                    'pagina' => $pagina + 1
                                ])); ?>">
                                    Siguiente
                                    <i class="bi bi-chevron-right"></i>
                                </a>

                            </li>

                        <?php endif; ?>

                    </ul>

                </nav>

            <?php endif; ?>


        <?php else: ?>

            <div class="text-center py-5">

                <i class="bi bi-book display-3" style="color: var(--acento);"></i>

                <h3 class="mt-3">No encontramos libros</h3>

                <p class="section-subtitle">
                    Intenta cambiar tu búsqueda o seleccionar otra categoría.
                </p>

                <a href="/index.php" class="btn btn-editorial mt-2">
                    Ver todos los libros
                </a>

            </div>

        <?php endif; ?>

    </section>


    <!-- ADMINISTRACIÓN -->
    <?php if (usuarioAutenticado()): ?>

        <section class="mt-5 pt-5" id="administracion">

            <div class="admin-section">

                <div class="mb-4">

                    <span class="hero-label">Administración</span>

                    <h2 class="section-title mt-2">
                        Agregar un libro
                    </h2>

                    <p class="section-subtitle">
                        Incorpora una nueva obra a nuestra colección.
                    </p>

                </div>


                <form action="/acciones/agregar_libro.php" method="POST">

                    <div class="row g-3">

                        <div class="col-12 col-md-6">

                            <label for="titulo" class="form-label">
                                Título del libro
                            </label>

                            <input
                                type="text"
                                name="titulo"
                                id="titulo"
                                class="form-control"
                                maxlength="150"
                                placeholder="Ej. Código limpio"
                                required
                            >

                        </div>


                        <div class="col-12 col-md-6">

                            <label for="anio_publicacion" class="form-label">
                                Año de publicación
                            </label>

                            <input
                                type="number"
                                name="anio_publicacion"
                                id="anio_publicacion"
                                class="form-control"
                                min="0"
                                max="9999"
                                placeholder="Ej. 2008"
                            >

                        </div>


                        <div class="col-12 col-md-6">

                            <label for="id_autor" class="form-label">
                                Autor
                            </label>

                            <select name="id_autor" id="id_autor" class="form-select" required>

                                <option value="">Seleccionar autor</option>

                                <?php foreach ($autores as $autor): ?>

                                    <option value="<?php echo e($autor['id_autor']); ?>">
                                        <?php echo e($autor['nombre']); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-12 col-md-6">

                            <label for="id_categoria" class="form-label">
                                Categoría
                            </label>

                            <select name="id_categoria" id="id_categoria" class="form-select" required>

                                <option value="">Seleccionar categoría</option>

                                <?php foreach ($categorias as $categoria): ?>

                                    <option value="<?php echo e($categoria['id_categoria']); ?>">
                                        <?php echo e($categoria['nombre']); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-12 mt-4">

                            <button type="submit" class="btn btn-editorial">

                                <i class="bi bi-plus-lg me-2"></i>
                                Registrar libro

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </section>

    <?php endif; ?>

</main>


<!-- MODAL DE ELIMINACIÓN -->
<?php if (usuarioAutenticado()): ?>

    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Confirmar eliminación
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <p id="mensajeEliminar" class="mb-0">
                        ¿Estás seguro de eliminar este libro?
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <form action="/acciones/eliminar_libro.php" method="POST">

                        <input type="hidden" name="id_libro" id="idLibroEliminar">

                        <button type="submit" class="btn btn-danger">
                            Sí, eliminar
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

<?php endif; ?>


<!-- FOOTER -->
<footer>

    <div class="container text-center">

        <a href="/index.php" class="brand text-white">
            Librarium<span>.</span>
        </a>

        <p>
            Un espacio para descubrir nuevas ideas a través de la lectura.
        </p>

        <p class="mt-3">
            © <?php echo date('Y'); ?> Librarium. Todos los derechos reservados.
        </p>

    </div>

</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function() {

    const botonesEliminar = document.querySelectorAll('.btn-eliminar');

    botonesEliminar.forEach(function(boton) {

        boton.addEventListener('click', function() {

            const id = this.dataset.id;
            const titulo = this.dataset.titulo;

            document.getElementById('idLibroEliminar').value = id;

            document.getElementById('mensajeEliminar').textContent =
                '¿Estás seguro de que deseas eliminar "' + titulo + '"?';

        });

    });

});

</script>

</body>
</html>
