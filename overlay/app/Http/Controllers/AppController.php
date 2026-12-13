<?php

namespace App\Http\Controllers;

use App\Models\Arquivo;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppController extends Controller
{
    /** Entrega o sistema (o mesmo protótipo) já com os dados gravados no banco. */
    public function index()
    {
        $html = file_get_contents(resource_path('app/prototipo.html'));
        $estado = Estado::find(1)?->json ?: 'null';
        // O JSON entra dentro de uma tag <script>: impede o fechamento prematuro dela.
        $estado = str_replace(['</', '<!--'], ['<\/', '<\!--'], $estado);

        return response(str_replace(['@@CSRF@@', '/*@ESTADO*/null'], [csrf_token(), $estado], $html))
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    /** Grava todos os dados do sistema (pessoas, OMs, processos, peças) no banco. */
    public function salvar(Request $request)
    {
        $json = $request->getContent();
        if (!is_object(json_decode($json))) {
            abort(422, 'Dados inválidos.');
        }
        Estado::updateOrCreate(['id' => 1], ['json' => $json]);

        return response()->json(['ok' => true]);
    }

    /** Recebe um anexo e o grava em disco (storage/app/private/anexos). */
    public function anexoStore(Request $request)
    {
        $request->validate([
            'arquivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:512000',
        ]);
        $f = $request->file('arquivo');
        $a = Arquivo::create([
            'nome_original' => $f->getClientOriginalName(),
            'mime' => $f->getMimeType(),
            'tamanho' => $f->getSize(),
            'hash' => hash_file('sha256', $f->getRealPath()),
            'caminho' => $f->store('anexos', 'local'),
        ]);

        return response()->json(['id' => $a->id, 'mime' => $a->mime, 'tamanho' => $a->tamanho]);
    }

    /** Mostra o anexo no navegador (PDF ou imagem). */
    public function anexoArquivo(Arquivo $arquivo)
    {
        abort_unless(Storage::disk('local')->exists($arquivo->caminho), 404, 'Arquivo não encontrado no disco.');
        $nome = str_replace(['"', "\r", "\n"], '', $arquivo->nome_original);

        return Storage::disk('local')->response($arquivo->caminho, $nome, [
            'Content-Type' => $arquivo->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $nome . '"',
        ]);
    }
}
