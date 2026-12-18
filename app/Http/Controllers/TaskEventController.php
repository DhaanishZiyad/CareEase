<?php

namespace App\Http\Controllers;

use App\Models\TaskEvent;
use App\Support\Study;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskEventController extends Controller
{
    /**
     * Record that a task screen was opened ("started") or its task finished
     * ("completed"). Completion time is the gap between the two for one
     * participant and screen.
     *
     * Accepts JSON: { screen, event }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'screen' => ['required', 'string', 'max:100'],
            'event'  => ['required', 'string', 'in:started,completed'],
        ]);

        TaskEvent::create([
            'user_id'           => auth()->id(),
            'participant_code'  => Study::participant(),
            'study_condition'   => Study::condition(),
            'screen'            => $validated['screen'],
            'event'             => $validated['event'],
        ]);

        return response()->json(['success' => true], 201);
    }
}
