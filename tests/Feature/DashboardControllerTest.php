<?php

namespace Tests\Feature;

use App\Enums\OperationDirection;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_reflects_only_the_authenticated_users_closed_operations(): void
    {
        $user = User::factory()->create();

        Operation::factory()->for($user)->create([
            'direction' => OperationDirection::Long,
            'entry_price' => 100,
            'exit_price' => 110,
            'quantity' => 10,
            'fees' => 5,
            'closed_at' => now(),
        ]);

        Operation::factory()->for(User::factory())->create([
            'direction' => OperationDirection::Long,
            'entry_price' => 100,
            'exit_price' => 200,
            'quantity' => 100,
            'fees' => 0,
            'closed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('95.00');
        $response->assertSee('100.0%');
    }
}
