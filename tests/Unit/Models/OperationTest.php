<?php

namespace Tests\Unit\Models;

use App\Enums\OperationDirection;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationTest extends TestCase
{
    use RefreshDatabase;

    public function test_gross_and_net_pnl_for_long_operation(): void
    {
        $operation = new Operation([
            'symbol' => 'ES',
            'direction' => OperationDirection::Long,
            'entry_price' => 100,
            'exit_price' => 110,
            'quantity' => 10,
            'fees' => 5,
        ]);

        $this->assertSame(100.0, $operation->gross_pnl);
        $this->assertSame(95.0, $operation->net_pnl);
    }

    public function test_gross_and_net_pnl_for_short_operation(): void
    {
        $operation = new Operation([
            'symbol' => 'ES',
            'direction' => OperationDirection::Short,
            'entry_price' => 100,
            'exit_price' => 90,
            'quantity' => 10,
            'fees' => 5,
        ]);

        $this->assertSame(100.0, $operation->gross_pnl);
        $this->assertSame(95.0, $operation->net_pnl);
    }

    public function test_open_operation_has_null_pnl_and_is_not_closed(): void
    {
        $operation = new Operation([
            'symbol' => 'ES',
            'direction' => OperationDirection::Long,
            'entry_price' => 100,
            'exit_price' => null,
            'quantity' => 10,
            'fees' => 5,
        ]);

        $this->assertNull($operation->gross_pnl);
        $this->assertNull($operation->net_pnl);
        $this->assertFalse($operation->isClosed());
    }

    public function test_closed_and_open_scopes_filter_correctly(): void
    {
        $user = User::factory()->create();

        $closed = Operation::factory()->for($user)->create();
        $open = Operation::factory()->open()->for($user)->create();

        $this->assertTrue(Operation::closed()->get()->contains($closed));
        $this->assertFalse(Operation::closed()->get()->contains($open));

        $this->assertTrue(Operation::open()->get()->contains($open));
        $this->assertFalse(Operation::open()->get()->contains($closed));
    }
}
