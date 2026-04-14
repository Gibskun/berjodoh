<?php

declare(strict_types=1);

namespace App\Support;

final class Religion
{
    public const LABELS = [
        'muslim' => 'Muslim',
        'christian' => 'Kristen',
        'catholic' => 'Katolik',
        'hindu' => 'Hindu',
        'buddha' => 'Buddha',
        'confucian' => 'Konghucu',
    ];

    public static function codeFromWizardLabel(string $label): string
    {
        $map = [
            'Islam' => 'muslim',
            'Kristen' => 'christian',
            'Katolik' => 'catholic',
            'Hindu' => 'hindu',
            'Buddha' => 'buddha',
            'Konghucu' => 'confucian',
        ];
        return $map[$label] ?? 'muslim';
    }

    public static function label(string $code): string
    {
        return self::LABELS[$code] ?? ucfirst($code);
    }
}
