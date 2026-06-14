<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/Database/Database.php';
require_once __DIR__ . '/Repositories/AuthRepository.php';
require_once __DIR__ . '/Repositories/VenteRepository.php';
require_once __DIR__ . '/Services/AuthService.php';
require_once __DIR__ . '/Services/VenteService.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/VenteController.php';
require_once __DIR__ . '/Middleware/AuthMiddleware.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$routes = require __DIR__ . '/routes/api.php';

foreach ($routes as [$routeMethod, $routePath, $controllerClass, $action, $requiresAuth]) {
  $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
  $pattern = '#^' . $pattern . '$#';

  if ($method === $routeMethod && preg_match($pattern, $uri, $matches)) {
    $authUser = null;
    if ($requiresAuth) {
      $authUser = AuthMiddleware::handle();
    }

    $id         = isset($matches[1]) ? (int) $matches[1] : null;
    $controller = new $controllerClass();

    if ($id !== null) {
      $controller->$action($id, $authUser);
    } else {
      $controller->$action($authUser);
    }
    exit;
  }
}

http_response_code(404);
echo json_encode(['error' => 'Route introuvable']);
