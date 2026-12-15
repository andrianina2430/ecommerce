<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

foreach (glob(__DIR__ . '/../app/models/*.php') as $f)      { require_once $f; }
foreach (glob(__DIR__ . '/../app/controllers/*.php') as $f) { require_once $f; }

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::route('/', 'home_action');

Flight::start();

Flight::route('/categorie/@id:[0-9]+', 'categorie_action');