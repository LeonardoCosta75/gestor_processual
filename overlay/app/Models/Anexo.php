<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Anexo extends Model
{
    protected $table = 'anexos';
    protected $guarded = [];

    public function sindicancia()
    {
        return $this->belongsTo(Sindicancia::class);
    }

    /** Grava o arquivo em storage/app/private/anexos/{id da sindicância}/ e registra no banco. */
    public static function guardar(Sindicancia $s, UploadedFile $f, ?string $nome = null): self
    {
        $caminho = $f->store('anexos/' . $s->id, 'local');
        $ordem = ((int) static::where('sindicancia_id', $s->id)->max('ordem')) + 1;
        return $s->anexos()->create([
            'nome' => trim((string) $nome) !== '' ? trim($nome) : pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME),
            'nome_original' => $f->getClientOriginalName(),
            'caminho' => $caminho,
            'mime' => $f->getMimeType(),
            'tamanho' => $f->getSize(),
            'hash' => hash_file('sha256', $f->getRealPath()),
            'ordem' => $ordem,
        ]);
    }

    public function apagarArquivo(): void
    {
        Storage::disk('local')->delete($this->caminho);
    }

    public function ehPdf(): bool
    {
        return str_contains((string) $this->mime, 'pdf');
    }

    public function tamanhoLegivel(): string
    {
        $b = $this->tamanho;
        return $b >= 1048576 ? number_format($b / 1048576, 1, ',', '.') . ' MB' : number_format(max($b, 1) / 1024, 0, ',', '.') . ' KB';
    }
}
