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

// $routes->get('users', [Users::class, 'index']);
// $routes->get('users/(:num)', [Users::class, 'show']);

 
$routes->get('users', [Users::class, 'getUsersByOrganization']); 
$routes->get('users/(:num)/organization', [Users::class, 'getUserInAnOrganization']); 
$routes->get('users', [Users::class, 'searchUserInAnOrganization']); 
$routes->put('users/(:num)/role', [Users::class, 'updateRole']); 

// $routes->get('roles', [Roles::class, 'index']);
// $routes->get('roles/(:num)', [Roles::class, 'show']);


// $routes->get('organization', [Organizations::class, 'index']);
// $routes->get('organization/(:num)', [Organizations::class, 'show']);


// $routes->get('attendances', [\App\Controllers\Attendances::class, 'index']);
// $routes->get('attendances/(:num)', [\App\Controllers\Attendances::class, 'show']);
$routes->post('attendances', [\App\Controllers\Attendances::class, 'add']);
$routes->get('attendances/organization', [\App\Controllers\Attendances::class, 'getAttendancesByOrganization']); 
$routes->get('attendances/event', [\App\Controllers\Attendances::class, 'getAttendancesByEvent']); 
$routes->get('attendances/student', [\App\Controllers\Attendances::class, 'getByStudentAndOrganization']); 

// $routes->get('categories', [\App\Controllers\Categories::class, 'index']);
// $routes->get('categories/(:num)', [\App\Controllers\Categories::class, 'show']);
$routes->get('categories/(:num)/organization', [\App\Controllers\Categories::class, 'getCategoriesByOrganization']); 

// $routes->get('event-importances', [\App\Controllers\EventImportances::class, 'index']);
// $routes->get('event-importances/(:num)', [\App\Controllers\EventImportances::class, 'show']);
$routes->get('event-importances/organization/(:num)', [App\Controllers\EventImportances::class, 'getEventImportancesByOrganization']);

// $routes->get('events', [\App\Controllers\Events::class, 'index']);
// $routes->get('events/(:num)', [\App\Controllers\Events::class, 'show']);
$routes->get('events/organization/(:num)', [\App\Controllers\Events::class, 'getEventsByOrganization']); 
$routes->post('events/create', [\App\Controllers\Events::class, 'createEvent']);
$routes->put('events/(:num)', [\App\Controllers\Events::class, 'update']); 
$routes->delete('events/(:num)', [\App\Controllers\Events::class, 'delete']); 

// $routes->get('legends', [\App\Controllers\Legends::class, 'index']);
// $routes->get('legends/(:num)', [\App\Controllers\Legends::class, 'show']);
$routes->get('organization/(:num)/legends', [\App\Controllers\Legends::class, 'getOrganizationLegends']); 


// $routes->get('logs', [\App\Controllers\Logs::class, 'index']);
// $routes->get('logs/(:num)', [\App\Controllers\Logs::class, 'show']);

// $routes->get('notifications', [\App\Controllers\Notifications::class, 'index']);
// $routes->get('notifications/(:num)', [\App\Controllers\Notifications::class, 'show']);
// $routes->get('notification-recipients', [\App\Controllers\NotificationRecipients::class, 'index']);
// $routes->get('notification-recipients/(:num)', [\App\Controllers\NotificationRecipients::class, 'show']);

// $routes->get('excuses', [\App\Controllers\EventExcuses::class, 'index']);
$routes->get('organizations/(:num)/excuses', [\App\Controllers\EventExcuses::class, 'getExcusesByOrganization']); 
$routes->get('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'getExcuseByStudentId']);
$routes->post('excuses', [\App\Controllers\EventExcuses::class, 'submit']); 
$routes->put('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'update']); 
$routes->patch('excuses/(:num)/status', [\App\Controllers\EventExcuses::class, 'updateStatus']); 
$routes->delete('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'delete']); 

//file handling routes
$routes->get('excuses/(:any)/file/download', [\App\Controllers\EventExcuses::class, 'downloadFile']);
$routes->get('excuses/(:any)/file/view/', [\App\Controllers\EventExcuses::class, 'viewFile']);


// $routes->get('organization/(:num)/audiences', [\App\Controllers\Audiences::class, 'index']);
// $routes->get('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'show']);
$routes->post('organization/(:num)/audiences', [\App\Controllers\Audiences::class, 'create']); 
$routes->put('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'update']);
$routes->delete('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'delete']);
