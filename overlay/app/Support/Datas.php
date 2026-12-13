<?php

namespace App\Support;

use DateTimeImmutable;

/**
 * Datas e prazos (dias úteis/corridos) e datas por extenso em português.
 * Classe sem dependência do Laravel, para poder ser testada com "php testes/servicos.php".
 */
class Datas
{
    public const MES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    private const U = ['', 'um', 'dois', 'três', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove', 'dez', 'onze', 'doze', 'treze', 'quatorze', 'quinze', 'dezesseis', 'dezessete', 'dezoito', 'dezenove'];
    private const DEZ = ['', '', 'vinte', 'trinta', 'quarenta', 'cinquenta', 'sessenta', 'setenta', 'oitenta', 'noventa'];

    /** Feriados (Y-m-d). Preenchido pelo AppServiceProvider a partir de config/sindicancia.php. */
    public static array $feriados = [];

    public static function d(string $iso): DateTimeImmutable
    {
        return new DateTimeImmutable(substr($iso, 0, 10) . ' 12:00:00');
    }

    public static function expediente(DateTimeImmutable $d): bool
    {
        $w = (int) $d->format('w');
        return $w !== 0 && $w !== 6 && !in_array($d->format('Y-m-d'), self::$feriados, true);
    }

    /** Avança n dias úteis a partir de $d (o dia $d não conta). */
    public static function uteis(DateTimeImmutable $d, int $n): DateTimeImmutable
    {
        while ($n > 0) {
            $d = $d->modify('+1 day');
            if (self::expediente($d)) {
                $n--;
            }
        }
        return $d;
    }

    /** Último dia de um prazo de $n dias corridos que começa no 1º dia útil após $d. */
    public static function corridos(DateTimeImmutable $d, int $n): DateTimeImmutable
    {
        $x = self::uteis($d, 1)->modify('+' . ($n - 1) . ' days');
        while (!self::expediente($x)) {
            $x = $x->modify('+1 day');
        }
        return $x;
    }

    public static function num(int $n): string
    {
        if ($n < 20) {
            return self::U[$n];
        }
        return self::DEZ[intdiv($n, 10)] . ($n % 10 ? ' e ' . self::U[$n % 10] : '');
    }

    /** "1º de dezembro de 2026" / "14 de dezembro de 2026" */
    public static function simples(DateTimeImmutable $d): string
    {
        $dia = (int) $d->format('j');
        return ($dia === 1 ? '1º' : $dia) . ' de ' . self::MES[(int) $d->format('n') - 1] . ' de ' . $d->format('Y');
    }

    public static function ext(string $iso): string
    {
        return self::simples(self::d($iso));
    }

    /** "Aos catorze dias do mês de dezembro do ano de dois mil e vinte e seis" */
    public static function termo(DateTimeImmutable $d): string
    {
        $dia = (int) $d->format('j');
        return ($dia === 1 ? 'Ao primeiro dia' : 'Aos ' . self::num($dia) . ' dias')
            . ' do mês de ' . self::MES[(int) $d->format('n') - 1]
            . ' do ano de dois mil e ' . self::num((int) $d->format('Y') % 100);
    }

    public static function br(string $iso): string
    {
        return self::d($iso)->format('d/m/Y');
    }
}
