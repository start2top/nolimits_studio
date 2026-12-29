<?php

namespace Database\Factories;

use App\Models\Brief;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Brief>
 */
class BriefFactory extends Factory
{
    protected $model = Brief::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Анна Иванова',
            'contact' => '+79001234567',
            'email' => 'anna@example.com',
            'answers' => [
                'goal' => 'Получать заявки (лиды)',
                'audience' => 'Частные лица (B2C)',
            ],
        ];
    }
}
