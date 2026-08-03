<?php

namespace Database\Factories;

use App\Enums\MarketSession;
use App\Enums\OperationDirection;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Operation>
 */
class OperationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $entryPrice = fake()->randomFloat(2, 100, 20000);
        $priceMove = fake()->randomFloat(2, -200, 200);
        $exitPrice = max(0.01, $entryPrice + $priceMove);

        $openedAt = fake()->dateTimeBetween('-6 months', 'now');
        $closedAt = (clone $openedAt)->modify('+'.fake()->numberBetween(0, 5).' days');

        return [
            'user_id' => User::factory(),
            'symbol' => fake()->randomElement(['ES', 'NQ', 'MES', 'MNQ', 'CL', 'GC', 'RTY']),
            'direction' => fake()->randomElement(OperationDirection::cases()),
            'entry_price' => $entryPrice,
            'exit_price' => $exitPrice,
            'quantity' => fake()->randomElement([1, 2, 3, 5, 10]),
            'fees' => fake()->randomFloat(2, 1, 15),
            'opened_at' => $openedAt,
            'closed_at' => $closedAt,
            'market_session' => fake()->randomElement(MarketSession::cases()),
            'notes' => fake()->boolean(30) ? fake()->sentence() : null,
        ];
    }

    /**
     * Indicate that the operation is still open (no exit price/close date yet).
     */
    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'exit_price' => null,
            'closed_at' => null,
        ]);
    }
}
