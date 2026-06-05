<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPanelController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid admin login details.'], 422);
        }

        $request->session()->put('admin_id', $user->id);

        return response()->json(['admin' => $user->only(['id', 'name', 'email'])]);
    }

    public function session(Request $request): JsonResponse
    {
        $adminId = $request->session()->get('admin_id');

        return response()->json([
            'admin' => $adminId ? User::find($adminId)?->only(['id', 'name', 'email']) : null,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('admin_id');

        return response()->json(['message' => 'Logged out.']);
    }

    public function appointmentRequests(Request $request): JsonResponse
    {
        abort_unless($request->session()->has('admin_id'), 401);

        return response()->json(
            AppointmentRequest::with(['doctor:id,name,specialization', 'appointment:id,appointment_at,status'])
                ->latest()
                ->limit(100)
                ->get()
        );
    }
}
