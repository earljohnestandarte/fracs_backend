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


//User related routes || should modify frontend payload to send organizationId as query param  
$routes->get('users', [Users::class, 'getUsersByOrganization']); //controller should be modified to accept query params(?organizationId={orgId}) || replaces /users/organization/{id} status || done
$routes->get('users/organization', [Users::class, 'getUserInAnOrganization']); //controller should be modified to accept query params({userId}?organizationId={orgId) || replaces /users/{id}/organization/{id} || done
$routes->get('users/search', [Users::class, 'searchUserInAnOrganization']); //controller should be modified to accept query params(search?query=..) || replaces /users/search || done
$routes->put('users/(:num)/role', [Users::class, 'updateRole']); 

// $routes->get('roles', [Roles::class, 'index']);
// $routes->get('roles/(:num)', [Roles::class, 'show']);


// $routes->get('organizations', [Organizations::class, 'index']);
// $routes->get('organizations/(:num)', [Organizations::class, 'show']);

// Ryle: These routes should be modified to accept query params instead of url params 
// $routes->get('attendances', [\App\Controllers\Attendances::class, 'index']);
// $routes->get('attendances/(:num)', [\App\Controllers\Attendances::class, 'show']);
$routes->post('attendances', [\App\Controllers\Attendances::class, 'add']);
$routes->get('attendances', [\App\Controllers\Attendances::class, 'getAttendancesByOrganization']); //controller should be modified to accept query params(?organizationId={orgId}) || replaces /attendances/organization/{id} || done
$routes->get('attendances', [\App\Controllers\Attendances::class, 'getAttendancesByEvent']); //controller should be modified to accept query params(?organizationId={orgId}&eventId={eventId}) || replaces /attendances/organization/{id}/event/{id} || done
$routes->get('attendances', [\App\Controllers\Attendances::class, 'getByStudentAndOrganization']); ////controller should be modified to accept query params(?studentId={id}&organizationId={orgId}) || replaces /attendances/organization || done

// Ryle: These routes should be modified to accept query params instead of url params 
// $routes->get('categories', [\App\Controllers\Categories::class, 'index']);
// $routes->get('categories/(:num)', [\App\Controllers\Categories::class, 'show']);
$routes->get('categories/(:num)/organization', [\App\Controllers\Categories::class, 'getCategoriesByOrganization']); // replaces /categories/organization/{id}||

// $routes->get('event-importances', [\App\Controllers\EventImportances::class, 'index']);
// $routes->get('event-importances/(:num)', [\App\Controllers\EventImportances::class, 'show']);
$routes->get('event-importances/organization/(:num)', [App\Controllers\EventImportances::class, 'getEventImportancesByOrganization']);

// $routes->get('events', [\App\Controllers\Events::class, 'index']);
// $routes->get('events/(:num)', [\App\Controllers\Events::class, 'show']);
$routes->get('events/organization/(:num)', [\App\Controllers\Events::class, 'getEventsByOrganization']);
$routes->post('events/create', [\App\Controllers\Events::class, 'createEvent']); 
$routes->put('events/(:num)', [\App\Controllers\Events::class, 'update']);
$routes->delete('events/(:num)', [\App\Controllers\Events::class, 'delete']);

// Ryle: These routes should be modified to accept query params instead of url params 
// $routes->get('legends', [\App\Controllers\Legends::class, 'index']);
// $routes->get('legends/(:num)', [\App\Controllers\Legends::class, 'show']);
$routes->get('organization/(:num)/legends', [\App\Controllers\Legends::class, 'getOrganizationLegends']); // done


// $routes->get('logs', [\App\Controllers\Logs::class, 'index']);
// $routes->get('logs/(:num)', [\App\Controllers\Logs::class, 'show']);

// $routes->get('notifications', [\App\Controllers\Notifications::class, 'index']);
// $routes->get('notifications/(:num)', [\App\Controllers\Notifications::class, 'show']);
// $routes->get('notification-recipients', [\App\Controllers\NotificationRecipients::class, 'index']);
// $routes->get('notification-recipients/(:num)', [\App\Controllers\NotificationRecipients::class, 'show']);

// $routes->get('excuses', [\App\Controllers\EventExcuses::class, 'index']);
$routes->get('organizations/(:num)/excuses', [\App\Controllers\EventExcuses::class, 'getExcusesByOrganization']); // replaces excuses/organization/(:num)
$routes->get('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'getExcuseByStudentId']);
$routes->post('excuses', [\App\Controllers\EventExcuses::class, 'submit']); // replaces /excuses/submit
$routes->put('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'update']); //replaces excuses/update/(:num)
$routes->patch('excuses/(:num)/status', [\App\Controllers\EventExcuses::class, 'updateStatus']); // replaces excuses/(:num)
$routes->delete('excuses/(:num)', [\App\Controllers\EventExcuses::class, 'delete']);

// Ryle: These routes should be modified to accept query params instead of url params 
//file handling routes
$routes->get('excuses/(:any)/file/download', [\App\Controllers\EventExcuses::class, 'downloadFile']);
$routes->get('excuses/(:any)/file/view/', [\App\Controllers\EventExcuses::class, 'viewFile']);


// Ryle: These routes should be modified to accept query params instead of url params 
// $routes->get('organization/(:num)/audiences', [\App\Controllers\Audiences::class, 'index']); // replaces organization/audiences
// $routes->get('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'show']); //organization/(:num)/audiences
$routes->post('organization/(:num)/audiences', [\App\Controllers\Audiences::class, 'create']);
$routes->put('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'update']);
$routes->delete('organization/(:num)/audiences/(:num)', [\App\Controllers\Audiences::class, 'delete']);
