<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprestimo extends Model
{
    protected $fillable = ['equipamento_id', 'nome_requerente', 'data_emprestimo', 'data_devolucao'];
    protected $casts = [
        'data_emprestimo' => 'datetime',
        'data_devolucao' => 'datetime',
    ];

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }
}