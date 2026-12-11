<?php

use App\Controllers\MahasiswaController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/mahasiswa', 'MahasiswaController::index');
$routes->get('/mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
$routes->post('/mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');
$routes->get('/dashboard', 'Dashboard::index');
