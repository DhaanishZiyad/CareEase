<?php

namespace App\Http\Controllers;

use App\Models\StruggleEvent;
use App\Support\Study;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StruggleEventController extends Controller
{
    /**
     * Store a newly recorded struggle event.
     *
     * Accepts JSON: { screen, event_type, trigger_value }
     * Returns 201 on success, 422 on validation failure.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'screen'        => ['required', 'string', 'max:100'],
            'event_type'    => ['required', 'string', 'in:repeated_error,idle_timeout,back_navigation,dead_taps,rapid_taps'],
            'trigger_value' => ['required', 'integer'],
        ]);

        StruggleEvent::create([
            'user_id'          => auth()->id(), // null if unauthenticated (guest)
            'participant_code' => Study::participant(),
            'study_condition'  => Study::condition(),
            'screen'        => $validated['screen'],
            'event_type'    => $validated['event_type'],
            'trigger_value' => $validated['trigger_value'],
        ]);

        return response()->json(['success' => true], 201);
    }
}
