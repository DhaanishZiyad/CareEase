<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StruggleEventController;
use App\Http\Controllers\StudyExportController;
use App\Http\Controllers\StudyJoinController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\TaskEventController;
use Illuminate\Support\Facades\Route;

// ── Struggle Detection API ───────────────────────────────────
// Accepts auth or guest (user_id nullable). No CSRF exemption needed
// since this is a standard web route using the session cookie.

Route::post('/api/struggle-events', [StruggleEventController::class, 'store'])
    ->middleware('web')
    ->name('api.struggle-events.store');

Route::post('/api/task-events', [TaskEventController::class, 'store'])
    ->middleware('web')
    ->name('api.task-events.store');

// ── Study session controls (researcher only, not linked in the UI) ──
Route::middleware('auth')->prefix('study')->name('study.')->group(function () {
    Route::get('/session', [StudySessionController::class, 'set'])->name('set');
    Route::get('/status', [StudySessionController::class, 'status'])->name('status');
});


// ── Participant entry link and researcher export (protected by secret keys, see config/accessibility.php) ──
Route::get('/join/{code}', [StudyJoinController::class, 'show'])->name('study.join');
Route::post('/join/{code}', [StudyJoinController::class, 'start'])->name('study.join.start');
Route::get('/study/export', [StudyExportController::class, 'index'])->name('study.export');
Route::get('/study/export/{file}', [StudyExportController::class, 'download'])->name('study.export.file');

