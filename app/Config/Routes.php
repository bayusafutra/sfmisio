<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/signup', 'Home::sign_up', ['as' => 'sign_up']);
$routes->get('/', 'Home::sign_in', ['as' => 'sign_in']);
$routes->post('/login', 'Auth::login', ['as' => 'login']);
$routes->post('/register', 'Auth::register', ['as' => 'register']);
$routes->get('/logout', 'Auth::logout', ['as' => 'logout']);
$routes->get('get-brands-by-kategori', 'Home::getBrandByKategori', ['filter' => 'auth']);
$routes->get('get-areas-by-regional', 'Home::getAreasByRegional', ['filter' => 'auth']);
$routes->get('/get_area_by_regional', 'Home::getAreaByRegional', ['filter' => 'auth']);

$routes->group('HO', ['filter' => 'role:HO,REG'], function($routes) {
    // **********
    // SURVEY HJE
    // **********
    $routes->get('sfm-dashboard', 'Home::index_dashboard', ['as' => 'index_dashboard', 'filter' => 'auth']);
    $routes->get('sfm-dashboard-hje', 'Home::dashboard_hje/retail', ['as' => 'dashboard_hje', 'filter' => 'auth']);
    $routes->get('sfm-dashboard-hje-grosir', 'Home::dashboard_hje/grosir', ['as' => 'dashboard_hje_grosir', 'filter' => 'auth']);
    $routes->get('sfm-survey-hje', 'Home::index_survey_hje', ['as' => 'index_hje', 'filter' => 'auth']);
    $routes->get('sfm-list-brand', 'Home::list_brand', ['as' => 'list_brand', 'filter' => 'auth']);
    $routes->get('sfm-list-outlet', 'Home::list_outlet', ['as' => 'list_outlet', 'filter' => 'auth']);
    $routes->get('sfm-export-hje', 'File::export_template_hje', ['as' => 'export_template_hje', 'filter' => 'auth']);
    $routes->post('sfm-import-hje', 'File::import_template_hje', ['as' => 'import_template_hje', 'filter' => 'auth']);
    $routes->post('sfm-import-hje-grosir', 'File::import_template_hje_grosir', ['as' => 'import_template_hje_grosir', 'filter' => 'auth']);
    $routes->post('sfm-import-hje-hb', 'File::import_template_hje_hb', ['as' => 'import_template_hje_hb', 'filter' => 'auth']);
    $routes->get('sfm-export-hje-hasil', 'File::export_hasil_survey', ['as' => 'export_hasil_survey', 'filter' => 'auth']);
    $routes->post('sfm-save-brand', 'Home::add_brand', ['as' => 'add_brand', 'filter' => 'auth']);

    // ******************
    // SURVEY MARKET SIZE
    // ******************
    $routes->get('sfm-dashboard-marketsize', 'Home::dashboard_marketsize', ['as' => 'dashboard_marketsize', 'filter' => 'auth']);
    $routes->get('sfm-survey-marketsize', 'Home::index_survey_marketsize', ['as' => 'index_marketsize', 'filter' => 'auth']);
    $routes->get('sfm-export-marketsize', 'File::export_template_marketsize', ['as' => 'export_template_marketsize', 'filter' => 'auth']);
    $routes->post('sfm-import-marketsize', 'File::import_template_marketsize', ['as' => 'import_template_marketsize', 'filter' => 'auth']);

    // ******************
    // SEGMENTASI HARGA
    // ******************
    $routes->get('sfm-sementasi-harga', 'Home::segmentasi_harga', ['as' => 'segmentasi_harga', 'filter' => 'auth']);
});




