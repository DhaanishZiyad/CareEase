<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\HealthcareProvider;
use App\Models\MedicalRecord;
use App\Models\Medication;
use App\Models\MedicationLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ── Create Demo Accounts ─────────────────────────────

        $user = User::create([
            'name' => 'Ahmed Ibrahim',
            'email' => 'user@careease.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $support = User::create([
            'name' => 'Sara Ahmed',
            'email' => 'support@careease.com',
            'password' => Hash::make('password'),
            'role' => 'support',
            'email_verified_at' => now(),
        ]);

        // ── Link Support Person to User ──────────────────────

        $support->managedUsers()->attach($user->id);

        // ── Create Medications ───────────────────────────────

        $paracetamol = Medication::create([
            'user_id' => $user->id,
            'name' => 'Paracetamol 500mg',
            'dosage_amount' => '1/2',
            'dosage_type' => 'Tablet',
            'times' => ['10:00 AM', '08:00 PM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Vitamin D',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['10:00 AM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Metformin 500mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['08:00 PM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        // ── Create a Medication Log Entry ────────────────────
        // Pre-mark Paracetamol 10:00 AM dose as taken today

        MedicationLog::create([
            'medication_id' => $paracetamol->id,
            'user_id' => $user->id,
            'taken_at' => now()->subHours(2),
            'scheduled_time' => '10:00 AM',
            'scheduled_date' => now()->toDateString(),
        ]);

        // ── Create Healthcare Providers ──────────────────────

        $drSilva = HealthcareProvider::create([
            'user_id' => $user->id,
            'name' => 'Dr. Silva',
            'specialty' => 'General Practice',
            'location' => 'City Hospital, Block A',
        ]);

        $drPerera = HealthcareProvider::create([
            'user_id' => $user->id,
            'name' => 'Dr. Perera',
            'specialty' => 'Dentistry',
            'location' => 'Dental Care Clinic, Main Street',
        ]);

        $drFernando = HealthcareProvider::create([
            'user_id' => $user->id,
            'name' => 'Dr. Fernando',
            'specialty' => 'Cardiology',
            'location' => 'Heart Centre, City Hospital',
        ]);

        // ── Create Appointments ──────────────────────────────

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drSilva->id,
            'date' => now()->addDays(3)->toDateString(),
            'time' => '2:00 PM',
            'status' => 'upcoming',
            'notes' => 'Routine general checkup. Bring previous blood test results.',
        ]);

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drPerera->id,
            'date' => now()->addDays(8)->toDateString(),
            'time' => '10:30 AM',
            'status' => 'upcoming',
            'notes' => 'Regular dental cleaning.',
        ]);

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drSilva->id,
            'date' => now()->subDays(20)->toDateString(),
            'time' => '11:00 AM',
            'status' => 'completed',
            'notes' => 'Annual health review completed.',
        ]);

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drFernando->id,
            'date' => now()->subDays(45)->toDateString(),
            'time' => '3:00 PM',
            'status' => 'completed',
            'notes' => 'Heart function check — all clear.',
        ]);

        // ── Create Medical Records ───────────────────────────

        MedicalRecord::create([
            'user_id' => $user->id,
            'title' => 'Blood Test Results – June 2026',
            'file_path' => 'records/sample_blood_test.pdf',
            'file_type' => 'pdf',
            'category' => 'Lab Results',
            'uploaded_by' => $support->id,
        ]);

        MedicalRecord::create([
            'user_id' => $user->id,
            'title' => 'Chest X-Ray – May 2026',
            'file_path' => 'records/sample_xray.pdf',
            'file_type' => 'pdf',
            'category' => 'Imaging',
            'uploaded_by' => $support->id,
        ]);

        MedicalRecord::create([
            'user_id' => $user->id,
            'title' => 'Discharge Summary – April 2026',
            'file_path' => 'records/sample_discharge.pdf',
            'file_type' => 'pdf',
            'category' => 'Hospital Records',
            'uploaded_by' => $support->id,
        ]);
    }
}
