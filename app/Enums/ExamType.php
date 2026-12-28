<?php

namespace App\Enums;

enum ExamType: string
{
    case School = 'school';
    case Olympiad = 'olympiad';
    case Tryout = 'tryout';

    public function label(): string
    {
        return match ($this) {
            self::School => 'Ujian Sekolah',
            self::Olympiad => 'Olimpiade',
            self::Tryout => 'Tryout',
        };
    }
}
