<?php
session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="Css/Login.css">
    <link href="https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">

    <title>Dividendo | Inicio de sesión</title>
</head>

<body>

<script>
    if (localStorage.getItem("mode") === "dark") {
        document.body.classList.add("dark");
    }
</script>

<!-- MENÚ LATERAL -->

<nav class="sidebar close">

    <header>
        <div class="image-text">
            <span class="image">
                <img src="logo.png" alt="Dividendo">
            </span>

            <div class="text header-text">
                <span class="name">Dividendo</span>
                <span class="profession">Un futuro más verde</span>
            </div>
        </div>

        <i class="bx bx-chevron-right toggle"></i>
    </header>

    <div class="menu-bar">

        <div class="menu">

            <ul class="menu-links">

                <li class="nav-link">
                    <a href="index.php">
                        <i class="bx bx-home-alt icon"></i>
                        <span class="text nav-text">Inicio</span>
                    </a>
                </li>

                <li class="nav-link">
                    <a href="Perfil.php">
                        <i class="bx bx-user icon"></i>
                        <span class="text nav-text">Perfil</span>
                    </a>
                </li>

                <li class="nav-link">
                    <a href="Parques.php">
                        <i class="bx bxs-tree-alt icon"></i>
                        <span class="text nav-text">Parques</span>
                    </a>
                </li>

            </ul>

        </div>

        <ul class="bottom-content">

            <li>
                <a href="Login.php">
                    <i class="bx bx-log-in icon"></i>
                    <span class="text nav-text">Iniciar sesión</span>
                </a>
            </li>

            <li class="mode">

                <div class="moon-sun">
                    <i class="bx bx-moon icon moon"></i>
                    <i class="bx bx-sun icon sun"></i>
                </div>

                <span class="mode-text text">Dark Mode</span>

                <div class="toggle-switch">
                    <span class="switch"></span>
                </div>

            </li>

        </ul>

    </div>

</nav>

<!-- CONTENIDO PRINCIPAL -->

<section class="home">

    <div class="container" id="container">

        <!-- REGISTRO -->

        <div class="form-container sign-up">

            <form id="firebase-register-form">

                <h1>Crear una cuenta</h1>

                <div class="social-icons">
                    <button type="button" class="google-btn">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                             alt="">
                        Registrarse con Google
                    </button>
                </div>

                <span class="form-divider">
                    O regístrate con tu correo
                </span>

                <input type="text"
                       name="name"
                       placeholder="Nombre"
                       autocomplete="name"
                       required>

                <input type="email"
                       name="email"
                       placeholder="Correo electrónico"
                       autocomplete="email"
                       required>

                <input type="password"
                       name="password"
                       placeholder="Contraseña"
                       autocomplete="new-password"
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{8,}$"
                       title="Mínimo 8 caracteres, una mayúscula, una minúscula, un número y un símbolo"
                       required>

                <label class="privacy-check">
                    <input type="checkbox"
                           name="privacidad"
                           id="privacidad"
                           required>

                    <span>
                        Acepto el
                        <a href="privacidad.php" target="_blank" rel="noopener">
                            Aviso de privacidad
                        </a>
                    </span>
                </label>

                <button type="submit" id="firebase-register-btn">
                    Registrarse
                </button>

                <div class="mobile-switch">
                    ¿Ya tienes cuenta?
                    <button type="button" id="mobile-login">
                        Iniciar sesión
                    </button>
                </div>

            </form>

        </div>

        <!-- INICIO DE SESIÓN -->

        <div class="form-container sign-in">

            <form id="firebase-login-form">

                <h1>Inicio de sesión</h1>

                <div class="social-icons">

                    <button type="button" class="google-btn">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                             alt="">
                        Continuar con Google
                    </button>

                </div>

                <span class="form-divider">
                    O inicia sesión con tu correo
                </span>

                <input type="email"
                       name="email"
                       placeholder="Correo electrónico"
                       autocomplete="email"
                       required>

                <input type="password"
                       name="password"
                       placeholder="Contraseña"
                       autocomplete="current-password"
                       required>

                <a href="PasswordForgot.php">
                    ¿Olvidaste tu contraseña?
                </a>

                <button type="submit" id="firebase-login-btn">
                    Iniciar sesión
                </button>

                <div class="mobile-switch">
                    ¿No tienes cuenta?
                    <button type="button" id="mobile-register">
                        Registrarse
                    </button>
                </div>

            </form>

        </div>

        <!-- PANEL ANIMADO -->

        <div class="toggle-container">

            <div class="toggle">

                <div class="toggle-panel toggle-left">

                    <h1>Bienvenido a Dividendo</h1>

                    <p>
                        Cuidar nuestros parques es tarea de todos.
                    </p>

                    <button type="button" class="hidden" id="login">
                        Ya tengo cuenta
                    </button>

                </div>

                <div class="toggle-panel toggle-right">

                    <h1>Bienvenido a Dividendo</h1>

                    <p>
                        Pequeñas acciones, grandes cambios.
                    </p>

                    <button type="button" class="hidden" id="register">
                        Registrar una cuenta
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

<script src="script2.js"></script>
<script type="module" src="firebase-auth.js"></script>

</body>
</html>