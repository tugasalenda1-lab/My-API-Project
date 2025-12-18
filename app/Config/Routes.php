<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->resource('tasks', ['controller' => 'TaskController']);
$routes->get('my-tasks', function() {
    return view('task_view');
});
