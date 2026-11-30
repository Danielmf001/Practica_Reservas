<?php
    session_start();
    date_default_timezone_set("Europe/Madrid");

    if (!isset($_SESSION["usuario"])) {
        header("Location: login.php");
        exit;
    }

    $nombre = $_SESSION["usuario"];
        
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AulaReservas - Inicio</title>
</head>
<body>
    <header>
        <span>AulaReservas</span>
        <span>Sesión: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></span> | 
        <a href="logout.php">Cerrar sesión</a>
        <nav>
            <a href="index.php">Inicio</a> | 
            <a href="salas.php">Salas disponibles</a> | 
            <a href="mis_reservas.php">Mis reservas</a>
        </nav>
    </header>

    <main>
        <h1>Hola, <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>.</h1>
        <p>¿Qué quieres hacer?</p>

        <ul>
            <li><a href="salas.php">Consultar salas disponibles</a></li>
            <li><a href="mis_reservas.php">Ver mis reservas</a></li>
        </ul>

        <section>
            <h2>Próxima reserva:</h2>
            <p>Sala Norte<br>18/11/2026 16:00-17:00</p>
        </section>

        <p><small>Aviso: las reservas de esta demo se conservan solo mientras dura la sesión.</small></p>
    </main>
</body>
</html>