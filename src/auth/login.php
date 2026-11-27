<?php

require_once __DIR__ . '/../config/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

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

            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];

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

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Acceso administrativo | Librarium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        :root {
            --fondo: #F7F3EB;
            --superficie: #FFFEFA;
            --texto: #332B25;
            --secundario: #82796F;
            --acento: #A45C43;
            --acento-hover: #854832;
            --borde: #E8E0D5;
        }

        body {
            min-height: 100vh;
            background: var(--fondo);
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--texto);
            text-decoration: none;
        }

        .brand span {
            color: var(--acento);
        }

        .navbar {
            background: var(--superficie);
            border-bottom: 1px solid var(--borde);
        }

        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 42px;
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(51, 43, 37, .05);
        }

        .login-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F3E8DF;
            color: var(--acento);
            border-radius: 50%;
            font-size: 1.5rem;
            margin-bottom: 22px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.1rem;
            font-weight: 600;
        }

        .description {
            color: var(--secundario);
            font-size: .9rem;
            line-height: 1.7;
        }

        .form-label {
            font-size: .85rem;
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border-color: var(--borde);
            background: #FFFEFA;
        }

        .form-control:focus {
            border-color: var(--acento);
            box-shadow: 0 0 0 .2rem rgba(164, 92, 67, .12);
        }

        .form-check-input:checked {
            background-color: var(--acento);
            border-color: var(--acento);
        }

        .btn-editorial {
            width: 100%;
            padding: 12px;
            background: var(--acento);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-editorial:hover {
            background: var(--acento-hover);
            color: white;
        }

        .back-link {
            color: var(--secundario);
            text-decoration: none;
            font-size: .85rem;
        }

        .back-link:hover {
            color: var(--acento);
        }

        footer {
            padding: 25px 0;
            text-align: center;
            color: var(--secundario);
            font-size: .8rem;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="container py-2">

            <a href="/index.php" class="brand">
                Librarium<span>.</span>
            </a>

            <span class="text-secondary small">
                Catálogo digital
            </span>

        </div>

    </nav>


    <main class="login-container">

        <section class="login-card">

            <div class="login-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <span class="text-uppercase small fw-bold" style="color: var(--acento); letter-spacing: 2px;">
                Administración
            </span>

            <h1 class="mt-2 mb-2">
                Bienvenido de nuevo.
            </h1>

            <p class="description mb-4">
                Inicia sesión para administrar los libros de nuestra colección.
            </p>


            <?php if ($error !== ''): ?>

                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php echo e($error); ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="">

                <div class="mb-3">

                    <label for="nombre_usuario" class="form-label">
                        Nombre de usuario
                    </label>

                    <input
                        type="text"
                        name="nombre_usuario"
                        id="nombre_usuario"
                        class="form-control"
                        placeholder="Ingresa tu usuario"
                        value="<?php echo e($_COOKIE['nombre_recordado'] ?? ''); ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>


                <div class="mb-3">

                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <div class="input-group">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="mostrarPassword"
                            aria-label="Mostrar contraseña"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>


                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        name="recordar_usuario"
                        id="recordar_usuario"
                        class="form-check-input"
                        <?php echo isset($_COOKIE['nombre_recordado']) ? 'checked' : ''; ?>
                    >

                    <label for="recordar_usuario" class="form-check-label small">
                        Recordar mi usuario
                    </label>

                </div>


                <button type="submit" class="btn btn-editorial">

                    Iniciar sesión
                    <i class="bi bi-arrow-right ms-2"></i>

                </button>

            </form>


            <div class="text-center mt-4">

                <a href="/index.php" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver al catálogo
                </a>

            </div>

        </section>

    </main>


    <footer>

        <div class="container">
            © <?php echo date('Y'); ?> Librarium. Todos los derechos reservados.
        </div>

    </footer>


    <script>

        document.getElementById('mostrarPassword').addEventListener('click', function() {

            const password = document.getElementById('password');
            const icono = this.querySelector('i');

            if (password.type === 'password') {

                password.type = 'text';
                icono.classList.replace('bi-eye', 'bi-eye-slash');

            } else {

                password.type = 'password';
                icono.classList.replace('bi-eye-slash', 'bi-eye');

            }

        });

    </script>

</body>
</html>
