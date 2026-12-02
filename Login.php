<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="Css/Style.css">
    <link href="https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
    <title>Dividendo | Inicio</title>

    <style>
        .header-perfil-contenedor {
            position: absolute;
            top: 15px;
            right: 25px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            z-index: 1000;
            font-family: 'Poppins', sans-serif;
        }

        .btn-avatar-disparador {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            object-fit: cover;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .btn-avatar-disparador:hover {
            border-color: #00E676;
            box-shadow: 0 0 10px rgba(0, 230, 118, 0.5);
        }

        .cuadro-perfil-flotante {
            display: none;
            position: absolute;
            top: 55px;
            right: 0;
            width: 290px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.5);
            padding: 25px 20px;
            text-align: center;
            box-sizing: border-box;
            animation: fadeIn 0.2s ease-in-out;
        }

        .cuadro-perfil-flotante.mostrar-menu {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .avatar-grande-cuadro {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 12px;
            border: 3px solid #00E676;
        }

        .texto-saludo-cuadro {
            font-size: 18px;
            font-weight: 600;
            color: #1d1d1d;
            margin: 0;
        }

        .texto-email-cuadro {
            font-size: 13px;
            color: #666666;
            margin: 5px 0 18px 0;
        }

        .btn-accion-editar {
            display: inline-block;
            text-decoration: none;
            background-color: transparent;
            color: #1d1d1d;
            border: 1px solid #cccccc;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            width: 85%;
            box-sizing: border-box;
        }

        .btn-accion-editar:hover {
            background-color: #f1f3f4;
            border-color: #b0b0b0;
        }

        .linea-separadora-cuadro {
            border: 0;
            border-top: 1px solid #e8eaed;
            margin: 20px 0 10px 0;
        }

        .btn-accion-salir {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            color: #3c4043;
            font-size: 14px;
            font-weight: 500;
            padding: 10px;
            border-radius: 10px;
            transition: background-color 0.2s;
        }

        .btn-accion-salir:hover {
            background-color: #f7f8f9;
            color: #d93025;
        }
        /*================ HERO =================*/

.hero{
    width:100%;
    height:100vh;
    background:url("https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1920&auto=format&fit=crop") center center/cover no-repeat;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.45);
}

.hero-box{
    position:relative;
    z-index:2;
    width:700px;
    padding:45px;
    background:rgba(0,0,0,.55);
    border-radius:30px;
    backdrop-filter:blur(10px);
    text-align:center;
    border:1px solid rgba(0,230,118,.25);
}

.hero-box h1{
    color:#fff;
    font-size:65px;
    margin-bottom:15px;
}

.hero-box p{
    color:#f5f5f5;
    font-size:22px;
}

/*================ ODS =================*/

.ods{
    background: #f4f4f4;;
    color:black;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:90px;
    padding:120px 80px;
    flex-wrap:wrap;
}

.ods img{
    width:360px;
    border-radius:20px;
}

.ods-info{
    max-width:650px;
}

.ods-info h2{
    font-size:55px;
    margin-bottom:25px;
}

.ods-info p{
    font-size:22px;
    color:#000;
    line-height:1.8;
}

.ods-info a{
    display:inline-block;
    margin-top:35px;
    padding:15px 35px;
    border-radius:15px;
    background:#00E676;
    color:white;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.ods-info a:hover{
    transform:translateY(-5px);
}

/*================ CARDS =================*/

.cards{
    background:#f3f3f3;
    padding:90px;
}

.cards-grid{
    display:flex;
    justify-content:center;
    gap:40px;
    flex-wrap:wrap;
}

.card{
    width:340px;
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.12);
    transition:.35s;
}

