<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes with
| underscores in the controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'dashboard';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['dashboard'] = 'dashboard/index';

// Admin CRUD Modules
$route['panel/armada'] = 'armada/index';
$route['panel/armada/save'] = 'armada/save';
$route['panel/armada/delete/(:num)'] = 'armada/delete/$1';

$route['panel/paket'] = 'paket/index';
$route['panel/paket/save'] = 'paket/save';
$route['panel/paket/delete/(:num)'] = 'paket/delete/$1';

$route['panel/layanan'] = 'layanan/index';
$route['panel/layanan/save'] = 'layanan/save';

$route['panel/pesanan'] = 'pesanan/index';
$route['panel/pesanan/save'] = 'pesanan/save';
$route['panel/pesanan/return'] = 'pesanan/process_return';
$route['panel/pesanan/delete/(:num)'] = 'pesanan/delete/$1';

$route['panel/pelanggan'] = 'pelanggan/index';
$route['panel/pelanggan/save'] = 'pelanggan/save';
$route['panel/pelanggan/delete/(:num)'] = 'pelanggan/delete/$1';

$route['panel/pesan'] = 'pesan/index';
$route['panel/pesan/read/(:num)'] = 'pesan/mark_read/$1';
$route['panel/pesan/read-all'] = 'pesan/mark_all_read';
$route['panel/pesan/delete/(:num)'] = 'pesan/delete/$1';

$route['panel/laporan'] = 'laporan/index';
$route['panel/laporan/export'] = 'laporan/export';

$route['panel/pengaturan'] = 'pengaturan/index';
$route['panel/pengaturan/business'] = 'pengaturan/save_business';
$route['panel/pengaturan/account'] = 'pengaturan/save_account';

$route['panel/(:any)'] = 'dashboard/section/$1';

// Public REST API for Landing Page
$route['api/health'] = 'welcome/health';
$route['api/landing'] = 'api/landing';
$route['api/settings'] = 'api/settings';
$route['api/messages'] = 'api/create_message';
$route['api/services'] = 'api/services';
$route['api/cars'] = 'api/cars';
$route['api/cars/(:num)'] = 'api/car_detail/$1';
$route['api/packages'] = 'api/packages';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
