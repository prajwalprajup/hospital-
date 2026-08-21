<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\Department;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patientIds    = Patient::pluck('id')->toArray();
        $doctorIds     = User::role('doctor')->pluck('id')->toArray();
        $departmentIds = Department::pluck('id')->toArray();
        $adminId       = User::first()?->id ?? 1;

        if (empty($patientIds) || empty($doctorIds) || empty($departmentIds)) {
            $this->command->warn('Missing patients, doctors, or departments — skipping AppointmentSeeder.');
            return;
        }

        $types     = ['consultation', 'consultation', 'consultation', 'emergency'];
        $statuses  = ['scheduled', 'scheduled', 'confirmed', 'completed'];
        $complaints = [
            'Routine checkup', 'Follow-up visit', 'Fever and cough',
            'Headache and dizziness', 'Chest pain', 'Back pain',
            'Abdominal pain', 'Skin rash', 'Eye examination',
            'Annual physical', 'Blood pressure monitoring', 'Diabetes management',
        ];

        $times = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30',
                  '11:00', '11:30', '13:00', '13:30', '14:00', '14:30',
                  '15:00', '15:30', '16:00', '16:30'];

        // Daily visit counts for last 7 days (Mon–Sun realistic pattern)
        $dailyCounts = [8, 12, 15, 10, 18, 6, 4];

        for ($i = 6; $i >= 0; $i--) {
            $date        = Carbon::today()->subDays($i);
            $count       = $dailyCounts[6 - $i];

            for ($j = 0; $j < $count; $j++) {
                $patientId    = $patientIds[array_rand($patientIds)];
                $doctorId     = $doctorIds[array_rand($doctorIds)];
                $departmentId = $departmentIds[array_rand($departmentIds)];
                $type         = $types[array_rand($types)];
                $status       = $i === 0 ? 'scheduled' : $statuses[array_rand($statuses)];
                $time         = $times[$j % count($times)];

                // Avoid exact duplicate (same patient + date + time)
                $exists = Appointment::where('patient_id', $patientId)
                    ->where('appointment_date', $date->toDateString())
                    ->where('appointment_time', $time)
                    ->exists();

                if ($exists) continue;

                Appointment::create([
                    'appointment_number' => 'APT-' . strtoupper(uniqid()),
                    'patient_id'         => $patientId,
                    'doctor_id'          => $doctorId,
                    'department_id'      => $departmentId,
                    'appointment_date'   => $date->toDateString(),
                    'appointment_time'   => $time,
                    'duration_minutes'   => 30,
                    'type'               => $type,
                    'status'             => $status,
                    'chief_complaint'    => $complaints[array_rand($complaints)],
                    'created_by'         => $adminId,
                ]);
            }
        }

        $this->command->info('Appointment data seeded for last 7 days.');
    }
}
