<?php

namespace App\Support;

/**
 * Texto (HTML) de cada peça gerada pelo sistema. Fase 1: Autos, Termo de abertura, Juntada, Portaria e Anexo.
 *
 * $c = [
 *   's' => sindicância (array), 'om' => OM (array), 'aut' => autoridade (array), 'sdt' => sindicante (array),
 *   'sdos' => sindicados (arrays), 'anexos' => anexos (arrays com 'nome'), 'k' => índice do anexo (peça Anexo)
 * ]
 */
class Pecas
{
    private static function par(string $t): string
    {
        return '<p style="text-indent:50px">' . $t . '</p>';
    }

    private static function limpa(string $n): string
    {
        return Textos::e(rtrim($n, " .;,\t\n"));
    }

    private static function assina(string $n, string $r): string
    {
        return '<br><br><br><br><p class="c ass"><b>' . Textos::e($n) . '</b><br>' . Textos::e($r) . '</p>';
    }

    private static function titulo(string $t, array $c): string
    {
        return "<h4>$t</h4><p class=\"c\">(Sindicância NUP: " . Textos::e($c['s']['nup']) . ')</p><br>';
    }

    private static function doSind(array $c): string
    {
        return self::assina(self::assinante($c['sdt']), 'Sindicante');
    }

    private static function daAut(array $c): string
    {
        return self::assina(self::assinante($c['aut']), (string) ($c['aut']['cargo'] ?? ''));
    }

    private static function assinante(array $p): string
    {
        return ($p['tipo'] ?? 'militar') === 'civil'
            ? mb_strtoupper($p['nome'], 'UTF-8')
            : mb_strtoupper($p['nome'], 'UTF-8') . ' – ' . ($p['posto'] ?? '');
    }

    public static function portariaRef(array $c): string
    {
        return 'Portaria nº ' . Textos::e(Textos::portariaNum($c['s'], $c['om'])) . ', de ' . Datas::ext($c['s']['data']);
    }

    private static function termoSimples(array $c, string $titulo, string $texto, string $dataIso): string
    {
        return self::titulo($titulo, $c)
            . self::par(Datas::termo(Datas::d($dataIso)) . ', nesta cidade de ' . Textos::e(Textos::localOm($c['om'])) . ', ' . $texto . ', do que, para constar, lavrei o presente termo.')
            . self::doSind($c);
    }

    /** Data de abertura: 1º dia útil após o recebimento. */
    public static function dataAbertura(string $receb): string
    {
        return Datas::uteis(Datas::d($receb), 1)->format('Y-m-d');
    }

    public static function capa(array $c): string
    {
        $sd = count($c['sdos']) > 1 ? 'S' : '';
        return '<br><br><h4>AUTOS DE SINDICÂNCIA</h4><br><br><br>'
            . '<p>NUP: ' . Textos::e($c['s']['nup']) . '</p>'
            . '<p>SINDICANTE: ' . Textos::assinanteH($c['sdt']) . '</p>'
            . "<p>SINDICADO$sd: " . implode('; ', array_map([Textos::class, 'assinanteH'], $c['sdos'])) . '</p>'
            . '<p>OBJETO: ' . Textos::e($c['s']['objeto']) . '</p>';
    }

    public static function abertura(array $c): string
    {
        $texto = 'em cumprimento ao determinado na ' . self::portariaRef($c) . ', do ' . Textos::e($c['aut']['cargo'] ?? '')
            . ', recebida em ' . Datas::ext($c['s']['receb']) . ', faço a abertura dos trabalhos atinentes à presente sindicância, iniciando-se nesta data o prazo de 30 (trinta) dias corridos para a conclusão dos trabalhos';
        return self::termoSimples($c, 'TERMO DE ABERTURA', $texto, self::dataAbertura($c['s']['receb']));
    }

    public static function juntada(array $c): string
    {
        $it = [self::portariaRef($c) . ', do ' . Textos::srH($c['aut']) . ', ' . Textos::e($c['aut']['cargo'] ?? '')];
        foreach ($c['anexos'] as $a) {
            $it[] = self::limpa($a['nome']);
        }
        $n = count($it);
        $lista = '';
        foreach ($it as $i => $t) {
            $fim = $i === $n - 1 ? '.' : ($i === $n - 2 ? '; e' : ';');
            $lista .= '<p>' . ($i + 1) . '. ' . $t . $fim . '</p>';
        }
        $data = self::dataAbertura($c['s']['receb']);
        return self::titulo('JUNTADA', $c)
            . self::par(Datas::termo(Datas::d($data)) . ', nesta cidade de ' . Textos::e(Textos::localOm($c['om']))
                . ', faço a juntada aos autos da presente sindicância dos documentos a seguir especificados, do que, para constar, lavrei o presente termo.')
            . $lista . self::doSind($c);
    }

    public static function portaria(array $c): string
    {
        $s = $c['s'];
        $assunto = (string) ($s['assunto'] ?: 'Instauração de sindicância');
        $h = '<p><b>Portaria nº ' . Textos::e(Textos::portariaNum($s, $c['om'])) . '<br>NUP: ' . Textos::e($s['nup']) . '</b></p>'
            . '<p class="d">' . Textos::e(Textos::localOm($c['om'])) . ', ' . Datas::ext($s['data']) . '.</p>'
            . '<p class="s6"><b>Do</b> ' . Textos::e($c['aut']['cargo'] ?? '') . '</p>'
            . '<p class="s6"><b>Ao</b> ' . Textos::srH($c['sdt']) . '</p>'
            . '<p><b>Assunto:</b> ' . Textos::e(mb_strtolower(mb_substr($assunto, 0, 1)) . mb_substr($assunto, 1)) . '</p><br>'
            . ($s['texto'] ?: '');
        if ($c['anexos']) {
            $n = count($c['anexos']);
            $l = [];
            foreach ($c['anexos'] as $k => $a) {
                $l[] = ($k + 1) . ') ' . self::limpa($a['nome']) . ($k === $n - 1 ? '.' : ($k === $n - 2 ? '; e' : ';'));
            }
            $h .= '<p>Anexos:<br>' . implode('<br>', $l) . '</p>';
        }
        return $h . self::daAut($c);
    }

    /** Folha de rosto do anexo (o PDF em si é mostrado pelo visualizador, ao lado ou abaixo). */
    public static function anexo(array $c): string
    {
        $k = (int) $c['k'];
        return '<br><br><br><h4>ANEXO ' . ($k + 1) . ' DA PORTARIA</h4><br><p class="c"><b>' . self::limpa($c['anexos'][$k]['nome'] ?? '') . '</b></p>';
    }
}
