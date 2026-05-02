<?php
require_once __DIR__ . '/config/config.php';
$route = $_GET['route'] ?? '';
$router = new Router($route);
$router->dispatch();
