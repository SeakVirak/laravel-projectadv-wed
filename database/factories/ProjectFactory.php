<?php

namespace Database\Factories;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * The current model being created by the factory.
     */
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => strtoupper(fake()->unique()->bothify('???')),
            'name' => fake()->catchPhrase(),
            'objective' => fake()->sentence(),
            'team_size' => fake()->numberBetween(2, 10),
            'duration_weeks' => fake()->numberBetween(4, 24),
            'external_customer' => fake()->boolean(),
            'contract' => fake()->boolean(),
            'criticality' => fake()->randomElement(array_column(ProjectCriticality::cases(), 'value')),
            'profile' => ProjectProfile::Standard->value,
            'status' => 'draft',
            'created_by' => User::factory(),
        ];
    }
}
