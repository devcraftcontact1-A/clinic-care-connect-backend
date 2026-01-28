<?php

namespace App\Http\Controllers\Api;

use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController
{
    public function index(Request $request): JsonResponse
    {
        $query = Doctor::query();

        if ($request->has('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%$search%")
                ->orWhere('specialty', 'like', "%$search%");
        }

        if ($request->has('available') && $request->available == 'true') {
            $query->where('is_available', true);
        }

        $doctors = $query->with('services')->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }

    public function show(Doctor $doctor): JsonResponse
    {
        $doctor->load('services', 'appointments');

        return response()->json([
            'success' => true,
            'data' => $doctor,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'bio' => 'string',
            'phone' => 'string|max:20',
            'email' => 'required|email|unique:doctors',
            'photo_url' => 'url',
            'experience_years' => 'integer|min:0',
            'rating' => 'numeric|between:0,5',
        ]);

        $doctor = Doctor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor created successfully',
            'data' => $doctor,
        ], 201);
    }

    public function update(Request $request, Doctor $doctor): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'specialty' => 'string|max:255',
            'bio' => 'string',
            'phone' => 'string|max:20',
            'photo_url' => 'url',
            'experience_years' => 'integer|min:0',
            'rating' => 'numeric|between:0,5',
            'is_available' => 'boolean',
        ]);

        $doctor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated successfully',
            'data' => $doctor,
        ]);
    }

    public function destroy(Doctor $doctor): JsonResponse
    {
        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted successfully',
        ]);
    }
}
