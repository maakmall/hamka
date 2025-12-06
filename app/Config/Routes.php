<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override(fn() => view('errors/custom/404'));
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'HomeController::index');
$routes->get('test', 'HomeController::test');
$routes->post('registration', 'HomeController::registration');

$routes->group('dashboard', ['filter' => 'auth'], static function($routes) {
    $routes->get('', 'DashboardController::index');
    $routes->get('pengaturan', 'DashboardController::settings');
    $routes->put('profil', 'DashboardController::profile');
    $routes->put('user', 'DashboardController::user');
    
    $routes->get('anggota/search', 'MemberController::search');
    $routes->resource('anggota', ['controller' => 'MemberController']);
    
    $routes->get('departemen', 'DepartmentController::index');
    $routes->get('departemen/history', 'DepartmentController::history');
    $routes->get('departemen/(:segment)', 'DepartmentController::show/$1');
    $routes->post('departemen', 'DepartmentController::create');
    // $routes->put('departemen/(:segment)', 'DepartmentController::restore/$1');
    $routes->put('departemen/(:segment)', 'DepartmentController::update/$1');
    $routes->delete('departemen/(:segment)', 'DepartmentController::delete/$1');
    
    $routes->resource('jabatan', ['controller' => 'PositionController', 'except' => 'show']);
    
    $routes->get('periode', 'PeriodController::index');
    $routes->get('periode/(:segment)', 'PeriodController::show/$1');
    $routes->post('periode', 'PeriodController::create');
    $routes->put('periode/(:segment)', 'PeriodController::update/$1');

    $routes->resource('kepengurusan', [
        'controller' => 'ManagementController',
        'except' => 'show'
    ]);
    
    $routes->get('oprek', 'RecruitmentController::index');
    $routes->get('oprek/(:segment)', 'RecruitmentController::show/$1');
    $routes->post('oprek', 'RecruitmentController::create');
    $routes->put('oprek/(:segment)', 'RecruitmentController::update/$1');
    
    $routes->get('pendaftaran/seleksi', 'RegistrationController::selection');
    $routes->resource('pendaftaran', [
        'controller' => 'RegistrationController',
        'except' => 'delete',
    ]);

    $routes->resource('galeri', [
        'controller' => 'GalleryController',
        'except' => 'show',
    ]);
});

$routes->group('', ['filter' => 'logged_in'], static function($routes) {
    $routes->get('login', 'AuthController::index');
    $routes->post('login', 'AuthController::login');
});

$routes->get('logout', 'AuthController::logout');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
