<?php

protected $routeMiddleware = [
    // middleware bawaan laravel
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

    // role middleware
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
