<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('test-db', 'Auth::testDb');
$routes->post('/register', 'Auth::register', ['as' => 'register']);
$routes->get('/sign-up', 'Home::sign_up', ['as' => 'sign_up']);
$routes->get('/', 'Home::sign_in', ['as' => 'sign_in']);
$routes->post('/login', 'Auth::login', ['as' => 'login']);
$routes->get('/logout', 'Auth::logout', ['as' => 'logout']);
$routes->get('/sfm-dashboard', 'Home::index_dashboard', ['as' => 'index_dashboard']);
$routes->get('/sfm-dashboard/hje', 'Home::dashboard_hje/retail', ['as' => 'dashboard_hje']);
$routes->get('/sfm-dashboard/hje-grosir', 'Home::dashboard_hje/grosir', ['as' => 'dashboard_hje_grosir']);
$routes->get('/sfm-survey-hje', 'Home::index_survey_hje', ['as' => 'index_hje']);
$routes->get('/sfm-list-brand', 'Home::list_brand', ['as' => 'list_brand']);
$routes->get('/sfm-list-outlet', 'Home::list_outlet', ['as' => 'list_outlet']);
$routes->get('/sfm-export-hje', 'File::export_template_hje', ['as' => 'export_template_hje']);
$routes->post('/sfm-import-hje', 'File::import_template_hje', ['as' => 'import_template_hje']);
$routes->post('/sfm-import-hje/grosir', 'File::import_template_hje_grosir', ['as' => 'import_template_hje_grosir']);
$routes->get('/sfm-export-hje/hasil', 'File::export_hasil_survey', ['as' => 'export_hasil_survey']);

