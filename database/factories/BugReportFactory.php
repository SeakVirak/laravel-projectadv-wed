<?php

namespace Database\Factories;

use App\Enums\BugSeverity;
use App\Enums\BugWhereFound;
use App\Models\BacklogItem;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BugReport>
 */
class BugReportFactory extends Factory
{
    /**
     * The current model being created by the factory.
     */
    protected $model = BugReport::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'severity' => fake()->randomElement(BugSeverity::cases())->value,
            'where_found' => fake()->randomElement(BugWhereFound::cases())->value,
            'steps' => fake()->sentence(),
            'expected_result' => fake()->sentence(),
            'actual_result' => fake()->sentence(),
            'related_item_id' => BacklogItem::factory(),
            'status' => 'open',
            'created_by' => User::factory(),
        ];
    }
}
