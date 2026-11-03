<?php

// Funciones de la página de búsqueda

// Limpia el texto antes de mostrarlo
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Lee un filtro de la URL
function leerFiltro($nombre, $opciones)
{
    $valor = trim($_GET[$nombre] ?? '');

    return in_array($valor, $opciones, true) ? $valor : '';
}

// Filtra los reportes
function filtrarReportes($reportes, $filtros)
{
    return array_values(array_filter($reportes, function ($reporte) use ($filtros) {

        if ($filtros['reporte'] !== '' && $reporte['tipo_reporte'] !== $filtros['reporte']) {
            return false;
        }

        if ($filtros['tipo'] !== '' && $reporte['tipo_animal'] !== $filtros['tipo']) {
            return false;
        }

        if ($filtros['color'] !== '' && $reporte['color'] !== $filtros['color']) {
            return false;
        }

        if ($filtros['sexo'] !== '' && $reporte['sexo'] !== $filtros['sexo']) {
            return false;
        }

        if ($filtros['provincia'] !== '' && $reporte['provincia'] !== $filtros['provincia']) {
            return false;
        }

        // Palabra clave
        if ($filtros['texto'] !== '') {
            $contenido = $reporte['nombre'] . ' ' . $reporte['raza'] . ' '
                . $reporte['caracteristicas'] . ' ' . $reporte['canton'];

            if (mb_stripos($contenido, $filtros['texto']) === false) {
                return false;
            }
        }

        return true;
    }));
}

// Puntaje de coincidencia entre una perdida y una encontrada (0 a 100)
// Color 35, sexo 25, provincia 25, fecha cercana 15
function puntajeCoincidencia($a, $b)
{
    if ($a['tipo_reporte'] === $b['tipo_reporte']) {
        return 0;
    }

    if ($a['tipo_animal'] !== $b['tipo_animal']) {
        return 0;
    }

    $puntaje = 0;

    if ($a['color'] === $b['color']) {
        $puntaje += 35;
    }

    if ($a['sexo'] === $b['sexo']) {
        $puntaje += 25;
    } elseif ($a['sexo'] === 'Desconocido' || $b['sexo'] === 'Desconocido') {
        $puntaje += 10;
    }

    if ($a['provincia'] === $b['provincia']) {
        $puntaje += 25;
    }

    // Diferencia en días
    $dias = abs(strtotime($a['fecha_evento']) - strtotime($b['fecha_evento'])) / 86400;

    if ($dias <= 15) {
        $puntaje += 15;
    }

    return $puntaje;
}

// Busca las posibles coincidencias de un reporte
function buscarCoincidencias($reporte, $todos, $minimo = 60)
{
    $coincidencias = [];

    foreach ($todos as $otro) {
        $puntaje = puntajeCoincidencia($reporte, $otro);

        if ($puntaje >= $minimo) {
            $otro['puntaje'] = $puntaje;
            $coincidencias[] = $otro;
        }
    }

    usort($coincidencias, function ($x, $y) {
        return $y['puntaje'] <=> $x['puntaje'];
    });

    return $coincidencias;
}

// Ícono de cada animal (mientras no hay fotos)
function iconoAnimal($tipo)
{
    $iconos = [
        'Perro' => '🐶',
        'Gato' => '🐱',
        'Conejo' => '🐰',
        'Ave' => '🦜',
    ];

    return $iconos[$tipo] ?? '🐾';
}

// Fecha en formato dd/mm/aaaa
function formatearFecha($fecha)
{
    return date('d/m/Y', strtotime($fecha));
}
