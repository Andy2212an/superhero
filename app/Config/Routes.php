<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Reportes
$routes->get('/reportes/r1', 'ReporteController::getReport1');
$routes->get('/reportes/r2','ReporteController::getReport2');
$routes->get('/reportes/r3','ReporteController::getReport3');
//$routes->get('/reportes/f','ReporteController::getfiltro');

$routes->get('reportes/r4', 'ReporteController::getfiltro');
$routes->post('reportes/postf', 'ReporteController::postfiltroresultado');

// Buscador de superhéroes
$routes->get('reportes/buscar', 'ReporteController::getBuscador');
$routes->post('reportes/buscarResultado', 'ReporteController::postBuscador');
$routes->get('reportes/pdfHero/(:num)', 'ReporteController::pdfHero/$1');



