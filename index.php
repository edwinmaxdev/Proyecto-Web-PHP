<?php
// A. Método GET: recibir la sección seleccionada
$seccion = "";
$mensaje_seccion = "";

if (isset($_GET['seccion'])) {
    $seccion = htmlspecialchars($_GET['seccion']);
    $mensaje_seccion = "Has seleccionado la sección: <strong>" . $seccion . "</strong>";
}

// B. Método POST: recibir datos del formulario de contacto
$nombre = "";
$correo = "";
$mensaje_contacto = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $correo  = htmlspecialchars($_POST['correo']);
    $mensaje_contacto = "Formulario enviado correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instituto EduWeb</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --azul: #1B4FD8;
            --azul-claro: #3B6EF5;
            --indigo: #0F2A7A;
            --fondo: #F5F7FF;
            --blanco: #FFFFFF;
            --texto: #1A1D2E;
            --gris: #6B7280;
            --borde: #DDE2F0;
            --verde: #10B981;
            --amarillo: #F59E0B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--fondo);
            color: var(--texto);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        header {
            background: var(--indigo);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(15, 42, 122, .4);
        }

        .logo {
            font-family: 'Syne', sans-serif;
            font-size: 1.3rem;
            color: #fff;
            letter-spacing: -.5px;
        }

        .logo span {
            color: var(--amarillo);
        }

        nav {
            display: flex;
            gap: .5rem;
        }

        nav a {
            color: #CBD5F5;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            padding: .45rem .85rem;
            border-radius: 6px;
            transition: background .18s, color .18s;
        }

        nav a:hover,
        nav a.activo {
            background: var(--azul-claro);
            color: #fff;
        }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, var(--indigo) 0%, var(--azul) 100%);
            color: #fff;
            text-align: center;
            padding: 4rem 2rem 3.5rem;
        }

        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--amarillo);
        }

        /* ── MAIN ── */
        main {
            max-width: 860px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* ── CARD ── */
        .card {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 14px;
            padding: 1.8rem 2rem;
            box-shadow: 0 2px 8px rgba(27, 79, 216, .06);
        }

        .card-titulo {
            font-family: 'Syne', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--indigo);
            margin-bottom: 1.2rem;
            padding-bottom: .7rem;
            border-bottom: 2px solid var(--borde);
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .badge {
            font-family: 'Inter', sans-serif;
            font-size: .65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: .2rem .5rem;
            border-radius: 4px;
        }

        .badge-get {
            background: #EEF2FF;
            color: var(--azul);
        }

        .badge-post {
            background: #ECFDF5;
            color: var(--verde);
        }

        /* ── ALERT ── */
        .alerta {
            border-radius: 8px;
            padding: .9rem 1.2rem;
            font-size: .95rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: .7rem;
        }

        .alerta-get {
            background: #EEF2FF;
            border-left: 4px solid var(--azul);
            color: var(--indigo);
        }

        .alerta-post {
            background: #ECFDF5;
            border-left: 4px solid var(--verde);
            color: #065F46;
        }

        .alerta-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* ── ENLACES ── */
        .enlaces-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: .8rem;
        }

        .enlace-seccion {
            display: block;
            text-align: center;
            padding: .85rem .5rem;
            border-radius: 10px;
            border: 2px solid var(--borde);
            text-decoration: none;
            font-weight: 600;
            font-size: .9rem;
            color: var(--azul);
            background: var(--fondo);
            transition: all .18s;
        }

        .enlace-seccion:hover {
            border-color: var(--azul);
            background: #EEF2FF;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(27, 79, 216, .15);
        }

        .enlace-seccion .icono {
            display: block;
            font-size: 1.6rem;
            margin-bottom: .35rem;
        }

        /* ── FORMULARIO ── */
        .campo {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: var(--texto);
            margin-bottom: .4rem;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: .65rem .9rem;
            border: 1.5px solid var(--borde);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: .95rem;
            color: var(--texto);
            background: var(--fondo);
            transition: border-color .18s, box-shadow .18s;
        }

        input:focus {
            outline: none;
            border-color: var(--azul);
            box-shadow: 0 0 0 3px rgba(27, 79, 216, .12);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .7rem 1.6rem;
            border: none;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            background: var(--azul);
            color: #fff;
            transition: background .18s, transform .15s;
        }

        .btn:hover {
            background: var(--indigo);
            transform: translateY(-1px);
        }

        /* ── RESULTADO POST ── */
        .resultado-datos {
            margin-top: 1rem;
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 8px;
            overflow: hidden;
        }

        .dato-fila {
            display: flex;
            gap: 1rem;
            padding: .7rem 1rem;
            font-size: .9rem;
            border-bottom: 1px solid var(--borde);
        }

        .dato-fila:last-child {
            border-bottom: none;
        }

        .dato-clave {
            font-weight: 600;
            color: var(--gris);
            min-width: 110px;
        }

        .dato-valor {
            color: var(--texto);
        }

        footer {
            text-align: center;
            padding: 2rem;
            color: var(--gris);
            font-size: .82rem;
            border-top: 1px solid var(--borde);
            margin-top: 2rem;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                height: auto;
                padding: 1rem;
                gap: .5rem;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Edu<span>Web</span> Instituto</div>
        <nav>
            <a href="index.php?seccion=Inicio" <?= $seccion === 'Inicio'    ? 'class="activo"' : '' ?>><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="index.php?seccion=Unidades" <?= $seccion === 'Unidades'  ? 'class="activo"' : '' ?>><i class="fa-solid fa-book"></i> Unidades</a>
            <a href="index.php?seccion=Contacto" <?= $seccion === 'Contacto'  ? 'class="activo"' : '' ?>><i class="fa-solid fa-envelope"></i> Contacto</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Bienvenido al portal<br><em>EduWeb Instituto</em></h1>
    </section>

    <main>
        <div class="card">
            <div class="card-titulo">
                <i class="fa-solid fa-link"></i> Navegación entre secciones
            </div>

            <?php if ($mensaje_seccion): ?>
                <div class="alerta alerta-get">
                    <span class="alerta-icon"><i class="fa-solid fa-circle-check"></i></span>
                    <div>
                        <?= $mensaje_seccion ?>
                        <br><small style="color:var(--gris);">
                            URL recibida: <code>index.php?seccion=<?= urlencode($seccion) ?></code>
                        </small>
                    </div>
                </div>
            <?php else: ?>
                <p style="color:var(--gris);font-size:.9rem;margin-bottom:1rem;">
                    Haz clic en uno de los enlaces para seleccionar una sección. El servidor recibirá el nombre vía <code>$_GET</code>.
                </p>
            <?php endif; ?>

            <div class="enlaces-grid">
                <a class="enlace-seccion" href="index.php?seccion=Inicio">
                    <span class="icono"><i class="fa-solid fa-house"></i></span>Inicio
                </a>
                <a class="enlace-seccion" href="index.php?seccion=Unidades">
                    <span class="icono"><i class="fa-solid fa-book"></i></span>Unidades
                </a>
                <a class="enlace-seccion" href="index.php?seccion=Contacto">
                    <span class="icono"><i class="fa-solid fa-envelope"></i></span>Contacto
                </a>
            </div>

        </div>

        <div class="card">
            <div class="card-titulo">
                <i class="fa-solid fa-paper-plane"></i> Formulario de Contacto
            </div>

            <?php if ($mensaje_contacto): ?>
                <div class="alerta alerta-post">
                    <span class="alerta-icon"><i class="fa-solid fa-circle-check"></i></span>
                    <strong><?= $mensaje_contacto ?></strong>
                </div>
                <div class="resultado-datos">
                    <div class="dato-fila">
                        <span class="dato-clave"><i class="fa-solid fa-user"></i> Nombre</span>
                        <span class="dato-valor"><?= $nombre ?></span>
                    </div>
                    <div class="dato-fila">
                        <span class="dato-clave"><i class="fa-regular fa-envelope"></i> Correo</span>
                        <span class="dato-valor"><?= $correo ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <div class="campo">
                    <label for="nombre"><i class="fa-solid fa-user"></i> Nombre completo</label>
                    <input type="text" id="nombre" name="nombre"
                        placeholder="Ej: María García"
                        value="<?= $nombre ?>">
                </div>
                <div class="campo">
                    <label for="correo"><i class="fa-regular fa-envelope"></i> Correo electrónico</label>
                    <input type="email" id="correo" name="correo"
                        placeholder="Ej: maria@correo.com"
                        value="<?= $correo ?>">
                </div>
                <button type="submit" class="btn">
                    <i class="fa-solid fa-paper-plane"></i> Enviar
                </button>
            </form>

        </div>

    </main>

    <footer>
        Proyecto PHP - Métodos GET &amp; POST · Desarrollo de Aplicaciones Web
    </footer>

</body>

</html>