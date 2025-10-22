<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// 1. Importar todas as Interfaces e Repositórios
use App\Interfaces;
use App\Repositories;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind de Usuário
        $this->app->bind(
            Interfaces\UserRepositoryInterface::class,
            Repositories\EloquentUserRepository::class
        );

        // Bind de Turma
        $this->app->bind(
            Interfaces\TurmaRepositoryInterface::class,
            Repositories\EloquentTurmaRepository::class
        );

        // Bind de Chamada
        $this->app->bind(
            Interfaces\ChamadaRepositoryInterface::class,
            Repositories\EloquentChamadaRepository::class
        );

        // Bind de Presença
        $this->app->bind(
            Interfaces\PresencaRepositoryInterface::class,
            Repositories\EloquentPresencaRepository::class
        );

        // Bind de Auditoria
        $this->app->bind(
            Interfaces\AuditoriaRepositoryInterface::class,
            Repositories\EloquentAuditoriaRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}