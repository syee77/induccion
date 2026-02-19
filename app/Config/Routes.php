<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->get('api/centros-educativos', 'CentrosEducativos::index');

$routes->post('api/centros-educativos', 'CentrosEducativos::store');


$routes->get('api/docentes', 'Docentes::index');

$routes->get('api/docentes/buscar/(:any)', 'Docentes::buscarPorCedula/$1');

// Rutas para estudiantes
$routes->get('estudiantes', 'Estudiantes::index');                           // Listar todos
$routes->get('estudiantes/(:any)', 'Estudiantes::buscarPorIdentificacion/$1'); // Buscar por identificación
$routes->post('estudiantes', 'Estudiantes::crear');                          // Crear nuevo estudiante
$routes->delete('estudiantes/(:num)', 'Estudiantes::eliminar/$1');
$routes->put('estudiantes/(:any)', 'Estudiantes::actualizar/$1');

// 

$routes->get('docentes', 'Docentes::index');
$routes->get('docentes/(:any)', 'Docentes::buscarPorCedula/$1');
$routes->post('docentes', 'Docentes::crear');

$routes->put('docentes/(:any)', 'Docentes::actualizar/$1');


$routes->get('api/centroseducativos/(:num)/docentes', 'CentrosEducativos::docentesPorCentro/$1');

