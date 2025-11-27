<?php
// app/index.php

// Configuración de la zona horaria
date_default_timezone_set('America/Mexico_City');

// Definir la ruta base
define('APP_ROOT', dirname(__DIR__) . "/app");

// Incluir archivos de configuración
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/models/Book.php';
require_once APP_ROOT . '/models/BookDAO.php';
require_once APP_ROOT . '/controllers/BookController.php';

$controller = new BookController();

// Manejar las rutas
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Rutas disponibles
$routes = [
    '/books' => ['GET' => 'getAll', 'POST' => 'create'],
    '/books/(\d+)' => ['GET' => 'getById', 'PUT' => 'update', 'DELETE' => 'delete']
];

// Procesar la ruta
foreach ($routes as $route => $methods) {
    if (preg_match('#^' . $route . '$#', $path, $matches)) {
        $id = isset($matches[1]) ? $matches[1] : null;
        $action = $methods[$method];
       
        
        try {
            $response = $controller->$action($id);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($response);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }
}

// Si no se encuentra la ruta
http_response_code(404);
echo json_encode(['error' => 'Ruta no encontrada']);