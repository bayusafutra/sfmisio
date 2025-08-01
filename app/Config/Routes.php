<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/sfm-survey-hje', 'Home::index_survey_hje', ['as' => 'index_hje']);