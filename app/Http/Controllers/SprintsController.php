<?php

namespace App\Http\Controllers;

use App\Enums\SprintState;
use App\Http\Requests\SprintStoreRequest;
use App\Http\Requests\SprintUpdateRequest;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\Sprint;
use App\Services\SprintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SprintsController extends Controller
{
    public function __construct(
        private SprintService $sprintService,
    ) {}

    /**
     * Display the sprints for a project.
     */
    public function index(Project $project): View
    {
        abort_unless(auth()->user()->can('viewAny', Sprint::class), 403);

        $sprints = $project->sprints()->withCount('items')->get();

        return view('sprints.index', compact('project', 'sprints'));
    }

    /**
     * Show the form for creating a new sprint.
     */
    public function create(Project $project): View
    {
        abort_unless(auth()->user()->can('create', $project), 403);

        return view('sprints.create', compact('project'));
    }

    /**
     * Store a newly created sprint.
     */
    public function store(SprintStoreRequest $request, Project $project): RedirectResponse
    {
        try {
            $sprint = $this->sprintService->create(auth()->user(), $project, $request->validated());
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['sprint' => $e->getMessage()])->withInput();
        }

        return redirect()->route('sprints.show', [$project, $sprint])
            ->with('success', "Sprint {$sprint->name} created as Planned.");
    }

    /**
     * Display the specified sprint.
     */
    public function show(Project $project, Sprint $sprint): View
    {
        abort_unless(auth()->user()->can('view', $sprint), 403);

        $sprint->load('items.assignee', 'bugReports');
        $checklist = $this->sprintService->startChecklist($sprint);

        $availableItems = $project->backlogItems()->whereNull('sprint_id')->get();
        $nextSprints = $sprint->isActive()
            ? $project->sprints()->where('id', '!=', $sprint->id)->where('state', SprintState::Planned->value)->get()
            : collect();

        return view('sprints.show', compact('project', 'sprint', 'checklist', 'availableItems', 'nextSprints'));
    }

    /**
     * Show the form for editing the specified sprint.
     */
    public function edit(Project $project, Sprint $sprint): View
    {
        abort_unless(auth()->user()->can('update', $sprint), 403);

        return view('sprints.edit', compact('project', 'sprint'));
    }

    /**
     * Update the specified sprint.
     */
    public function update(SprintUpdateRequest $request, Project $project, Sprint $sprint): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['start_date']) || isset($data['end_date'])) {
            try {
                $this->sprintService->validateNoOverlap(
                    $project,
                    $data['start_date'] ?? $sprint->start_date->format('Y-m-d'),
                    $data['end_date'] ?? $sprint->end_date->format('Y-m-d'),
                    $sprint,
                );
            } catch (\InvalidArgumentException $e) {
                return back()->withErrors(['sprint' => $e->getMessage()])->withInput();
            }
        }

        $sprint->update($data);

        return redirect()->route('sprints.show', [$project, $sprint])
            ->with('success', 'Sprint updated.');
    }

    /**
     * Start the sprint.
     */
    public function start(Project $project, Sprint $sprint): RedirectResponse
    {
        abort_unless(auth()->user()->can('start', $sprint), 403);

        request()->validate([
            'capacity' => ['sometimes', 'integer', 'min:0'],
            'capacity_note' => ['sometimes', 'nullable', 'string'],
            'goal' => ['sometimes', 'nullable', 'string'],
        ]);

        try {
            $checklist = $this->sprintService->start(auth()->user(), $sprint, request()->all());
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['sprint' => $e->getMessage()]);
        }

        if ($checklist['points_over_capacity'] && empty(request('capacity_note'))) {
            return back()->withErrors(['capacity_note' => 'A capacity note is required when points exceed capacity.']);
        }

        return redirect()->route('sprints.show', [$project, $sprint])
            ->with('success', 'Sprint started.');
    }

    /**
     * Complete the sprint.
     */
    public function complete(Project $project, Sprint $sprint): RedirectResponse
    {
        abort_unless(auth()->user()->can('complete', $sprint), 403);

        $nextSprintId = request('next_sprint_id');

        $this->sprintService->complete(auth()->user(), $sprint, ['next_sprint_id' => $nextSprintId]);

        return redirect()->route('sprints.index', $project)
            ->with('success', 'Sprint completed.');
    }

    /**
     * Delete the sprint (planned only).
     */
    public function destroy(Project $project, Sprint $sprint): RedirectResponse
    {
        abort_unless(auth()->user()->can('delete', $sprint), 403);

        $this->sprintService->delete(auth()->user(), $sprint);

        return redirect()->route('sprints.index', $project)
            ->with('success', 'Sprint deleted. Items returned to backlog.');
    }

    /**
     * Add a backlog item to the sprint.
     */
    public function addItem(Project $project, Sprint $sprint): RedirectResponse
    {
        abort_unless(auth()->user()->can('update', $sprint), 403);

        request()->validate([
            'backlog_item_id' => ['required', 'integer', 'exists:backlog_items,id'],
        ]);

        $item = BacklogItem::find(request('backlog_item_id'));
        $this->sprintService->addItem($sprint, $item);

        return back()->with('success', "Item {$item->key} added to sprint.");
    }

    /**
     * Remove a backlog item from the sprint.
     */
    public function removeItem(Project $project, Sprint $sprint, BacklogItem $backlogItem): RedirectResponse
    {
        abort_unless(auth()->user()->can('update', $sprint), 403);

        $this->sprintService->removeItem($sprint, $backlogItem);

        return back()->with('success', "Item {$backlogItem->key} removed from sprint.");
    }
}
