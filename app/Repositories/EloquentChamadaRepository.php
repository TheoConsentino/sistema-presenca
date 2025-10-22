<?php

namespace App\Repositories;

use App\Interfaces\ChamadaRepositoryInterface;
use App\Models\Chamada;

class EloquentChamadaRepository extends EloquentBaseRepository implements ChamadaRepositoryInterface
{
    public function __construct(Chamada $model)
    {
        parent::__construct($model);
    }

    public function findAtivaByToken(string $token): ?Chamada
    {
        return $this->model
            ->where('token', $token)
            ->where('status', 'aberta')
            ->where('expires_at', '>', now()) // Checa se não expirou
            ->first();
    }

    public function getStatusChamada(int $chamadaId): Chamada
    {
        // Carrega a chamada com os registros de presença e os dados dos alunos
        return $this->model->with(['presencas', 'presencas.aluno'])
            ->findOrFail($chamadaId);
    }
}