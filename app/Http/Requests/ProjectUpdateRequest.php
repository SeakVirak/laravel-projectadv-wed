<?php

namespace App\Http\Requests;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectUpdateRequest extends FormRequest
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
            'key' => ['sometimes', 'string', 'max:10', 'unique:projects,key,'.$project->id, 'regex:/^[A-Z0-9]+$/'],
            'name' => ['sometimes', 'string', 'max:255'],
            'objective' => ['sometimes', 'nullable', 'string'],
            'team_size' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'duration_weeks' => ['sometimes', 'integer', 'min:1', 'max:520'],
            'external_customer' => ['sometimes', 'boolean'],
            'contract' => ['sometimes', 'boolean'],
            'criticality' => ['sometimes', Rule::enum(ProjectCriticality::class)],
            'profile' => ['sometimes', Rule::enum(ProjectProfile::class)],
            'status' => ['sometimes', Rule::enum(ProjectStatus::class)],
        ];
    }
}
