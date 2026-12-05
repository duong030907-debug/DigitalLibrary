<?php
// Get the current path without any query string parameters (e.g., ?id=1)
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Check if the user is at the root URL ('/' or '/index.php')
if ($requestPath === '/' || $requestPath === '/index.php') {
    header('Location: /books/index.php');
    exit;
}
