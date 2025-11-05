<?php

function base_url($path = '')
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = dirname($_SERVER['SCRIPT_NAME']);
    
    // Si estamos en la raíz, no agregar el path base
    if ($basePath === '/' || $basePath === '\\') {
        $basePath = '';
    }
    
    $url = $protocol . '://' . $host . $basePath;
    
    if ($path) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}

function url($path)
{
    return base_url($path);
}

