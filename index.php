<?php
    session_start();
    require __DIR__ . '/inc/datos.php';
    require __DIR__ . '/inc/funciones.php';
    requerirSesion();
    inicializarReservas();

    //RESERVA DE PRUEBA LUEGO BORRAR
    if (empty($_SESSION['reservas'])) {
        $_SESSION['reservas'][] = [
            'id' => 'r1',
            'usuario' => $_SESSION['usuario'],
            'sala_id' => 'norte',
            'fecha' => date('Y-m-d', strtotime('+2 days')),
            'hora_inicio' => '16:00',
            'duracion' => 1,
            'motivo' => 'Prueba',
            'estado' => 'activa',
        ];
    }
    $nombre = USUARIOS[$_SESSION['usuario']]['nombre'];
    $proxima = proximaReserva($_SESSION['usuario']);
    
    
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
            <?php if ($proxima === null) { ?>
                <p>No tienes reservas próximas</p>
            <?php } else { ?>
                <h2>Próxima reserva:</h2>
                <p>
                    <?php echo htmlspecialchars(SALAS[$proxima['sala_id']]['nombre'], ENT_QUOTES, 'UTF-8'); ?> ·
                    <?php echo date('d/m/Y', strtotime($proxima['fecha'])); ?> ·
                    <?php echo htmlspecialchars($proxima['hora_inicio'], ENT_QUOTES, 'UTF-8'); ?>–<?php echo date('H:i', finReserva($proxima)); ?>
                </p>
            <?php } ?>
        </section>

        <p><small>Aviso: las reservas de esta demo se conservan solo mientras dura la sesión.</small></p>
    </main>
</body>
</html>