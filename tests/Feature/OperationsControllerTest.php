<?php

namespace Tests\Feature;

use App\Enums\OperationDirection;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/operations')->assertRedirect('/login');
    }

    public function test_user_only_sees_their_own_operations(): void
    {
        $user = User::factory()->create();
        Operation::factory()->for($user)->create(['symbol' => 'MES']);
        Operation::factory()->for(User::factory())->create(['symbol' => 'MNQ']);

        $response = $this->actingAs($user)->get('/operations');

        $response->assertOk();
        $response->assertSee('MES');
        $response->assertDontSee('MNQ');
    }

    public function test_user_can_create_a_closed_operation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/operations', [
            'symbol' => 'ES',
            'direction' => OperationDirection::Long->value,
            'entry_price' => 100,
            'exit_price' => 110,
            'quantity' => 10,
            'fees' => 5,
            'opened_at' => '2026-01-05T09:00',
            'closed_at' => '2026-01-05T10:00',
        ]);

        $response->assertRedirect('/operations');

        $operation = Operation::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('ES', $operation->symbol);
        $this->assertSame(95.0, $operation->net_pnl);
    }

    public function test_exit_price_and_closed_at_must_be_provided_together(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/operations', [
            'symbol' => 'ES',
            'direction' => OperationDirection::Long->value,
            'entry_price' => 100,
            'exit_price' => 110,
            'quantity' => 10,
            'fees' => 5,
            'opened_at' => '2026-01-05T09:00',
        ]);

        $response->assertSessionHasErrors('exit_price');
        $this->assertSame(0, Operation::count());
    }

    public function test_user_can_update_their_operation(): void
    {
        $user = User::factory()->create();
        $operation = Operation::factory()->for($user)->create(['symbol' => 'ES']);

        $response = $this->actingAs($user)->put("/operations/{$operation->id}", [
            'symbol' => 'NQ',
            'direction' => $operation->direction->value,
            'entry_price' => (float) $operation->entry_price,
            'exit_price' => (float) $operation->exit_price,
            'quantity' => (float) $operation->quantity,
            'fees' => (float) $operation->fees,
            'opened_at' => $operation->opened_at->format('Y-m-d\TH:i'),
            'closed_at' => $operation->closed_at->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect('/operations');
        $this->assertSame('NQ', $operation->fresh()->symbol);
    }

    public function test_user_can_delete_their_own_operation(): void
    {
        $user = User::factory()->create();
        $operation = Operation::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete("/operations/{$operation->id}");

        $response->assertRedirect('/operations');
        $this->assertModelMissing($operation);
    }

    public function test_user_cannot_edit_or_delete_another_users_operation(): void
    {
        $owner = User::factory()->create();
        $operation = Operation::factory()->for($owner)->create();

        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get("/operations/{$operation->id}/edit")->assertNotFound();
        $this->actingAs($intruder)->delete("/operations/{$operation->id}")->assertNotFound();

        $this->assertModelExists($operation);
    }
}
