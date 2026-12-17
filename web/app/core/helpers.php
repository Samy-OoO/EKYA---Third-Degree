<?php
// Small functions used everywhere, mostly inside views.

function config($key)
{
    global $config;
    return $config[$key] ?? null;
}

// escape text before printing it in HTML (stops XSS)
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// folder the site runs in, e.g. "" or "/sahayog/web/public"
function base_path()
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($dir, '/');
}

function url($path = '/')
{
    return base_path() . $path;
}

function asset($file)
{
    return base_path() . '/assets/' . $file;
}

function request_path()
{
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    return '/' . trim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function flash($type, $message)
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes()
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// keep form values after a validation error
function old($field, $default = '')
{
    return $_SESSION['old'][$field] ?? $default;
}

function client_ip()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
