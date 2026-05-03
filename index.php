<?php
ob_start(); // Previene errores de cabeceras ya enviadas[cite: 1]
session_start();
require_once 'autoload.php';

$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'Publicacion';
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';
$controllerClass = 'Controller' . ucfirst($controllerName);

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    if (isset($_GET['id'])) {
        $controller->$action($_GET['id']);
    } else {
        $controller->$action();
    }
} else {
    echo "<h1>Error 404: Controlador no encontrado</h1>";
}

ob_end_flush();