// ── Public ───────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ── Legacy redirect (keeps old bookmarks working) ────────────

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->isSupport()) {
        return redirect()->route('support.select-user');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth'])->name('dashboard');

// ── User Routes ──────────────────────────────────────────────

Route::middleware(['auth', 'verified', 'role.user'])->prefix('user')->name('user.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $allMedications = $user->medications()->where('status', 'active')->get();

        // Build a flat list of all scheduled doses for today
        $todayMeds = [];
        foreach ($allMedications as $med) {
            $times = $med->times ?? [];
            foreach ($times as $time) {
                $todayMeds[] = [
                    'medication' => $med,
                    'time' => $time,
                    'carbon' => \Carbon\Carbon::parse($time),
                ];
            }
        }

        usort($todayMeds, fn($a, $b) => $a['carbon']->timestamp <=> $b['carbon']->timestamp);

        // Load today's medication logs — two formats:
        // 1. takenToday = 'med_id:time' strings for per-dose deduplication
        // 2. takenMedIds = just medication IDs, for card-level taken state
        $logsToday = $user->medicationLogs()
            ->whereDate('scheduled_date', today())
            ->get();

        $takenToday = $logsToday
            ->mapWithKeys(fn($log) => [$log->medication_id . ':' . $log->scheduled_time => $log->status ?? 'taken'])
            ->toArray();

        $takenMedIds = $logsToday
            ->pluck('medication_id')
            ->unique()
            ->toArray();

        $now = now();
        $timeline = collect();

        // Filter out taken medications
        $untakenToday = array_filter($todayMeds, function($item) use ($takenToday) {
            $key = $item['medication']->id . ':' . $item['time'];
            return !array_key_exists($key, $takenToday);
        });

        // Group remaining today's doses by time
        $groupedUntaken = collect($untakenToday)->groupBy('time');

        // 1. Gather all untaken meds for today into time slots
        foreach ($groupedUntaken as $time => $medsAtTime) {
            $firstMed = $medsAtTime->first();
            $timeline->push([
                'type' => 'timeSlot',
                'time' => $time,
                'meds' => $medsAtTime,
                'carbon' => $firstMed['carbon'],
                'sort_time' => $firstMed['carbon']->timestamp,
                'isTomorrow' => false
            ]);
        }

        // Future med rollover logic removed as per user preference (Home page is only for today).

        // 2. Gather active appointments
        $allAppointments = $user->appointments()
            ->where('status', '!=', 'cancelled')
            ->with('provider')
            ->get();
            
        foreach ($allAppointments as $appt) {
            $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
            
            // Only add to Dashboard timeline if the appointment is in the future AND happening today
            if (!$apptCarbon->isPast() && $apptCarbon->isToday()) {
                $timeline->push([
                    'type' => 'appointment',
                    'appointment' => $appt,
                    'carbon' => $apptCarbon,
                    'sort_time' => $apptCarbon->timestamp,
                ]);
            }
        }

        // 3. Sort the timeline chronologically
        $timeline = $timeline->sortBy('sort_time')->values();

        // 4. Extract Focal Point and Horizon
        $nextActivity = $timeline->first();
        $subsequentEvents = $timeline->slice(1, 2); // Get next 2 items

        return view('user.dashboard', compact('nextActivity', 'subsequentEvents'));
    })->name('dashboard');

    // Time Slot View
    Route::get('/medications/schedule/{time}', function ($time) {
        $user = auth()->user();
        $allMedications = $user->medications()->where('status', 'active')->get();
        
        $medsAtTime = [];
        foreach ($allMedications as $med) {
            $times = $med->times ?? [];
            if (in_array($time, $times)) {
                $medsAtTime[] = [
                    'medication' => $med,
                    'time' => $time,
                    'carbon' => \Carbon\Carbon::parse($time),
                ];
            }
        }

        if (count($medsAtTime) === 0) {
            return redirect()->route('user.dashboard')->with('error', 'No medications scheduled for this time.');
        }

        $takenToday = $user->medicationLogs()
            ->whereDate('scheduled_date', today())
            ->where('scheduled_time', $time)
            ->get()
            ->mapWithKeys(fn($log) => [$log->medication_id . ':' . $log->scheduled_time => $log->status ?? 'taken'])
            ->toArray();

        return view('user.medication-timeslot', compact('time', 'medsAtTime', 'takenToday'));
    })->name('medications.timeslot');

    // Medications
    Route::get('/medications', function () {
        $user = auth()->user();
        $allMedications = $user->medications()->where('status', 'active')->get();

        $todayMeds = [];
        foreach ($allMedications as $med) {
            $times = $med->times ?? [];
            foreach ($times as $time) {
                $todayMeds[] = [
                    'medication' => $med,
                    'time' => $time,
                    'carbon' => \Carbon\Carbon::parse($time),
                ];
            }
        }

        usort($todayMeds, fn($a, $b) => $a['carbon']->timestamp <=> $b['carbon']->timestamp);

        // Group the doses by time for the view
        $groupedMeds = collect($todayMeds)->groupBy('time');

        $takenToday = $user->medicationLogs()
            ->whereDate('scheduled_date', today())
            ->get()
            ->mapWithKeys(fn($log) => [$log->medication_id . ':' . $log->scheduled_time => $log->status ?? 'taken'])
            ->toArray();

        return view('user.medications', compact('groupedMeds', 'takenToday'));
    })->name('medications');

    // Mark medication as taken (AJAX-ready)
    Route::post('/medications/{medication}/take', function (\App\Models\Medication $medication) {
        // Read scheduled_time from JSON body (Fetch API) or form data
        $scheduledTime = request()->json('scheduled_time') ?? request()->input('scheduled_time', now()->format('h:i A'));
        $today = now()->toDateString();
        $userId = auth()->id();

        // Prevent duplicate logs for the same dose
        $alreadyTaken = \App\Models\MedicationLog::where('medication_id', $medication->id)
            ->where('user_id', $userId)
            ->whereDate('scheduled_date', today())
            ->where('scheduled_time', $scheduledTime)
            ->exists();

        if (!$alreadyTaken) {
            \App\Models\MedicationLog::create([
                'medication_id' => $medication->id,
                'user_id' => $userId,
                'taken_at' => now(),
                'scheduled_time' => $scheduledTime,
                'scheduled_date' => $today,
            ]);
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Medication marked as taken!']);
        }

        return back()->with('success', 'Medication marked as taken!');
    })->name('medications.take');

    // Skip a medication
    Route::post('/medications/{medication}/skip', function (\App\Models\Medication $medication) {
        $userId = auth()->id();
        if ($medication->user_id !== $userId) abort(403);

        $scheduledTime = request()->input('scheduled_time');
        $today = today()->format('Y-m-d');

        // Check if log already exists
        $alreadyLogged = \App\Models\MedicationLog::where('medication_id', $medication->id)
            ->where('user_id', $userId)
            ->whereDate('scheduled_date', today())
            ->where('scheduled_time', $scheduledTime)
            ->exists();

        if (!$alreadyLogged) {
            \App\Models\MedicationLog::create([
                'medication_id' => $medication->id,
                'user_id' => $userId,
                'taken_at' => null,
                'scheduled_time' => $scheduledTime,
                'scheduled_date' => $today,
                'status' => 'skipped',
            ]);
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Medication skipped.']);
        }

        return back()->with('success', 'Medication skipped.');
    })->name('medications.skip');

    // List all medications (manage view — all, not just today)
    Route::get('/medications/manage', function () {
        $medications = auth()->user()->medications()->orderBy('name')->get();
        return view('user.medications-manage', compact('medications'));
    })->name('medications.manage');

    // Show create form
    Route::get('/medications/create', function () {
        return view('user.medications-form');
    })->name('medications.create');

    // Store new medication
    Route::post('/medications', function () {
        $data = request()->validate([
            'name'          => ['required', 'string', 'max:150'],
            'dosage_amount' => ['required', 'string', 'max:20'],
            'dosage_type'   => ['required', 'in:Tablet,Capsule,Liquid (ml),Injection,Patch,Drops,Other'],
            'times'         => ['required', 'array', 'min:1'],
            'times.*'       => ['required', 'string'],
            'days'          => ['required', 'array', 'min:1'],
            'days.*'        => ['required', 'in:Sun,Mon,Tue,Wed,Thur,Fri,Sat'],
        ]);

        auth()->user()->medications()->create(array_merge($data, ['status' => 'active']));

        return redirect()->route('user.medications.manage')->with('success', 'Medication added successfully.');
    })->name('medications.store');

    // Edit form
    Route::get('/medications/{medication}/edit', function (\App\Models\Medication $medication) {
        if ($medication->user_id !== auth()->id()) abort(403);
        return view('user.medications-form', compact('medication'));
    })->name('medications.edit');

    // Update medication
    Route::patch('/medications/{medication}', function (\App\Models\Medication $medication) {
        if ($medication->user_id !== auth()->id()) abort(403);

        $data = request()->validate([
            'name'          => ['required', 'string', 'max:150'],
            'dosage_amount' => ['required', 'string', 'max:20'],
            'dosage_type'   => ['required', 'in:Tablet,Capsule,Liquid (ml),Injection,Patch,Drops,Other'],
            'times'         => ['required', 'array', 'min:1'],
            'times.*'       => ['required', 'string'],
            'days'          => ['required', 'array', 'min:1'],
            'days.*'        => ['required', 'in:Sun,Mon,Tue,Wed,Thur,Fri,Sat'],
        ]);

        $medication->update($data);
        return redirect()->route('user.medications.manage')->with('success', 'Medication updated.');
    })->name('medications.update');

    // Delete (stop) medication
    Route::delete('/medications/{medication}', function (\App\Models\Medication $medication) {
        if ($medication->user_id !== auth()->id()) abort(403);
        $medication->update(['status' => 'inactive']);
        return redirect()->route('user.medications.manage')->with('success', 'Medication stopped.');
    })->name('medications.destroy');

    // Appointments List
    Route::get('/appointments', function () {
        $allAppointments = auth()->user()->appointments()
            ->where('status', '!=', 'cancelled')
            ->with('provider')
            ->get();

        $today = $allAppointments->filter(function($appt) {
            $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
            return $apptCarbon->isToday();
        })->sortBy(function($appt) {
            return \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time)->timestamp;
        });

        $tomorrow = $allAppointments->filter(function($appt) {
            $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
            return $apptCarbon->isTomorrow();
        })->sortBy(function($appt) {
            return \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time)->timestamp;
        });

        $upcoming = $allAppointments->filter(function($appt) {
            $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
            return !$apptCarbon->isPast() && !$apptCarbon->isToday() && !$apptCarbon->isTomorrow();
        })->sortBy(function($appt) {
            return \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time)->timestamp;
        });

        $past = $allAppointments->filter(function($appt) {
            $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
            return $apptCarbon->isPast() && !$apptCarbon->isToday();
        })->sortByDesc(function($appt) {
            return \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time)->timestamp;
        });

        return view('user.appointments', compact('today', 'tomorrow', 'upcoming', 'past'));
    })->name('appointments');

    // Available dates for a provider (AJAX)
    Route::get('/appointments/available-dates', function () {
        $providerId = request('provider_id');

        if (! $providerId) {
            return response()->json(['dates' => []]);
        }

        $provider = auth()->user()->healthcareProviders()->find($providerId);
        if (! $provider) {
            return response()->json(['dates' => []]);
        }

        $dates = $provider->nextAvailableDates();

        return response()->json(['dates' => $dates]);
    })->name('appointments.available-dates');

    // Available times for a provider on a given date (AJAX)
    Route::get('/appointments/available-times', function () {
        $providerId = request('provider_id');
        $date       = request('date');

        if (! $providerId || ! $date) {
            return response()->json(['times' => []]);
        }

        $provider = auth()->user()->healthcareProviders()->find($providerId);
        if (! $provider) {
            return response()->json(['times' => []]);
        }

        $carbon = \Carbon\Carbon::parse($date);
        $times  = $provider->availableTimesFor($carbon)->all();

        return response()->json(['times' => $times]);
    })->name('appointments.available-times');

    // Book Appointment – show booking form
    Route::get('/appointments/book', function () {
        $providers = auth()->user()->healthcareProviders()->get();
        return view('user.appointments-book', compact('providers'));
    })->name('appointments.book');

    // Book Appointment – store new appointment
    Route::post('/appointments', function () {
        $data = request()->validate([
            'provider_id' => ['required', 'exists:healthcare_providers,id'],
            'date'        => ['required', 'date', 'after_or_equal:today'],
            'time'        => ['required', 'string'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ]);

        // Ensure the provider belongs to this user
        $provider = auth()->user()->healthcareProviders()->findOrFail($data['provider_id']);

        // Server-side: confirm the requested time is still available (race-condition guard)
        $carbon          = \Carbon\Carbon::parse($data['date']);
        $availableTimes  = $provider->availableTimesFor($carbon);

        // Normalise submitted time to the same format availableTimesFor() returns
        $normalise = fn (string $t): string =>
            \Carbon\Carbon::createFromFormat('g:i A', trim($t))->format('g:i A');

        if (! $availableTimes->contains($normalise($data['time']))) {
            $error = 'That time is no longer available. Please choose another slot.';
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $error], 422);
            }
            return back()->withErrors(['time' => $error])->withInput();
        }

        $appointment = \App\Models\Appointment::create([
            'user_id'     => auth()->id(),
            'provider_id' => $provider->id,
            'date'        => $data['date'],
            'time'        => $data['time'],
            'status'      => 'upcoming',
            'notes'       => $data['notes'] ?? null,
        ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'appointment' => $appointment->load('provider')]);
        }

        return redirect()->route('user.appointments')->with('success', 'Appointment booked successfully!');
    })->name('appointments.store');

    // Appointment Detail (JSON for AJAX, or redirect for plain)
    Route::get('/appointments/{appointment}', function (\App\Models\Appointment $appointment) {
        if ($appointment->user_id !== auth()->id()) abort(403);

        $appointment->load('provider');

        if (request()->wantsJson()) {
            return response()->json(['appointment' => $appointment]);
        }

        return redirect()->route('user.appointments');
    })->name('appointments.show');

    // Cancel appointment (AJAX)
    Route::post('/appointments/{appointment}/cancel', function (\App\Models\Appointment $appointment) {
        if ($appointment->user_id !== auth()->id()) abort(403);

        $appointment->update(['status' => 'cancelled']);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Appointment cancelled.');
    })->name('appointments.cancel');

    // Medical Records
    Route::get('/records', function () {
        $records = auth()->user()->medicalRecords()->orderBy('created_at', 'desc')->get();
        return view('user.records', compact('records'));
    })->name('records');

    // View a medical record details
    Route::get('/records/{record}', function (\App\Models\MedicalRecord $record) {
        if ($record->user_id !== auth()->id()) abort(403);
        return view('user.record-show', compact('record'));
    })->name('records.show');

    // Download / open a medical record
    Route::get('/records/{record}/download', function (\App\Models\MedicalRecord $record) {
        if ($record->user_id !== auth()->id()) abort(403);

        $path = storage_path('app/public/' . $record->file_path);

        if (!file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->download($path, $record->title . '.' . $record->file_type);
    })->name('records.download');

    // More page (Hub)
    Route::get('/more', function () {
        $records = auth()->user()->medicalRecords()->orderBy('created_at', 'desc')->get();
        return view('user.more', compact('records'));
    })->name('more');

    // Care Network → redirects to providers list
    Route::get('/care-network', function () {
        return redirect()->route('user.providers');
    })->name('care-network');

    // ── Healthcare Providers (user-managed) ─────────────────────

    // List providers
    Route::get('/providers', function () {
        $providers = auth()->user()->healthcareProviders()->orderBy('name')->get();
        return view('user.providers', compact('providers'));
    })->name('providers');

    // Store new provider
    Route::post('/providers', function () {
        $data = request()->validate([
            'name'      => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'location'  => ['nullable', 'string', 'max:200'],
        ]);

        auth()->user()->healthcareProviders()->create($data);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Provider added successfully.');
    })->name('providers.store');

    // Edit form
    Route::get('/providers/{provider}/edit', function (\App\Models\HealthcareProvider $provider) {
        if ($provider->user_id !== auth()->id()) abort(403);
        return view('user.providers-edit', compact('provider'));
    })->name('providers.edit');

    // Update provider
    Route::patch('/providers/{provider}', function (\App\Models\HealthcareProvider $provider) {
        if ($provider->user_id !== auth()->id()) abort(403);

        $data = request()->validate([
            'name'      => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'location'  => ['nullable', 'string', 'max:200'],
        ]);

        $provider->update($data);

        return redirect()->route('user.providers')->with('success', 'Provider updated successfully.');
    })->name('providers.update');

    // Delete provider
    Route::delete('/providers/{provider}', function (\App\Models\HealthcareProvider $provider) {
        if ($provider->user_id !== auth()->id()) abort(403);
        $provider->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Provider removed.');
    })->name('providers.destroy');

    Route::get('/preferences/accessibility', function () {
        return view('user.accessibility');
    })->name('preferences.accessibility');

    Route::get('/preferences/settings', function () {
        return view('user.settings');
    })->name('preferences.settings');
});

