<?php

namespace Config;

$routes = Services::routes();

// Cargar rutas del sistema primero
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Configuración del router
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true); // Permite que cualquier controlador/método público funcione automáticamente

/**
 * --------------------------------------------------------------------
 * Filtros opcionales para todas las rutas CRUD
 * --------------------------------------------------------------------
 * Este ejemplo asume que tienes un filtro 'auth' en Config/Filters.php
 * que protege rutas que requieren login.
 */
$authFilter = ['filter' => 'auth'];

/**
 * --------------------------------------------------------------------
 * Rutas explícitas con filtros
 * --------------------------------------------------------------------
 */
$routes->get('/', 'Home::index');

$routes->group('', function ($routes) use ($authFilter) {
    // Tasks CRUD
    $routes->get('tasks', 'Tasks::index', $authFilter);
    $routes->get('tasks/new', 'Tasks::new', $authFilter);
    $routes->post('tasks', 'Tasks::create', $authFilter);
    $routes->get('tasks/(:num)', 'Tasks::show/$1', $authFilter);
    $routes->get('tasks/(:num)/edit', 'Tasks::edit/$1', $authFilter);
    $routes->post('tasks/(:num)/update', 'Tasks::update/$1', $authFilter);
    $routes->get('tasks/(:num)/delete', 'Tasks::delete/$1', $authFilter);

    // Users CRUD
    $routes->get('users', 'Users::index', $authFilter);
    $routes->get('users/new', 'Users::new', $authFilter);
    $routes->post('users', 'Users::create', $authFilter);
    $routes->get('users/(:num)', 'Users::show/$1', $authFilter);
    $routes->get('users/(:num)/edit', 'Users::edit/$1', $authFilter);
    $routes->post('users/(:num)/update', 'Users::update/$1', $authFilter);
    $routes->get('users/(:num)/delete', 'Users::delete/$1', $authFilter);
});

/**
 * --------------------------------------------------------------------
 * Rutas por entorno
 * --------------------------------------------------------------------
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
} // llave cerrada
