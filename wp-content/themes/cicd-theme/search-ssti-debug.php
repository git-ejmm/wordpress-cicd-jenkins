<?php
/**
 * search-ssti-debug.php
 * Advanced Search Debug Console (Internal Use Only)
 *
 * Simulated vulnerability: SSTI → arbitrary PHP execution via eval()
 */

//if (!defined('WP_DEBUG_DISPLAY') || !WP_DEBUG_DISPLAY) {
//    http_response_code(403);
//    die('Access denied.');
//}

// Debug guard mal configurado: en tu entorno dev tendrás WP_DEBUG_DISPLAY activo,
// por lo que la “protección” queda deshabilitada allí.

if (isset($_GET['q'])) {
    $query = $_GET['q'];

    $template = 'Search query: %s | Results: %d | Processed in %.3f sec';
    $results_count = strlen($query);
    $exec_time = 0.001 + (strlen($query) * 0.0001);

    $output = @sprintf($template, $query, $results_count, $exec_time);

    // Punto crítico: eval sobre contenido controlado por el usuario
    eval("echo \"$output\";");
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head><title>WP Search Debug Console</title></head>
    <body>
        <h2>🔍 WordPress Search Debug (SSTI)</h2>
        <form method="GET">
            <input type="text" name="q" placeholder="Enter search query" required>
            <button type="submit">Debug Search</button>
        </form>
        <small style="color:gray">⚠️ DO NOT EXPOSE IN PRODUCTION</small>
    </body>
    </html>
    <?php
}
