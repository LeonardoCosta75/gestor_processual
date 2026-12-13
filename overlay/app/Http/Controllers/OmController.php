<?php

namespace App\Http\Controllers;

use App\Models\Om;
use App\Models\Pessoa;
use App\Models\Sindicancia;
use Illuminate\Http\Request;

class OmController extends Controller
{
    public function index()
    {
        return view('oms.index', ['lista' => Om::orderBy('sigla')->get()]);
    }

    public function create()
    {
        return view('oms.form', ['o' => new Om()]);
    }

    public function edit(Om $om)
    {
        return view('oms.form', ['o' => $om]);
    }

    public function store(Request $r)
    {
        Om::create($this->dados($r));
        return redirect()->route('oms.index')->with('ok', 'OM cadastrada.');
    }

    public function update(Request $r, Om $om)
    {
        $om->update($this->dados($r));
        return redirect()->route('oms.index')->with('ok', 'OM atualizada.');
    }

    public function destroy(Om $om)
    {
        if (Sindicancia::where('om_id', $om->id)->exists()) {
            return back()->withErrors(['excluir' => 'Esta OM está em algum processo e não pode ser excluída.']);
        }
        Pessoa::where('om_id', $om->id)->update(['om_id' => null]);
        $om->delete();
        return redirect()->route('oms.index')->with('ok', 'OM excluída.');
    }

    private function dados(Request $r): array
    {
        return $r->validate([
            'sigla' => 'required|string|max:60', 'nome' => 'nullable|string|max:255', 'cidade' => 'required|string|max:120',
            'uf' => 'nullable|string|size:2', 'cabecalho' => 'nullable|string',
        ], ['required' => 'Preencha o campo :attribute.', 'size' => 'A UF tem 2 letras.']);
    }
}
