<?php

namespace Database\Factories;

use App\Enums\SprintState;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sprint>
 */
class SprintFactory extends Factory
{
    /**
     * The current model being created by the factory.
     */
    protected $model = Sprint::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('+1 week', '+2 weeks');
        $end = (clone $start)->modify('+2 weeks');

        return [
            'project_id' => Project::factory(),
            'name' => fake()->word().' Sprint',
            'goal' => fake()->sentence(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'state' => SprintState::Planned->value,
            'capacity' => fake()->numberBetween(20, 50),
            'capacity_note' => null,
            'created_by' => User::factory(),
        ];
    }
}
