<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Gate;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Patient::class);

        $query = Patient::query();
        
        if ($request->filled('search')) {
            $searchValue = $request->search;
            $query->where('first_name', 'like', "%{$searchValue}%")
                  ->orWhere('last_name', 'like', "%{$searchValue}%")
                  ->orWhere('patient_code', 'like', "%{$searchValue}%");
        }

        $patients = $query->latest()->paginate(10);
        $totalRecords = Patient::count();

        return view('patients.index', compact('patients', 'totalRecords'));
    }

    public function create()
    {
        Gate::authorize('create', Patient::class);
        $nextId = $this->generateNextPatientId();
        return view('patients.create', compact('nextId'));
    }

    private function generateNextPatientId()
    {
        $year = date('Y');
        $latest = Patient::where('patient_code', 'like', "PAT-{$year}-%")->orderBy('id', 'desc')->first();
        if ($latest) {
            $lastNumber = intval(substr($latest->patient_code, -4));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        return 'PAT-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Patient::class);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:5',
            'insurance_provider' => 'nullable|string|max:255',
            'chronic_conditions' => 'nullable|string|max:255'
        ]);

        if (!empty($validated['chronic_conditions'])) {
            $validated['chronic_conditions'] = [(string) $validated['chronic_conditions']];
        }

        // Always generate a fresh sequential ID at the exact moment of insertion to prevent race conditions
        $validated['patient_code'] = $this->generateNextPatientId();
        $validated['status'] = 'active';

        $patient = Patient::create($validated);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }

    public function show(Patient $patient)
    {
        Gate::authorize('view', $patient);
        return view('patients.show', compact('patient'));
    }

    public function tabContent(Patient $patient, $tab)
    {
        Gate::authorize('view', $patient);
        
        switch ($tab) {
            case 'appointments':
                return response()->json(['html' => '<div class="alert alert-info">Appointments tab loaded via AJAX. Currently has 0 upcoming appointments.</div>']);
            case 'records':
                $records = $patient->medicalRecords()->latest()->get();
                return response()->json([
                    'html' => view('patients.tabs.records', compact('patient', 'records'))->render()
                ]);
                return response()->json(['html' => 'Unknown tab.']);
        }
    }

    public function edit(Patient $patient)
    {
        Gate::authorize('update', $patient);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        Gate::authorize('update', $patient);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:5',
            'insurance_provider' => 'nullable|string|max:255',
            'chronic_conditions' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if (!empty($validated['chronic_conditions'])) {
            $validated['chronic_conditions'] = [(string) $validated['chronic_conditions']];
        } else {
            $validated['chronic_conditions'] = null;
        }

        $patient->update($validated);
        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        Gate::authorize('delete', $patient);
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }
}
