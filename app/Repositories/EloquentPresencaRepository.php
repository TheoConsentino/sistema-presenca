<?php

namespace App\Repositories;

use App\Interfaces\PresencaRepositoryInterface;
use App\Models\Presenca;
use DateTime;

class EloquentPresencaRepository extends EloquentBaseRepository implements PresencaRepositoryInterface
{
    public function __construct(Presenca $model)
    {
        parent::__construct($model);
    }

    public function preencherAusentes(int $chamadaId, array $alunoIds): bool
    {
        $presencas = [];
        $agora = now();

        foreach ($alunoIds as $alunoId) {
            $presencas[] = [
                'chamada_id' => $chamadaId,
                'aluno_id' => $alunoId,
                'status' => 'ausente',
                'created_at' => $agora,
                'updated_at' => $agora,
            ];
        }

        // Insere todos de uma vez (mais performático)
        return $this->model->insert($presencas);
    }

    public function findByChamadaAndAluno(int $chamadaId, int $alunoId): ?Presenca
    {
        return $this->model->where('chamada_id', $chamadaId)
                            ->where('aluno_id', $alunoId)
                            ->first();
    }

    public function registrarPresenca(Presenca $presenca, DateTime $horario): bool
    {
        return $presenca->update([
            'status' => 'presente',
            'confirmado_em' => $horario,
        ]);
    }
}