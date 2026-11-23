<?php

require_once __DIR__ . '/funciones.php';

$totalLibros = contarLibros();
$categorias = obtenerCategorias();
$autores = obtenerAutores();

$categoriaSeleccionada = $_GET['categoria'] ?? '';
$busqueda = trim($_GET['busqueda'] ?? '');

$libros = [];

// Control de búsqueda y filtros
switch (true) {

    case ($busqueda !== ''):
        $libros = buscarLibros($busqueda, $categoriaSeleccionada);
        break;

    case ($categoriaSeleccionada !== ''):
        $libros = buscarPorCategoria($categoriaSeleccionada);
        break;

    default:
        $libros = obtenerLibros();
        break;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de libros</title>
    <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>

      <p>¡Libro registrado correctamente!</p>

    <?php endif; ?>
</head>
<body>

    <h1>Catálogo de libros</h1>

    <p>
        Total de libros registrados:
        <strong><?php echo $totalLibros; ?></strong>
    </p>

    <h2>Libros disponibles</h2>

    <?php if (!empty($libros)): ?>

    <h2>Filtrar libros</h2>

    <form method="GET" action="">
      <label for="busqueda">Buscar por título:</label>
      <input type="text" name="busqueda" id="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Ej. Código limpio" >

      <label for="categoria">Seleccionar categoría:</label>

      <select name="categoria" id="categoria">

          <option value="">Todas las categorías</option>

          <?php foreach ($categorias as $categoria): ?>

              <option
                  value="<?php echo $categoria['id_categoria']; ?>"
                  <?php
                      echo ($categoriaSeleccionada == $categoria['id_categoria'])
                          ? 'selected'
                          : '';
                  ?>
              >
                  <?php echo htmlspecialchars($categoria['nombre']); ?>
              </option>

          <?php endforeach; ?>

        </select>

        <button type="submit">Filtrar</button>

        <a href="index.php">Limpiar filtro</a>

    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Año</th>
                <th>Autor</th>
                <th>Categoría</th>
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
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>


    <h2>Registrar un nuevo libro</h2>

    <form action="acciones/agregar_libro.php" method="POST">

      <label for="titulo">Título:</label>
      <input type="text" name="titulo" id="titulo" maxlength="150" required >

      <br><br>

      <label for="anio_publicacion">Año de publicación:</label>
      <input type="number" name="anio_publicacion" id="anio_publicacion" min="0" max="9999" >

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


    <?php else: ?>

        <p>No hay libros registrados.</p>

    <?php endif; ?>

</body>
</html>
