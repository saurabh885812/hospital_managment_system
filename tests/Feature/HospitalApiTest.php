<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_returns_seeded_hospital_summary(): void
    {
        $this->seed();

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('stats.patients', 5)
            ->assertJsonPath('stats.doctors', 5)
            ->assertJsonStructure([
                'stats',
                'appointments_today',
                'recent_patients',
                'departments',
            ]);
    }

    public function test_patient_and_appointment_can_be_created(): void
    {
        $this->seed();

        $patientResponse = $this->postJson('/api/patients', [
            'first_name' => 'Nikhil',
            'last_name' => 'Das',
            'date_of_birth' => '1994-04-10',
            'gender' => 'male',
            'blood_group' => 'A+',
            'phone' => '+91 98888 11111',
            'email' => 'nikhil@example.com',
        ]);

        $patientResponse
            ->assertCreated()
            ->assertJsonPath('patient_no', 'PAT-00006');

        $doctor = Doctor::firstOrFail();
        $patient = Patient::where('email', 'nikhil@example.com')->firstOrFail();

        $this->postJson('/api/appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_at' => now()->addDay()->setTime(14, 30)->format('Y-m-d H:i:s'),
            'type' => 'consultation',
            'reason' => 'Initial consultation',
        ])
            ->assertCreated()
            ->assertJsonPath('patient.id', $patient->id)
            ->assertJsonPath('doctor.id', $doctor->id);
    }
}
