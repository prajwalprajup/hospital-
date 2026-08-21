<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Department;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->get('search', '');
        $gender     = $request->get('gender', '');
        $status     = $request->get('status', '');
        $blood_type = $request->get('blood_type', '');
        $sort       = $request->get('sort', 'created_at');
        $direction  = $request->get('direction', 'desc');

        $allowedSorts = ['first_name', 'last_name', 'created_at', 'date_of_birth', 'status'];
        if (!in_array($sort, $allowedSorts)) $sort = 'created_at';

        $query = Patient::withCount(['appointments', 'medicalRecords']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name',  'like', "%$search%")
                  ->orWhere('patient_code', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }
        if ($gender)     $query->where('gender', $gender);
        if ($status)     $query->where('status', $status);
        if ($blood_type) $query->where('blood_type', $blood_type);

        $patients = $query->orderBy($sort, $direction)->paginate(15)->withQueryString();

        // Summary stats
        $totalPatients   = Patient::count();
        $activePatients  = Patient::where('status', 'active')->count();
        $newThisMonth    = Patient::whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year)->count();
        $totalAppts      = Appointment::count();
        $todayAppts      = Appointment::whereDate('appointment_date', today())->count();

        // Gender breakdown
        $genderStats = Patient::selectRaw('gender, count(*) as total')
                               ->groupBy('gender')->pluck('total', 'gender');

        // Blood type breakdown
        $bloodStats = Patient::selectRaw('blood_type, count(*) as total')
                              ->whereNotNull('blood_type')
                              ->groupBy('blood_type')->pluck('total', 'blood_type');

        // Registrations per month (last 6 months)
        $monthlyReg = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyReg[] = [
                'label' => $month->format('M'),
                'count' => Patient::whereMonth('created_at', $month->month)
                                   ->whereYear('created_at', $month->year)->count(),
            ];
        }

        return view('reports.index', compact(
            'patients', 'search', 'gender', 'status', 'blood_type',
            'sort', 'direction',
            'totalPatients', 'activePatients', 'newThisMonth',
            'totalAppts', 'todayAppts',
            'genderStats', 'bloodStats', 'monthlyReg'
        ));
    }

    public function exportExcel()
    {
        // Export all patients as CSV directly (no dependency needed)
        $patients = Patient::all();
        $filename = 'patient_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($patients) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Patient Code', 'First Name', 'Last Name', 'Date of Birth', 'Gender',
                'Blood Type', 'Phone', 'Email', 'Address',
                'Insurance Provider', 'Insurance Number',
                'Emergency Contact', 'Emergency Phone',
                'Status', 'Registered On'
            ]);
            foreach ($patients as $p) {
                fputcsv($file, [
                    $p->patient_code, $p->first_name, $p->last_name,
                    $p->date_of_birth?->format('Y-m-d'), $p->gender,
                    $p->blood_type, $p->phone, $p->email, $p->address,
                    $p->insurance_provider, $p->insurance_number,
                    $p->emergency_contact_name, $p->emergency_contact_phone,
                    $p->status, $p->created_at?->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $patients = Patient::withCount(['appointments', 'medicalRecords'])->get();

        // Try DomPDF if available, otherwise fallback to HTML download
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact('patients'));
            return $pdf->download('patient_report_' . now()->format('Ymd') . '.pdf');
        }

        // Fallback: render PDF view as HTML for printing
        return view('reports.pdf', compact('patients'));
    }
}
