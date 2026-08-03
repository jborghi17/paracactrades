<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use App\Services\PnlMetricsCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request, PnlMetricsCalculator $calculator)
    {
        $userId = $request->user()->id;

        $closedOperations = Operation::query()
            ->where('user_id', $userId)
            ->closed()
            ->orderBy('closed_at')
            ->get();

        $metrics = $calculator->calculate($closedOperations);
        $dailyPnl = $calculator->dailyPnl($closedOperations);
        $equityCurve = $calculator->equityCurve($dailyPnl);

        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $monthClosedOperations = Operation::query()
            ->where('user_id', $userId)
            ->closed()
            ->whereBetween('closed_at', [$monthStart, $monthEnd])
            ->get();

        $monthDailyPnl = $calculator->dailyPnl($monthClosedOperations);
        $weeks = $this->buildWeeks($monthStart, $monthEnd, $month, $monthDailyPnl);

        $previous = $monthStart->copy()->subMonthNoOverflow();
        $next = $monthStart->copy()->addMonthNoOverflow();

        return view('dashboard', [
            'metrics' => $metrics,
            'chartLabels' => $dailyPnl->keys()->values()->all(),
            'chartDailyPnl' => $dailyPnl->values()->all(),
            'chartEquityCurve' => $equityCurve->values()->all(),
            'weeks' => $weeks,
            'monthLabel' => $monthStart->format('F Y'),
            'previousMonth' => ['year' => $previous->year, 'month' => $previous->month],
            'nextMonth' => ['year' => $next->year, 'month' => $next->month],
        ]);
    }

    /**
     * @param  Collection<string, float>  $dailyPnl
     * @return array<int, array{days: array<int, array{date: Carbon, inMonth: bool, pnl: ?float}>, total: float}>
     */
    private function buildWeeks(Carbon $start, Carbon $end, int $month, Collection $dailyPnl): array
    {
        $cursor = $start->copy()->startOfWeek(Carbon::MONDAY);
        $lastDay = $end->copy()->endOfWeek(Carbon::SUNDAY);

        $weeks = [];
        $week = [];
        $weekTotal = 0.0;

        while ($cursor->lte($lastDay)) {
            $inMonth = $cursor->month === $month;
            $pnl = $inMonth ? ($dailyPnl->get($cursor->toDateString()) ?? 0.0) : null;

            $week[] = [
                'date' => $cursor->copy(),
                'inMonth' => $inMonth,
                'pnl' => $pnl,
            ];

            if ($pnl !== null) {
                $weekTotal += $pnl;
            }

            if ($cursor->dayOfWeekIso === 7) {
                $weeks[] = ['days' => $week, 'total' => $weekTotal];
                $week = [];
                $weekTotal = 0.0;
            }

            $cursor->addDay();
        }

        return $weeks;
    }
}
