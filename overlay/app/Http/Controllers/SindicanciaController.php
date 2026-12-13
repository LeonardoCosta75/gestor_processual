<?php

namespace App\Http\Controllers;

use App\Models\Anexo;
use App\Models\Om;
use App\Models\Pessoa;
use App\Models\Sindicancia;
use App\Support\Datas;
use App\Support\Pecas;
use App\Support\Textos;
use Illuminate\Http\Request;

class SindicanciaController extends Controller
{
    private const FUNCOES = ['sdos' => 'Sindicado', 'tst' => 'Testemunha', 'ofe' => 'Ofendido ou denunciante'];

    public function index()
    {
        return view('sindicancias.index', [
            'lista' => Sindicancia::with(['om', 'sdt'])->orderByDesc('data')->orderByDesc('id')->get(),
        ]);
    }

    public function create()
    {
        return view('sindicancias.form', $this->dadosForm(new Sindicancia(['ptipo' => 'Sind', 'data' => now()->format('Y-m-d')])));
    }

    public function edit(Sindicancia $sindicancia)
    {
        return view('sindicancias.form', $this->dadosForm($sindicancia->load(['om', 'pessoas', 'anexos'])));
    }

    public function store(Request $r)
    {
        $s = new Sindicancia();
        $erro = $this->grava($s, $r);
        return $erro ?? redirect()->route('sindicancias.show', $s)->with('ok', 'Portaria salva. Autos e objeto foram gerados automaticamente.');
    }

    public function update(Request $r, Sindicancia $sindicancia)
    {
        $erro = $this->grava($sindicancia, $r);
        return $erro ?? redirect()->route('sindicancias.show', $sindicancia)->with('ok', 'Alterações salvas.');
    }

    public function destroy(Sindicancia $sindicancia)
    {
        $sindicancia->apagarTudo();
        return redirect()->route('sindicancias.index')->with('ok', 'Processo e anexos apagados.');
    }

    /** Devolve o texto padrão da portaria e o objeto para os sindicados escolhidos (usado pelo formulário). */
    public function modelo(Request $r)
    {
        $ptipo = in_array($r->input('ptipo'), array_keys(config('sindicancia.tipos')), true) ? $r->input('ptipo') : 'Sind';
        $sdos = $this->pessoasArr((array) $r->input('sdos', []));
        $oms = $this->omsArr();
        $texto = Textos::modeloPortaria($ptipo, $sdos, $oms);
        return response()->json(['texto' => $texto, 'objeto' => Textos::objetoDaPortaria($texto) ?: Textos::objetoPadrao($ptipo, $sdos, $oms)]);
    }

    /** Termo de abertura: informa a data de recebimento; a Juntada é gerada junto. */
    public function abertura(Request $r, Sindicancia $sindicancia)
    {
        $d = $r->validate(['receb' => 'required|date'], ['required' => 'Informe a data de recebimento da portaria.', 'date' => 'Data inválida.']);
        if ($d['receb'] < $sindicancia->data) {
            return back()->withErrors(['receb' => 'O recebimento não pode ser anterior à data da portaria.'])->withInput();
        }
        $sindicancia->update(['receb' => $d['receb']]);
        return redirect()->route('sindicancias.show', [$sindicancia, 'p' => 'abertura'])->with('ok', 'Termo de abertura e Juntada gerados.');
    }

