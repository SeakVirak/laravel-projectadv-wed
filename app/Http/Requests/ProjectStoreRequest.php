<?php

namespace App\Http\Requests;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectStoreRequest extends FormRequest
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
        return [
            'key' => ['required', 'string', 'max:10', 'unique:projects,key', 'regex:/^[A-Z0-9]+$/'],
            'name' => ['required', 'string', 'max:255'],
            'objective' => ['nullable', 'string'],
            'team_size' => ['required', 'integer', 'min:1', 'max:500'],
            'duration_weeks' => ['required', 'integer', 'min:1', 'max:520'],
            'external_customer' => ['boolean'],
            'contract' => ['boolean'],
            'criticality' => ['required', Rule::enum(ProjectCriticality::class)],
            'profile' => ['sometimes', Rule::enum(ProjectProfile::class)],
            'status' => ['sometimes', Rule::enum(ProjectStatus::class)],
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
            'key' => 'project key',
            'team_size' => 'team size',
            'duration_weeks' => 'duration in weeks',
            'external_customer' => 'external customer',
        ];
    }
}
