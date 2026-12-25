<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Models\BacklogItem;
use App\Models\Project;
use App\Services\BoardService;
use Illuminate\View\View;

class BoardController extends Controller
{
    public function __construct(
        private BoardService $board,
    ) {}

    /**
     * Display the Kanban board for a project.
     */
    public function index(Project $project): View
    {
        abort_unless(auth()->user()->can('viewAny', BacklogItem::class), 403);

        $wipStatus = $this->board->columnWipStatus($project->id);

        $items = $project->backlogItems()->with(['assignee', 'activeBlock.owner'])->get();

        // Group items by status for the board columns.
        $columns = [];
        foreach (ItemStatus::cases() as $status) {
            $columns[$status->boardColumn()] = $items->where('status', $status->value)->values()->all();
        }

        return view('board.index', compact('project', 'columns', 'wipStatus'));
    }
}
