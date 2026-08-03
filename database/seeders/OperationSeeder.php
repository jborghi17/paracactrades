<?php

namespace Database\Seeders;

use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $user = User::first() ?? User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Operation::factory()->count(60)->for($user)->create();
        Operation::factory()->count(5)->open()->for($user)->create();
    }
}
