<?php

namespace App\Http\Controllers;

use App\Support\Study;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Researcher-only controls for a usability session. These URLs are not linked
 * anywhere in the interface.
 *
 *   /study/session?p=P01&condition=adaptive   set participant and condition
 *   /study/session?condition=reset            clear both
 *   /study/status                             show the current settings (JSON)
 */
class StudySessionController extends Controller
{
    public function set(Request $request): RedirectResponse
    {
        abort_unless(config('accessibility.study_control_enabled', true), 404);

        $validator = Validator::make($request->query(), [
            'p'         => ['nullable', 'regex:/^[A-Za-z0-9_-]{1,20}$/'],
            'condition' => ['nullable', 'in:adaptive,static,reset'],
        ]);

        if ($validator->fails()) {
            abort(422, $validator->errors()->first());
        }

        $data = $validator->validated();

        if (($data['condition'] ?? null) === 'reset') {
            $request->session()->forget(['study.participant', 'study.condition']);
        } else {
            if (! empty($data['p'])) {
                $request->session()->put('study.participant', $data['p']);
            }
            if (! empty($data['condition'])) {
                $request->session()->put('study.condition', $data['condition']);
            }
        }

        return redirect()->route('user.dashboard');
    }

    public function status(): JsonResponse
    {
        abort_unless(config('accessibility.study_control_enabled', true), 404);

        return response()->json([
            'participant' => Study::participant(),
            'condition'   => Study::condition(),
            'adaptive'    => Study::adaptive(),
        ]);
    }
}