.card:hover{
    transform:translateY(-10px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card h3{
    padding:25px;
    text-align:center;
    color:#222;
}

.btn-ver{
    text-align:center;
    margin-top:45px;
}

.btn-ver a{
    background:#00E676;
    color:white;
    padding:18px 45px;
    border-radius:15px;
    text-decoration:none;
    font-weight:bold;
}

/*========== MODO OSCURO ==========*/

body.dark .cards{
    background:#0f0f0f;
}

body.dark .card{
    background:#1d1d1d;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,.5);
}

body.dark .card h3{
    color:white;
}

body.dark .ods{
    background:#0b0b0b;
}

body.dark .ods-info h2{
    color:#fff;
}

body.dark .ods-info p{
    color:#d0d0d0;
}

body.dark .hero-box{
    background:rgba(0,0,0,.7);
}

body.dark .btn-ver a,
body.dark .ods-info a{
    background:#00E676;
    color:white;
}
    
/* Estilos exclusivos del inicio */
.home {height:auto;min-height:100vh;--inicio-fondo:#f5f8f5;--inicio-card:#fff;--inicio-texto:#20332a;--inicio-muted:#52645a;--inicio-verde:#146b45;--inicio-borde:#dce7df;}
body.dark .home {--inicio-fondo:#18191a;--inicio-card:#242526;--inicio-texto:#f1f5f3;--inicio-muted:#c4d0c8;--inicio-verde:#72e5a0;--inicio-borde:#414a44;}
.hero {height:auto;min-height: min(780px, 90vh);padding:90px 24px 50px;background-color:#174b35;}
.hero-box {width:min(700px,100%);padding:clamp(24px,5vw,48px);}
.hero-box h1 {font-size:clamp(38px,7vw,65px);}
.hero-box p {font-size:clamp(18px,3vw,24px);}
.hero-box .hero-desc {font-size:16px;margin:16px 0 24px;}
.inicio-etiqueta {font-size:12px;font-weight:600;letter-spacing:2px;color:var(--inicio-verde);}
.hero-box .inicio-etiqueta {color:#a6f3c2;}
.inicio-btn,.ods-info a {display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#146b45;color:#fff!important;text-decoration:none;border-radius:12px;padding:14px 24px;font-weight:600;}
.inicio-seccion {padding:clamp(32px,6vw,85px) clamp(20px,6vw,85px);background:var(--inicio-fondo);color:var(--inicio-texto);}
.inicio-seccion h2,.ods-info h2 {font-size:clamp(26px,4vw,42px);line-height:1.2;margin:12px 0 20px;}
.inicio-seccion p,.ods-info p {font-size:16px;line-height:1.8;color:var(--inicio-muted);margin:12px 0;}
.inicio-alterna {background:var(--inicio-card);}
.inicio-grid {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:20px;margin:28px 0;}
.inicio-grid article {background:var(--inicio-card);border:1px solid var(--inicio-borde);border-radius:18px;padding:24px;min-width:0;}
.inicio-grid i {font-size:36px;color:var(--inicio-verde);margin-bottom:12px;}
.inicio-grid h3 {font-size:19px;}
.inicio-grid a {color:var(--inicio-verde);font-weight:600;}
.inicio-nota {font-size:13px!important;}
.ods,body.dark .ods {background:var(--inicio-card);color:var(--inicio-texto);padding:clamp(30px,6vw,80px);gap:30px;}
.ods img {width:min(280px,100%);height:auto;}
.ods-info {flex:1 1 260px;min-width:0;}
.inicio-footer {background:#124d36;color:#fff;text-align:center;padding:25px;font-size:13px;}
.cuadro-perfil-flotante {max-width:calc(100vw - 32px);overflow-wrap:anywhere;}
body.dark .cuadro-perfil-flotante {background:#242526;color:#f1f5f3;}
body.dark .texto-saludo-cuadro,body.dark .texto-email-cuadro,body.dark .btn-accion-editar,body.dark .btn-accion-salir {color:#f1f5f3;}
body.dark .btn-accion-editar:hover,body.dark .btn-accion-salir:hover {background:#37413b;}
@media(max-width:768px){
.sidebar,.sidebar.close {width:64px;padding:8px 5px;}
.sidebar .text,.sidebar .search-box,.sidebar header .toggle {display:none;}
.sidebar li .icon {min-width:54px;}
.sidebar .image-text {justify-content:center;}
.sidebar .menu-bar .mode .toggle-switch {min-width:54px;}
.home,.sidebar.close ~ .home {left:64px;width:calc(100% - 64px);}
.header-perfil-contenedor {right:12px;top:12px;}
.hero {min-height:65vh;padding:76px 12px 28px;}
.hero-box {padding:22px 12px;}
.hero-box h1 {font-size:clamp(28px,8vw,42px);overflow-wrap:anywhere;}
.inicio-seccion,.ods {padding:32px 16px;}
.inicio-grid article {padding:18px;}
.inicio-btn {padding:12px;font-size:14px;}
}

</style>
</head>

<body>
<script>if(localStorage.getItem("mode") === "dark") document.body.classList.add("dark");</script>

<nav class="sidebar close">
    <header>
        <div class="image-text">
            <span class="image">
                <img src="logo3.png" alt="logo">
            </span>

            <div class="text header-text">
                <span class="name">Dividendo</span>
                <span class="profession">Cuidemos nuestros parques</span>
            </div>
        </div>

        <i class="bx bx-chevron-right toggle"></i>
    </header>

    <div class="menu-bar">
        <div class="menu">

            <li class="search-box">
                <i class="bx bx-search icon"></i>
                <input type="search" placeholder="Search...">
            </li>

<ul class="menu-links">
<li class="nav-link"><a href="index.php"><i class="bx bx-home-alt icon"></i><span class="text nav-text">Inicio</span></a></li>
<?php if(isset($_SESSION['user_name'])): ?>
<li class="nav-link"><a href="Profile.php"><i class="bx bx-user icon"></i><span class="text nav-text">Perfil</span></a></li>
<?php if(($_SESSION['user_rol'] ?? '') === 'admin'): ?>
<li class="nav-link"><a href="Admin.php"><i class="bx bx-cog icon"></i><span class="text nav-text">Administración</span></a></li>
<?php endif; ?>
<?php else: ?>
<li class="nav-link"><a href="Login.php"><i class="bx bx-log-in icon"></i><span class="text nav-text">Iniciar sesión</span></a></li>
<?php endif; ?>
<li class="nav-link"><a href="Parques.php"><i class="bx bxs-tree-alt icon"></i><span class="text nav-text">Parques</span></a></li>
</ul>
        </div>

        <div class="bottom-content">

            <?php if(!isset($_SESSION['user_name'])): ?>

             
            <?php endif; ?>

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

        </div>
    </div>
</nav>

<section class="home">

    <div class="header-perfil-contenedor">

        <img
            src="<?= htmlspecialchars((string)($_SESSION['user_avatar'] ?? 'Default.png'), ENT_QUOTES, 'UTF-8') ?>"
            alt="Perfil"
            class="btn-avatar-disparador"
            id="avatar-disparador-id"
        >

        <div class="cuadro-perfil-flotante" id="cuadro-perfil-id">

            <img
                src="<?= htmlspecialchars((string)($_SESSION['user_avatar'] ?? 'Default.png'), ENT_QUOTES, 'UTF-8') ?>"
                alt="Avatar Grande"
                class="avatar-grande-cuadro"
            >

            <h3 class="texto-saludo-cuadro">
                ¡Hola,
                <?= htmlspecialchars((string)($_SESSION['user_name'] ?? 'Invitado'), ENT_QUOTES, 'UTF-8') ?>!
            </h3>

            <p class="texto-email-cuadro">
                <?= htmlspecialchars((string)($_SESSION['user_email'] ?? 'Sin iniciar sesión'), ENT_QUOTES, 'UTF-8') ?>
            </p>

            <?php if(isset($_SESSION['user_name'])): ?>

                <a href="Profile.php" class="btn-accion-editar">
                    Administrar tu Cuenta
                </a>

            <?php else: ?>

                <a href="Login.php" class="btn-accion-editar">
                    Iniciar Sesión
                </a>

            <?php endif; ?>

            <hr class="linea-separadora-cuadro">

            <?php if(isset($_SESSION['user_name'])): ?>

                <a href="Logout.php" class="btn-accion-salir">
                    <i class='bx bx-log-out'></i> Salir
                </a>

            <?php endif; ?>

        </div>
    </div>

    <section class="hero">
        <div class="hero-box">
            <span class="inicio-etiqueta">TECNOLOGÍA Y MEDIO AMBIENTE</span>
            <h1>Dividendo</h1>
            <p>Pequeñas acciones, grandes cambios.</p>
            <p class="hero-desc">Una iniciativa para impulsar el reciclaje y recuperar los espacios públicos de Nuevo León.</p>
            <a class="inicio-btn" href="Parques.php">Explorar parques <i class="bx bx-right-arrow-alt"></i></a>
        </div>
    </section>
    <section class="inicio-seccion">
        <span class="inicio-etiqueta">NUESTRO PROYECTO</span>
        <h2>¿Qué es Dividendo?</h2>
        <p>Dividendo es un proyecto académico que busca fomentar la participación ciudadana y el cuidado ambiental mediante la instalación de contenedores de reciclaje en parques de Nuevo León.</p>
        <p>La acumulación de residuos afecta la limpieza y el aprovechamiento de los espacios públicos. Nuestra propuesta combina tecnología y conciencia ambiental para contribuir a resolver esta problemática.</p>
        <div class="inicio-grid">
            <article><i class="bx bx-target-lock"></i><h3>Misión</h3><p>Promover el reciclaje y la participación ciudadana mediante herramientas digitales accesibles.</p></article>
            <article><i class="bx bx-show"></i><h3>Visión</h3><p>Impulsar comunidades más limpias y sostenibles, comprometidas con el cuidado de sus parques.</p></article>
        </div>
    </section>
    <section class="inicio-seccion inicio-alterna">
        <h2>¿Cómo funciona?</h2>
        <div class="inicio-grid">
            <article><i class="bx bx-map"></i><h3>01. Explora</h3><p>Consulta los parques registrados y sus necesidades.</p></article>
            <article><i class="bx bx-heart"></i><h3>02. Participa</h3><p>Realiza una donación de demostración para apoyar una meta.</p></article>
            <article><i class="bx bx-bar-chart-alt-2"></i><h3>03. Consulta</h3><p>Visualiza el progreso de recaudación de cada parque.</p></article>
        </div>
        <p class="inicio-nota">Demostración académica: las donaciones son simuladas y no generan cobros reales.</p>
        <a class="inicio-btn" href="Parques.php">Conocer los parques</a>
    </section>
    <section class="inicio-seccion">
        <span class="inicio-etiqueta">UN PROYECTO, TRES EXPERIENCIAS</span>
        <h2>Nuestro ecosistema digital</h2>
        <div class="inicio-grid">
            <article><i class="bx bx-desktop"></i><h3>Plataforma web</h3><p>Consulta parques, participa con donaciones de demostración y conoce su progreso.</p><a href="Parques.php">Explorar plataforma →</a></article>
            <article><i class="bx bx-mobile-alt"></i><h3>Aplicación móvil</h3><p>Consulta parques y envía solicitudes ciudadanas. Comparte la base de datos Firebase con la web.</p></article>
            <article><i class="bx bx-joystick"></i><h3>Dividendo: La Venganza</h3><p>Un videojuego que explora las consecuencias de la contaminación mediante una historia ficticia y retos por niveles.</p></article>
        </div>
    </section>
    <section class="ods">
        <img loading="lazy" src="https://i.pinimg.com/1200x/fa/56/1e/fa561e8451f2a6452bbc68c8248bf49e.jpg" alt="ODS 13: Acción por el clima">
        <div class="ods-info"><h2>ODS 12. Producción y consumo responsables</h2>
        <p>En Dividendo buscamos promover el manejo responsable de los residuos mediante la tecnología y la participación ciudadana.
Nuestro proyecto se alinea con la meta 12.5 de la Agenda 2030, impulsando el reciclaje mediante una plataforma digital que busca facilitar la instalación de contenedores en parques de Nuevo León.
De esta manera, fomentamos una cultura de responsabilidad ambiental y contribuimos a la conservación de nuestros espacios públicos.</p><a href="https://www.pactomundial.org/ods/13-accion-por-el-clima/">Conocer el ODS 13</a></div>
    </section>
    <a href="https://sdgs.un.org/goals/goal12"
   target="_blank" rel="noopener">
    Más sobre la ODS 12
</a>
    <footer class="inicio-footer">Dividendo 2026 · Proyecto académico · Nuevo León, México</footer>
</section>

<script src="script.js"></script>

<script>
    const avatarDisparador = document.getElementById('avatar-disparador-id');
    const cuadroPerfil = document.getElementById('cuadro-perfil-id');

    avatarDisparador.addEventListener('click', (e) => {
        cuadroPerfil.classList.toggle('mostrar-menu');
        e.stopPropagation();
    });

    document.addEventListener('click', (e) => {
        if (!cuadroPerfil.contains(e.target) && e.target !== avatarDisparador) {
            cuadroPerfil.classList.remove('mostrar-menu');
        }
    });
</script>

</body>
</html>