<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Medical Records</h5>
    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadRecordModal">
        <i class="bi bi-upload"></i> Upload Record
    </button>
</div>

@if($records->isEmpty())
    <div class="alert alert-warning">No medical records attached to this patient yet.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Size</th>
                    <th>Added By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                <tr>
                    <td>{{ $record->created_at->format('M d, Y') }}</td>
                    <td>{{ ucfirst($record->record_type) }}</td>
                    <td>
                        {{ $record->title }}
                        @if($record->is_confidential)
                            <span class="badge bg-danger ms-1">Confidential</span>
                        @endif
                    </td>
                    <td>{{ number_format($record->file_size / 1024, 2) }} KB</td>
                    <td>{{ collect($record->doctor)->get('name', 'N/A') }}</td>
                    <td>
                        <a href="{{ route('records.download', $record->id) }}" class="btn btn-sm btn-success" target="_blank">
                            <i class="bi bi-download"></i> Download
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<!-- Upload Modal -->
<div class="modal fade" id="uploadRecordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('records.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Medical Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Record Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="record_type" required>
                            <option value="">Select Type</option>
                            <option value="lab_result">Lab Result</option>
                            <option value="prescription">Prescription</option>
                            <option value="scan">Scan (X-Ray, MRI)</option>
                            <option value="discharge_summary">Discharge Summary</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description / Notes</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="document" accept=".pdf,.doc,.docx,.jpg,.png" required>
                        <div class="form-text">Allowed: PDF, DOC/X, JPG, PNG (Max 5MB)</div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_confidential" id="is_confidential" value="1">
                        <label class="form-check-label text-danger" for="is_confidential">
                            Mark as Confidential
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
