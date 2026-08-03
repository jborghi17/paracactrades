<?php

namespace Tests\Unit\Services;

use App\Enums\OperationDirection;
use App\Models\Operation;
use App\Services\PnlMetricsCalculator;
use Illuminate\Support\Collection;
use Tests\TestCase;

class PnlMetricsCalculatorTest extends TestCase
{
    private PnlMetricsCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->calculator = new PnlMetricsCalculator;
    }

    private function operation(array $attributes): Operation
    {
        return new Operation(array_merge([
            'symbol' => 'ES',
            'quantity' => 10,
            'fees' => 5,
        ], $attributes));
    }

    public function test_calculate_matches_document_formulas(): void
    {
        $operations = new Collection([
            $this->operation([ // net 95
                'direction' => OperationDirection::Long,
                'entry_price' => 100,
                'exit_price' => 110,
                'closed_at' => '2026-01-05 10:00:00',
            ]),
            $this->operation([ // net -55
                'direction' => OperationDirection::Long,
                'entry_price' => 100,
                'exit_price' => 95,
                'closed_at' => '2026-01-05 12:00:00',
            ]),
            $this->operation([ // net -5
                'direction' => OperationDirection::Short,
                'entry_price' => 100,
                'exit_price' => 100,
                'closed_at' => '2026-01-06 09:00:00',
            ]),
        ]);

        $metrics = $this->calculator->calculate($operations);

        $this->assertEqualsWithDelta(35.0, $metrics->totalPnl, 0.0001);
        $this->assertEqualsWithDelta(95.0, $metrics->grossWin, 0.0001);
        $this->assertEqualsWithDelta(60.0, $metrics->grossLoss, 0.0001);
        $this->assertSame(3, $metrics->totalClosed);
        $this->assertSame(1, $metrics->winningCount);
        $this->assertSame(2, $metrics->losingCount);
        $this->assertEqualsWithDelta(33.3333, $metrics->winRate, 0.001);
        $this->assertEqualsWithDelta(95.0, $metrics->avgWin, 0.0001);
        $this->assertEqualsWithDelta(30.0, $metrics->avgLoss, 0.0001);
        $this->assertEqualsWithDelta(95 / 60, $metrics->profitFactor, 0.0001);

        $dailyPnl = $this->calculator->dailyPnl($operations);
        $this->assertSame(['2026-01-05', '2026-01-06'], $dailyPnl->keys()->all());
        $this->assertEqualsWithDelta(40.0, $dailyPnl->get('2026-01-05'), 0.0001);
        $this->assertEqualsWithDelta(-5.0, $dailyPnl->get('2026-01-06'), 0.0001);

        $equityCurve = $this->calculator->equityCurve($dailyPnl);
        $this->assertEqualsWithDelta(40.0, $equityCurve->get('2026-01-05'), 0.0001);
        $this->assertEqualsWithDelta(35.0, $equityCurve->get('2026-01-06'), 0.0001);
    }

    public function test_profit_factor_is_infinite_when_there_are_no_losses(): void
    {
        $operations = new Collection([
            $this->operation([
                'direction' => OperationDirection::Long,
                'entry_price' => 100,
                'exit_price' => 110,
                'closed_at' => '2026-01-05 10:00:00',
            ]),
        ]);

        $metrics = $this->calculator->calculate($operations);

        $this->assertTrue(is_infinite($metrics->profitFactor));
    }

    public function test_profit_factor_is_zero_when_there_are_no_closed_operations(): void
    {
        $metrics = $this->calculator->calculate(new Collection);

        $this->assertSame(0.0, $metrics->profitFactor);
        $this->assertSame(0.0, $metrics->winRate);
        $this->assertSame(0, $metrics->totalClosed);
    }
}
