<?php

namespace Database\Seeders;

use App\Models\Om;
use App\Models\Pessoa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Dados FICTÍCIOS só para experimentar. Só roda se ainda não houver nenhuma OM. */
    public function run(): void
    {
        if (Om::count() > 0) {
            return;
        }
        $om = Om::create([
            'sigla' => 'OM Ex', 'nome' => 'Organização Militar Exemplo', 'cidade' => 'Brasília', 'uf' => 'DF',
            'cabecalho' => "MINISTÉRIO DA DEFESA\nEXÉRCITO BRASILEIRO\nORGANIZAÇÃO MILITAR EXEMPLO",
        ]);
        Pessoa::create(['nome' => 'FULANO DE TAL', 'guerra' => 'FULANO', 'posto' => 'Cel', 'tipo' => 'militar', 'cargo' => 'Comandante da OM Exemplo', 'om_id' => $om->id, 'habs' => ['aut']]);
        Pessoa::create(['nome' => 'BELTRANO DA SILVA', 'guerra' => 'BELTRANO', 'posto' => 'S Ten', 'tipo' => 'militar', 'om_id' => $om->id, 'habs' => ['sdt']]);
        Pessoa::create(['nome' => 'CICRANO DE SOUZA', 'guerra' => 'CICRANO', 'posto' => 'Sd', 'tipo' => 'militar', 'secao' => 'Seção Exemplo', 'om_id' => $om->id, 'habs' => []]);
    }
}