    public function show(Request $r, Sindicancia $sindicancia)
    {
        $s = $sindicancia->load(['om', 'aut', 'sdt', 'pessoas', 'anexos']);
        $c = $this->contexto($s);

        // Fluxo: Autos → Termo de abertura → Juntada → Portaria → Anexos (ordem de inserção)
        $itens = [
            ['id' => 'capa', 'titulo' => 'Autos', 'estado' => 'gerada automaticamente', 'pronta' => true],
            ['id' => 'abertura', 'titulo' => 'Termo de abertura', 'pronta' => (bool) $s->receb,
                'estado' => $s->receb ? 'gerada em ' . Datas::br(Pecas::dataAbertura($s->receb)) : 'pronta para preencher'],
            ['id' => 'juntada', 'titulo' => 'Juntada', 'pronta' => (bool) $s->receb,
                'estado' => $s->receb ? 'gerada com o termo de abertura' : 'gerada junto com o termo de abertura'],
            ['id' => 'portaria', 'titulo' => 'Portaria', 'pronta' => true, 'estado' => 'gerada em ' . Datas::br($s->data)],
        ];
        foreach ($s->anexos as $k => $a) {
            $itens[] = ['id' => 'anexo-' . $a->id, 'titulo' => ($k + 1) . ') ' . $a->nome, 'pronta' => true, 'estado' => $a->tamanhoLegivel(), 'anexo' => $a, 'k' => $k, 'filho' => true];
        }

        $sel = $r->query('p', 'capa');
        if (!collect($itens)->contains('id', $sel)) {
            $sel = 'capa';
        }
        $item = collect($itens)->firstWhere('id', $sel);

        $html = null;
        if ($item['pronta']) {
            $html = match (true) {
                $sel === 'capa' => Pecas::capa($c),
                $sel === 'abertura' => Pecas::abertura($c),
                $sel === 'juntada' => Pecas::juntada($c),
                $sel === 'portaria' => Pecas::portaria($c),
                default => Pecas::anexo($c + ['k' => $item['k']]),
            };
        }

        $prazo = $s->receb ? Datas::corridos(Datas::d($s->receb), 30)->format('Y-m-d') : null;

        return view('sindicancias.show', compact('s', 'itens', 'item', 'html', 'prazo'));
    }

    // ------------------------------------------------------------------

    private function dadosForm(Sindicancia $s): array
    {
        return [
            's' => $s,
            'oms' => Om::orderBy('sigla')->get(),
            'pessoas' => Pessoa::orderBy('nome')->get(),
            'funcoes' => self::FUNCOES,
            'ids' => [
                'sdos' => $s->exists ? $s->daFuncao('sdos')->pluck('id')->all() : [],
                'tst' => $s->exists ? $s->daFuncao('tst')->pluck('id')->all() : [],
                'ofe' => $s->exists ? $s->daFuncao('ofe')->pluck('id')->all() : [],
            ],
        ];
    }

    private function omsArr(): array
    {
        return Om::all()->keyBy('id')->map->toArray()->all();
    }

    private function pessoasArr(array $ids): array
    {
        $todos = Pessoa::whereIn('id', $ids)->get()->keyBy('id');
        return collect($ids)->map(fn($id) => $todos[$id] ?? null)->filter()->map->toArray()->values()->all();
    }

