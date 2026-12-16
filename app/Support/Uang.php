<?php

namespace App\Support;

final class Uang
{
    public static function keSen(mixed $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        [$rupiah, $pecahan] = array_pad(explode('.', (string) $value, 2), 2, '0');

        return ((int) $rupiah * 100) + (int) str_pad(substr($pecahan, 0, 2), 2, '0');
    }

    public static function dariSen(int $sen): string
    {
        $rupiah = intdiv($sen, 100);
        $pecahan = $sen % 100;

        return sprintf('%d.%02d', $rupiah, $pecahan);
    }

    public static function rupiah(mixed $nilai): string
    {
        return 'Rp '.number_format(intdiv(self::keSen($nilai) + 50, 100), 0, ',', '.');
    }

    public static function rupiahDariSen(int $sen): string
    {
        return 'Rp '.number_format(intdiv($sen + 50, 100), 0, ',', '.');
    }
}
