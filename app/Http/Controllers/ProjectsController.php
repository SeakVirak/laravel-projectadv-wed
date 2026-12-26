<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;
use App\Models\Project;
use App\Services\ProjectMembershipService;
use App\Services\ProjectProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectsController extends Controller
{
    public function __construct(
        private ProjectMembershipService $membership,
        private ProjectProfileService $profile,
    ) {}

    /**
     * Display a listing of the projects visible to the user.
     */
    public function index(\Illuminate\Http\Request $request): View
    {
        $projects = $this->membership
            ->visibleProjects(auth()->user())
            ->with('users')
            ->latest()
            ->get();

        if ($request->has('select_project')) {
            $request->session()->flash('error', 'Select a project first.');
        }

        return view('projects.index', compact('projects'));
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): View
    {
        abort_unless(auth()->user()->can('view', $project), 403);

        $project->load('users', 'createdBy');

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        abort_unless(auth()->user()->can('create', Project::class), 403);

        return view('projects.create');
    }

    /**
     * Store a newly created project.
     */
    public function store(ProjectStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['profile'] = $this->profile->suggest($data)->value;
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        $project = Project::create($data);

        return redirect()->route('projects.show', $project)
            ->with('success', "Project {$project->key} created as Draft.");
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        abort_unless(auth()->user()->can('update', $project), 403);

        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified project.
     */
    public function update(ProjectUpdateRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated.');
    }

    /**
     * Activate the specified project (Draft -> Active).
     */
    public function activate(Project $project): RedirectResponse
    {
        abort_unless(auth()->user()->can('update', $project), 403);

        $this->profile->activate(auth()->user(), $project);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project is now Active.');
    }
}
