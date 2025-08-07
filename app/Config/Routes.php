<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('test-db', 'Auth::testDb');
$routes->get('/', 'Home::sign_in', ['as' => 'sign_in']);
$routes->post('/register', 'Auth::register', ['as' => 'register']);
$routes->get('/sign-up', 'Home::sign_up', ['as' => 'sign_up']);
// $routes->match(['get', 'post'], 'register', 'Auth::register', ['as' => 'register']);
$routes->get('/sfm-dashboard', 'Home::index_dashboard', ['as' => 'index_dashboard']);
$routes->get('/sfm-survey-hje', 'Home::index_survey_hje', ['as' => 'index_hje']);
$routes->get('/sfm-list-brand', 'Home::list_brand', ['as' => 'list_brand']);
$routes->get('/sfm-list-outlet', 'Home::list_outlet', ['as' => 'list_outlet']);