    private function plano(?string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('</p>', ' ', (string) $html)), ENT_QUOTES, 'UTF-8')));
    }

    private function contexto(Sindicancia $s): array
    {
        return [
            's' => $s->toArray(),
            'om' => $s->om->toArray(),
            'aut' => $s->aut->toArray(),
            'sdt' => $s->sdt->toArray(),
            'sdos' => $s->daFuncao('sdos')->map->toArray()->all(),
            'anexos' => $s->anexos->map->toArray()->all(),
        ];
    }

    /** Valida e grava. Devolve uma resposta de erro, ou null quando salvou. */
    private function grava(Sindicancia $s, Request $r)
    {
        $d = $r->validate([
            'om_id' => 'required|exists:oms,id',
            'ptipo' => 'required|in:' . implode(',', array_keys(config('sindicancia.tipos'))),
            'numero' => 'required|string|max:60',
            'data' => 'required|date',
            'nup' => 'required|string|max:40',
            'secao' => 'required|string|max:120',
            'assunto' => 'required|string|max:255',
            'aut_id' => 'required|exists:pessoas,id',
            'sdt_id' => 'required|exists:pessoas,id',
            'sdos' => 'array', 'sdos.*' => 'exists:pessoas,id',
            'tst' => 'array', 'tst.*' => 'exists:pessoas,id',
            'ofe' => 'array', 'ofe.*' => 'exists:pessoas,id',
            'texto' => 'nullable|string',
            'objeto' => 'nullable|string',
            'arquivos' => 'array', 'arquivos.*' => 'file|mimes:' . config('sindicancia.anexos_ext') . '|max:' . config('sindicancia.anexos_max_kb'),
            'nomes' => 'array', 'nomes.*' => 'nullable|string|max:255',
        ], [
            'required' => 'Preencha o campo :attribute.', 'exists' => 'Seleção inválida em :attribute.',
            'mimes' => 'Anexos devem ser PDF, JPG ou PNG.', 'max' => 'Valor grande demais em :attribute.', 'date' => 'Data inválida em :attribute.',
        ], [
            'om_id' => 'Organização Militar', 'numero' => 'número da portaria', 'data' => 'data', 'nup' => 'NUP', 'secao' => 'seção',
            'assunto' => 'assunto', 'aut_id' => 'autoridade instauradora', 'sdt_id' => 'sindicante',
        ]);

        $aut = Pessoa::find($d['aut_id']);
        if (trim((string) $aut->cargo) === '') {
            return back()->withErrors(['aut_id' => 'A autoridade instauradora precisa ter cargo cadastrado.'])->withInput();
        }

        $porFuncao = ['sdos' => $d['sdos'] ?? [], 'tst' => $d['tst'] ?? [], 'ofe' => $d['ofe'] ?? []];
        $sdosArr = $this->pessoasArr($porFuncao['sdos']);
        $oms = $this->omsArr();

        // Texto da portaria: gerado a partir dos dados enquanto não for editado à mão.
        $modelo = Textos::modeloPortaria($d['ptipo'], $sdosArr, $oms);
        $textoIn = trim((string) ($d['texto'] ?? ''));
        $textoIn = trim(strip_tags($textoIn, '<p><br><b><strong><i><em><u><ul><ol><li><h4>'));
        $igualAoModelo = $this->plano($textoIn) === $this->plano($modelo);
        if ($textoIn === '' || $igualAoModelo || ($s->exists && $s->texto_auto && $textoIn === trim((string) $s->texto))) {
            $texto = $modelo;
            $textoAuto = true;
        } else {
            $texto = $textoIn;
            $textoAuto = false;
        }

        // Objeto: copiado do texto da portaria ("a fim de averiguar… delegando-vos") ou montado pelos dados cadastrados.
        $auto = Textos::objetoDaPortaria($texto) ?: Textos::objetoPadrao($d['ptipo'], $sdosArr, $oms);
        $objIn = trim((string) ($d['objeto'] ?? ''));
        if ($objIn === '' || $objIn === $auto || ($s->exists && $s->objeto_auto && $objIn === trim((string) $s->objeto))) {
            $objeto = $auto;
            $objetoAuto = true;
        } else {
            $objeto = $objIn;
            $objetoAuto = false;
        }

        $s->fill([
            'om_id' => $d['om_id'], 'ptipo' => $d['ptipo'], 'numero' => trim($d['numero']), 'data' => $d['data'], 'nup' => trim($d['nup']),
            'secao' => trim($d['secao']), 'assunto' => trim($d['assunto']), 'aut_id' => $d['aut_id'], 'sdt_id' => $d['sdt_id'],
            'texto' => $texto, 'texto_auto' => $textoAuto, 'objeto' => $objeto, 'objeto_auto' => $objetoAuto,
        ])->save();
        $s->definirPessoas($porFuncao);

        foreach ($r->file('arquivos', []) as $i => $arq) {
            Anexo::guardar($s, $arq, $d['nomes'][$i] ?? null);
        }
        return null;
    }
}
