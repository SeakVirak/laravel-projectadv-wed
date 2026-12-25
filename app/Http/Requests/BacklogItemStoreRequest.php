<?php

namespace App\Http\Requests;

use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use App\Enums\ItemType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BacklogItemStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->canCreateProjects();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'project_id' => ['sometimes', 'integer', 'exists:projects,id'],
            'epic_id' => ['nullable', 'integer', 'exists:backlog_items,id'],
            'type' => ['required', Rule::enum(ItemType::class)],
            'key' => ['required', 'string', 'max:20', Rule::unique('backlog_items', 'key')->where('project_id', $project->id)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'acceptance_criteria' => ['nullable', 'string'],
            'story_points' => ['nullable', 'integer', 'min:0'],
            'priority' => ['sometimes', Rule::enum(ItemPriority::class)],
            'status' => ['sometimes', Rule::enum(ItemStatus::class)],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'epic_id' => 'epic',
            'assignee_id' => 'assignee',
            'story_points' => 'story points',
            'acceptance_criteria' => 'acceptance criteria',
        ];
    }
}
