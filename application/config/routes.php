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

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Register and Login Part In Auth 
$route['default_controller']    = 'Auth/register';
$route['register']              = 'Auth/register';
$route["register_save"]         = 'Auth/register_save';
$route['login']                 = 'Auth/login';
$route['login_check']           = 'Auth/login_check';
$route["logout"]                = 'Auth/logout';
$route['forgot']                = 'Auth/forgot';
$route['auth/send_otp']         = 'Auth/send_otp';
$route['verify_otp']            = 'Auth/verify_otp';
$route['auth/check_otp']        = 'Auth/check_otp';
$route['new_password']          = 'Auth/new_password';
$route['auth/save_new_password'] ='Auth/save_new_password';

// 
$route['staff']='Staff';
$route['user']='User';
$route['admin']='Admin';

// Users master 
$route['systemusers'] = 'SystemUsers/index';
$route['systemusers/add'] = 'SystemUsers/add';
$route['systemusers/edit/(:num)'] = 'SystemUsers/edit/$1';
$route['systemusers/store'] = 'SystemUsers/store';
$route['systemusers/update'] = 'SystemUsers/update';
$route['systemusers/delete/(:num)'] = 'SystemUsers/delete/$1';
$route['systemusers/getEditModal'] = 'SystemUsers/getEditModal';
// $route['']='';
// $route['']='';

// Profile Master
$route['admin/profile'] = 'Profile/admin';
$route['staff/profile'] = 'Profile/staff';
$route['user/profile']  = 'Profile/user';
$route['profile/update'] = 'Profile/update';
$route['profile/remove_photo'] = 'Profile/remove_photo';

// Departments Master
$route['departments'] = 'Departments/index';
$route['departments/edit/(:num)'] = 'Departments/edit/$1';
$route['departments/store'] = 'Departments/store';
$route['departments/update'] = 'Departments/update';
$route['departments/delete/(:num)'] = 'Departments/delete/$1';
$route['departments/add']='Departments/add';

// Employees master
$route['employees'] = 'Employees/index';
$route['employees/add'] = 'Employees/add';
$route['employees/edit/(:num)'] = 'Employees/edit/$1';
$route['employees/store'] = 'Employees/store';
$route['employees/update'] = 'Employees/update';
$route['employees/delete/(:num)'] = 'Employees/delete/$1';
$route['employees/getStates/(:num)'] = 'Employees/getStates/$1';
$route['employees/getCities/(:num)'] = 'Employees/getCities/$1';
$route['employees/filter'] = 'Employees/filter';

//Locations master
$route['locations'] = 'Locations/index';
$route['locations/country/save'] = 'Locations/saveCountry';
$route['locations/country/update'] = 'Locations/updateCountry';
$route['locations/country/delete/(:num)'] = 'Locations/deleteCountry/$1';

$route['locations/state/save'] = 'Locations/saveState';
$route['locations/state/update'] = 'Locations/updateState';
$route['locations/state/delete/(:num)']   = 'Locations/deleteState/$1';
$route['locations/getStates/(:num)'] = 'locations/getStates/$1';

$route['locations/city/save'] = 'Locations/saveCity';
$route['locations/city/update'] = 'Locations/updateCity';
$route['locations/city/delete/(:num)']    = 'Locations/deleteCity/$1';

// locations Reports (joins example)
$route['join/inner'] = 'LocationReports/inner';
$route['join/left']  = 'LocationReports/left';
$route['join/no_states']='LocationReports/no_states';
$route['join/stateCount']='LocationReports/state_count';
$route['join/cityCount']='LocationReports/city_count';
$route['join/filterCity']='LocationReports/filter_city';

//Districts
$route['districts']='Districts/index';
$route['districts/add']='Districts/add';
$route['districts/edit/(:num)']='Districts/edit/$1';
$route['districts/update']='Districts/update';
$route['districts/delete/(:num)']='Districts/delete/$1';

// Camps Route
$route['camptypes/list']='CampTypes/index';
$route['camptypes/add']='CampTypes/add';
$route['camptypes/store']='CampTypes/store';
$route['camptypes/edit/(:num)']='CampTypes/edit/$1';
$route['camptypes/update']='CampTypes/update';
$route['camptypes/delete/(:num)']='CampTypes/delete/$1';

// Patients Master
$route['patients/list']='Patients/index';
$route['patients/add']='Patients/add';
$route['patients/store']='Patients/store';
$route['patients/edit/(:num)']='Patients/edit/$1';
$route['patients/update']='Patients/update';
$route['patients/delete/(:num)']='Patients/delete/$1';
$route['patients/toggle_status/(:num)'] = 'Patients/toggle_status/$1';
$route['patients/edit_by_visit']='Patients/edit_by_visit';
//camp_events
$route['camp-events/add']='CampEvents/add';
$route['camp-events/store']='CampEvents/store';


$route['screening-general/add']   = 'ScreeningGeneral/add';
$route['screening-general/store'] = 'ScreeningGeneral/store';
$route['screening-lab/add']='ScreeningLab/add';
$route['screening-lab/store']='ScreeningLab/store';
$route['reports']='Reports/index';
$route['reports/view']='Reports/view';