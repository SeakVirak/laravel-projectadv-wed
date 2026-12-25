<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Requests\BacklogItemStoreRequest;
use App\Http\Requests\BacklogItemUpdateRequest;
use App\Http\Requests\ItemBlockRequest;
use App\Http\Requests\ItemMoveRequest;
use App\Http\Requests\ItemOrderRequest;
use App\Http\Requests\ItemUnblockRequest;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Models\User;
use App\Services\BoardService;
use App\Services\ItemBlockingService;
use App\Services\ItemOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BacklogItemsController extends Controller
{
    public function __construct(
        private ItemOrderService $order,
        private BoardService $board,
        private ItemBlockingService $blocking,
    ) {}

    /**
     * Display the backlog for a project.
     */
    public function index(Project $project): View
    {
        abort_unless(auth()->user()->can('viewAny', BacklogItem::class), 403);

        $items = $project->backlogItems()->with(['epic', 'assignee', 'createdBy', 'activeBlock'])->get();

        return view('backlog.index', compact('project', 'items'));
    }

    /**
     * Show the form for creating a new backlog item.
     */
    public function create(Project $project): View
    {
        abort_unless(auth()->user()->can('create', BacklogItem::class), 403);

        $epics = $project->backlogItems()->where('type', 'epic')->get();
        $nextKey = $this->nextKey($project);

        return view('backlog.create', compact('project', 'epics', 'nextKey'));
    }

    /**
     * Store a newly created backlog item.
     */
    public function store(BacklogItemStoreRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();
        $data['project_id'] = $project->id;
        $data['position'] = $this->order->nextPosition($project->id);
        $data['created_by'] = auth()->id();
        $data['status'] = $data['status'] ?? 'todo';

        $item = BacklogItem::create($data);

        return redirect()->route('backlog.index', $project)
            ->with('success', "Item {$item->key} created.");
    }

    /**
     * Display the specified backlog item.
     */
    public function show(Project $project, BacklogItem $backlogItem): View
    {
        abort_unless(auth()->user()->can('view', $backlogItem), 403);

        $backlogItem->load('epic', 'children', 'assignee', 'createdBy', 'statusHistory.changedBy', 'activeBlock.owner');

        return view('backlog.show', compact('project', 'backlogItem'));
    }

    /**
     * Show the form for editing the specified backlog item.
     */
    public function edit(Project $project, BacklogItem $backlogItem): View
    {
        abort_unless(auth()->user()->can('update', $backlogItem), 403);

        $epics = $project->backlogItems()->where('type', 'epic')->where('id', '!=', $backlogItem->id)->get();

        return view('backlog.edit', compact('project', 'backlogItem', 'epics'));
    }

    /**
     * Update the specified backlog item.
     */
    public function update(BacklogItemUpdateRequest $request, Project $project, BacklogItem $backlogItem): RedirectResponse
    {
        $backlogItem->update($request->validated());

        return redirect()->route('backlog.show', [$project, $backlogItem])
            ->with('success', 'Item updated.');
    }

    /**
     * Reorder backlog items (drag-and-drop).
     */
    public function reorder(ItemOrderRequest $request, Project $project): RedirectResponse
    {
        $this->order->reorder($project->id, $request->validated('order'));

        return back()->with('success', 'Order saved.');
    }

    /**
     * Move an item to a new status (board drag).
     */
    public function move(ItemMoveRequest $request, Project $project, BacklogItem $backlogItem): RedirectResponse
    {
        $newStatus = ItemStatus::from($request->validated('status'));

        if ($this->board->wouldExceedWipLimit($backlogItem, $newStatus)) {
            return back()->withErrors(['status' => 'Moving this item would exceed the column WIP limit.']);
        }

        $this->board->moveToStatus($backlogItem, $newStatus, auth()->user());

        return back()->with('success', "Item {$backlogItem->key} moved to {$newStatus->label()}.");
    }

    /**
     * Block a backlog item.
     */
    public function block(ItemBlockRequest $request, Project $project, BacklogItem $backlogItem): RedirectResponse
    {
        $this->blocking->block($backlogItem, $request->validated('reason'), User::find($request->validated('owner_id')));

        return back()->with('success', 'Item blocked.');
    }

    /**
     * Unblock a backlog item.
     */
    public function unblock(ItemUnblockRequest $request, Project $project, BacklogItem $backlogItem): RedirectResponse
    {
        $this->blocking->unblock($backlogItem);

        return back()->with('success', 'Item unblocked.');
    }

    /**
     * Delete the specified backlog item.
     */
    public function destroy(Project $project, BacklogItem $backlogItem): RedirectResponse
    {
        abort_unless(auth()->user()->can('delete', $backlogItem), 403);

        $backlogItem->delete();

        return redirect()->route('backlog.index', $project)
            ->with('success', 'Item deleted.');
    }

    /**
     * Compute the next sequential key (TMP-1, TMP-2...) for a project.
     */
    private function nextKey(Project $project): string
    {
        $last = $project->backlogItems()->max('key');

        if (! $last || ! preg_match('/^(.+)-(\\d+)$/', $last, $m)) {
            return $project->key.'-1';
        }

        return $m[1].'-'.((int) $m[2] + 1);
    }
}
