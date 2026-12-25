<?php

namespace App\Http\Requests;

use App\Enums\ItemPriority;
use App\Enums\ItemStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BacklogItemUpdateRequest extends FormRequest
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
        $item = $this->route('backlogItem');

        return [
            'epic_id' => ['nullable', 'integer', 'exists:backlog_items,id'],
            'type' => ['sometimes', Rule::enum(ItemType::class)],
            'key' => ['sometimes', 'string', 'max:20', Rule::unique('backlog_items', 'key')->ignore($item->id)->where('project_id', $item->project_id)],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'acceptance_criteria' => ['sometimes', 'nullable', 'string'],
            'story_points' => ['sometimes', 'integer', 'min:0'],
            'priority' => ['sometimes', Rule::enum(ItemPriority::class)],
            'status' => ['sometimes', Rule::enum(ItemStatus::class)],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
