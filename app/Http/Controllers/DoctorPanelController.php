<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DoctorPanelController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $doctor = Doctor::where('email', $credentials['email'])->first();

        if (! $doctor || ! Hash::check($credentials['password'], $doctor->password)) {
            if ($doctor && $this->canRepairDemoPassword($credentials)) {
                $doctor->forceFill([
                    'password' => Hash::make($credentials['password']),
                ])->save();
            } else {
                return response()->json(['message' => 'Invalid doctor login details.'], 422);
            }
        }

        if (! Hash::check($credentials['password'], $doctor->password)) {
            return response()->json(['message' => 'Invalid doctor login details.'], 422);
        }

        $request->session()->put('doctor_id', $doctor->id);

        return response()->json(['doctor' => $doctor->load('department:id,name')]);
    }

    public function session(Request $request): JsonResponse
    {
        $doctorId = $request->session()->get('doctor_id');

        return response()->json([
            'doctor' => $doctorId ? Doctor::with('department:id,name')->find($doctorId) : null,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('doctor_id');

        return response()->json(['message' => 'Logged out.']);
    }

    public function requests(Request $request): JsonResponse
    {
        $doctor = $this->doctor($request);

        return response()->json(
            AppointmentRequest::with(['patient:id,patient_no,first_name,last_name,phone', 'appointment:id,appointment_at,status'])
                ->where('doctor_id', $doctor->id)
                ->latest()
                ->get()
        );
    }

    public function appointments(Request $request): JsonResponse
    {
        $doctor = $this->doctor($request);

        return response()->json(
            Appointment::with('patient:id,patient_no,first_name,last_name,phone')
                ->where('doctor_id', $doctor->id)
                ->orderBy('appointment_at')
                ->limit(100)
                ->get()
        );
    }

    public function schedule(Request $request, AppointmentRequest $appointmentRequest): JsonResponse
    {
        $doctor = $this->doctor($request);
        abort_unless($appointmentRequest->doctor_id === $doctor->id, 403);

        $data = $request->validate([
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['scheduled', 'rescheduled', 'declined'])],
            'doctor_message' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status'] === 'declined') {
            $appointmentRequest->update([
                'status' => 'declined',
                'doctor_message' => $data['doctor_message'] ?? 'The doctor is unavailable for the requested time.',
            ]);

            return response()->json($appointmentRequest->refresh()->load(['doctor', 'appointment']));
        }

        $appointmentData = [
            'patient_id' => $appointmentRequest->patient_id,
            'doctor_id' => $doctor->id,
            'appointment_at' => $data['scheduled_at'],
            'type' => 'consultation',
            'status' => 'scheduled',
            'reason' => $appointmentRequest->message,
            'notes' => $data['doctor_message'] ?? null,
        ];

        $appointment = $appointmentRequest->appointment_id
            ? tap(Appointment::findOrFail($appointmentRequest->appointment_id))->update($appointmentData)
            : Appointment::create($appointmentData);

        $appointmentRequest->update([
            'appointment_id' => $appointment->id,
            'scheduled_at' => $data['scheduled_at'],
            'status' => $data['status'],
            'doctor_message' => $data['doctor_message'] ?? null,
        ]);

        return response()->json($appointmentRequest->refresh()->load(['doctor', 'patient', 'appointment']));
    }

    private function doctor(Request $request): Doctor
    {
        $doctor = Doctor::find($request->session()->get('doctor_id'));
        abort_unless($doctor, 401);

        return $doctor;
    }

    private function canRepairDemoPassword(array $credentials): bool
    {
        return app()->isLocal()
            && $credentials['password'] === 'password'
            && str_ends_with($credentials['email'], '@hms.test');
    }
}
