<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\StudyReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Participant entry link, e.g. /join/P03-adaptive?key=...
 *
 * GET  shows a consent page (nothing changes, so chat apps that preview links are harmless)
 * POST signs in as the demo user, clears the previous participant's data, sets the
 *      participant code and condition for this session, and opens the dashboard.
 */
class StudyJoinController extends Controller
{
    public function show(Request $request, string $code): View
    {
        [$participant] = $this->authorise($request, $code);

        return view('study.join', [
            'participant' => $participant,
            'code'        => $code,
            'key'         => (string) $request->query('key', ''),
        ]);
    }

    public function start(Request $request, string $code): RedirectResponse
    {
        [$participant, $condition] = $this->authorise($request, $code);

        $user = User::where('email', config('accessibility.study_demo_email'))
            ->where('role', 'user')
            ->first();

        abort_unless($user, 503, 'Demo account not found.');

        Auth::login($user);
        $request->session()->regenerate();

        StudyReset::run($user);

        $request->session()->put('study.participant', $participant);
        $request->session()->put('study.condition', $condition);

        return redirect()->route('user.dashboard');
    }

    /** @return array{0: string, 1: string} participant code and condition */
    private function authorise(Request $request, string $code): array
    {
        abort_unless(config('accessibility.study_join_enabled', true), 404);

        $key = (string) config('accessibility.study_access_key', '');

        // On the live site the link must carry the secret key; without one configured the link stays off.
        if ($key === '') {
            abort_if(app()->isProduction(), 404);
        } else {
            abort_unless(hash_equals($key, (string) $request->input('key', '')), 404);
        }

        abort_unless(
            preg_match('/^([A-Za-z0-9_-]{1,20})-(adaptive|static)$/i', $code, $m),
            404
        );

        return [$m[1], strtolower($m[2])];
    }
}
