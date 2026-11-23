<?php

require_once 'db_connect.php';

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