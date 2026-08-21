<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\MedicalRecord;

class MedicalRecordController extends Controller
{
    public function store(Request $request)
    {
        // Gate checking is handled via routes/policies in a full setup
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'appointment_id' => 'nullable|exists:appointments,id',
            'record_type' => 'required|string',
            'document' => 'required|file|mimes:pdf,jpg,png,doc,docx|max:5120', // 5MB max
            'is_confidential' => 'boolean'
        ]);

        $file = $request->file('document');
        $path = $file->store('private/records');

        MedicalRecord::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => auth()->id(), // assuming the uploader is the doctor
            'appointment_id' => $request->appointment_id,
            'record_type' => $request->record_type,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'is_confidential' => $request->has('is_confidential') ? $request->is_confidential : false,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Medical record uploaded securely.');
    }

    public function download(MedicalRecord $record)
    {
        Gate::authorize('view', $record->patient); // Must be able to view patient

        if (!Storage::exists($record->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::download($record->file_path, $record->title . '.' . $record->file_type);
    }
}
