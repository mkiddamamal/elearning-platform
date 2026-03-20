<?php

namespace App\Http\Controllers\Api\Professor;

use App\Http\Controllers\Controller;
use App\Models\RevenueShare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $professor = $request->user()->professor;

        $query = RevenueShare::where('professor_id', $professor->id)
            ->with('payment')
            ->when($request->month, fn($q) => $q->whereMonth('calculated_at', $request->month))
            ->when($request->year,  fn($q) => $q->whereYear('calculated_at',  $request->year ?? now()->year));

        return response()->json([
            'data'        => $query->paginate(20),
            'total_earned'=> (clone $query)->sum('prof_amount'),
            'by_month'    => RevenueShare::where('professor_id', $professor->id)
                ->selectRaw('YEAR(calculated_at) as year, MONTH(calculated_at) as month, SUM(prof_amount) as total')
                ->groupByRaw('YEAR(calculated_at), MONTH(calculated_at)')
                ->orderByRaw('year DESC, month DESC')
                ->get(),
        ]);
    }
}
