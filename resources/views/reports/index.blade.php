<x-app-layout>
    @section('title', 'Reports')

    <x-slot name="header">Patient Reports</x-slot>
    <x-slot name="subtitle">Live view from patient clinical records, registries, and scheduling queues.</x-slot>

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="card p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-xl" aria-hidden="true">groups</span>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Total</span>
                </div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $totalPatients }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">Registered Patients</p>
            </div>
            <div class="card p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-green-500/10 rounded-lg">
                        <span class="material-symbols-outlined text-green-600 text-xl" aria-hidden="true">verified</span>
                    </div>
                    <span class="text-[10px] font-bold text-green-600 uppercase">Active</span>
                </div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $activePatients }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">Active Patients</p>
            </div>
            <div class="card p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-blue-500/10 rounded-lg">
                        <span class="material-symbols-outlined text-blue-600 text-xl" aria-hidden="true">person_add</span>
                    </div>
                    <span class="text-[10px] font-bold text-blue-600 uppercase">This Month</span>
                </div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $newThisMonth }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">New Registrations</p>
            </div>
            <div class="card p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-orange-500/10 rounded-lg">
                        <span class="material-symbols-outlined text-orange-600 text-xl" aria-hidden="true">event_available</span>
                    </div>
                    <span class="text-[10px] font-bold text-orange-600 uppercase">Today</span>
                </div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $todayAppts }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">Appointments Today</p>
            </div>
        </div>

        <!-- Filters & Action Bar -->
        <div class="card p-4">
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-550 uppercase mb-1">Search</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Name, code, phone, email…"
                               class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white"/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-550 uppercase mb-1">Gender</label>
                    <select name="gender" class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2 px-3 focus:ring-primary focus:border-primary text-slate-900 dark:text-white">
                        <option value="">All</option>
                        <option value="Male"   {{ $gender=='Male'   ? 'selected':'' }}>Male</option>
                        <option value="Female" {{ $gender=='Female' ? 'selected':'' }}>Female</option>
                        <option value="Other"  {{ $gender=='Other'  ? 'selected':'' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-550 uppercase mb-1">Status</label>
                    <select name="status" class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2 px-3 focus:ring-primary focus:border-primary text-slate-900 dark:text-white">
                        <option value="">All</option>
                        <option value="active"   {{ $status=='active'   ? 'selected':'' }}>Active</option>
                        <option value="inactive" {{ $status=='inactive' ? 'selected':'' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-550 uppercase mb-1">Blood Type</label>
                    <select name="blood_type" class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2 px-3 focus:ring-primary focus:border-primary text-slate-900 dark:text-white">
                        <option value="">All</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                            <option value="{{ $bt }}" {{ $blood_type==$bt ? 'selected':'' }}>{{ $bt }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-primary-700 text-white text-sm font-bold rounded-md shadow transition-colors">
                    Filter
                </button>
                @if($search || $gender || $status || $blood_type)
                    <a href="{{ route('reports.index') }}" class="px-4 py-2 text-slate-500 dark:text-slate-400 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800 rounded-md transition-colors">
                        Clear
                    </a>
                @endif
                <div class="ml-auto flex gap-2">
                    <a href="{{ route('reports.export.excel') }}" class="flex items-center gap-2 px-4 py-2 border border-green-600/30 text-green-700 dark:text-green-400 bg-green-50 dark:bg-green-950/20 rounded-md text-sm font-bold hover:bg-green-100 dark:hover:bg-green-950/30 transition-colors">
                        <span class="material-symbols-outlined text-lg">download</span> Export CSV
                    </a>
                    <a href="{{ route('reports.export.pdf') }}" class="flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-700 text-white rounded-md text-sm font-bold shadow-lg shadow-primary/20 transition-colors">
                        <span class="material-symbols-outlined text-lg">picture_as_pdf</span> Export PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Patient Table -->
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-850/20">
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white">Patient Records</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Showing {{ $patients->firstItem() ?? 0 }}–{{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} patients</p>
                </div>
                <span class="text-xs font-bold text-primary-500 bg-primary-50 dark:bg-primary-950/30 px-3 py-1 rounded-full">{{ $patients->total() }} results</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-850/50 border-b border-slate-100 dark:border-slate-800">
                            @php
                                $cols = [
                                    ['key'=>'patient_code','label'=>'Patient ID'],
                                    ['key'=>'first_name',  'label'=>'Name'],
                                    ['key'=>'date_of_birth','label'=>'Age / DOB'],
                                    ['key'=>'gender',      'label'=>'Gender'],
                                    ['key'=>'blood_type',  'label'=>'Blood'],
                                    ['key'=>'phone',       'label'=>'Contact'],
                                    ['key'=>'status',      'label'=>'Status'],
                                    ['key'=>'appointments_count','label'=>'Appts'],
                                    ['key'=>'medical_records_count','label'=>'Records'],
                                    ['key'=>'',            'label'=>'Action'],
                                ];
                            @endphp
                            @foreach($cols as $col)
                                <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 dark:text-slate-550 uppercase tracking-wider">
                                    @if($col['key'])
                                        <a href="{{ route('reports.index', array_merge(request()->query(), ['sort'=>$col['key'],'direction'=>($sort==$col['key'] && $direction=='asc')?'desc':'asc'])) }}"
                                           class="flex items-center gap-1 hover:text-primary dark:hover:text-white transition-colors">
                                            {{ $col['label'] }}
                                            @if($sort == $col['key'])
                                                <span class="material-symbols-outlined text-[12px] text-primary-500">{{ $direction=='asc'?'arrow_upward':'arrow_downward' }}</span>
                                            @endif
                                        </a>
                                    @else
                                        {{ $col['label'] }}
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($patients as $patient)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-850 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs font-bold text-primary-500 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/30 px-2 py-0.5 rounded">{{ $patient->patient_code }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center text-[10px] font-black text-primary dark:text-primary-300 flex-shrink-0">
                                            {{ strtoupper(substr($patient->first_name,0,1).substr($patient->last_name,0,1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-200 text-sm leading-tight">{{ $patient->first_name }} {{ $patient->last_name }}</p>
                                            <p class="text-[10px] text-slate-400 dark:text-slate-500 truncate max-w-[140px]">{{ $patient->email ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-700 dark:text-slate-300">{{ $patient->age }} yrs</p>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500">{{ $patient->date_of_birth?->format('d M Y') ?? '—' }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400 font-medium">{{ $patient->gender ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($patient->blood_type)
                                        <span class="text-xs font-black text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-950/20 border border-red-100 dark:border-red-900/30 px-2 py-0.5 rounded">{{ $patient->blood_type }}</span>
                                    @else
                                        <span class="text-slate-300 dark:text-slate-600">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400 text-xs">{{ $patient->phone ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @php $isActive = strtolower($patient->status) === 'active'; @endphp
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isActive ? 'text-green-700 bg-green-100 dark:text-green-400 dark:bg-green-950/20' : 'text-slate-550 bg-slate-100 dark:text-slate-400 dark:bg-slate-800' }}">
                                        {{ ucfirst($patient->status ?? 'unknown') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-sm font-bold {{ $patient->appointments_count > 0 ? 'text-primary-500' : 'text-slate-300 dark:text-slate-600' }}">
                                        {{ $patient->appointments_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-sm font-bold {{ $patient->medical_records_count > 0 ? 'text-blue-600 dark:text-blue-400' : 'text-slate-300 dark:text-slate-600' }}">
                                        {{ $patient->medical_records_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('patients.show', $patient->id) }}"
                                       class="flex items-center gap-1 text-xs font-bold text-primary-500 hover:underline">
                                        <span class="material-symbols-outlined text-[14px]">open_in_new</span> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-16 text-center">
                                    <span class="material-symbols-outlined text-slate-300 dark:text-slate-600 text-5xl block mb-3">search_off</span>
                                    <p class="text-slate-550 dark:text-slate-400 font-semibold">No patients found</p>
                                    <p class="text-slate-400 dark:text-slate-500 text-xs mt-1">Try adjusting your filters</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($patients->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <p class="text-xs text-slate-400 dark:text-slate-500">Page {{ $patients->currentPage() }} of {{ $patients->lastPage() }}</p>
                    <div class="flex gap-1">
                        @if($patients->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-slate-350 dark:text-slate-600 border border-slate-100 dark:border-slate-850 rounded-lg">Previous</span>
                        @else
                            <a href="{{ $patients->previousPageUrl() }}" class="px-3 py-1.5 text-xs font-medium text-primary-500 border border-slate-200 dark:border-slate-850 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">Previous</a>
                        @endif

                        @if($patients->hasMorePages())
                            <a href="{{ $patients->nextPageUrl() }}" class="px-3 py-1.5 text-xs font-medium text-primary-500 border border-slate-200 dark:border-slate-850 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">Next</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-slate-355 dark:text-slate-600 border border-slate-100 dark:border-slate-850 rounded-lg">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Bottom stats: Gender + Blood Type breakdown -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card p-5">
                <h4 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-xl">wc</span> Gender Breakdown
                </h4>
                <div class="space-y-3">
                    @foreach($genderStats as $g => $count)
                        @php $pct = $totalPatients > 0 ? round(($count/$totalPatients)*100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">
                                <span>{{ $g ?: 'Unknown' }}</span>
                                <span>{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full transition-all duration-500" style="width:{{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card p-5">
                <h4 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600 text-xl">bloodtype</span> Blood Type Breakdown
                </h4>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($bloodStats as $bt => $count)
                        @php $pct = $totalPatients > 0 ? round(($count/$totalPatients)*100) : 0; @endphp
                        <div class="text-center bg-red-50 dark:bg-red-950/10 border border-red-100 dark:border-red-900/30 rounded-lg p-3">
                            <p class="text-base font-black text-red-700 dark:text-red-400">{{ $bt }}</p>
                            <p class="text-lg font-black text-slate-800 dark:text-white">{{ $count }}</p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">{{ $pct }}%</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
