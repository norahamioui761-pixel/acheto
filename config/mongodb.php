<?php
require_once __DIR__ . '/../vendor/autoload.php';

$uri = getenv('MONGODB_URI');

// ila kankhdmo f local w env.php howa li fih l'URI:
// $uri = $uri ?: (require __DIR__ . '/env.php')['MONGODB_URI'] ?? null;

if (!$uri) {
    throw new RuntimeException('MONGODB_URI manquante');
}

$mongoClient = new MongoDB\Client($uri);
