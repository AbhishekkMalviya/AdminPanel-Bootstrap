<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('auth/login', 'Auth::login');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/login', 'Auth::attemptLogin');
$routes->post('auth/register', 'Auth::attemptRegister');
$routes->get('auth/logout', 'Auth::logout');

// UI Routes
$routes->get('ui/buttons', 'Ui::buttons');
$routes->get('ui/alerts', 'Ui::alerts');
$routes->get('ui/cards', 'Ui::cards');
$routes->get('ui/forms', 'Ui::forms');
$routes->get('ui/typography', 'Ui::typography');

// Other Pages
$routes->get('icons', 'Dashboard::icons');
$routes->get('sample', 'Dashboard::sample');

// Default route
$routes->get('/', 'Dashboard::index');