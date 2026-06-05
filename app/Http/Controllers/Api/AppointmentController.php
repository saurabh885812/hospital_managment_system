<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Appointment::with(['patient:id,patient_no,first_name,last_name', 'doctor:id,name,specialization'])
                ->orderByDesc('appointment_at')
                ->limit(50)
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $appointment = Appointment::create($this->validatedData($request));

        return response()->json($appointment->load(['patient', 'doctor']), 201);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $appointment->update($this->validatedData($request, true));

        return response()->json($appointment->refresh()->load(['patient', 'doctor']));
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        $appointment->delete();

        return response()->json(['message' => 'Appointment deleted successfully.']);
    }

    private function validatedData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'patient_id' => [$required, 'exists:patients,id'],
            'doctor_id' => [$required, 'exists:doctors,id'],
            'appointment_at' => [$required, 'date'],
            'type' => ['nullable', Rule::in(['consultation', 'follow_up', 'emergency', 'procedure'])],
            'status' => ['nullable', Rule::in(['scheduled', 'checked_in', 'completed', 'cancelled'])],
            'reason' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
