<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Controller\IndexController;
use App\Controller\AuthController;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
$config = require __DIR__ . '/../config/hybridauth.php';

$dispatcher = FastRoute\simpleDispatcher(function(FastRoute\RouteCollector $r) {
    $r->addRoute('GET', '/', [IndexController::class, 'index']);
    // 어떤 소셜 서비스든 AuthController의 login 메소드로 보낸다!
    $r->addRoute('GET', '/auth/login/{provider}', [App\Controller\AuthController::class, 'login']);
});

// 3. 요청 정보 분석
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

if (false !== $pos = strpos($uri, '?')) {
    $uri = substr($uri, 0, $pos);
}
$uri = rawurldecode($uri);

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

// 4. Dispatch (실행)
switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        die("404 Not Found");
    case FastRoute\Dispatcher::FOUND:
        $handler = $routeInfo[1]; // [App\Controller\AuthController, 'login']
        $vars = $routeInfo[2];    // ['provider' => 'Kakao']

        $controllerName = $handler[0];
        $methodName = $handler[1];

        // 인자 없이 생성하고, 추출된 'provider' 변수만 메소드에 전달
        $controller = new $controllerName(); 
        $provider = $vars['provider'] ?? null;
        $controller->$methodName($provider);
        break;
}
