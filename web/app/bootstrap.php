<?php
// Loaded first on every request: settings, class loading, error handling and the session.

define('APP_DIR', __DIR__);
define('STORAGE_DIR', dirname(__DIR__) . '/storage');

$config = require APP_DIR . '/config.php';
date_default_timezone_set('Asia/Kathmandu');

// load a class file from one of these folders when the class is first used
spl_autoload_register(function ($class) {
    foreach (['core', 'models', 'services', 'controllers'] as $folder) {
        $file = APP_DIR . "/$folder/$class.php";
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

require APP_DIR . '/core/helpers.php';

// errors: show while developing, log only on the real server
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');
set_exception_handler(function ($e) use ($config) {
    error_log('[' . date('c') . '] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n",
        3, STORAGE_DIR . '/logs/error.log');
    if (PHP_SAPI === 'cli') {
        echo 'Error: ' . $e->getMessage() . "\n";
        return;
    }
    http_response_code(500);
    $message = $config['debug'] ? $e->getMessage() : 'Something went wrong. Please try again.';
    require APP_DIR . '/views/errors/500.php';
});

// command line scripts do not need a session
if (PHP_SAPI === 'cli') {
    return;
}

session_start();