// ── Support Person Routes ────────────────────────────────────

Route::middleware(['auth', 'verified', 'role.support'])->prefix('support')->name('support.')->group(function () {

    // Select User
    Route::get('/select-user', function () {
        $users = auth()->user()->managedUsers()->get();
        return view('support.select-user', compact('users'));
    })->name('select-user');

    Route::post('/select-user/{user}', function (\App\Models\User $user) {
        // Verify the support person actually manages this user
        if (! auth()->user()->managedUsers()->where('user_id', $user->id)->exists()) {
            abort(403);
        }
        session(['managed_user_id' => $user->id]);
        return redirect()->route('support.dashboard');
    })->name('select-user.store');

    // Dashboard
    Route::get('/dashboard', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) {
            return redirect()->route('support.select-user');
        }
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        return view('support.dashboard', compact('managedUser'));
    })->name('dashboard');

    // Medications
    Route::get('/medications', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        $medications = $managedUser->medications()->get();
        return view('support.medications', compact('managedUser', 'medications'));
    })->name('medications');

    Route::get('/medications/create', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        return view('support.medications-create', compact('managedUser'));
    })->name('medications.create');

    Route::get('/medications/{medication}/edit', function (\App\Models\Medication $medication) {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        return view('support.medications-create', ['managedUser' => $managedUser, 'isEdit' => true, 'medication' => $medication]);
    })->name('medications.edit');

    // Appointments
    Route::get('/appointments', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        $upcoming = $managedUser->appointments()->where('status', 'upcoming')->with('provider')->orderBy('date')->get();
        $past = $managedUser->appointments()->where('status', '!=', 'upcoming')->with('provider')->orderBy('date', 'desc')->get();
        return view('support.appointments', compact('managedUser', 'upcoming', 'past'));
    })->name('appointments');

    // Providers
    Route::get('/providers', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        $providers = $managedUser->healthcareProviders()->get();
        return view('support.providers', compact('managedUser', 'providers'));
    })->name('providers');

    // Records
    Route::get('/records', function () {
        $managedUserId = session('managed_user_id');
        if (! $managedUserId) return redirect()->route('support.select-user');
        $managedUser = \App\Models\User::findOrFail($managedUserId);
        $records = $managedUser->medicalRecords()->orderBy('created_at', 'desc')->get();
        return view('support.records', compact('managedUser', 'records'));
    })->name('records');

    // User Management
    Route::get('/users/create', function () {
        return view('support.users-create');
    })->name('users.create');

    Route::post('/users', function () {
        $data = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $newUser = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
            'role' => 'user',
        ]);

        auth()->user()->managedUsers()->attach($newUser->id);

        session(['managed_user_id' => $newUser->id]);
        return redirect()->route('support.dashboard')->with('success', 'User account created successfully!');
    })->name('users.store');
});

// ── Profile (shared) ─────────────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
