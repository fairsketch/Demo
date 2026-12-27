<?php

namespace Config;

$routes = Services::routes();

//every public method of a controller is a url: keep helper methods private

//team members page: list, add/edit modal, delete
$routes->get('demo', 'Demo::index', ['namespace' => 'Demo\Module\Controllers']);
$routes->get('demo/(:any)', 'Demo::$1', ['namespace' => 'Demo\Module\Controllers']);
$routes->post('demo/(:any)', 'Demo::$1', ['namespace' => 'Demo\Module\Controllers']);

//Settings > Plugins > Demo (admin)
$routes->get('demo_settings', 'Demo_settings::index', ['namespace' => 'Demo\Module\Controllers']);
$routes->get('demo_settings/(:any)', 'Demo_settings::$1', ['namespace' => 'Demo\Module\Controllers']);
$routes->post('demo_settings/(:any)', 'Demo_settings::$1', ['namespace' => 'Demo\Module\Controllers']);
