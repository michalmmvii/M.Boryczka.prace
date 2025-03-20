<?php
declare(strict_types = 1);
$slodycze = [
    'Toffi'    => ['cena' => 3.00, 'stan' => 12],
    'Miętówki' => ['cena' => 2.00, 'stan' => 26],
    'Krówki'   => ['cena' => 4.00, 'stan' => 8],
];
$podatek = 20;

function komunikat_o_zamowieniu(int $stan): string
{
    return ($stan < 10) ? 'Tak' : 'Nie';
}

function oblicz_laczna_wartosc(float $cena, int $liczba): float
{
    return $cena * $liczba;
}

function oblicz_nalezny_podatek(float $cena, int $liczba, int $podatek = 0): float
{
    return ($cena * $liczba) * ($podatek / 100);
}
?>