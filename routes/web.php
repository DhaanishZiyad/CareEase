<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StruggleEventController;
use Illuminate\Support\Facades\Route;

// ── Struggle Detection API ───────────────────────────────────
// Accepts auth or guest (user_id nullable). No CSRF exemption needed
// since this is a standard web route using the session cookie.

Route::post('/api/struggle-events', [StruggleEventController::class, 'store'])
    ->middleware('web')
    ->name('api.struggle-events.store');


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

    // Placeholder pages for More Hub
    Route::get('/care-network', function () {
        return view('user.care-network');
    })->name('care-network');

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
