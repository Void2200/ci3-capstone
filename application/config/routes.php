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
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['dashboard'] = 'dashboard/index';
$route['categories'] = 'categories/index';
$route['categories/create'] = 'categories/create';
$route['categories/edit/(:num)'] = 'categories/edit/$1';
$route['categories/delete/(:num)'] = 'categories/delete/$1';
$route['suppliers'] = 'suppliers/index';
$route['suppliers/create'] = 'suppliers/create';
$route['suppliers/edit/(:num)'] = 'suppliers/edit/$1';
$route['suppliers/delete/(:num)'] = 'suppliers/delete/$1';
$route['products'] = 'products/index';
$route['products/create'] = 'products/create';
$route['products/edit/(:num)'] = 'products/edit/$1';
$route['products/view/(:num)'] = 'products/view/$1';
$route['products/delete/(:num)'] = 'products/delete/$1';
$route['branches'] = 'branches/index';
$route['branches/create'] = 'branches/create';
$route['branches/edit/(:num)'] = 'branches/edit/$1';
$route['branches/delete/(:num)'] = 'branches/delete/$1';
$route['warehouses'] = 'warehouses/index';
$route['warehouses/create'] = 'warehouses/create';
$route['warehouses/edit/(:num)'] = 'warehouses/edit/$1';
$route['warehouses/delete/(:num)'] = 'warehouses/delete/$1';
$route['product_batches'] = 'product_batches/index';
$route['product_batches/create'] = 'product_batches/create';
$route['product_batches/edit/(:num)'] = 'product_batches/edit/$1';
$route['product_batches/delete/(:num)'] = 'product_batches/delete/$1';
$route['inventory/warehouse'] = 'inventory/warehouse_inventory';
$route['inventory/branch'] = 'inventory/branch_inventory';
$route['inventory/receive'] = 'inventory/receive_stock';
$route['inventory/transfer'] = 'inventory/transfer_stock';
$route['pos'] = 'pos/index';
$route['pos/addToCart'] = 'pos/addToCart';
$route['pos/removeItem/(:num)'] = 'pos/removeItem/$1';
$route['pos/checkout'] = 'pos/checkout';
$route['pos/scanBarcode'] = 'pos/scanBarcode';
$route['reports'] = 'reports/index';
$route['reports/daily_sales'] = 'reports/daily_sales';
$route['reports/inventory_report'] = 'reports/inventory_report';
$route['reports/low_stock'] = 'reports/low_stock';
$route['reports/shift_report'] = 'reports/shift_report';