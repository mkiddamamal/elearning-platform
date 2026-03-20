<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\RevenueShare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = RevenueShare::with(['payment', 'professor.user'])
            ->when($request->month, fn($q) => $q->whereMonth('calculated_at', $request->month))
            ->when($request->year,  fn($q) => $q->whereYear('calculated_at',  $request->year));

        return response()->json([
            'data'          => $query->paginate(20),
            'total_admin'   => (clone $query)->sum('admin_amount'),
            'total_prof'    => (clone $query)->sum('prof_amount'),
            'total_global'  => (clone $query)->sum('total_amount'),
        ]);
    }
}
