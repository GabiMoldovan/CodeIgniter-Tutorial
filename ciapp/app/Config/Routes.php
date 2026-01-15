<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->group("", ["filter" => "auth"], static function ($routes) {
    $routes->get("set-password", "Password::set");
    $routes->post("set-password", "Password::update");
});

$routes->get('articles/', 'Articles::index');
$routes->get('articles/(:num)', 'Articles::show/$1');
$routes->get('articles/new', 'Articles::new', ["as" => "articles.new"]);
$routes->post('articles', 'Articles::create');
$routes->get('articles/(:num)/edit', 'Articles::edit/$1');
$routes->get('articles/(:num)/delete', 'Articles::confirmDelete/$1');
$routes->post('articles/(:num)/delete', 'Articles::delete/$1');
$routes->post('articles/(:num)', 'Articles::update/$1');
$routes->get("articles/(:num)/image/edit", "Article\Image::new/$1");
$routes->post("articles/(:num)/image/create", "Article\Image::create/$1");
$routes->get("articles/(:num)/image", "Article\Image::get/$1");
$routes->post("articles/(:num)/image/delete", "Article\Image::delete/$1");

$routes->get('massageAppointments', 'MassageAppointments::index');
$routes->post('massageAppointments', 'MassageAppointments::create');
$routes->post('massageAppointments/(:num)/update', 'MassageAppointments::update/$1');


service('auth')->routes($routes);


// $routes->resource('articles', ["placeholder" => "(:num)"]);