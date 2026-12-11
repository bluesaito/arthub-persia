<?php
/**
 * نقطه ورود برنامه — تمام درخواست‌ها از اینجا عبور می‌کنند
 */
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/core/Router.php';

$router = new Router();

// ---------- صفحات عمومی ----------
$router->get('/',        'HomeController@index');
$router->get('/search',  'HomeController@search');
$router->get('/sitemap.xml', 'HomeController@sitemap');
$router->get('/guide',       'HomeController@guide');

// ---------- احراز هویت ----------
$router->get('/register',  'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/login',     'AuthController@showLogin');
$router->post('/login',    'AuthController@login');
$router->get('/logout',    'AuthController@logout');

// ---------- ورود با اکانت ----------
$router->get('/auth/google',              'SocialAuthController@google');
$router->get('/auth/google/callback',     'SocialAuthController@googleCallback');
$router->get('/auth/x',                   'SocialAuthController@x');
$router->get('/auth/x/callback',          'SocialAuthController@xCallback');
$router->get('/auth/instagram',           'SocialAuthController@instagram');
$router->get('/auth/instagram/callback',  'SocialAuthController@instagramCallback');
$router->get('/auth/telegram/callback',   'SocialAuthController@telegramCallback');

// ---------- تنظیمات حساب (مشترک بین مشتری و آرتیست) ----------
$router->get('/account',        'AccountController@edit');
$router->post('/account/avatar','AccountController@updateAvatar');
$router->post('/account/profile','AccountController@updateProfile');
$router->post('/account/password','AccountController@updatePassword');

// ---------- پنل آرتیست (نیازمند ورود) — باید قبل از /artist/{id} ثبت شوند ----------
$router->get('/artist/dashboard',        'ArtistController@dashboard');
$router->get('/artist/profile/edit',     'ArtistController@editProfile');
$router->post('/artist/profile/edit',    'ArtistController@updateProfile');
$router->post('/artist/commission-status','ArtistController@updateCommissionStatus');
$router->get('/artist/portfolio/add',    'ArtistController@addPortfolioForm');
$router->post('/artist/portfolio/add',   'ArtistController@storePortfolio');
$router->post('/artist/portfolio/{id}/delete', 'ArtistController@deletePortfolio');

// ---------- پروفایل عمومی آرتیست (مسیر عمومی/داینامیک — باید آخرِ گروه /artist ثبت شود) ----------
$router->get('/artist/{id}', 'ArtistController@show');

// ---------- سفارش‌ها ----------
$router->get('/orders',                 'OrderController@myOrders');
$router->get('/order/new/{artistId}',   'OrderController@newOrderForm');
$router->post('/order/new/{artistId}',  'OrderController@createOrder');
$router->get('/order/{id}',             'OrderController@show');
$router->post('/order/{id}/status',     'OrderController@updateStatus');

// ---------- پرداخت (زرین‌پال) ----------
$router->post('/order/{id}/pay',  'PaymentController@initiate');
$router->get('/payment/callback', 'PaymentController@callback');

// ---------- نظرات ----------
$router->post('/order/{id}/review', 'ReviewController@store');

// ---------- پیام‌ها ----------
$router->get('/messages',              'MessageController@inbox');
$router->get('/messages/{userId}',     'MessageController@thread');
$router->post('/messages/{userId}',    'MessageController@send');

// ---------- پنل ادمین ----------
$router->get('/admin',                     'AdminController@dashboard');
$router->get('/admin/users',               'AdminController@users');
$router->post('/admin/users/{id}/status',  'AdminController@updateUserStatus');
$router->get('/admin/orders',              'AdminController@orders');
$router->post('/admin/orders/{id}/status', 'AdminController@forceOrderStatus');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
