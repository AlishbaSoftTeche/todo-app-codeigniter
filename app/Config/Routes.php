<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Todo::index');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('doLogin', 'Auth::doLogin');
$routes->get('register', 'Auth::register');
$routes->post('doRegister', 'Auth::doRegister');
$routes->get('logout', 'Auth::logout');

// Todo
$routes->get('todo', 'Todo::index');
$routes->post('todo/add', 'Todo::add');
$routes->post('todo/toggle', 'Todo::toggle');
$routes->post('todo/delete', 'Todo::delete');
