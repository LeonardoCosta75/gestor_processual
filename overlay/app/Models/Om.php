<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Om extends Model
{
    protected $table = 'oms';
    protected $guarded = [];

    public function rotulo(): string
    {
        return $this->sigla . ($this->nome ? ' · ' . $this->nome : '');
    }
}
