<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Mostrar formulario
$routes->get('reportes/form', 'ReportesController::formulario');

// Ejercicio 1
$routes->post('reportes/superheropdf', 'ReportesController::superheroesPdf');

//Ejercicio 2
$routes->get('reportes/publishers', 'ReportesController::publishers');
$routes->post('reportes/publishersData', 'ReportesController::publishersData');


//Ejercicio 3
$routes->get('reportes/promediopeso', 'ReportesController::promedioPesoView');
$routes->post('reportes/promedioPesoPublishers', 'ReportesController::promedioPesoPorPublisherSeleccionados');


