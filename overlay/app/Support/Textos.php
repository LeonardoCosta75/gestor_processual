<?php

namespace App\Support;

/**
 * Textos padrão: nome com guerra em negrito, número da portaria, texto da portaria e objeto.
 * Recebe arrays simples (não modelos Eloquent) para poder ser testada sem o framework.
 */
class Textos
{
    public static function e(?string $t): string
    {
        return htmlspecialchars((string) $t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function norm(string $s): string
    {
        $s = mb_strtoupper(trim($s), 'UTF-8');
        $de = ['Á','À','Â','Ã','Ä','É','È','Ê','Ë','Í','Ì','Î','Ï','Ó','Ò','Ô','Õ','Ö','Ú','Ù','Û','Ü','Ç'];
        $para = ['A','A','A','A','A','E','E','E','E','I','I','I','I','O','O','O','O','O','U','U','U','U','C'];
        return str_replace($de, $para, $s);
    }

    /** Posições das palavras do nome que formam o nome de guerra: [índice => 'w' (palavra) | 'i' (inicial)]. */
    private static function casaGuerra(string $nome, ?string $guerra): ?array
    {
        $nt = preg_split('/\s+/', trim($nome));
        $gt = array_values(array_filter(preg_split('/\s+/', trim((string) $guerra))));
        if (!$gt) {
            return null;
        }
        $r = function (int $gi, int $ni) use (&$r, $nt, $gt): ?array {
            if ($gi === count($gt)) {
                return [];
            }
            $g = self::norm($gt[$gi]);
            if ($g === '') {
                return $r($gi + 1, $ni);
            }
            for ($j = $ni; $j < count($nt); $j++) {
                $n = self::norm($nt[$j]);
                $t = null;
                if ($n === $g) {
                    $t = 'w';
                } elseif (mb_strlen($g) === 1 && mb_substr($n, 0, 1) === $g) {
                    $t = 'i';
                }
                if (!$t) {
                    continue;
                }
                $resto = $r($gi + 1, $j + 1);
                if ($resto !== null) {
                    return [[$j, $t], ...$resto];
                }
            }
            return null;
        };
        return $r(0, 0);
    }

    /** Nome em maiúsculas com o nome de guerra em negrito (HTML). */
    public static function negGuerra(array $p): string
    {
        $nome = mb_strtoupper($p['nome'], 'UTF-8');
        $m = ($p['tipo'] ?? 'militar') !== 'civil' ? self::casaGuerra($nome, $p['guerra'] ?? '') : null;
        if (!$m) {
            return self::e($nome);
        }
        $mp = [];
        foreach ($m as [$k, $t]) {
            $mp[$k] = $t;
        }
        $out = [];
        foreach (preg_split('/\s+/', trim($nome)) as $k => $t) {
            $x = $mp[$k] ?? null;
            $out[] = $x === 'w' ? '<b>' . self::e($t) . '</b>'
                : ($x === 'i' ? '<b>' . self::e(mb_substr($t, 0, 1)) . '</b>' . self::e(mb_substr($t, 1)) : self::e($t));
        }
        return implode(' ', $out);
    }

    public static function nomeH(array $p): string
    {
        return self::e($p['posto'] ?? '') . ' ' . self::negGuerra($p);
    }

    /** Posto + nome, sem HTML (usado no objeto). */
    public static function nomeP(array $p): string
    {
        return trim(($p['posto'] ?? '') . ' ' . mb_strtoupper($p['nome'], 'UTF-8'));
    }

    public static function assinanteH(array $p): string
    {
        return ($p['tipo'] ?? 'militar') === 'civil'
            ? self::e(mb_strtoupper($p['nome'], 'UTF-8'))
            : self::negGuerra($p) . ' – ' . self::e($p['posto'] ?? '');
    }

    public static function srH(array $p): string
    {
        return (in_array($p['posto'] ?? '', ['Sra', 'Srta', 'Dra', 'Profª'], true) ? 'Sra ' : 'Sr ') . self::nomeH($p);
    }

    public static function localOm(?array $om): string
    {
        if (!$om) {
            return '';
        }
        return ($om['uf'] ?? '') ? $om['cidade'] . ', ' . $om['uf'] : (string) $om['cidade'];
    }

    public static function portariaNum(array $s, ?array $om): string
    {
        $num = (string) ($s['numero'] ?? '');
        if (preg_match('/^\s*\d+\s*$/', $num)) {
            $secao = trim((string) ($s['secao'] ?? ''));
            return trim($num) . '-' . ($s['ptipo'] ?? 'Sind') . ($secao !== '' ? '/' . $secao : '') . ($om ? '/' . $om['sigla'] : '');
        }
        return $num;
    }

    private static function unidade(array $p, array $oms): string
    {
        $om = null;
        if (($p['tipo'] ?? 'militar') !== 'civil' && !empty($p['om_id'])) {
            $om = $oms[$p['om_id']] ?? null;
        }
        $on = $om ? ($om['nome'] ?: $om['sigla']) : '';
        $sc = trim((string) ($p['secao'] ?? ''));
        $ao = '';
        if ($on !== '') {
            $ao = preg_match('/(a|ção|ade|ia)$/iu', explode(' ', $on)[0]) ? 'da' : 'do';
        }
        if ($sc !== '' && $on !== '') {
            return "da $sc $ao $on";
        }
        if ($sc !== '') {
            return "da $sc";
        }
        return $on !== '' ? "$ao $on" : '';
    }

    /** Trecho "o evento ocorrido com o Sd FULANO, da Seção X do Y" (texto simples). */
    private static function quem(array $sdos, array $oms): array
    {
        $art = fn(array $p) => in_array($p['posto'] ?? '', ['Sra', 'Srta', 'Dra', 'Profª'], true) ? 'a' : 'o';
        $temUnid = false;
        $qm = array_map(function ($p) use ($oms, &$temUnid) {
            $u = self::unidade($p, $oms);
            $temUnid = $temUnid || $u !== '';
            return [self::nomeP($p), $u];
        }, $sdos);
        $itens = array_map(fn($q) => $q[0] . ($q[1] !== '' ? ', ' . $q[1] : ''), $qm);
        $quem = count($sdos) === 1 ? $art($sdos[0]) . ' ' . $itens[0] : 'os envolvidos ' . implode('; ', $itens);
        return [$quem, $temUnid];
    }

    /** Objeto padrão, montado só com os dados cadastrados. */
    public static function objetoPadrao(string $ptipo, array $sdos, array $oms): string
    {
        [$quem, $temUnid] = $sdos ? self::quem($sdos, $oms) : ['', false];
        if ($ptipo === 'IPM') {
            return 'Apurar ' . ($sdos ? "o fato ocorrido com $quem" : 'o fato descrito nos documentos anexos')
                . ', suas circunstâncias e a respectiva autoria.';
        }
        $ev = $sdos ? "o evento ocorrido com $quem" : 'o evento descrito nos documentos anexos';
        return "Averiguar se $ev" . ($temUnid ? ',' : '')
            . ' configura-se acidente, em se configurando, se foi em serviço ou não e as circunstâncias em que aconteceu tal evento.';
    }

    /** Texto (HTML) padrão da portaria. */
    public static function modeloPortaria(string $ptipo, array $sdos, array $oms): string
    {
        [$quem, $temUnid] = $sdos ? self::quem($sdos, $oms) : ['', false];
        $par = fn(string $t) => '<p style="text-indent:50px">' . $t . '</p>';
        if ($ptipo === 'IPM') {
            return $par('Tendo tomado conhecimento dos documentos anexos, instauro o presente Inquérito Policial Militar, a fim de apurar '
                . ($sdos ? 'o fato ocorrido com ' . self::e($quem) : 'o fato descrito nos documentos anexos')
                . ', suas circunstâncias e a respectiva autoria, delegando-vos, para este fim, as atribuições de polícia judiciária militar que me competem, devendo os trabalhos serem concluídos nos prazos previstos no art. 20 do Código de Processo Penal Militar.');
        }
        $nome = $ptipo === 'PA' ? 'o presente processo administrativo' : 'a presente sindicância';
        $ev = $sdos ? 'o evento ocorrido com ' . self::e($quem) : 'o evento descrito nos documentos anexos';
        return $par('Tendo tomado conhecimento dos documentos anexos, instauro ' . $nome . ', a fim de averiguar se ' . $ev
            . ($temUnid ? ',' : '') . ' configura-se acidente, em se configurando, se foi em serviço ou não e as circunstâncias em que aconteceu tal evento, delegando-vos, para este fim, as atribuições que me competem, devendo os trabalhos serem concluídos no prazo de 30 (trinta) dias corridos, a contar do primeiro dia útil após o recebimento desta Portaria.');
    }

    /** Extrai o objeto do texto da portaria ("a fim de averiguar … , delegando-vos"). */
    public static function objetoDaPortaria(?string $html): string
    {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('</p>', ' ', (string) $html)), ENT_QUOTES, 'UTF-8')));
        if (!preg_match('/(?:a fim de|com o objetivo de|para)\s+(averiguar|apurar)\s+(.+?)\s*,\s*delegando/iu', $t, $m)) {
            return '';
        }
        $o = rtrim(trim($m[1] . ' ' . $m[2]), '.; ');
        return mb_strtoupper(mb_substr($o, 0, 1)) . mb_substr($o, 1) . '.';
    }
}
