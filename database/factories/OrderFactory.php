<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\Client;
use App\Models\Agent;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $orderTypes = ['Chicks', 'Eggs', 'Feeds', 'Vaccines', 'Equipment'];

        return [
            'name' => $this->faker->randomElement($orderTypes),
            'client_id' => Client::factory(), // auto create client
            'agent_id' => Agent::factory(),   // auto create agent
            'quantity' => $this->faker->numberBetween(10, 500),
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
