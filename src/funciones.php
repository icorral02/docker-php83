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