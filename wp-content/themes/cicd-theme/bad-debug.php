<?php

// Ejemplo de código inseguro para laboratorio (NO usar en producción)

// Uso directo de $_GET sin validar
$name = $_GET['name'];

// Conversión sospechosa
$age = $_GET['age'];
$age = $age + 1;

// Uso de eval con entrada de usuario (muy inseguro)
if (isset($_GET['cmd'])) {
    eval($_GET['cmd']);
}

// Función mal definida
function addNumbers($a, $b) {
    return $a + "texto"; // mezcla int con string
}
