<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAppointmentStatusNotification implements ShouldQueue
{
    use Queueable;

    protected $appointment;

    /**
     * Create a new job instance.
     */
    public function __construct(\App\Models\Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->appointment->patient && $this->appointment->patient->email) {
            \Illuminate\Support\Facades\Mail::to($this->appointment->patient->email)
                ->send(new \App\Mail\AppointmentStatusUpdated($this->appointment));
        }
    }
}
