<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'order_number' => (string) Str::uuid(),
            'amount' => fake()->numberBetween(10000, 1000000),
            'currency' => 'IDR',
            'status' => Order::STATUS_PENDING,
            'midtrans_order_id' => null,
            'payment_url' => null,
            'paid_at' => null,
        ];
    }
}
