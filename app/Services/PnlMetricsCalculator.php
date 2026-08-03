<?php

namespace App\Services;

use App\Models\Operation;
use Illuminate\Support\Collection;

class PnlMetricsCalculator
{
    /**
     * @param  Collection<int, Operation>  $closedOperations
     */
    public function calculate(Collection $closedOperations): PnlMetrics
    {
        $netPnls = $closedOperations->map(fn (Operation $operation) => (float) $operation->net_pnl);

        $totalClosed = $netPnls->count();
        $totalPnl = $netPnls->sum();

        $winning = $netPnls->filter(fn (float $pnl) => $pnl > 0);
        $losing = $netPnls->filter(fn (float $pnl) => $pnl <= 0);

        $grossWin = $winning->sum();
        $grossLoss = abs($losing->sum());

        $winningCount = $winning->count();
        $losingCount = $losing->count();

        $winRate = $totalClosed > 0 ? ($winningCount / $totalClosed) * 100 : 0.0;
        $avgWin = $winningCount > 0 ? $grossWin / $winningCount : 0.0;
        $avgLoss = $losingCount > 0 ? $grossLoss / $losingCount : 0.0;

        $profitFactor = match (true) {
            $grossLoss > 0.0 => $grossWin / $grossLoss,
            $grossWin > 0.0 => INF,
            default => 0.0,
        };

        return new PnlMetrics(
            totalPnl: $totalPnl,
            grossWin: $grossWin,
            grossLoss: $grossLoss,
            totalClosed: $totalClosed,
            winningCount: $winningCount,
            losingCount: $losingCount,
            winRate: $winRate,
            avgWin: $avgWin,
            avgLoss: $avgLoss,
            profitFactor: $profitFactor,
        );
    }

    /**
     * Net P&L summed per day, keyed by 'Y-m-d', sorted chronologically.
     *
     * @param  Collection<int, Operation>  $closedOperations
     * @return Collection<string, float>
     */
    public function dailyPnl(Collection $closedOperations): Collection
    {
        return $closedOperations
            ->groupBy(fn (Operation $operation) => $operation->closed_at->toDateString())
            ->map(fn (Collection $operations) => $operations->sum(fn (Operation $operation) => (float) $operation->net_pnl))
            ->sortKeys();
    }

    /**
     * Cumulative equity per day, based on the daily P&L map.
     *
     * @param  Collection<string, float>  $dailyPnl
     * @return Collection<string, float>
     */
    public function equityCurve(Collection $dailyPnl): Collection
    {
        $running = 0.0;

        return $dailyPnl->map(function (float $pnl) use (&$running) {
            $running += $pnl;

            return $running;
        });
    }
}
