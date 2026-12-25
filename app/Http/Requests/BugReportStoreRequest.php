<?php

namespace App\Http\Requests;

use App\Enums\BugSeverity;
use App\Enums\BugWhereFound;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BugReportStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $this->user()->seesAllProjects() || $project->users->contains($this->user()->id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'severity' => ['required', Rule::enum(BugSeverity::class)],
            'where_found' => ['required', Rule::enum(BugWhereFound::class)],
            'steps' => ['required', 'string'],
            'expected_result' => ['required', 'string'],
            'actual_result' => ['required', 'string'],
            'related_item_id' => ['nullable', 'integer', 'exists:backlog_items,id'],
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
            'where_found' => 'where found',
            'related_item_id' => 'related item',
            'expected_result' => 'expected result',
            'actual_result' => 'actual result',
        ];
    }
}
