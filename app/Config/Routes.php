<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Login
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');
$routes->get('forgot', 'Auth::forgot');

// Articles
$routes->get('add', 'Articles::add');
$routes->post('create', 'Articles::create');
$routes->get('post', 'Articles::post');
$routes->get('article/(:num)', 'Articles::article/$1');
$routes->get('edit/(:num)', 'Articles::edit/$1');
$routes->post('edit/(:num)', 'Articles::update/$1');
$routes->post('delete/(:num)', 'Articles::delete/$1');

// Search
$routes->get('search', 'Articles::search');

$routes->get('subscribe', 'Auth::subscribe');
$routes->post('subscribe', 'Auth::subscribe');