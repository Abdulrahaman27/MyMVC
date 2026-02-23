<?php
$url = isset($_GET['url']) ? $_GET['url'] : 'home/index';

$url = rtrim($url, '/');
$url = explode('/', $url);

$controllerName = ucfirst($url[0]) . 'Controller';
$methodName = isset($url[1]) ? $url[1] : 'index';

require_once(__DIR__ . '/controller/' . $controllerName . '.php');

$controller = new $controllerName();

if(method_exists($controller, $methodName)){
    $controller->$methodName();
} else {
    echo "Method not found";
}



?>