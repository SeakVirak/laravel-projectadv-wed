<?php

namespace App\Http\Controllers;

use App\Http\Requests\BugReportStoreRequest;
use App\Models\BugReport;
use App\Models\Project;
use App\Notifications\BugReportNotification;
use App\Services\BugReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BugReportsController extends Controller
{
    public function __construct(
        private BugReportService $bugReportService,
    ) {}

    /**
     * Display the bug reports for a project.
     */
    public function index(Project $project): View
    {
        abort_unless(auth()->user()->can('viewAny', BugReport::class), 403);

        $bugs = $project->bugReports()->with('relatedItem', 'createdBy')->get();

        return view('bugs.index', compact('project', 'bugs'));
    }

    /**
     * Show the form for creating a new bug report.
     */
    public function create(Project $project): View
    {
        abort_unless(auth()->user()->can('create', $project), 403);

        $items = $project->backlogItems()->get();

        // Compute who will be notified before saving (preview).
        $preview = null;
        if (request()->has('preview_severity')) {
            $previewBug = new BugReport([
                'title' => request('preview_title', ''),
                'severity' => request('preview_severity'),
                'related_item_id' => request('preview_related_item_id'),
            ]);
            $previewBug->setRelation('project', $project);
            $previewBug->setRelation('relatedItem', $previewBug->related_item_id
                ? $project->backlogItems()->find(request('preview_related_item_id'))
                : null);
            $preview = $this->bugReportService->notificationSummary($previewBug, $project, auth()->user());
        }

        return view('bugs.create', compact('project', 'items', 'preview'));
    }

    /**
     * Store a newly created bug report.
     */
    public function store(BugReportStoreRequest $request, Project $project): RedirectResponse
    {
        $result = $this->bugReportService->create(auth()->user(), $project, $request->validated());

        $bug = $result['bug'];

        // Notify the appropriate users.
        foreach (BugReportNotification::recipientsFor($bug) as $recipient) {
            $recipient->notify(new BugReportNotification($bug, $result['notification']));
        }

        return redirect()->route('bugs.index', $project)
            ->with('success', "Bug report {$bug->title} created.");
    }

    /**
     * Display the specified bug report.
     */
    public function show(Project $project, BugReport $bug): View
    {
        abort_unless(auth()->user()->can('view', $bug), 403);

        $bug->load('relatedItem', 'createdBy', 'sprint');

        return view('bugs.show', compact('project', 'bug'));
    }

    /**
     * Show the form for editing the specified bug report.
     */
    public function edit(Project $project, BugReport $bug): View
    {
        abort_unless(auth()->user()->can('update', $bug), 403);

        $items = $project->backlogItems()->get();

        return view('bugs.edit', compact('project', 'bug', 'items'));
    }

    /**
     * Update the specified bug report.
     */
    public function update(Project $project, BugReport $bug): RedirectResponse
    {
        abort_unless(auth()->user()->can('update', $bug), 403);

        request()->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'severity' => ['sometimes', 'required'],
            'where_found' => ['sometimes', 'required'],
            'steps' => ['sometimes', 'required', 'string'],
            'expected_result' => ['sometimes', 'required', 'string'],
            'actual_result' => ['sometimes', 'required', 'string'],
            'related_item_id' => ['sometimes', 'nullable', 'integer', 'exists:backlog_items,id'],
            'status' => ['sometimes', 'required', 'string'],
        ]);

        $bug->update(request()->only([
            'title', 'severity', 'where_found', 'steps',
            'expected_result', 'actual_result', 'related_item_id', 'status',
        ]));

        return redirect()->route('bugs.show', [$project, $bug])
            ->with('success', 'Bug report updated.');
    }

    /**
     * Delete the specified bug report.
     */
    public function destroy(Project $project, BugReport $bug): RedirectResponse
    {
        abort_unless(auth()->user()->can('delete', $bug), 403);

        $bug->delete();

        return redirect()->route('bugs.index', $project)
            ->with('success', 'Bug report deleted.');
    }
}
