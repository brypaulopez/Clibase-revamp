<?php
// ============================================
// CUSTOM ERROR HANDLER
// ============================================
// METHOD 2: Custom 404 Page Handler
// Custom 404 handler
function handle404() {
    http_response_code(404);
    include dirname(__DIR__) . '/pages/404.php';
    exit();
}

// Check if current page exists
function checkPageExists($page) {
    $pages_dir = dirname(__DIR__) . '/pages/';
    $page_file = $pages_dir . $page . '.php';
    
    if (!file_exists($page_file)) {
        handle404();
    }
}

// Use this on each page
if ($_SERVER['REQUEST_URI'] !== '/' && !file_exists($_SERVER['DOCUMENT_ROOT'] . $_SERVER['SCRIPT_NAME'])) {
    handle404();
}
?>