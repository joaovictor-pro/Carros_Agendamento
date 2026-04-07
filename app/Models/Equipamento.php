<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipamento extends Model
{
    protected $fillable = ['nome', 'descricao', 'status'];

    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }

    public function emprestimoAtivo()
    {
        return $this->emprestimos()->whereNull('data_devolucao')->first();
    }
}