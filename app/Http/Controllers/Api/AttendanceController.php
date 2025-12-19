<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $existingAttendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'You have already checked in today'
            ], 400);
        }

        $checkInTime = Carbon::now();
        $workStartTime = Carbon::today()->setTime(9, 0);
        $status = $checkInTime->greaterThan($workStartTime) ? 'late' : 'present';

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in' => $checkInTime->format('H:i:s'),
            'check_in_location' => $request->location,
            'notes' => $request->notes,
            'status' => $status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'attendance' => $attendance,
        ], 201);
    }

    public function checkOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'You have not checked in today'
            ], 400);
        }

        if ($attendance->check_out) {
            return response()->json([
                'success' => false,
                'message' => 'You have already checked out today'
            ], 400);
        }

        $attendance->update([
            'check_out' => Carbon::now()->format('H:i:s'),
            'check_out_location' => $request->location,
            'notes' => $attendance->notes . ($request->notes ? ' | ' . $request->notes : ''),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-out successful',
            'attendance' => $attendance,
        ]);
    }

    public function today()
    {
        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        return response()->json([
            'success' => true,
            'attendance' => $attendance,
        ]);
    }

    public function history(Request $request)
    {
        $user = auth()->user();
        $perPage = $request->get('per_page', 15);

        $query = Attendance::where('user_id', $user->id);

        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'attendances' => $attendances,
        ]);
    }
}
