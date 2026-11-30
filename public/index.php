<?php
define('ROOT', dirname(__DIR__));

spl_autoload_register(function ($class) {
    if (strpos($class, 'App\\') !== 0) return;
    $file = ROOT . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});
require ROOT . '/app/helpers.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

$r = new App\Core\Router();
$r->add('GET',  '/',                       'TweetController@timeline');
$r->add('POST', '/tweets',                 'TweetController@store');
$r->add('POST', '/tweets/{id}/delete',     'TweetController@destroy');
$r->add('GET',  '/login',                  'AuthController@showLogin');
$r->add('POST', '/login',                  'AuthController@login');
$r->add('GET',  '/register',               'AuthController@showRegister');
$r->add('POST', '/register',               'AuthController@register');
$r->add('POST', '/logout',                 'AuthController@logout');
$r->add('GET',  '/people',                 'UserController@people');
$r->add('GET',  '/u/{username}',           'UserController@profile');
$r->add('POST', '/u/{username}/follow',    'UserController@follow');
$r->add('POST', '/u/{username}/unfollow',  'UserController@unfollow');

$r->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
