<?php
/**
 * INS3064 - Week 11 - Exercises B & C: Front Controller & Router
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$pdo = getMvcPdo();
$controller = new ProductController($pdo);

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $controller->list();
        break;
    case 'detail':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $controller->detail($id);
        break;
    default:
        $controller->notFound();
        break;
}
