<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'CvController::index');
$routes->get('/about', 'CvController::about');
$routes->get('/edu', 'CvController::edu');
$routes->get('/exp', 'CvController::exp');
$routes->get('/skills', 'CvController::skills');
