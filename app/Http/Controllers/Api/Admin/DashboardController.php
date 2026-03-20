<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\RevenueShare;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'users' => [
                'total'      => User::count(),
                'students'   => User::where('role', 'student')->count(),
                'professors' => User::where('role', 'professor')->count(),
                'active'     => User::where('is_active', true)->count(),
            ],
            'courses' => [
                'total'    => Course::count(),
                'approved' => Course::where('status', 'approved')->count(),
                'pending'  => Course::where('status', 'pending')->count(),
                'rejected' => Course::where('status', 'rejected')->count(),
            ],
            'subscriptions' => [
                'active' => UserSubscription::where('status', 'active')->count(),
            ],
            'revenue' => [
                'total_month'  => Payment::where('status', 'success')
                    ->whereMonth('date', now()->month)
                    ->sum('amount'),
                'admin_share'  => RevenueShare::whereMonth('calculated_at', now()->month)
                    ->sum('admin_amount'),
                'total_all'    => Payment::where('status', 'success')->sum('amount'),
            ],
            'enrollments' => [
                'total_month' => Enrollment::whereMonth('enrolled_at', now()->month)->count(),
                'total'       => Enrollment::count(),
            ],
        ]);
    }
}
