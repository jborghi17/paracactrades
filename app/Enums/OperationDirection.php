<?php

namespace App\Enums;

enum OperationDirection: string
{
    case Long = 'long';
    case Short = 'short';

    public function label(): string
    {
        return match ($this) {
            self::Long => 'Long',
            self::Short => 'Short',
        };
    }
}
