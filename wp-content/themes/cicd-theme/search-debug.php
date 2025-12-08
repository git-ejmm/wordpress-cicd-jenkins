<?php
/* 
 * Endpoint de prueba para CI/CD y seguridad.
 * Simula un buscador vulnerable a XSS reflejado y SQL Injection.
 */

$term = isset($_GET['term']) ? $_GET['term'] : '';

/* Ejemplo de mal uso de entrada en SQL (no ejecutar en produccion).
 * Nota: En este lab no ejecutamos la consulta, solo la mostramos para demostracion.
 */
$sql = "SELECT * FROM wp_posts WHERE post_title LIKE '%" . $term . "%'";

/* Ejemplo de salida vulnerable a XSS: se imprime el parametro sin sanitizar. */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Buscador inseguro de pruebas</title>
</head>
<body>
<h1>Buscador inseguro (demo CI/CD)</h1>

<form method="GET">
    <label>Termino de busqueda:</label>
    <input type="text" name="term" value="<?php echo $term; ?>">
    <button type="submit">Buscar</button>
</form>

<h2>Resultado simulado</h2>
<p>Buscando: <?php echo $term; ?></p>

<h2>Consulta SQL construida (no ejecutada)</h2>
<pre><?php echo $sql; ?></pre>
</body>
</html>
