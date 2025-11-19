<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    // Method to show the dashboard view
    public function index()
    {
        return view('admin.dashboard');
    }

    // Method to return JSON data for charts
    public function data(Request $request)
    {
        $period = $request->get('period', 'month'); // default 'month'

        $query = CandidateDetail::query();

        if ($period == 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period == 'year') {
            $query->whereYear('created_at', now()->year);
        } else {
            $query->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);
        }

        $totalCandidates = $query->count();
        $totalApplied = (clone $query)->where('stage', 'applied')->count();
        $totalDisqualified = (clone $query)->where('stage', 'disqualified')->count();

        $labels = [];
        $totalData = [];
        $appliedData = [];
        $disqualifiedData = [];

        if ($period == 'week') {
            for ($i = 0; $i < 7; $i++) {
                $date = now()->startOfWeek()->addDays($i);
                $labels[] = $date->format('D');

                $totalData[] = CandidateDetail::whereDate('created_at', $date)->count();
                $appliedData[] = CandidateDetail::whereDate('created_at', $date)->where('stage', 'applied')->count();
                $disqualifiedData[] = CandidateDetail::whereDate('created_at', $date)->where('stage', 'disqualified')->count();
            }
        } elseif ($period == 'year') {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create(now()->year, $i, 1)->format('M');

                $totalData[] = CandidateDetail::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $i)
                    ->count();
                $appliedData[] = CandidateDetail::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $i)
                    ->where('stage', 'applied')
                    ->count();
                $disqualifiedData[] = CandidateDetail::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', $i)
                    ->where('stage', 'disqualified')
                    ->count();
            }
        } else {
            for ($i = 1; $i <= 30; $i++) {
                $date = now()->startOfMonth()->addDays($i - 1);
                if ($date->month != now()->month)
                    break;

                $labels[] = $date->format('d');
                $totalData[] = CandidateDetail::whereDate('created_at', $date)->count();
                $appliedData[] = CandidateDetail::whereDate('created_at', $date)->where('stage', 'applied')->count();
                $disqualifiedData[] = CandidateDetail::whereDate('created_at', $date)->where('stage', 'disqualified')->count();
            }
        }

        return response()->json([
            'totalCandidates' => $totalCandidates,
            'totalApplied' => $totalApplied,
            'totalDisqualified' => $totalDisqualified,
            'labels' => $labels,
            'totalData' => $totalData,
            'appliedData' => $appliedData,
            'disqualifiedData' => $disqualifiedData,
        ]);
    }
}
