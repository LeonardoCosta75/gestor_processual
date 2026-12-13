<?php

namespace App\Http\Controllers;

use App\Models\Anexo;
use App\Models\Sindicancia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnexoController extends Controller
{
    public function store(Request $r, Sindicancia $sindicancia)
    {
        $d = $r->validate([
            'arquivos' => 'required|array', 'arquivos.*' => 'file|mimes:' . config('sindicancia.anexos_ext') . '|max:' . config('sindicancia.anexos_max_kb'),
            'nomes' => 'array', 'nomes.*' => 'nullable|string|max:255',
        ], ['required' => 'Escolha ao menos um arquivo.', 'mimes' => 'Anexos devem ser PDF, JPG ou PNG.', 'max' => 'Arquivo grande demais.']);
        $ultimo = null;
        foreach ($r->file('arquivos') as $i => $arq) {
            $ultimo = Anexo::guardar($sindicancia, $arq, $d['nomes'][$i] ?? null);
        }
        return redirect()->route('sindicancias.show', [$sindicancia, 'p' => 'anexo-' . $ultimo->id])->with('ok', 'Anexo(s) guardado(s) no disco.');
    }

    public function update(Request $r, Anexo $anexo)
    {
        $d = $r->validate(['nome' => 'required|string|max:255'], ['required' => 'Informe o nome do anexo.']);
        $anexo->update(['nome' => trim($d['nome'])]);
        return redirect()->route('sindicancias.show', [$anexo->sindicancia_id, 'p' => 'anexo-' . $anexo->id])->with('ok', 'Nome atualizado.');
    }

    public function mover(Request $r, Anexo $anexo)
    {
        $lista = $anexo->sindicancia->anexos()->get()->values();
        $i = $lista->search(fn($a) => $a->id === $anexo->id);
        $j = $r->input('dir') === 'cima' ? $i - 1 : $i + 1;
        if ($i !== false && isset($lista[$j])) {
            $tmp = $lista[$i];
            $lista[$i] = $lista[$j];
            $lista[$j] = $tmp;
        }
        foreach ($lista as $n => $a) {
            $a->update(['ordem' => $n + 1]);
        }
        return redirect()->route('sindicancias.show', [$anexo->sindicancia_id, 'p' => 'anexo-' . $anexo->id]);
    }

    public function destroy(Anexo $anexo)
    {
        $sid = $anexo->sindicancia_id;
        $anexo->apagarArquivo();
        $anexo->delete();
        foreach (Sindicancia::find($sid)->anexos()->get() as $n => $a) {
            $a->update(['ordem' => $n + 1]);
        }
        return redirect()->route('sindicancias.show', $sid)->with('ok', 'Anexo removido.');
    }

    /** Entrega o arquivo para exibição no navegador (PDF ou imagem). */
    public function arquivo(Anexo $anexo)
    {
        abort_unless(Storage::disk('local')->exists($anexo->caminho), 404, 'Arquivo não encontrado no disco.');
        $nome = str_replace(['"', "\r", "\n"], '', $anexo->nome_original);
        return Storage::disk('local')->response($anexo->caminho, $nome, [
            'Content-Type' => $anexo->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $nome . '"',
        ]);
    }
}
