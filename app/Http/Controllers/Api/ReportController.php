<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

        $query = Attendance::with('user')
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('department')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        $statistics = [
            'total_records' => $attendances->count(),
            'present_count' => $attendances->where('status', 'present')->count(),
            'late_count' => $attendances->where('status', 'late')->count(),
            'absent_count' => $attendances->where('status', 'absent')->count(),
            'half_day_count' => $attendances->where('status', 'half_day')->count(),
        ];

        $groupedByUser = $attendances->groupBy('user_id')->map(function ($userAttendances) {
            return [
                'user' => $userAttendances->first()->user,
                'total_days' => $userAttendances->count(),
                'present' => $userAttendances->where('status', 'present')->count(),
                'late' => $userAttendances->where('status', 'late')->count(),
                'absent' => $userAttendances->where('status', 'absent')->count(),
                'half_day' => $userAttendances->where('status', 'half_day')->count(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'statistics' => $statistics,
            'by_user' => $groupedByUser,
            'attendances' => $attendances,
        ]);
    }

    public function employees(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $query = User::withCount([
            'attendances',
            'leaveRequests',
            'leaveRequests as approved_leaves_count' => function ($q) {
                $q->where('status', 'approved');
            },
        ]);

        if ($request->has('department')) {
            $query->where('department', $request->department);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $employees = $query->get();

        $statistics = [
            'total_employees' => $employees->count(),
            'active_employees' => $employees->where('is_active', true)->count(),
            'inactive_employees' => $employees->where('is_active', false)->count(),
            'by_role' => [
                'admin' => $employees->where('role', 'admin')->count(),
                'employee' => $employees->where('role', 'employee')->count(),
            ],
            'by_department' => $employees->groupBy('department')->map->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
            'employees' => $employees,
        ]);
    }

    public function leaves(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $startDate = $request->get('start_date', Carbon::now()->startOfYear());
        $endDate = $request->get('end_date', Carbon::now()->endOfYear());

        $query = LeaveRequest::with(['user', 'approver'])
            ->whereBetween('start_date', [$startDate, $endDate]);

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('leave_type')) {
            $query->where('leave_type', $request->leave_type);
        }

        $leaveRequests = $query->orderBy('start_date', 'desc')->get();

        $statistics = [
            'total_requests' => $leaveRequests->count(),
            'pending' => $leaveRequests->where('status', 'pending')->count(),
            'approved' => $leaveRequests->where('status', 'approved')->count(),
            'rejected' => $leaveRequests->where('status', 'rejected')->count(),
            'by_type' => [
                'sick' => $leaveRequests->where('leave_type', 'sick')->count(),
                'annual' => $leaveRequests->where('leave_type', 'annual')->count(),
                'personal' => $leaveRequests->where('leave_type', 'personal')->count(),
                'emergency' => $leaveRequests->where('leave_type', 'emergency')->count(),
            ],
        ];

        $groupedByUser = $leaveRequests->groupBy('user_id')->map(function ($userLeaves) {
            return [
                'user' => $userLeaves->first()->user,
                'total_requests' => $userLeaves->count(),
                'approved' => $userLeaves->where('status', 'approved')->count(),
                'pending' => $userLeaves->where('status', 'pending')->count(),
                'rejected' => $userLeaves->where('status', 'rejected')->count(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'statistics' => $statistics,
            'by_user' => $groupedByUser,
            'leave_requests' => $leaveRequests,
        ]);
    }
}
