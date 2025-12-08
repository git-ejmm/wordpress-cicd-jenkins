<?php

// Archivo con errores intencionales para que PHPStan los reporte

// 1. Uso de variable no definida
$result = $a + 10;

// 2. Función con tipos mezclados
function sumBad(int $a, int $b): int {
    return $a + "texto";
}

// 3. Acceso a índice de array que puede no existir
$data = [];
echo $data['no_existe'];

// 4. Llamada a función inexistente
do_something_undefined();
