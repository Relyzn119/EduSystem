<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'institution_name',
    'head_title',
    'head_name',
    'committee_title',
    'committee_name',
    'signature_type',
    'use_bg_watermark',
    'head_signature_path',
    'committee_signature_path',
])]
class CertificateSetting extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'use_bg_watermark' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate(
            [],
            [
                'institution_name' => 'SMA Methodist 1 Medan',
                'head_title' => 'Kepala SMA Methodist 1 Medan',
                'head_name' => 'Dr. Hendra Wijaya, M.Pd.',
                'committee_title' => 'Ketua Panitia Olimpiade',
                'committee_name' => 'Siti Rahmawati, M.Pd.',
                'signature_type' => 'digital',
                'use_bg_watermark' => true,
            ],
        );
    }
}
