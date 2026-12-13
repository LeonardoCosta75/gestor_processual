<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    protected $table = 'pessoas';
    protected $guarded = [];
    protected $casts = ['habs' => 'array'];

    public function om()
    {
        return $this->belongsTo(Om::class);
    }

    public function tem(string $hab): bool
    {
        return in_array($hab, $this->habs ?? [], true);
    }

    public function rotulo(): string
    {
        return trim(($this->posto ? $this->posto . ' ' : '') . mb_strtoupper($this->nome, 'UTF-8'));
    }
}
