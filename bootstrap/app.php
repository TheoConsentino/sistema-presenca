<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middlewares são registrados aqui
    })
    ->withProviders([ // <-- ESTE É O LOCAL CORRETO
        // Os providers padrão (App, Auth, Event, Route) 
        // geralmente já são auto-carregados ou listados aqui.
        
        // Adicione o nosso Service Provider:
        App\Providers\RepositoryServiceProvider::class,

    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
