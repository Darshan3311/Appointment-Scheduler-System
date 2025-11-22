<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TimeslotController extends Controller
{
    public function index()
    {
        return view('admin.timeslots.index');
    }

    public function list(Request $request)
    {
        $query = TimeSlot::with('provider');

        // Filter by provider
        if ($request->has('provider_id') && $request->provider_id !== '') {
            $query->where('provider_id', $request->provider_id);
        }

        // Filter by date
        if ($request->has('date') && $request->date !== '') {
            $query->where('date', $request->date);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $timeslots = $query->orderBy('date', 'desc')
            ->orderBy('start_time', 'asc')
            ->limit(1000)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $timeslots
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider_id' => 'required|exists:providers,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // Check for conflicts
        $conflict = $this->checkConflict(
            $request->provider_id,
            $request->date,
            $request->start_time,
            $request->end_time
        );

        if ($conflict) {
            return response()->json([
                'success' => false,
                'error' => 'Time slot conflicts with existing slot'
            ], 409);
        }

        $timeslot = TimeSlot::create([
            'provider_id' => $request->provider_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'available',
        ]);

        $timeslot->load('provider');

        return response()->json([
            'success' => true,
            'message' => 'Time slot created successfully',
            'data' => $timeslot
        ], 201);
    }

    public function bulkCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider_id' => 'required|exists:providers,id',
            'date' => 'required|date|after_or_equal:today',
            'slots' => 'required|array|min:1',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        $created = 0;
        $failed = 0;
        $errors = [];

        foreach ($request->slots as $slot) {
            // Validate end time after start time
            if ($slot['end_time'] <= $slot['start_time']) {
                $failed++;
                $errors[] = [
                    'slot' => $slot['start_time'] . ' - ' . $slot['end_time'],
                    'error' => 'End time must be after start time'
                ];
                continue;
            }

            // Check for conflicts
            $conflict = $this->checkConflict(
                $request->provider_id,
                $request->date,
                $slot['start_time'],
                $slot['end_time']
            );

            if ($conflict) {
                $failed++;
                $errors[] = [
                    'slot' => $slot['start_time'] . ' - ' . $slot['end_time'],
                    'error' => 'Time slot conflicts with existing slot'
                ];
                continue;
            }

            // Create the slot
            try {
                TimeSlot::create([
                    'provider_id' => $request->provider_id,
                    'date' => $request->date,
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                    'status' => 'available',
                ]);
                $created++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = [
                    'slot' => $slot['start_time'] . ' - ' . $slot['end_time'],
                    'error' => 'Failed to create slot: ' . $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'created' => $created,
            'failed' => $failed,
            'errors' => $errors,
            'message' => "Created {$created} slot(s), {$failed} failed"
        ]);
    }

    public function update(Request $request, $id)
    {
        $timeslot = TimeSlot::find($id);

        if (!$timeslot) {
            return response()->json([
                'success' => false,
                'error' => 'Time slot not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:available,booked,unavailable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $validator->errors()
            ], 400);
        }

        // Don't allow changing booked status manually
        if ($timeslot->status === 'booked' && $request->status !== 'booked') {
            return response()->json([
                'success' => false,
                'error' => 'Cannot modify booked time slot. Cancel the appointment first.'
            ], 400);
        }

        $timeslot->update(['status' => $request->status]);
        $timeslot->load('provider');

        return response()->json([
            'success' => true,
            'message' => 'Time slot updated successfully',
            'data' => $timeslot
        ]);
    }

    public function destroy($id)
    {
        $timeslot = TimeSlot::find($id);

        if (!$timeslot) {
            return response()->json([
                'success' => false,
                'error' => 'Time slot not found'
            ], 404);
        }

        // Cannot delete booked slots
        if ($timeslot->status === 'booked') {
            return response()->json([
                'success' => false,
                'error' => 'Cannot delete booked time slot'
            ], 400);
        }

        $timeslot->delete();

        return response()->json([
            'success' => true,
            'message' => 'Time slot deleted successfully'
        ]);
    }

    /**
     * Check if a time slot conflicts with existing slots
     */
    private function checkConflict($providerId, $date, $startTime, $endTime, $excludeId = null)
    {
        $query = TimeSlot::where('provider_id', $providerId)
            ->where('date', $date)
            ->where(function($q) use ($startTime, $endTime) {
                // Check if new slot overlaps with existing slots
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function($subQuery) use ($startTime, $endTime) {
                      $subQuery->where('start_time', '<=', $startTime)
                               ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
