<?php
spl_autoload_register(function ($clase) {
    $directorios = ['models/', 'controllers/'];
    foreach ($directorios as $dir) {
        $archivo = $dir . $clase . '.php';
        if (file_exists($archivo)) {
            require_once $archivo;
        }
    }
});