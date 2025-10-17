<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('task', 'Tasks::index');
$routes->get('migrate', 'Migrate::index');
$routes->get('task/show/(:num)', 'Tasks::show/$1');
$routes->get('tasks', 'Tasks::index');
$routes->get('tasks/new', 'Tasks::new');
$routes->post('tasks/create', 'Tasks::create');
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->post('tasks/update/(:num)', 'Tasks::update/$1');
$routes->get('tasks/show/(:num)', 'Tasks::show/$1');
$routes->get('tasks/form', 'Tasks::form');
$routes->get('tasks/delete/(:num)', 'Tasks::delete/$1');
$routes->post('tasks/delete/(:num)', 'Tasks::delete/$1');
$routes->get('tasks', 'Tasks::index');
$routes->get('signup', 'Signup::new');
$routes->get('/signup', 'Signup::new', ['filter' => 'guest']);
$routes->post('{locale}/signup/create', 'Signup::create', ['filter' => 'guest']);
$routes->post('signup/create', 'Signup::create');
$routes->get('{locale}signup/success', 'Signup::success');  
$routes->get('/login', 'Login::new', ['filter' => 'guest']);
$routes->post('login/create', 'Login::create');
$routes->get('login/showLogoutMessage', 'Login::showLogoutMessage');
$routes->get('/logout', 'Login::delete');  
$routes->get('admin/users', 'Admin\Users::index');
$routes->get('admin/users/new', 'Admin\Users::new');
$routes->post('admin/users/create', 'Admin\Users::create');
$routes->get('admin/users/edit/(:num)', 'Admin\Users::edit/$1');
$routes->post('admin/users/update/(:num)', 'Admin\Users::update/$1');
$routes->get('admin/users/show/(:num)', 'Admin\Users::show/$1');
$routes->get('admin/users/delete/(:num)', 'Admin\Users::delete/$1');
$routes->post('admin/users/delete/(:num)', 'Admin\Users::delete/$1');
$routes->get('email/test', 'Home::testEmail');
$routes->get('home/testemail', 'Home::testEmail');
$routes->get('signup/activate/(:any)', 'Signup::activate/$1');
$routes->get('password/forgot', 'Password::forgot');
$routes->post('password/processforgot', 'Password::processForgot');
$routes->get('password/reset/(:any)', 'Password::reset/$1');
$routes->post('password/processreset/(:any)', 'Password::processReset/$1');
$routes->get('password/resetsent', 'Password::resetSent');
$routes->get('password/resetsuccess', 'Password::resetSuccess');
$routes->get('profile/show', 'Profile::show');
$routes->get('profile/edit', 'Profile::edit');
$routes->post('profile/update', 'Profile::update');
$routes->get('profile/editpassword', 'Profile::editPassword');
$routes->post('profile/updatepassword', 'Profile::updatePassword');
$routes->get('profile/authenticate', 'Profile::authenticate');
$routes->post('profile/processauthenticate', 'Profile::processAuthenticate');
$routes->get('profileimage/edit', 'Profileimage::edit');
$routes->post('profileimage/update', 'Profileimage::update');
$routes->get('profile/image', 'Profile::image');
$routes->get('profileimage/delete', 'Profileimage::delete');
$routes->post('profileimage/delete', 'Profileimage::delete');
$routes->get('tasks/search', 'Tasks::search'); 



$routes->group('{locale}', ['filter' => 'guest'], function($routes) {
	$routes->get('signup', 'Signup::new');
	$routes->post('signup/create', 'Signup::create');
	$routes->get('signup/success', 'Signup::success');
	$routes->get('signup/activate/(:alphanum)', 'Signup::activate/$1');
    $routes->get('login', 'Login::new');
    $routes->post('login/create', 'Login::create');
    $routes->get('password/forgot', 'Password::forgot');
    $routes->post('password/processforgot', 'Password::processForgot');
    $routes->get('password/resetsent', 'Password::resetSent');
    $routes->get('password/reset/(:alphanum)', 'Password::reset/$1');
    $routes->post('password/processreset/(:alphanum)', 'Password::processReset/$1');
    $routes->get('password/resetsuccess', 'Password::resetSuccess');
});

$routes->get('/logout', 'Login::delete');
$routes->get('([a-z]{2})', 'Home::index/$1');






