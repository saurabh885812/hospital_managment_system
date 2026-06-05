<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicAppointmentRequestController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            AppointmentRequest::with(['doctor:id,name,specialization', 'appointment:id,appointment_at,status'])
                ->latest('preferred_at')
                ->limit(60)
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_email' => ['nullable', 'email', 'max:255'],
            'patient_phone' => ['required', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'preferred_at' => ['required', 'date', 'after:now'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $patient = $this->findOrCreatePatient($data);
        $data['patient_id'] = $patient->id;

        $appointmentRequest = AppointmentRequest::create($data);

        return response()->json([
            'message' => 'Your appointment request was sent to the doctor.',
            'request' => $appointmentRequest->load('doctor:id,name,specialization'),
        ], 201);
    }

    private function findOrCreatePatient(array $data): Patient
    {
        $patient = Patient::query()
            ->when($data['patient_email'] ?? null, fn ($query, string $email) => $query->where('email', $email))
            ->orWhere('phone', $data['patient_phone'])
            ->first();

        if ($patient) {
            return $patient;
        }

        [$firstName, $lastName] = $this->splitName($data['patient_name']);

        return Patient::create([
            'patient_no' => $this->nextPatientNumber(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'date_of_birth' => $data['date_of_birth'] ?? now()->subYears(25)->toDateString(),
            'gender' => $data['gender'] ?? 'other',
            'phone' => $data['patient_phone'],
            'email' => $data['patient_email'] ?? null,
            'status' => 'active',
        ]);
    }

    private function splitName(string $name): array
    {
        $parts = preg_split('/\s+/', trim($name), 2);

        return [$parts[0] ?: 'Patient', $parts[1] ?? ''];
    }

    private function nextPatientNumber(): string
    {
        $nextId = ((int) Patient::max('id')) + 1;

        return 'PAT-'.str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }
}
