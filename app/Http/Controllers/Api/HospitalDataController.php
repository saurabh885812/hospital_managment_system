<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class HospitalDataController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $todayAppointments = Appointment::with(['patient:id,first_name,last_name,patient_no', 'doctor:id,name,specialization'])
            ->whereDate('appointment_at', now()->toDateString())
            ->orderBy('appointment_at')
            ->get();

        return response()->json([
            'stats' => [
                'patients' => Patient::count(),
                'doctors' => Doctor::where('status', 'available')->count(),
                'appointments_today' => $todayAppointments->count(),
                'admitted' => Admission::where('status', 'admitted')->count(),
                'available_rooms' => Room::where('status', 'available')->count(),
                'pending_invoices' => Invoice::whereIn('status', ['unpaid', 'partial'])->count(),
            ],
            'appointments_today' => $todayAppointments,
            'recent_patients' => Patient::latest()->limit(5)->get(),
            'departments' => Department::withCount('doctors')->orderBy('name')->get(),
        ]);
    }

    public function departments(): JsonResponse
    {
        return response()->json(Department::where('is_active', true)->orderBy('name')->get());
    }

    public function doctors(): JsonResponse
    {
        return response()->json(
            Doctor::with('department:id,name')
                ->where('status', 'available')
                ->orderBy('name')
                ->get()
        );
    }
}
