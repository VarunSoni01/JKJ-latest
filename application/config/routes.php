<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
// $route['default_controller'] = 'User/index';


$route['default_controller'] = 'User/showUserDashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['campaigns'] = 'User/showCampaignsList';
$route['campaign/(:any)'] = 'User/showCampaign/$1';
$route['user-authorised'] = 'User/userAuthorised';
$route['api/get-campaigns'] = 'User/getCampaigns';
$route['api/check-user-status'] = 'User/checkUserStatus';
$route['api/get-campaign-images/(:any)'] = 'User/getCampaignImages/$1';

$route['admin'] = 'Admin/index';
$route['admin/dashboard'] = 'Admin/dashboard';

// PhonePe API routes
$route['api/phonepe/initiate'] = 'Phonepe/initiate';
$route['api/phonepe/callback'] = 'Phonepe/callback';
$route['api/phonepe/verify/(:any)'] = 'Phonepe/verify/$1';
$route['api/phonepe/status/(:any)'] = 'Phonepe/status/$1';

$route['plans'] = 'User/showPlans';


$route['validate-user'] = 'User/validateUserToken';
$route['update-user-token'] = 'User/updateUserToken';

// OTP routes for old subscribers
$route['api/send-otp'] = 'User/sendOtpToOldSubscriber';
$route['api/resend-otp'] = 'User/resendOtpToOldSubscriber';
$route['api/verify-otp'] = 'User/verifyOtpForOldSubscriber';

$route['admin/api/add-campaign'] = 'Admin/addCampaign';
$route['admin/api/get-campaigns'] = 'Admin/getCampaigns';
$route['admin/api/get-campaign-images/(:any)'] = 'Admin/getCampaignImages/$1';
$route['admin/api/update-campaign-status'] = 'Admin/updateCampaignStatus';
$route['admin/api/delete-campaign-image/(:any)'] = 'Admin/deleteCampaignImage/$1';
$route['admin/api/delete-campaign/(:any)'] = 'Admin/deleteCampaign/$1';
$route['admin/api/get-users'] = 'Admin/getUsers';
$route['admin/api/toggle-user-status'] = 'Admin/toggleUserStatus';
$route['admin/api/delete-user/(:any)'] = 'Admin/deleteUser/$1';
$route['admin/api/add-users'] = 'Admin/addUsers';
$route['api/get-payments'] = 'Admin/getPayments';

$route['user/logout'] = 'User/logout';


$route['testing'] = 'User/testing';
