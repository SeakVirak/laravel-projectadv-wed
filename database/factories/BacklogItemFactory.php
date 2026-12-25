<?php

namespace Database\Factories;

use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use App\Enums\ItemType;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BacklogItem>
 */
class BacklogItemFactory extends Factory
{
    /**
     * The current model being created by the factory.
     */
    protected $model = BacklogItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(ItemType::cases())->value;

        return [
            'project_id' => Project::factory(),
            'type' => $type,
            'key' => fake()->unique()->bothify('???-#'),
            'title' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'acceptance_criteria' => fake()->sentence(),
            'story_points' => fake()->randomElement([0, 1, 2, 3, 5, 8, 13]),
            'priority' => fake()->randomElement(ItemPriority::cases())->value,
            'status' => fake()->randomElement(ItemStatus::cases())->value,
            'assignee_id' => User::factory(),
            'position' => fake()->numberBetween(1, 20),
            'created_by' => User::factory(),
        ];
    }

    /**
     * Indicate that the item is an epic.
     */
    public function epic(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ItemType::Epic->value,
        ]);
    }

    /**
     * Indicate that the item is a bug.
     */
    public function bug(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ItemType::Bug->value,
        ]);
    }
}
