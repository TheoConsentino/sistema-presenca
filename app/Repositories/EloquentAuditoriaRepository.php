<?php

namespace App\Repositories;

use App\Interfaces\AuditoriaRepositoryInterface;
use App\Models\AuditoriaChamada;

class EloquentAuditoriaRepository implements AuditoriaRepositoryInterface
{
    public function __construct(protected AuditoriaChamada $model)
    {
    }

    public function log(array $data): void
    {
        $this->model->create($data);
    }
}