<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.

$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

/* Custom URLs */
// $routes->match(["get", "post"], "login", "Home::p/login");
$routes->group('',['filter' => 'authuser'], function ($routes) {    
    $routes->get('login' , 'Home::p/login');
    $routes->get('forgot-password' , 'Home::p/forgot_password');
    //$routes->get('signup' , 'Home::p/signup');
});

//$routes->get('privacy' , 'Home::privacyPolicy');
//$routes->get('tos' , 'Home::termsNCondition');

$routes->get('recover-your-password' , 'Home::p/recover-your-password');
//$routes->get('error/(:any)' , 'Home::error/$1');
//$routes->get('success/(:any)' , 'Home::success/$1');

$routes->get('logout' , 'Authenticate::logout');

$routes->group('',['filter' => 'AlreadyLoggedIn'], function ($routes) {    

    $routes->get('domains' , 'Dashboard::domains');
    $routes->get('emails'  , 'Dashboard::emails');
    $routes->get('profile'  , 'Dashboard::profile');
    
    //$routes->get('settings' , 'Accounts::index');
    //$routes->get('integrations' , 'Accounts::integrations');
    $routes->get('agency' , 'Accounts::agency');
    // $routes->get('tutorials' , 'Accounts::tutorials');
    // $routes->get('leads/(:any)' , 'Accounts::leads/$1');
    // $routes->get('leads' , 'Accounts::leads');
    // $routes->get('lead/show-user-response/(:any)/(:any)' , 'Accounts::showUserQuestionResponses/$1/$2');
    // $routes->get('reseller-rights' , 'Accounts::resellerAccess');
    $routes->get('domain-selling'  , 'Dashboard::domain_selling');
    $routes->get('dfy-store' , 'Accounts::dfyStore');
    $routes->get('reseller' , 'Accounts::reseller');
    $routes->get('domain-details'  , 'Dashboard::get_domain_details');
    $routes->get('white-label'  , 'Dashboard::whitelabel');
    //$routes->get('your-bonuses' , 'Accounts::bonusPage');

    // $routes->get('oto1-bonuses' , 'Accounts::oto1Bonus');
    // $routes->get('oto2-bonuses' , 'Accounts::oto2Bonus');
    // $routes->get('oto3-bonuses' , 'Accounts::oto3Bonus');
    // $routes->get('oto4-bonuses' , 'Accounts::oto4Bonus');

});



//Admin
$routes->group('',['filter' => 'AdminLoggedIn'], function ($routes) {

    $routes->get('admin' , 'Admin::index');
    $routes->get('users' , 'Admin::users_list');
});

//$routes->get('users/domains' , 'Users::index');

//$routes->get('embed/(:any)' , 'Embed::embedCode/$1');
// $routes->get('embed-code/preview/(:any)' , 'Embed::preview/$1'); //old
//$routes->get('embed-code/preview/(:any)' , 'Embed::bothPreview/$1');
// $routes->get('shared/(:any)' , 'Embed::shared/$1'); //old
//$routes->get('shared/(:any)' , 'Embed::sharedSinglePage/$1');
//$routes->get('testimonials/(:any)' , 'Embed::showTestimonials/$1');






/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
