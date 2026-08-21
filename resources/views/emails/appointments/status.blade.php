<x-mail::message>
# Appointment Status Update

Hello {{ $appointment->patient->first_name ?? 'Patient' }},

Your appointment status has been updated to **{{ ucfirst($appointment->status) }}**.

**Appointment Details:**
- **Date:** {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}
- **Time:** {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
- **Doctor:** {{ $appointment->doctor->name ?? 'N/A' }}
- **Department:** {{ $appointment->department->name ?? 'N/A' }}

@if($appointment->status === 'cancelled' && $appointment->cancelled_reason)
**Reason for Cancellation:**
{{ $appointment->cancelled_reason }}
@endif

<x-mail::button :url="route('appointments.index')">
View Appointments
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
