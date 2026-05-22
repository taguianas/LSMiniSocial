<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'guest']);

$routes->match(['GET', 'POST'], 'sign-up', 'AuthController::signUp', ['filter' => 'guest']);
$routes->match(['GET', 'POST'], 'sign-in', 'AuthController::signIn', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->get('home', 'FeedController::index', ['filter' => 'auth']);
$routes->match(['GET', 'POST'], 'post/create', 'PostController::create', ['filter' => 'auth']);
$routes->match(['GET', 'POST'], 'post/edit/(:num)', 'PostController::edit/$1', ['filter' => 'auth']);
$routes->post('post/delete/(:num)', 'PostController::delete/$1', ['filter' => 'auth']);
$routes->match(['GET', 'POST'], 'profile', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('profile/delete', 'ProfileController::deleteAccount', ['filter' => 'auth']);

$routes->get('posts', 'Api\PostsController::index', ['filter' => 'auth']);
$routes->post('posts', 'Api\PostsController::create', ['filter' => 'auth']);
$routes->get('posts/(:num)', 'Api\PostsController::show/$1', ['filter' => 'auth']);
$routes->put('posts/(:num)', 'Api\PostsController::update/$1', ['filter' => 'auth']);
$routes->delete('posts/(:num)', 'Api\PostsController::delete/$1', ['filter' => 'auth']);
$routes->post('posts/(:num)/like', 'Api\LikesController::create/$1', ['filter' => 'auth']);
$routes->delete('posts/(:num)/like', 'Api\LikesController::delete/$1', ['filter' => 'auth']);
$routes->get('posts/(:num)/comments', 'Api\CommentsController::index/$1', ['filter' => 'auth']);
$routes->post('posts/(:num)/comments', 'Api\CommentsController::create/$1', ['filter' => 'auth']);
$routes->delete('comments/(:num)', 'Api\CommentsController::delete/$1', ['filter' => 'auth']);
$routes->post('ai/improve', 'Api\AiController::improve', ['filter' => 'auth']);
