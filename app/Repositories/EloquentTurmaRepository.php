<?php

namespace App\Repositories;

use App\Interfaces\TurmaRepositoryInterface;
use App\Models\Turma;
use Illuminate\Support\Collection;

class EloquentTurmaRepository extends EloquentBaseRepository implements TurmaRepositoryInterface
{
    public function __construct(Turma $model)
    {
        parent::__construct($model);
    }

    public function findByProfessor(int $professorId): Collection
    {
        return $this->model->where('professor_id', $professorId)
                            ->orderBy('nome')
                            ->get();
    }

    public function findAlunosByTurma(int $turmaId): Collection
    {
        $turma = $this->find($turmaId);
        if ($turma) {
            // Usamos o relacionamento definido no Model
            return $turma->alunos()->orderBy('name')->get();
        }
        return collect(); // Retorna coleção vazia se a turma não existir
    }
}