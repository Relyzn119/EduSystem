<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Guru = 'guru';
    case Pengawas = 'pengawas';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Guru => 'Guru',
            self::Pengawas => 'Pengawas',
            self::Siswa => 'Siswa / Peserta',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
