<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

requerirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$idLibro = filter_input(INPUT_POST, 'id_libro', FILTER_VALIDATE_INT);

if (!$idLibro) {
    header('Location: /index.php');
    exit;
}

$libro = obtenerLibroPorId($idLibro);

if (!$libro) {
    header('Location: /index.php');
    exit;
}

global $pdo;

try {

    $sql = "DELETE FROM libros WHERE id_libro = :id_libro";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_libro' => $idLibro
    ]);

    header('Location: /index.php');
    exit;

} catch (PDOException $e) {

    die('No fue posible eliminar el libro.');

}
