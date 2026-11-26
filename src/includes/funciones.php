<?php

require_once __DIR__ . '/../config/db_connect.php';

function obtenerLibros() {

  global $pdo;

  $sql = "SELECT
    l.id_libro,
    l.titulo,
    l.anio_publicacion,
    a.nombre AS autor,
    c.nombre AS categoria
    FROM libros AS l INNER JOIN autores AS a ON l.id_autor = a.id_autor INNER JOIN categorias AS c ON l.id_categoria = c.id_categoria"
  ;

  $stmt = $pdo->query($sql);

  return $stmt->fetchAll();

}

function buscarPorCategoria($idCategoria) {
  global $pdo;
  
  $sql = "SELECT
    l.id_libro,
    l.titulo,
    l.anio_publicacion,
    a.nombre AS autor,
    c.nombre AS categoria
    FROM libros AS l
    INNER JOIN autores AS a
      ON l.id_autor = a.id_autor
    INNER JOIN categorias AS c
      ON l.id_categoria = c.id_categoria
    WHERE l.id_categoria = :id_categoria"
  ;

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':id_categoria' => $idCategoria
  ]);

  return $stmt->fetchAll();
}

function contarLibros() {

  global $pdo;

  $sql = "SELECT COUNT(*) FROM libros";

  $stmt = $pdo->query($sql);

  return (int) $stmt->fetchColumn();
}

function obtenerCategorias() {

  global $pdo;

  $sql = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre"
  ;

  $stmt = $pdo->query($sql);

  return $stmt->fetchAll();
}

function buscarLibros($titulo, $idCategoria = '') {

  global $pdo;

  $sql = "SELECT
              l.id_libro,
              l.titulo,
              l.anio_publicacion,
              a.nombre AS autor,
              c.nombre AS categoria
          FROM libros AS l
          INNER JOIN autores AS a
              ON l.id_autor = a.id_autor
          INNER JOIN categorias AS c
              ON l.id_categoria = c.id_categoria
          WHERE l.titulo LIKE :titulo";

  // Agregar filtro de categoría si fue seleccionado
  if ($idCategoria !== '') {
      $sql .= " AND l.id_categoria = :id_categoria";
  }

  $stmt = $pdo->prepare($sql);

  $parametros = [
      ':titulo' => '%' . $titulo . '%'
  ];

  if ($idCategoria !== '') {
      $parametros[':id_categoria'] = $idCategoria;
  }

  $stmt->execute($parametros);

  return $stmt->fetchAll();
}

function obtenerAutores() {

  global $pdo;

  $sql = "SELECT id_autor, nombre
          FROM autores
          ORDER BY nombre";

  $stmt = $pdo->query($sql);

  return $stmt->fetchAll();
}


function obtenerLibroPorId($idLibro) {

    global $pdo;

    $sql = "SELECT id_libro, titulo, anio_publicacion,
                   id_autor, id_categoria
            FROM libros
            WHERE id_libro = :id_libro";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_libro' => $idLibro
    ]);

    return $stmt->fetch();
}


function obtenerLibrosPaginados($titulo, $idCategoria, $limite, $offset) {

    global $pdo;

    $sql = "SELECT
                l.id_libro,
                l.titulo,
                l.anio_publicacion,
                a.nombre AS autor,
                c.nombre AS categoria
            FROM libros AS l
            INNER JOIN autores AS a
                ON l.id_autor = a.id_autor
            INNER JOIN categorias AS c
                ON l.id_categoria = c.id_categoria
            WHERE 1 = 1";

    $parametros = [];

    // Filtro por título
    if ($titulo !== '') {
        $sql .= " AND l.titulo LIKE :titulo";
        $parametros[':titulo'] = '%' . $titulo . '%';
    }

    // Filtro por categoría
    if ($idCategoria !== '') {
        $sql .= " AND l.id_categoria = :id_categoria";
        $parametros[':id_categoria'] = $idCategoria;
    }

    $sql .= " ORDER BY l.id_libro ASC LIMIT :limite OFFSET :offset";

    $stmt = $pdo->prepare($sql);

    foreach ($parametros as $clave => $valor) {
        $stmt->bindValue($clave, $valor);
    }

    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}


function contarLibrosFiltrados($titulo, $idCategoria) {

    global $pdo;

    $sql = "SELECT COUNT(*)
            FROM libros
            WHERE 1 = 1";

    $parametros = [];

    if ($titulo !== '') {
        $sql .= " AND titulo LIKE :titulo";
        $parametros[':titulo'] = '%' . $titulo . '%';
    }

    if ($idCategoria !== '') {
        $sql .= " AND id_categoria = :id_categoria";
        $parametros[':id_categoria'] = $idCategoria;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    return (int)$stmt->fetchColumn();
}

