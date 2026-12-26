<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Remember the last project the user opened in the session.
 *
 * Project-scoped sidebar links (Backlog, Board, Sprints, Bug Reports)
 * use the current project from the URL, falling back to the last one
 * opened that is stored in the session. Only projects the user can view
 * are remembered.
 */
class SetCurrentProject
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && $project = $request->route('project')) {
            if (auth()->user()->can('view', $project)) {
                $request->session()->put('current_project_id', $project->id);
            }
        }

        return $next($request);
    }
}
