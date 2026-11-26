<?php

require_once __DIR__ . '/../config/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

// Si ya inició sesión, redirigir al catálogo
if (usuarioAutenticado()) {
    header('Location: /index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nombreUsuario === '' || $password === '') {

        $error = 'Debes completar todos los campos.';

    } else {

        $sql = "SELECT id_usuario, nombre_usuario, password_hash
                FROM usuarios
                WHERE nombre_usuario = :nombre_usuario";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nombre_usuario' => $nombreUsuario
        ]);

        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {

            // Regenerar el ID de sesión
            session_regenerate_id(true);

            // Guardar información del usuario
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];

            // Recordar usuario durante 7 días
            if (isset($_POST['recordar_usuario'])) {

                setcookie('nombre_recordado', $nombreUsuario, [
                    'expires' => time() + (7 * 24 * 60 * 60),
                    'path' => '/',
                    'secure' => false,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);

            } else {

                setcookie('nombre_recordado', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'secure' => false,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);

            }

            header('Location: /index.php');
            exit;

        } else {

            $error = 'Usuario o contraseña incorrectos.';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
</head>
<body>

    <h1>Iniciar sesión</h1>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="nombre_usuario">Usuario:</label>
        <input
            type="text"
            name="nombre_usuario"
            id="nombre_usuario"
            value="<?php echo htmlspecialchars($_COOKIE['nombre_recordado'] ?? ''); ?>"
            required
        >
        <label>
          <input
              type="checkbox"
              name="recordar_usuario"
              <?php echo isset($_COOKIE['nombre_recordado']) ? 'checked' : ''; ?>
          >
          Recordar mi usuario
        </label>
        <br><br>

        <label for="password">Contraseña:</label>
        <input
            type="password"
            name="password"
            id="password"
            required
        >

        <br><br>

        <button type="submit">Entrar</button>

    </form>

</body>
</html>
