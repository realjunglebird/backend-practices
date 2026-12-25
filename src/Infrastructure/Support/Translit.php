<?php
declare(strict_types=1);

namespace App\Infrastructure\Support;

final class Translit
{
    public static function toAscii(string $text): string
    {
        static $map = null;
        if ($map === null) {
            $lower = preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY);
            $upper = preg_split('//u', 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', -1, PREG_SPLIT_NO_EMPTY);
            $latin = ['a','b','v','g','d','e','e','zh','z','i','y','k','l','m','n','o','p',
                      'r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya'];
            $map = array_combine($lower, $latin) + array_combine($upper, array_map('ucfirst', $latin));
        }

        return preg_replace('/[^\x20-\x7E]/', '', strtr($text, $map));
    }
}
