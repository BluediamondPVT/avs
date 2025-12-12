<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Frontend Routes
$routes->get('/', 'Frontend::index');
$routes->get('about', 'Frontend::about');
$routes->get('our-expertise', 'Frontend::expertise');
$routes->get('knowledge-hub', 'Frontend::knowledgeHub');
$routes->get('contact', 'Frontend::contact');

// Blog Routes (Frontend)
$routes->get('blogs', 'Frontend::blogs');
$routes->get('blog/(:num)', 'Frontend::blogDetail/$1');

// Admin Routes
$routes->get('admin/login', 'Auth::login');
$routes->post('admin/do-login', 'Auth::doLogin');
$routes->get('admin/logout', 'Auth::logout');

$routes->get('admin/blogs', 'BlogController::index');
$routes->get('admin/blogs/create', 'BlogController::create');
$routes->post('admin/blogs/store', 'BlogController::store');
$routes->get('admin/blogs/edit/(:num)', 'BlogController::edit/$1');
$routes->post('admin/blogs/update/(:num)', 'BlogController::update/$1');
$routes->get('admin/blogs/delete/(:num)', 'BlogController::delete/$1');
