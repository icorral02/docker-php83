<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

requerirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$idLibro = filter_input(INPUT_POST, 'id_libro', FILTER_VALIDATE_INT);
$titulo = trim($_POST['titulo'] ?? '');
$anio = trim($_POST['anio_publicacion'] ?? '');
$idAutor = filter_input(INPUT_POST, 'id_autor', FILTER_VALIDATE_INT);
$idCategoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

// Validar campos
if (
    !$idLibro ||
    $titulo === '' ||
    !$idAutor ||
    !$idCategoria ||
    ($anio !== '' && (
        !ctype_digit($anio) ||
        (int)$anio < 1 ||
        (int)$anio > 65535
    ))
) {
    die('Error: los datos proporcionados no son válidos.');
}

// Verificar que el libro exista
$libro = obtenerLibroPorId($idLibro);

if (!$libro) {
    header('Location: /index.php');
    exit;
}

global $pdo;

try {

    $sql = "UPDATE libros
            SET titulo = :titulo,
                anio_publicacion = :anio,
                id_autor = :id_autor,
                id_categoria = :id_categoria
            WHERE id_libro = :id_libro";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':titulo' => $titulo,
        ':anio' => $anio === '' ? null : (int)$anio,
        ':id_autor' => $idAutor,
        ':id_categoria' => $idCategoria,
        ':id_libro' => $idLibro
    ]);

    header('Location: /index.php');
    exit;

} catch (PDOException $e) {
    die('Error al actualizar el libro.');
}
