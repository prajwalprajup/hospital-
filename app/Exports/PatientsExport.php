<?php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PatientsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Patient::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Patient Code',
            'First Name',
            'Last Name',
            'DOB',
            'Gender',
            'Phone',
            'Status',
            'Created At'
        ];
    }

    public function map($patient): array
    {
        return [
            $patient->id,
            $patient->patient_code,
            $patient->first_name,
            $patient->last_name,
            $patient->date_of_birth,
            $patient->gender,
            $patient->phone,
            $patient->status,
            $patient->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
