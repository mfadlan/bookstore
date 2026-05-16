protected $routeMiddleware = [
    // ... existing middleware
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'user'  => \App\Http\Middleware\UserMiddleware::class,
];