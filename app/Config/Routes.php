<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static fn () => redirect()->to('/tickets'));

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('tickets', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Tickets::index');
    $routes->get('new', 'Tickets::new');
    $routes->post('/', 'Tickets::create');
    $routes->get('(:num)', 'Tickets::show/$1');
    $routes->post('(:num)/comments', 'Tickets::addComment/$1');
    $routes->post('(:num)/update', 'Tickets::update/$1', ['filter' => ['auth', 'agent']]);
});