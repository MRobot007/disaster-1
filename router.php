<?php
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// Serve static files if they exist
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Route to API if URI starts with /api
if (strpos($uri, '/api') === 0) {
    return false;
}

// Otherwise, serve the React app's index.html
include __DIR__ . '/index.html';
