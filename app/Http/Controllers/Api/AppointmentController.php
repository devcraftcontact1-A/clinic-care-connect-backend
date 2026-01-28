<?php

namespace App\Http\Controllers\Api;

use App\Mail\AppointmentConfirmation;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mail;

class AppointmentController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = $user->appointments();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->with('doctor', 'service')->orderBy('appointment_date', 'desc')->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $appointments,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'string',
        ]);

        $appointment = new Appointment();
        $appointment->user_id = $request->user()->id;
        $appointment->doctor_id = $validated['doctor_id'];
        $appointment->service_id = $validated['service_id'];
        $appointment->appointment_date = $validated['appointment_date'];
        $appointment->appointment_time = $validated['appointment_time'];
        $appointment->notes = $validated['notes'] ?? null;
        $appointment->confirmation_token = Str::random(32);
        $appointment->save();

        $appointment->load('doctor', 'service', 'user');

        try {
            Mail::to($appointment->user->email)->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            // Log email error but don't fail the request
        }

        return response()->json([
            'success' => true,
            'message' => 'Appointment created successfully. Confirmation email sent.',
            'data' => $appointment,
        ], 201);
    }

    public function show(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $appointment->load('doctor', 'service');

        return response()->json([
            'success' => true,
            'data' => $appointment,
        ]);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'appointment_date' => 'date|after:today',
            'appointment_time' => 'date_format:H:i',
            'notes' => 'string',
        ]);

        $appointment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Appointment updated successfully',
            'data' => $appointment,
        ]);
    }

    public function cancel(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $appointment->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully',
            'data' => $appointment,
        ]);
    }

    public function confirm(Request $request): JsonResponse
    {
        $token = $request->token;
        $appointment = Appointment::where('confirmation_token', $token)->first();

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid confirmation token',
            ], 404);
        }

        $appointment->update([
            'status' => 'confirmed',
            'confirmation_token' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment confirmed successfully',
            'data' => $appointment,
        ]);
    }

    public function getAvailableSlots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after:today',
        ]);

        $slots = [
            '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
            '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'
        ];

        $bookedSlots = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['date'])
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_time')
            ->toArray();

        $availableSlots = array_filter($slots, fn($slot) => !in_array($slot, $bookedSlots));

        return response()->json([
            'success' => true,
            'data' => array_values($availableSlots),
        ]);
    }
}
