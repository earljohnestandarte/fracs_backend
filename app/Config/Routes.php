<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Users;
use App\Controllers\Roles;
use App\Controllers\Organizations;;
use App\Controllers\Auth;

/**
 * @var RouteCollection $routes
 */

// Earl: The ones commented are not to be removed but will be implemented later once admin web is done, methods are also needed to be restructured with pagination to improve performance, thank you

// $routes->get('/', 'Home::index');

//public routes
$routes->post('auth/login', [Auth::class, 'login']);

$routes->get('users', [Users::class, 'index']); 
$routes->get('users/(:num)', [Users::class, 'show']); 
$routes->get('users/search', [Users::class, 'search']); 
$routes->put('users/(:num)/role', [Users::class, 'updateRole']); 

$routes->get('roles', [Roles::class, 'index']);
$routes->get('roles/(:num)', [Roles::class, 'show']);


// $routes->get('organization', [Organization::class, 'index']);
// $routes->get('organization/(:num)', [Organization::class, 'show']);


// $routes->get('attendances', [\App\Controllers\Attendances::class, 'index']);
// $routes->get('attendances/(:num)', [\App\Controllers\Attendances::class, 'show']);
$routes->post('attendances', [\App\Controllers\Attendances::class, 'store']);
$routes->get('attendances/organization', [\App\Controllers\Attendances::class, 'indexByOrganization']); 
$routes->get('attendances/event', [\App\Controllers\Attendances::class, 'indexByEvent']); 
$routes->get('attendances/student', [\App\Controllers\Attendances::class, 'indexByStudent']);
$routes->get('attendances/student/(:num)/summary', [\App\Controllers\Attendances::class, 'summaryByStudent']);
$routes->get('attendances/student/(:num)/recent', [\App\Controllers\Attendances::class, 'recentByStudent']);
$routes->get('attendances/organization/summary', [\App\Controllers\Attendances::class, 'summaryByOrganization']);
$routes->get('attendances/organization/summary-by-program', [\App\Controllers\Attendances::class, 'summaryPerProgram']);
$routes->get('attendances/organization/summary-by-year-level', [\App\Controllers\Attendances::class, 'summaryPerYearLevel']);

// $routes->get('categories', [\App\Controllers\Categories::class, 'index']);
// $routes->get('categories/(:num)', [\App\Controllers\Categories::class, 'show']);
$routes->get('categories/organization', [\App\Controllers\Categories::class, 'indexByOrganization']); 

// $routes->get('event-importances', [\App\Controllers\EventImportances::class, 'index']);
// $routes->get('event-importances/(:num)', [\App\Controllers\EventImportances::class, 'show']);
$routes->get('event-importances/organization', [App\Controllers\EventImportances::class, 'indexByOrganization']);

// $routes->get('events', [\App\Controllers\Events::class, 'index']);
// $routes->get('events/(:num)', [\App\Controllers\Events::class, 'show']);
$routes->get('events/organization', [\App\Controllers\Events::class, 'indexByOrganization']); 
$routes->post('events/create', [\App\Controllers\Events::class, 'store']);
$routes->put('events/(:num)', [\App\Controllers\Events::class, 'update']); 
$routes->delete('events/(:num)', [\App\Controllers\Events::class, 'delete']); 

// $routes->get('legends', [\App\Controllers\Legends::class, 'index']);
// $routes->get('legends/(:num)', [\App\Controllers\Legends::class, 'show']);
$routes->get('organization/(:num)/legends', [\App\Controllers\Legends::class, 'indexByOrganization']); 


// $routes->get('logs', [\App\Controllers\Logs::class, 'index']);
// $routes->get('logs/(:num)', [\App\Controllers\Logs::class, 'show']);

// $routes->get('notifications', [\App\Controllers\Notifications::class, 'index']);
// $routes->get('notifications/(:num)', [\App\Controllers\Notifications::class, 'show']);
// $routes->get('notification-recipients', [\App\Controllers\NotificationRecipients::class, 'index']);
// $routes->get('notification-recipients/(:num)', [\App\Controllers\NotificationRecipients::class, 'show']);

// $routes->get('excuses', [\App\Controllers\EventExcuses::class, 'index']);
$routes->get('organization/excuses', [\App\Controllers\EventExcuses::class, 'indexByOrganization']); 
$routes->get('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'show']);
$routes->post('excuses', [\App\Controllers\EventExcuses::class, 'store']); 
$routes->put('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'update']); 
$routes->patch('excuses/(:num)/status', [\App\Controllers\EventExcuses::class, 'updateStatus']); 
$routes->delete('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'destroy']); 

//file handling routes
// $routes->get('excuses/(:num)/files', [\App\Controllers\EventExcuses::class, 'show']);
$routes->get('excuses/(:any)/file/download', [\App\Controllers\EventExcuses::class, 'download']);
$routes->get('excuses/(:any)/file/view', [\App\Controllers\EventExcuses::class, 'view']);


$routes->get('organization/audiences', [\App\Controllers\Audiences::class, 'index']);
// $routes->get('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'show']);
$routes->post('organization/(:num)/audiences', [\App\Controllers\Audiences::class, 'store']); 
$routes->put('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'update']);
$routes->delete('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'destroy']);
