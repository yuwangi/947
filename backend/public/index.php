<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\Controllers\AuthController;
use App\Controllers\DataController;

require __DIR__ . '/../vendor/autoload.php';

// Eloquent Setup
$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => getenv('DB_HOST') ?: 'db',
    'database'  => getenv('DB_NAME') ?: 'game_db',
    'username'  => getenv('DB_USER') ?: 'user',
    'password'  => getenv('DB_PASS') ?: 'user_password',
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$app = AppFactory::create();

// Middleware: Add JSON parsing and CORS
$app->addBodyParsingMiddleware();
$app->add(function ($request, $handler) {
    $response = $handler->handle($request);
    return $response
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
});

// Options route for CORS preflight
$app->options('/{routes:.+}', function ($request, $response, $args) {
    return $response;
});

// API Routes
$app->group('/api', function ($group) {
    $group->post('/register', [AuthController::class, 'register']);
    $group->post('/login', [AuthController::class, 'login']);
    
    // Protected Routes (Mocking Middleware for simplicity in this step, will implement actual middleware check inside controller or separate class)
    $group->post('/receive', [DataController::class, 'receive']);
    $group->get('/data', [DataController::class, 'list']);
});

$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write("Game Receiver API Running");
    return $response;
});

$app->run();
