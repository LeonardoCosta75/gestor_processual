<?php
// Teste dos serviços sem o framework:  php testes/servicos.php
require __DIR__ . '/../overlay/app/Support/Datas.php';
require __DIR__ . '/../overlay/app/Support/Textos.php';
require __DIR__ . '/../overlay/app/Support/Pecas.php';

use App\Support\{Datas, Textos, Pecas};

$falhas = 0;
function ok($cond, $msg) { global $falhas; echo ($cond ? 'OK   ' : 'FALHA ') . $msg . PHP_EOL; if (!$cond) $falhas++; }
function igual($a, $b, $msg) { ok($a === $b, $msg . ($a === $b ? '' : "\n   esperado: $b\n   obtido:   $a")); }

Datas::$feriados = ['2026-12-25'];
igual(Datas::uteis(Datas::d('2026-12-11'), 1)->format('Y-m-d'), '2026-12-14', 'sexta + 1 dia útil = segunda');
igual(Datas::uteis(Datas::d('2026-12-24'), 1)->format('Y-m-d'), '2026-12-28', 'pula feriado 25/12 e fim de semana');
igual(Datas::corridos(Datas::d('2026-12-15'), 30)->format('Y-m-d'), '2027-01-14', '30 dias corridos: abertura 16/12 conclui em 14/01');
igual(Datas::num(26), 'vinte e seis', 'número por extenso');
igual(Datas::termo(Datas::d('2026-12-14')), 'Aos quatorze dias do mês de dezembro do ano de dois mil e vinte e seis', 'termo por extenso');
igual(Datas::termo(Datas::d('2026-12-01')), 'Ao primeiro dia do mês de dezembro do ano de dois mil e vinte e seis', 'primeiro dia');
igual(Datas::ext('2026-12-01'), '1º de dezembro de 2026', 'data simples');

$oms = [1 => ['sigla' => 'Gab Cmt Ex', 'nome' => 'Gabinete do Comandante do Exército', 'cidade' => 'Brasília', 'uf' => 'DF']];
$sd = ['nome' => 'Rogério Antunes Pereira', 'guerra' => 'Antunes', 'posto' => 'Sd', 'tipo' => 'militar', 'om_id' => 1, 'secao' => 'Div Adm'];
igual(Textos::negGuerra($sd), 'ROGÉRIO <b>ANTUNES</b> PEREIRA', 'nome de guerra em negrito');
igual(Textos::objetoPadrao('Sind', [$sd], $oms), 'Averiguar se o evento ocorrido com o Sd ROGÉRIO ANTUNES PEREIRA, da Div Adm do Gabinete do Comandante do Exército, configura-se acidente, em se configurando, se foi em serviço ou não e as circunstâncias em que aconteceu tal evento.', 'objeto padrão');
$sd2 = ['nome' => 'Cicrano de Souza', 'posto' => 'Sd', 'tipo' => 'militar'];
igual(Textos::objetoPadrao('Sind', [$sd2], $oms), 'Averiguar se o evento ocorrido com o Sd CICRANO DE SOUZA configura-se acidente, em se configurando, se foi em serviço ou não e as circunstâncias em que aconteceu tal evento.', 'objeto sem unidade, sem vírgula sobrando');
$h = Textos::modeloPortaria('Sind', [$sd], $oms);
igual(Textos::objetoDaPortaria($h), 'Averiguar se o evento ocorrido com o Sd ROGÉRIO ANTUNES PEREIRA, da Div Adm do Gabinete do Comandante do Exército, configura-se acidente, em se configurando, se foi em serviço ou não e as circunstâncias em que aconteceu tal evento.', 'objeto extraído do texto da portaria');
igual(Textos::objetoDaPortaria('<p>Texto livre.</p>'), '', 'sem o formato padrão, não extrai');
igual(Textos::portariaNum(['numero' => '019', 'ptipo' => 'Sind', 'secao' => 'Ap Jur'], $oms[1]), '019-Sind/Ap Jur/Gab Cmt Ex', 'número da portaria');

$c = ['s' => ['nup' => '00000.000001/2026-00', 'numero' => '19', 'ptipo' => 'Sind', 'secao' => '', 'data' => '2026-12-10', 'receb' => '2026-12-11', 'assunto' => 'Instauração de sindicância', 'texto' => $h, 'objeto' => 'Averiguar X.'],
    'om' => $oms[1], 'aut' => ['nome' => 'Fulano de Tal', 'guerra' => 'Fulano', 'posto' => 'Cel', 'cargo' => 'Comandante'], 'sdt' => ['nome' => 'Beltrano da Silva', 'posto' => 'S Ten'],
    'sdos' => [$sd], 'anexos' => [['nome' => 'Atestado médico, de 25 NOV 26.'], ['nome' => 'Declaração']], 'k' => 1];
foreach (['capa', 'abertura', 'juntada', 'portaria', 'anexo'] as $t) {
    $html = Pecas::$t($c);
    ok(strlen($html) > 50, "peça $t gerada (" . strlen($html) . ' bytes)');
}
ok(str_contains(Pecas::juntada($c), 'Aos quatorze dias'), 'juntada usa a data de abertura (14/12, quatorze)');
ok(str_contains(Pecas::portaria($c), '1) Atestado médico, de 25 NOV 26;'), 'lista de anexos na portaria');

echo PHP_EOL . ($falhas ? "$falhas falha(s)" : 'Tudo certo') . PHP_EOL;
exit($falhas ? 1 : 0);
