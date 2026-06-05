<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $patients = Patient::query()
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('patient_no', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15);

        return response()->json($patients);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);
        $data['patient_no'] = $data['patient_no'] ?? $this->nextPatientNumber();

        $patient = Patient::create($data);

        return response()->json($patient, 201);
    }

    public function show(Patient $patient): JsonResponse
    {
        return response()->json($patient->load(['appointments.doctor.department']));
    }

    public function update(Request $request, Patient $patient): JsonResponse
    {
        $patient->update($this->validatedData($request, $patient));

        return response()->json($patient->refresh());
    }

    public function destroy(Patient $patient): JsonResponse
    {
        $patient->delete();

        return response()->json(['message' => 'Patient deleted successfully.']);
    }

    private function validatedData(Request $request, ?Patient $patient = null): array
    {
        return $request->validate([
            'patient_no' => ['nullable', 'string', 'max:255', Rule::unique('patients')->ignore($patient)],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'blood_group' => ['nullable', 'string', 'max:5'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('patients')->ignore($patient)],
            'address' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'allergies' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
    }

    private function nextPatientNumber(): string
    {
        $nextId = ((int) Patient::max('id')) + 1;

        return 'PAT-'.str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }
}
