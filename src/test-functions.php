<?php

require_once 'funciones.php';

$libros = obtenerLibros();

echo '<pre>';
print_r($libros);
echo '</pre>';