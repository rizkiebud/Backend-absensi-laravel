<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        $user = auth()->user();
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        if ($user->isAdmin()) {
            $stats = [
                'employees' => [
                    'total' => User::count(),
                    'active' => User::where('is_active', true)->count(),
                    'inactive' => User::where('is_active', false)->count(),
                ],
                'attendance_today' => [
                    'checked_in' => Attendance::whereDate('date', $today)->whereNotNull('check_in')->count(),
                    'checked_out' => Attendance::whereDate('date', $today)->whereNotNull('check_out')->count(),
                    'late' => Attendance::whereDate('date', $today)->where('status', 'late')->count(),
                    'present' => Attendance::whereDate('date', $today)->where('status', 'present')->count(),
                ],
                'attendance_month' => [
                    'total' => Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->count(),
                    'present' => Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('status', 'present')->count(),
                    'late' => Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('status', 'late')->count(),
                    'absent' => Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('status', 'absent')->count(),
                ],
                'leave_requests' => [
                    'total' => LeaveRequest::count(),
                    'pending' => LeaveRequest::where('status', 'pending')->count(),
                    'approved' => LeaveRequest::where('status', 'approved')->count(),
                    'rejected' => LeaveRequest::where('status', 'rejected')->count(),
                    'this_month' => LeaveRequest::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->count(),
                ],
                'recent_activities' => [
                    'recent_attendances' => Attendance::with('user')->latest()->take(5)->get(),
                    'recent_leave_requests' => LeaveRequest::with('user')->latest()->take(5)->get(),
                ],
            ];
        } else {
            $todayAttendance = Attendance::where('user_id', $user->id)->whereDate('date', $today)->first();

            $stats = [
                'user_info' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'department' => $user->department,
                    'position' => $user->position,
                ],
                'today_attendance' => $todayAttendance,
                'attendance_month' => [
                    'total_days' => Attendance::where('user_id', $user->id)
                        ->whereMonth('date', $thisMonth)
                        ->whereYear('date', $thisYear)
                        ->count(),
                    'present' => Attendance::where('user_id', $user->id)
                        ->whereMonth('date', $thisMonth)
                        ->whereYear('date', $thisYear)
                        ->where('status', 'present')
                        ->count(),
                    'late' => Attendance::where('user_id', $user->id)
                        ->whereMonth('date', $thisMonth)
                        ->whereYear('date', $thisYear)
                        ->where('status', 'late')
                        ->count(),
                    'absent' => Attendance::where('user_id', $user->id)
                        ->whereMonth('date', $thisMonth)
                        ->whereYear('date', $thisYear)
                        ->where('status', 'absent')
                        ->count(),
                ],
                'leave_requests' => [
                    'total' => LeaveRequest::where('user_id', $user->id)->count(),
                    'pending' => LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
                    'approved' => LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->count(),
                    'rejected' => LeaveRequest::where('user_id', $user->id)->where('status', 'rejected')->count(),
                ],
                'recent_activities' => [
                    'recent_attendances' => Attendance::where('user_id', $user->id)->latest()->take(5)->get(),
                    'recent_leave_requests' => LeaveRequest::where('user_id', $user->id)->latest()->take(5)->get(),
                ],
            ];
        }

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }
}
