<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('oms', function (Blueprint $t) {
            $t->id();
            $t->string('sigla');
            $t->string('nome')->nullable();
            $t->string('cidade');
            $t->string('uf', 2)->nullable();
            $t->text('cabecalho')->nullable(); // uma linha por linha do cabeçalho
            $t->timestamps();
        });

        Schema::create('pessoas', function (Blueprint $t) {
            $t->id();
            $t->string('nome');
            $t->string('guerra')->nullable();
            $t->string('posto')->nullable();
            $t->string('tipo')->default('militar'); // militar | civil
            $t->string('cargo')->nullable();
            $t->string('secao')->nullable();
            $t->foreignId('om_id')->nullable()->constrained('oms')->nullOnDelete();
            $t->json('habs')->nullable(); // designações: aut (autoridade instauradora), sdt (sindicante)
            $t->timestamps();
        });

        Schema::create('sindicancias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('om_id')->constrained('oms');
            $t->string('ptipo')->default('Sind');
            $t->string('numero');
            $t->string('nup');
            $t->string('secao');
            $t->string('data');            // data da portaria (Y-m-d)
            $t->string('receb')->nullable(); // data de recebimento (Y-m-d)
            $t->string('assunto');
            $t->text('objeto')->nullable();
            $t->boolean('objeto_auto')->default(true);
            $t->longText('texto')->nullable();
            $t->boolean('texto_auto')->default(true);
            $t->foreignId('aut_id')->constrained('pessoas');
            $t->foreignId('sdt_id')->constrained('pessoas');
            $t->timestamps();
        });

        // Pessoas por função no processo (sdos = sindicados, tst = testemunhas, ofe = ofendidos)
        Schema::create('participantes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sindicancia_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pessoa_id')->constrained('pessoas');
            $t->string('funcao');
            $t->unsignedInteger('ordem')->default(0);
        });

        Schema::create('anexos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sindicancia_id')->constrained()->cascadeOnDelete();
            $t->string('nome');          // nome que aparece na portaria
            $t->string('nome_original');
            $t->string('caminho');       // relativo a storage/app/private
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('tamanho')->default(0);
            $t->string('hash', 64)->nullable();
            $t->unsignedInteger('ordem')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anexos');
        Schema::dropIfExists('participantes');
        Schema::dropIfExists('sindicancias');
        Schema::dropIfExists('pessoas');
        Schema::dropIfExists('oms');
    }
};
