<?php
/* Template mínimo para validar despliegue CI/CD */
get_header();
?>
<h1>WordPress CI/CD con Jenkins y Docker</h1>
<p>Tema: CICD Theme</p>

<hr>

<h2>Demo de seguridad del tema</h2>
<ul>
    <li>
        <a href="/wp-content/themes/cicd-theme/search-debug.php">
            Buscador inseguro (XSS reflejado)
        </a>
    </li>
    <li>
        <a href="/wp-content/themes/cicd-theme/search-ssti-debug.php">
            Consola de debug vulnerable (SSTI / eval)
        </a>
    </li>
    <li>
        <a href="/wp-content/themes/cicd-theme/phpstan-demo-bad.php">
            Archivo con errores intencionales (PHPStan demo)
        </a>
    </li>
</ul>

<?php
get_footer();
?>

