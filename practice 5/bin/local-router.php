<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/') {
    header('Location: /delivery.php');
    return true;
}
$static = [
    '/style.css' => 'text/css',
    '/confirm.js' => 'application/javascript',
    '/contacts.html' => 'text/html',
    '/delivery.html' => 'text/html',
];
if (isset($static[$path])) {
    header('Content-Type: ' . $static[$path] . '; charset=UTF-8');
    readfile(dirname(__DIR__) . '/html' . $path);
    return true;
}
return false;
