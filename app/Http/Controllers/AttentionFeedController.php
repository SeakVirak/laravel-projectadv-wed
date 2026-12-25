<?php

namespace App\Http\Controllers;

use App\Services\AttentionFeedService;
use Illuminate\View\View;

class AttentionFeedController extends Controller
{
    public function __construct(
        private AttentionFeedService $feed,
    ) {}

    /**
     * Display the attention feed of warnings.
     */
    public function index(): View
    {
        $user = auth()->user();

        if ($user->seesAllProjects()) {
            $warnings = $this->feed->feedForUser($user);
        } else {
            $warnings = [];
            foreach ($user->projects as $project) {
                $warnings = array_merge($warnings, $this->feed->feedForProject($project, $user));
            }
            usort($warnings, fn ($a, $b) => $this->rank($b) <=> $this->rank($a));
        }

        return view('attention-feed.index', compact('warnings'));
    }

    private function rank(array $warning): int
    {
        return match ($warning['severity']) {
            'critical' => 4,
            'high' => 3,
            'medium' => 2,
            default => 1,
        };
    }
}
