<?php

namespace App\Enums;

enum MarketSession: string
{
    case Asia = 'asia';
    case London = 'london';
    case NewYork = 'new_york';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Asia => 'Asia',
            self::London => 'Londres',
            self::NewYork => 'New York',
            self::Other => 'Otras',
        };
    }
}
