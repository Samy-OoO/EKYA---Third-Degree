<?php
// Every URL of the site. Third argument = roles allowed ([] = everyone, ['*'] = any logged-in user).
$router = new Router();

$router->get('/', 'HomeController@index');
$router->get('/track', 'HomeController@track');

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->post('/logout', 'AuthController@logout', ['*']);
$router->get('/verify', 'AuthController@showVerify', ['*']);
$router->post('/verify', 'AuthController@verify', ['*']);

$router->get('/report', 'ReportController@create');

$router->get('/admin', 'AdminController@users', ['admin']);
$router->post('/admin/users/{id}', 'AdminController@updateUser', ['admin']);
$router->get('/admin/organisations', 'AdminController@organisations', ['admin']);
$router->post('/admin/organisations', 'AdminController@createOrganisation', ['admin']);
$router->post('/admin/organisations/{id}', 'AdminController@verifyOrganisation', ['admin']);

return $router;