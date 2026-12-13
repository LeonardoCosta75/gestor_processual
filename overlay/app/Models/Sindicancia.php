<?php

namespace App\Models;

use App\Support\Textos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Sindicancia extends Model
{
    protected $table = 'sindicancias';
    protected $guarded = [];
    protected $casts = ['objeto_auto' => 'boolean', 'texto_auto' => 'boolean'];

    public function om()
    {
        return $this->belongsTo(Om::class);
    }

    public function aut()
    {
        return $this->belongsTo(Pessoa::class, 'aut_id');
    }

    public function sdt()
    {
        return $this->belongsTo(Pessoa::class, 'sdt_id');
    }

    public function pessoas()
    {
        return $this->belongsToMany(Pessoa::class, 'participantes')->withPivot('funcao', 'ordem');
    }

    public function anexos()
    {
        return $this->hasMany(Anexo::class)->orderBy('ordem')->orderBy('id');
    }

    /** Pessoas de uma função (sdos, tst, ofe), na ordem cadastrada. */
    public function daFuncao(string $funcao)
    {
        return $this->pessoas->filter(fn($p) => $p->pivot->funcao === $funcao)->sortBy('pivot.ordem')->values();
    }

    public function definirPessoas(array $porFuncao): void
    {
        $this->pessoas()->detach();
        foreach ($porFuncao as $funcao => $ids) {
            foreach (array_values(array_unique($ids)) as $i => $id) {
                $this->pessoas()->attach($id, ['funcao' => $funcao, 'ordem' => $i]);
            }
        }
        $this->unsetRelation('pessoas');
    }

    public function numeroCompleto(): string
    {
        return Textos::portariaNum($this->toArray(), $this->om?->toArray());
    }

    public function apagarTudo(): void
    {
        Storage::disk('local')->deleteDirectory('anexos/' . $this->id);
        $this->delete();
    }
}
