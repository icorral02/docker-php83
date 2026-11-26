<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

requerirAutenticacion();

$idLibro = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idLibro) {
    header('Location: /index.php');
    exit;
}

$libro = obtenerLibroPorId($idLibro);

if (!$libro) {
    header('Location: /index.php');
    exit;
}

$autores = obtenerAutores();
$categorias = obtenerCategorias();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar libro</title>
</head>

<body>

    <h1>Editar libro</h1>

    <form action="/acciones/editar_libro.php" method="POST">

        <input
            type="hidden"
            name="id_libro"
            value="<?php echo htmlspecialchars($libro['id_libro']); ?>"
        >

        <label for="titulo">Título:</label>
        <input
            type="text"
            name="titulo"
            id="titulo"
            value="<?php echo htmlspecialchars($libro['titulo']); ?>"
            required
        >

        <br><br>

        <label for="anio_publicacion">Año de publicación:</label>
        <input
            type="number"
            name="anio_publicacion"
            id="anio_publicacion"
            value="<?php echo htmlspecialchars($libro['anio_publicacion'] ?? ''); ?>"
        >

        <br><br>

        <label for="id_autor">Autor:</label>

        <select name="id_autor" id="id_autor" required>

            <?php foreach ($autores as $autor): ?>

                <option
                    value="<?php echo htmlspecialchars($autor['id_autor']); ?>"
                    <?php echo $autor['id_autor'] == $libro['id_autor'] ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($autor['nombre']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="id_categoria">Categoría:</label>

        <select name="id_categoria" id="id_categoria" required>

            <?php foreach ($categorias as $categoria): ?>

                <option
                    value="<?php echo htmlspecialchars($categoria['id_categoria']); ?>"
                    <?php echo $categoria['id_categoria'] == $libro['id_categoria'] ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

    <br>

    <a href="/index.php">Cancelar</a>

</body>
</html>
