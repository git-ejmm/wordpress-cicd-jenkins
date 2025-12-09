<?php

declare(strict_types=1);

/**
 * Archivo corregido para demostrar código sin errores de PHPStan.
 */

$a = 10;
$result = $a + 10;

function sumGood(int $a, int $b): int
{
    return $a + $b;
}

$total = sumGood(3, 4);

$data  = ['existe' => 'ok'];
$valor = $data['existe'];

echo "<p>Resultado: {$result}</p>";
echo "<p>Total: {$total}</p>";
echo "<p>Valor: {$valor}</p>";
