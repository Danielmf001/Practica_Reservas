<?php

//Valida si la sesión existe sino vuelve al login
function requerirSesion(){
    if (!isset($_SESSION["usuario"])) {
        header("Location: login.php");
        exit;
    }
}

//Crea el array reservas si no existe
function inicializarReservas(){
    if (!isset($_SESSION['reservas'])){
        $_SESSION["reservas"]= [];
    }
}

function proximaReserva($usuario){
    $ahora = time();
    $proxima = null;
    $inicioProxima = null;

    foreach ($_SESSION['reservas'] as $reserva) {

        // 1. Preguntamos cosas sobre la reserva
        $esDelUsuario = ($reserva['usuario'] === $usuario);
        $estaActiva   = ($reserva['estado'] === 'activa');
        $noHaTerminado = (finReserva($reserva) > $ahora);

        // 2. Solo nos interesa si cumple las tres cosas a la vez
        if ($esDelUsuario && $estaActiva && $noHaTerminado) {

            $inicioEsta = inicioReserva($reserva);

            // 3. ¿Es la primera que encontramos o empieza antes que la guardada?
            if ($proxima === null) {
                $proxima = $reserva;
                $inicioProxima = $inicioEsta;
            } elseif ($inicioEsta < $inicioProxima) {
                $proxima = $reserva;
                $inicioProxima = $inicioEsta;
            }
        }
    }

    return $proxima;
}

//Calcula cuando termina la reserva
function inicioReserva($reserva){
    return strtotime($reserva['fecha'] . ' ' . $reserva['hora_inicio']);
}

// Devuelve cuándo termina la reserva (como número/timestamp)
function finReserva($reserva){
    return inicioReserva($reserva) + $reserva['duracion'] * 3600;
}

function haySolape(){

}