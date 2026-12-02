<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->set404Override(static fn () => view('errors/custom/404'));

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
