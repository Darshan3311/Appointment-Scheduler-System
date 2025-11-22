<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\TimeSlot;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('admin.appointments.index');
    }

    public function list(Request $request)
    {
        $query = Appointment::with(['user', 'provider', 'service', 'timeSlot']);

        // For user - only show their appointments
        if ($request->has('user_id') && $request->user_id !== '') {
            $query->where('user_id', $request->user_id);
        }

        // Filter by provider
        if ($request->has('provider_id') && $request->provider_id !== '') {
            $query->where('provider_id', $request->provider_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from !== '') {
            $query->where('appointment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to !== '') {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider_id' => 'required|exists:providers,id',
            'service_id' => 'required|exists:services,id',
            'timeslot_id' => 'required|exists:time_slots,id',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // Verify provider offers this service
        $provider = Provider::find($request->provider_id);
        if (!$provider->services()->where('service_id', $request->service_id)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'Selected service is not offered by this provider'
            ], 400);
        }

        try {
            // Use transaction to ensure atomicity
            $appointment = DB::transaction(function() use ($request) {
                // Lock the time slot for update
                $slot = TimeSlot::where('id', $request->timeslot_id)
                    ->where('status', 'available')
                    ->lockForUpdate()
                    ->first();

                if (!$slot) {
                    throw new \Exception('Time slot is no longer available');
                }

                // Create appointment
                $appointment = Appointment::create([
                    'user_id' => session('user_id'),
                    'provider_id' => $request->provider_id,
                    'service_id' => $request->service_id,
                    'timeslot_id' => $request->timeslot_id,
                    'appointment_date' => $slot->date,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'status' => 'confirmed',
                    'notes' => $request->notes,
                ]);

                // Update slot status
                $slot->update(['status' => 'booked']);

                return $appointment;
            });

            $appointment->load(['user', 'provider', 'service', 'timeSlot']);

            return response()->json([
                'success' => true,
                'message' => 'Appointment booked successfully',
                'data' => $appointment
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'error' => 'Appointment not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // If cancelling, free up the time slot
        if ($request->status === 'cancelled' && $appointment->status !== 'cancelled') {
            $appointment->timeSlot->update(['status' => 'available']);
        }

        $appointment->update(['status' => $request->status]);
        $appointment->load(['user', 'provider', 'service', 'timeSlot']);

        return response()->json([
            'success' => true,
            'message' => 'Appointment updated successfully',
            'data' => $appointment
        ]);
    }

    public function cancel($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'error' => 'Appointment not found'
            ], 404);
        }

        // Verify user owns this appointment or is admin
        $userId = session('user_id');
        $userRole = session('user_role');

        if ($appointment->user_id != $userId && $userRole !== 'admin') {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized'
            ], 403);
        }

        // Can only cancel confirmed appointments
        if ($appointment->status !== 'confirmed') {
            return response()->json([
                'success' => false,
                'error' => 'Can only cancel confirmed appointments'
            ], 400);
        }

        try {
            DB::transaction(function() use ($appointment) {
                $appointment->update(['status' => 'cancelled']);
                $appointment->timeSlot->update(['status' => 'available']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Appointment cancelled successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to cancel appointment: ' . $e->getMessage()
            ], 400);
        }
    }

    public function destroy($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'error' => 'Appointment not found'
            ], 404);
        }

        // Free up the time slot if it was booked
        if ($appointment->status === 'confirmed') {
            $appointment->timeSlot->update(['status' => 'available']);
        }

        $appointment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Appointment deleted successfully'
        ]);
    }
}
