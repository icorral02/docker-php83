<?php

$host = 'db';
$dbname = 'catalogo';
$username = 'usuario';
$password = 'usuario123';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexión exitosa con MariaDB";

} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
