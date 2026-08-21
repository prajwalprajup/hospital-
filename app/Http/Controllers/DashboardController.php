<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = \App\Models\Patient::count();
        $todayAppointments = \App\Models\Appointment::whereDate('appointment_date', today())->where('status', '!=', 'cancelled')->count();
        
        // Calculations for UI elements
        $availableBeds = 0; // 0 until beds are implemented
        $bedOccupancy = 0;
        $avgWaitTime = 0; 
        
        $doctorsOnline = \App\Models\User::role('doctor')->count();
        $activeEmergencies = \App\Models\Appointment::where('type', 'emergency')->whereNotIn('status', ['completed', 'cancelled'])->count();

        // Calculate patient footfall for last 7 days based on appointments
        $footfall = [];
        $rawCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $count = \App\Models\Appointment::whereDate('appointment_date', $date)
                        ->where('status', '!=', 'cancelled')
                        ->count();
            $rawCounts[] = $count;
            $footfall[] = [
                'day'   => $date->format('D'),
                'date'  => $date->format('M j'),
                'count' => $count,
                'height' => 0, // will be set below
            ];
        }

        // Dynamically scale bars: tallest day = 100%, min bar = 8% if any visits exist
        $maxCount = max($rawCounts) ?: 1;
        foreach ($footfall as $idx => $item) {
            $footfall[$idx]['height'] = $item['count'] > 0
                ? max(8, round(($item['count'] / $maxCount) * 100))
                : 0;
        }

        // Weekly totals for trend display
        $thisWeekTotal = array_sum($rawCounts);
        $lastWeekTotal = \App\Models\Appointment::whereBetween('appointment_date', [
            today()->subDays(13), today()->subDays(7)
        ])->where('status', '!=', 'cancelled')->count();

        $footfallTrend = $lastWeekTotal > 0
            ? round((($thisWeekTotal - $lastWeekTotal) / $lastWeekTotal) * 100)
            : ($thisWeekTotal > 0 ? 100 : 0);

        return view('dashboard', compact(
            'totalPatients', 'todayAppointments', 'availableBeds',
            'doctorsOnline', 'activeEmergencies', 'avgWaitTime',
            'bedOccupancy', 'footfall', 'footfallTrend', 'thisWeekTotal'
        ));
    }

    public function chartData()
    {
        return response()->json([
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'data' => [
                rand(40, 80), rand(50, 90), rand(70, 110), 
                rand(60, 100), rand(55, 95), rand(65, 105)
            ]
        ]);
    }
}
