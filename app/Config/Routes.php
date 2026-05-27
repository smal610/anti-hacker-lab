<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Timeline::index');
$routes->get('timeline', 'Timeline::index');
$routes->post('timeline/submitVulnerable', 'Timeline::submitVulnerable');
$routes->post('timeline/submitSecure', 'Timeline::submitSecure');