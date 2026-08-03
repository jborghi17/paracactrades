<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CryptoPriceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/crypto-price?symbol=BTC')->assertRedirect('/login');
    }

    public function test_returns_price_for_a_known_symbol(): void
    {
        Http::fake([
            'api.coingecko.com/*' => Http::response(['bitcoin' => ['usd' => 67234.12]], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/crypto-price?symbol=btc');

        $response->assertOk();
        $response->assertJson(['price' => 67234.12]);
    }

    public function test_returns_404_for_an_unsupported_symbol(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/crypto-price?symbol=ES');

        $response->assertNotFound();
        $response->assertJsonStructure(['error']);
    }

    public function test_returns_404_when_coingecko_request_fails(): void
    {
        Http::fake([
            'api.coingecko.com/*' => Http::response(null, 500),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/crypto-price?symbol=ETH');

        $response->assertNotFound();
    }
}
