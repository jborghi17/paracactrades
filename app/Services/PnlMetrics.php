<?php

namespace App\Services;

final class PnlMetrics
{
    public function __construct(
        public readonly float $totalPnl,
        public readonly float $grossWin,
        public readonly float $grossLoss,
        public readonly int $totalClosed,
        public readonly int $winningCount,
        public readonly int $losingCount,
        public readonly float $winRate,
        public readonly float $avgWin,
        public readonly float $avgLoss,
        public readonly float $profitFactor,
    ) {}
}
