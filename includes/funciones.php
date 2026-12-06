
<?php

/**
 * Escapa texto para mostrarlo de forma segura en HTML.
 *
 * @param mixed $texto Texto que se desea mostrar.
 * @return string Texto escapado.
 */
function escapar($texto)
{

    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
