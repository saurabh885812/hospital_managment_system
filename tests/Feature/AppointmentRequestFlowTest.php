<?php

namespace Tests\Feature;

use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_request_appointment_without_login(): void
    {
        $this->seed();
        $doctor = Doctor::firstOrFail();

        $this->postJson('/appointment-requests', [
            'doctor_id' => $doctor->id,
            'patient_name' => 'Public Visitor',
            'patient_email' => 'visitor@example.com',
            'patient_phone' => '+91 98888 22222',
            'date_of_birth' => '1991-05-12',
            'gender' => 'female',
            'preferred_at' => now()->addDay()->setTime(15, 0)->format('Y-m-d H:i:s'),
            'message' => 'I need a consultation for recurring chest discomfort.',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'Your appointment request was sent to the doctor.');

        $this->assertDatabaseHas('appointment_requests', [
            'patient_name' => 'Public Visitor',
            'status' => 'pending',
        ]);
    }

    public function test_doctor_can_login_and_schedule_public_request(): void
    {
        $this->seed();
        $doctor = Doctor::firstOrFail();
        $patient = Patient::firstOrFail();
        $request = AppointmentRequest::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'patient_name' => $patient->full_name,
            'patient_email' => $patient->email,
            'patient_phone' => $patient->phone,
            'date_of_birth' => $patient->date_of_birth,
            'gender' => $patient->gender,
            'preferred_at' => now()->addDay()->setTime(10, 0),
            'message' => 'Please schedule a consultation.',
            'status' => 'pending',
        ]);

        $this->postJson('/doctor/login', [
            'email' => $doctor->email,
            'password' => 'password',
        ])->assertOk();

        $scheduledAt = now()->addDays(2)->setTime(10, 15)->format('Y-m-d H:i:s');

        $this->patchJson("/doctor/requests/{$request->id}/schedule", [
            'scheduled_at' => $scheduledAt,
            'status' => 'scheduled',
            'doctor_message' => 'Please bring your previous reports.',
        ])
            ->assertOk()
            ->assertJsonPath('status', 'scheduled');

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'appointment_at' => $scheduledAt,
        ]);
    }
}
