<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Gate;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Appointment::class);
        
        // Today's Queue
        $todayQueue = Appointment::with(['patient', 'department', 'doctor'])
                        ->whereDate('appointment_date', today())
                        ->where('status', '!=', 'cancelled')
                        ->orderBy('appointment_time')
                        ->get();

        // Weekly Calendar Data
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $weeklyAppointments = Appointment::with(['patient', 'department', 'doctor'])
            ->whereBetween('appointment_date', [$startOfWeek, $endOfWeek])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->groupBy(function($appt) {
                return \Carbon\Carbon::parse($appt->appointment_date)->format('N') . '_' . \Carbon\Carbon::parse($appt->appointment_time)->format('H');
            });

        $days = [
            1 => ['label' => 'Mon', 'date' => $startOfWeek->copy()->addDays(0)],
            2 => ['label' => 'Tue', 'date' => $startOfWeek->copy()->addDays(1)],
            3 => ['label' => 'Wed', 'date' => $startOfWeek->copy()->addDays(2)],
            4 => ['label' => 'Thu', 'date' => $startOfWeek->copy()->addDays(3)],
            5 => ['label' => 'Fri', 'date' => $startOfWeek->copy()->addDays(4)],
            6 => ['label' => 'Sat', 'date' => $startOfWeek->copy()->addDays(5)],
            7 => ['label' => 'Sun', 'date' => $startOfWeek->copy()->addDays(6)],
        ];
        
        $doctors = \App\Models\User::role('doctor')->get();
        $departments = \App\Models\Department::all();
        $patients = \App\Models\Patient::all(); // For booking modal

        return view('appointments.index', compact('todayQueue', 'weeklyAppointments', 'days', 'startOfWeek', 'endOfWeek', 'doctors', 'departments', 'patients'));
    }

    public function events(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        // Dummy events since DB connection is problematic
        // Otherwise: return Appointment::whereBetween('date', [$start, $end])->get()->map(...)
        
        $events = [
            [
                'id' => 1,
                'title' => 'Consultation - John Doe',
                'start' => date('Y-m-d') . 'T10:00:00',
                'end' => date('Y-m-d') . 'T10:30:00',
                'backgroundColor' => '#0d6efd',
            ],
            [
                'id' => 2,
                'title' => 'Follow up - Jane Smith',
                'start' => date('Y-m-d', strtotime('+1 day')) . 'T14:00:00',
                'end' => date('Y-m-d', strtotime('+1 day')) . 'T14:45:00',
                'backgroundColor' => '#198754',
            ]
        ];

        return response()->json($events);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Appointment::class);
        
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'department_id' => 'required|exists:departments,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'type' => 'required|string',
            'chief_complaint' => 'nullable|string',
        ]);
        
        $validated['status'] = 'scheduled';
        $validated['appointment_number'] = 'APT-' . strtoupper(uniqid());
        $validated['created_by'] = auth()->id();
        
        $appointment = Appointment::create($validated);
        
        // Dispatch notification job
        \App\Jobs\SendAppointmentStatusNotification::dispatch($appointment);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully!');
    }

    public function update(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);
        
        $validated = $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);
        
        $appointment->update($validated);
        
        return redirect()->route('appointments.index')->with('success', 'Appointment rescheduled successfully!');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        $validated = $request->validate([
            'status' => 'required|in:scheduled,confirmed,completed,cancelled',
            'cancelled_reason' => 'nullable|string'
        ]);

        $appointment->update($validated);

        // Dispatch notification job
        \App\Jobs\SendAppointmentStatusNotification::dispatch($appointment);

        if($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Appointment status updated.']);
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment status updated successfully.');
    }
}
