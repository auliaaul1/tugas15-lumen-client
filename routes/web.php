<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () {
    return redirect('/login');
});

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->group(['middleware' => 'auth.session'], function () use ($router) {
    $router->get('/items', 'ItemController@index');
    $router->get('/items/create', 'ItemController@create');
    $router->post('/items', 'ItemController@store');
    $router->get('/items/{id}', 'ItemController@show');
    $router->get('/items/{id}/edit', 'ItemController@edit');
    $router->post('/items/{id}', 'ItemController@update');
    $router->post('/items/{id}/delete', 'ItemController@destroy');
});
