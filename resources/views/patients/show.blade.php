<x-app-layout>
    <x-slot name="header">
        Patient Profile: {{ $patient->first_name }} {{ $patient->last_name }}
    </x-slot>

    <div class="row g-4 mb-4">
        <!-- Patient Summary Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->first_name . ' ' . $patient->last_name) }}&background=random" 
                         class="rounded-circle mb-3" width="100" height="100" alt="Avatar">
                    <h5 class="card-title">{{ $patient->first_name }} {{ $patient->last_name }}</h5>
                    <p class="text-muted mb-1">{{ $patient->patient_code }} | {{ $patient->gender }} | {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} yrs</p>
                    <span class="badge bg-{{ $patient->status == 'active' ? 'success' : 'secondary' }} mt-2">{{ ucfirst($patient->status) }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Contacts -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white pt-3 pb-2">
                    <h6 class="mb-0">Contact & Emergency</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <span class="text-muted small">Phone</span>
                            <p class="fw-medium mb-0">{{ $patient->phone ?: 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <span class="text-muted small">Email</span>
                            <p class="fw-medium mb-0">{{ $patient->email ?: 'N/A' }}</p>
                        </div>
                        <div class="col-sm-12 mb-3">
                            <span class="text-muted small">Address</span>
                            <p class="fw-medium mb-0">{{ $patient->address ?: 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AJAX Tabs -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white pt-3 p-0">
            <ul class="nav nav-tabs px-3 border-bottom-0" id="patientTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link ajax-tab" data-tab="appointments" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments" type="button" role="tab">Appointments</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link ajax-tab" data-tab="records" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button" role="tab">Medical Records</button>
                </li>
            </ul>
        </div>
        <div class="card-body p-4">
            <div class="tab-content" id="patientTabsContent">
                <!-- Overview Tab -->
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <span class="text-muted small">Blood Type</span>
                            <p class="fw-medium mb-0">{{ $patient->blood_type ?: 'Unknown' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <span class="text-muted small">Insurance Provider</span>
                            <p class="fw-medium mb-0">{{ $patient->insurance_provider ?: 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Appointments Tab -->
                <div class="tab-pane fade" id="appointments" role="tabpanel">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                    </div>
                </div>
                
                <!-- Records Tab -->
                <div class="tab-pane fade" id="records" role="tabpanel">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.ajax-tab');
            tabs.forEach(tab => {
                tab.addEventListener('show.bs.tab', function(e) {
                    const targetId = e.target.getAttribute('data-bs-target');
                    const tabName = e.target.getAttribute('data-tab');
                    const container = document.querySelector(targetId);
                    
                    if(container.getAttribute('data-loaded') !== 'true') {
                        fetch(`{{ url('patients') }}/{{ $patient->id }}/tab/${tabName}`)
                            .then(res => res.json())
                            .then(data => {
                                container.innerHTML = data.html;
                                container.setAttribute('data-loaded', 'true');
                            });
                    }
                });
            });
        });
    </script>
</x-app-layout>
