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

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de libros</title>
</head>

<body>

    <?php if (usuarioAutenticado()): ?>
        <p>Bienvenido,
            <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
        </p>
        <a href="/auth/logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="/auth/login.php">Iniciar sesión</a>
    <?php endif; ?>

    <h1>Catálogo de libros</h1>

    <p>Total de libros registrados: <?php echo $totalLibros; ?></p>

    <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>
        <p>¡Libro registrado correctamente!</p>
    <?php endif; ?>

    <h2>Filtrar libros</h2>

    <form method="GET" action="/index.php">

        <label for="busqueda">Buscar por título:</label>
        <input
            type="text"
            name="busqueda"
            id="busqueda"
            value="<?php echo htmlspecialchars($busqueda); ?>"
            placeholder="Ej. Código limpio"
        >

        <label for="categoria">Categoría:</label>

        <select name="categoria" id="categoria">
            <option value="">Todas las categorías</option>

            <?php foreach ($categorias as $categoria): ?>
                <option
                    value="<?php echo $categoria['id_categoria']; ?>"
                    <?php echo ($categoriaSeleccionada == $categoria['id_categoria']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Filtrar</button>
        <a href="/index.php">Limpiar filtros</a>

    </form>

    <h2>Libros disponibles</h2>

    <?php if (!empty($libros)): ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Año</th>
                    <th>Autor</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($libros as $libro): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($libro['id_libro']); ?></td>
                        <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($libro['anio_publicacion'] ?? 'No disponible'); ?></td>
                        <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                        <td><?php echo htmlspecialchars($libro['categoria']); ?></td>

                        <td>
                            <?php if (usuarioAutenticado()): ?>

                                <a href="/libros/editar.php?id=<?php echo urlencode($libro['id_libro']); ?>">
                                    Editar
                                </a>

                                <button
                                    type="button"
                                    class="btn-eliminar"
                                    data-id="<?php echo htmlspecialchars($libro['id_libro']); ?>"
                                    data-titulo="<?php echo htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8'); ?>"
                                >
                                    Eliminar
                                </button>

                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <p>
            Mostrando <?php echo count($libros); ?>
            de <?php echo $totalResultados; ?> resultados.
        </p>

        <!-- Paginación -->
        <?php if ($totalPaginas > 1): ?>

            <nav>

                <?php if ($pagina > 1): ?>
                    <a href="?<?php echo http_build_query([
                        'busqueda' => $busqueda,
                        'categoria' => $categoriaSeleccionada,
                        'pagina' => $pagina - 1
                    ]); ?>">
                        Anterior
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

                    <?php if ($i == $pagina): ?>
                        <strong><?php echo $i; ?></strong>
                    <?php else: ?>
                        <a href="?<?php echo http_build_query([
                            'busqueda' => $busqueda,
                            'categoria' => $categoriaSeleccionada,
                            'pagina' => $i
                        ]); ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($pagina < $totalPaginas): ?>
                    <a href="?<?php echo http_build_query([
                        'busqueda' => $busqueda,
                        'categoria' => $categoriaSeleccionada,
                        'pagina' => $pagina + 1
                    ]); ?>">
                        Siguiente
                    </a>
                <?php endif; ?>

            </nav>

        <?php endif; ?>

    <?php else: ?>

        <p>No hay libros que coincidan con la búsqueda.</p>

    <?php endif; ?>


    <?php if (usuarioAutenticado()): ?>

        <h2>Registrar un nuevo libro</h2>

        <form action="/acciones/agregar_libro.php" method="POST">

            <label for="titulo">Título:</label>
            <input type="text" name="titulo" id="titulo" maxlength="150" required>

            <br><br>

            <label for="anio_publicacion">Año de publicación:</label>
            <input type="number" name="anio_publicacion" id="anio_publicacion" min="0" max="9999">

            <br><br>

            <label for="id_autor">Autor:</label>

            <select name="id_autor" id="id_autor" required>
                <option value="">Seleccionar autor</option>

                <?php foreach ($autores as $autor): ?>
                    <option value="<?php echo $autor['id_autor']; ?>">
                        <?php echo htmlspecialchars($autor['nombre']); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="id_categoria">Categoría:</label>

            <select name="id_categoria" id="id_categoria" required>
                <option value="">Seleccionar categoría</option>

                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria['id_categoria']; ?>">
                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <button type="submit">Registrar libro</button>

        </form>

    <?php endif; ?>


    <!-- Modal de eliminación -->
    <div id="modalEliminar" style="display: none;">

        <h3>Confirmar eliminación</h3>

        <p id="mensajeEliminar"></p>

        <form action="/acciones/eliminar_libro.php" method="POST">

            <input type="hidden" name="id_libro" id="idLibroEliminar">

            <button type="submit">Sí, eliminar</button>

            <button type="button" id="cancelarEliminar">Cancelar</button>

        </form>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
    $(document).ready(function() {

        $('.btn-eliminar').on('click', function() {

            let id = $(this).data('id');
            let titulo = $(this).data('titulo');

            $('#idLibroEliminar').val(id);

            $('#mensajeEliminar').text(
                '¿Estás seguro de que deseas eliminar "' + titulo + '"?'
            );

            $('#modalEliminar').fadeIn();

        });

        $('#cancelarEliminar').on('click', function() {
            $('#modalEliminar').fadeOut();
        });

    });
    </script>

</body>
</html>
