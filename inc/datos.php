<?php

const HORA_APERTURA = 8;
const HORA_CIERRE = 21;
const DURACIONES_PERMITIDAS = [1, 2, 3];
const MAX_DIAS_FUTURO = 30;
const MAX_MOTIVO_CHARS = 100;

date_default_timezone_set("Europe/Madrid");

const USUARIOS = [
    'ana' => ['nombre' => 'Ana', 'password' => '1234'],
    'luis' => ['nombre' => 'Luis', 'password' => 'abcd'],
    'maria' => ['nombre' => 'Maria', 'password' => 'swed'],
];


const SALAS = [
    'norte' => [
        'nombre' => 'Sala Norte',
        'capacidad' => 8,
        'equipamiento' => ['proyector', 'pizarra'],
    ],
    'estudio' => [
        'nombre' => 'Sala de estudio',
        'capacidad' => 4,
        'equipamiento' => ['pizarra'],
    ],
    'aula2' => [
        'nombre' => 'Aula 2',
        'capacidad' => 20,
        'equipamiento' => ['proyector'],
    ],
    'taller' => [
        'nombre' => 'Sala taller',
        'capacidad' => 12,
        'equipamiento' => ['pizarra', 'enchufes en mesa', 'impresora'],
    ],
    'silencio' => [
        'nombre' => 'Sala de silencio',
        'capacidad' => 2,
        'equipamiento' => [],
    ],
];