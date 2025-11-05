<?php

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../';
    
    // Convertir namespace a ruta de archivo
    $class = str_replace('\\', '/', $class);
    
    // Mapear namespaces a directorios
    if (strpos($class, 'App/') === 0) {
        $file = $baseDir . str_replace('App/', 'app/', $class) . '.php';
    } elseif (strpos($class, 'Infra/') === 0) {
        $file = $baseDir . str_replace('Infra/', 'infra/', $class) . '.php';
    } else {
        return;
    }
    
    if (file_exists($file)) {
        require_once $file;
    }
});

