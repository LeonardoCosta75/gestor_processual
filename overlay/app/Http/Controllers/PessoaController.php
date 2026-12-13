<?php

namespace App\Http\Controllers;

use App\Models\Om;
use App\Models\Pessoa;
use App\Models\Sindicancia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PessoaController extends Controller
{
    public function index()
    {
        return view('pessoas.index', ['lista' => Pessoa::with('om')->orderBy('nome')->get()]);
    }

    public function create()
    {
        return view('pessoas.form', ['p' => new Pessoa(['tipo' => 'militar', 'habs' => []]), 'oms' => Om::orderBy('sigla')->get()]);
    }

    public function edit(Pessoa $pessoa)
    {
        return view('pessoas.form', ['p' => $pessoa, 'oms' => Om::orderBy('sigla')->get()]);
    }

    public function store(Request $r)
    {
        Pessoa::create($this->dados($r));
        return redirect()->route('pessoas.index')->with('ok', 'Pessoa cadastrada.');
    }

    public function update(Request $r, Pessoa $pessoa)
    {
        $pessoa->update($this->dados($r));
        return redirect()->route('pessoas.index')->with('ok', 'Cadastro atualizado.');
    }

    public function destroy(Pessoa $pessoa)
    {
        $emUso = Sindicancia::where('aut_id', $pessoa->id)->orWhere('sdt_id', $pessoa->id)->exists()
            || DB::table('participantes')->where('pessoa_id', $pessoa->id)->exists();
        if ($emUso) {
            return back()->withErrors(['excluir' => 'Esta pessoa está em algum processo e não pode ser excluída.']);
        }
        $pessoa->delete();
        return redirect()->route('pessoas.index')->with('ok', 'Pessoa excluída.');
    }

    private function dados(Request $r): array
    {
        $d = $r->validate([
            'nome' => 'required|string|max:255', 'guerra' => 'nullable|string|max:120', 'posto' => 'nullable|string|max:40',
            'tipo' => 'required|in:militar,civil', 'cargo' => 'nullable|string|max:255', 'secao' => 'nullable|string|max:120',
            'om_id' => 'nullable|exists:oms,id', 'habs' => 'array', 'habs.*' => 'in:aut,sdt',
        ], ['required' => 'Preencha o campo :attribute.']);
        $d['nome'] = mb_strtoupper(trim($d['nome']), 'UTF-8');
        $d['guerra'] = isset($d['guerra']) ? mb_strtoupper(trim($d['guerra']), 'UTF-8') : null;
        $d['habs'] = array_values($d['habs'] ?? []);
        if (in_array('aut', $d['habs'], true) && trim((string) ($d['cargo'] ?? '')) === '') {
            throw \Illuminate\Validation\ValidationException::withMessages(['cargo' => 'Informe o cargo de quem será autoridade instauradora.']);
        }
        return $d;
    }
}
