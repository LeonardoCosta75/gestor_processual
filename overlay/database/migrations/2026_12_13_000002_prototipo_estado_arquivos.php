<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabelas da primeira versão simplificada (substituída pelo protótipo completo).
        foreach (['anexos', 'participantes', 'sindicancias', 'pessoas', 'oms'] as $t) {
            Schema::dropIfExists($t);
        }

        // Todos os dados do sistema (pessoas, OMs, processos e peças) em um único registro JSON.
        Schema::create('estado', function (Blueprint $t) {
            $t->id();
            $t->longText('json');
            $t->timestamps();
        });

        // Arquivos anexados (o conteúdo fica em storage/app/private/anexos).
        Schema::create('arquivos', function (Blueprint $t) {
            $t->id();
            $t->string('nome_original');
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('tamanho')->default(0);
            $t->string('hash', 64)->nullable();
            $t->string('caminho');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arquivos');
        Schema::dropIfExists('estado');
    }
};
