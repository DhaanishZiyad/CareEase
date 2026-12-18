<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\HealthcareProvider;
use App\Models\MedicalRecord;
use App\Models\Medication;
use App\Models\ProviderAvailability;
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
            'password' => Hash::make(env('DEMO_PASSWORD', 'password')),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $support = User::create([
            'name' => 'Sara Ahmed',
            'email' => 'support@careease.com',
            'password' => Hash::make(env('DEMO_PASSWORD', 'password')),
            'role' => 'support',
            'email_verified_at' => now(),
        ]);

        // ── Link Support Person to User ──────────────────────

        $support->managedUsers()->attach($user->id);

        // ── Create Medications ───────────────────────────────

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Lisinopril 10mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['08:00 AM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Aspirin 81mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['08:00 AM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);
        
        Medication::create([
            'user_id' => $user->id,
            'name' => 'Vitamin D',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['08:00 AM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Ibuprofen 400mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['01:00 PM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);

        Medication::create([
            'user_id' => $user->id,
            'name' => 'Paracetamol 500mg',
            'dosage_amount' => '1/2',
            'dosage_type' => 'Tablet',
            'times' => ['08:00 AM', '08:00 PM'],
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
        
        Medication::create([
            'user_id' => $user->id,
            'name' => 'Atorvastatin 20mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['10:00 PM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
        ]);
        
        Medication::create([
            'user_id' => $user->id,
            'name' => 'Melatonin 5mg',
            'dosage_amount' => '1',
            'dosage_type' => 'Tablet',
            'times' => ['10:00 PM'],
            'days' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat'],
            'status' => 'active',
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
        
        $drWickrama = HealthcareProvider::create([
            'user_id' => $user->id,
            'name' => 'Dr. Wickrama',
            'specialty' => 'Optometry',
            'location' => 'Vision Care, East Wing',
        ]);

        // ── Seed Provider Availabilities ─────────────────────────
        // day_of_week: 0=Sun, 1=Mon, 2=Tue, 3=Wed, 4=Thu, 5=Fri, 6=Sat

        // Dr. Silva — General Practice
        // Available: Monday (1), Wednesday (3), Friday (5) — morning slots
        foreach ([1, 3, 5] as $day) {
            foreach (['9:00 AM', '9:30 AM', '10:00 AM', '10:30 AM', '11:00 AM', '11:30 AM'] as $time) {
                ProviderAvailability::create(['provider_id' => $drSilva->id, 'day_of_week' => $day, 'time' => $time]);
            }
        }

        // Dr. Perera — Dentistry
        // Available: Tuesday (2), Thursday (4), Saturday (6) — morning slots only
        foreach ([2, 4, 6] as $day) {
            foreach (['8:30 AM', '9:00 AM', '9:30 AM', '10:00 AM', '10:30 AM'] as $time) {
                ProviderAvailability::create(['provider_id' => $drPerera->id, 'day_of_week' => $day, 'time' => $time]);
            }
        }

        // Dr. Fernando — Cardiology
        // Available: Monday (1), Thursday (4) — afternoon slots only
        foreach ([1, 4] as $day) {
            foreach (['1:00 PM', '1:30 PM', '2:00 PM', '2:30 PM', '3:00 PM'] as $time) {
                ProviderAvailability::create(['provider_id' => $drFernando->id, 'day_of_week' => $day, 'time' => $time]);
            }
        }

        // Dr. Wickrama — Optometry
        // Available: Wednesday (3), Saturday (6) — mixed morning and afternoon
        foreach ([3, 6] as $day) {
            foreach (['10:00 AM', '10:30 AM', '11:00 AM', '2:00 PM', '2:30 PM', '3:00 PM'] as $time) {
                ProviderAvailability::create(['provider_id' => $drWickrama->id, 'day_of_week' => $day, 'time' => $time]);
            }
        }


        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drSilva->id,
            'date' => now()->toDateString(),
            'time' => '03:00 PM',
            'status' => 'upcoming',
            'notes' => 'Routine general checkup. Bring previous blood test results.',
        ]);

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drPerera->id,
            'date' => now()->addDays(1)->toDateString(),
            'time' => '09:00 AM',
            'status' => 'upcoming',
            'notes' => 'Regular dental cleaning.',
        ]);
        
        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drWickrama->id,
            'date' => now()->addDays(2)->toDateString(),
            'time' => '11:30 AM',
            'status' => 'upcoming',
            'notes' => 'Eye exam for new glasses.',
        ]);

        Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $drFernando->id,
            'date' => now()->addDays(14)->toDateString(),
            'time' => '02:00 PM',
            'status' => 'upcoming',
            'notes' => 'Follow up on heart medication.',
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
            'time' => '03:00 PM',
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
            'description' => 'Routine laboratory blood analysis checking cholesterol and sugar levels.',
            'record_date' => '2026-06-15',
            'uploaded_by' => $support->id,
        ]);

        MedicalRecord::create([
            'user_id' => $user->id,
            'title' => 'Chest X-Ray – May 2026',
            'file_path' => 'records/sample_xray.pdf',
            'file_type' => 'pdf',
            'category' => 'Imaging',
            'description' => 'Radiology report following routine chest examination. No abnormalities detected.',
            'record_date' => '2026-05-10',
            'uploaded_by' => $support->id,
        ]);

        MedicalRecord::create([
            'user_id' => $user->id,
            'title' => 'Discharge Summary – April 2026',
            'file_path' => 'records/sample_discharge.pdf',
            'file_type' => 'pdf',
            'category' => 'Hospital Records',
            'description' => 'Summary report from City Hospital inpatient stay regarding minor surgery.',
            'record_date' => '2026-04-22',
            'uploaded_by' => $support->id,
        ]);
    }
}
