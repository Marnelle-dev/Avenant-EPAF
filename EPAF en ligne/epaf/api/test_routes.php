<?php

// Script de test pour vérifier les routes Laravel
require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Simuler l'application Laravel
$app = new Application();

// Charger les routes
$routes = require 'routes/api.php';

echo "=== ROUTES DÉFINIES ===\n";
foreach ($routes as $route) {
    if (method_exists($route, 'getMethods')) {
        $methods = $route->getMethods();
        $uri = $route->uri();
        $action = $route->getActionName();
        echo "Methods: " . implode(', ', $methods) . " | URI: " . $uri . " | Action: " . $action . "\n";
    }
}

echo "\n=== RECHERCHE SPÉCIFIQUE ===\n";
foreach ($routes as $route) {
    if (method_exists($route, 'getMethods') && method_exists($route, 'uri')) {
        $uri = $route->uri();
        if (strpos($uri, 'amendements') !== false) {
            $methods = $route->getMethods();
            $action = $route->getActionName();
            echo "AMENDEMENTS - Methods: " . implode(', ', $methods) . " | URI: " . $uri . " | Action: " . $action . "\n";
        }
    }
}
?>
