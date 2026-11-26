<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAutenticacion();

// Verificar que el formulario utilice POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Recibir los datos
$titulo = trim($_POST['titulo'] ?? '');
$anio = trim($_POST['anio_publicacion'] ?? '');
$idAutor = filter_input(INPUT_POST, 'id_autor', FILTER_VALIDATE_INT);
$idCategoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

// Validar los datos
if ($titulo === '') {

    die('Error: el título es obligatorio.');

} elseif (strlen($titulo) > 150) {

    die('Error: el título no puede superar los 150 caracteres.');

} elseif ($anio !== '' && (
    !ctype_digit($anio) || (int)$anio < 0 || (int)$anio > 9999
)) {

    die('Error: el año de publicación no es válido.');

} elseif (!$idAutor || !$idCategoria) {

    die('Error: debes seleccionar un autor y una categoría.');

} else {

    global $pdo;

    // Verificar que el autor exista
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM autores WHERE id_autor = :id"
    );
    $stmt->execute([':id' => $idAutor]);
    $autorExiste = $stmt->fetchColumn();

    // Verificar que la categoría exista
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM categorias WHERE id_categoria = :id"
    );
    $stmt->execute([':id' => $idCategoria]);
    $categoriaExiste = $stmt->fetchColumn();

    if (!$autorExiste || !$categoriaExiste) {

        die('Error: el autor o la categoría seleccionados no existen.');

    } else {

        // Insertar el nuevo libro
        $sql = "INSERT INTO libros
                    (titulo, anio_publicacion, id_autor, id_categoria)
                VALUES
                    (:titulo, :anio, :autor, :categoria)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':titulo' => $titulo,
            ':anio' => $anio === '' ? null : (int)$anio,
            ':autor' => $idAutor,
            ':categoria' => $idCategoria
        ]);

        // Redirigir después del registro
        header('Location: ../index.php?registro=exitoso');
        exit;
    }
}
