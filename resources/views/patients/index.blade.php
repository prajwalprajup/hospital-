<x-app-layout>
    @section('title', 'Patient Directory')

    <x-slot name="header">Patient Directory</x-slot>
    <x-slot name="subtitle">{{ number_format($totalRecords) }} Total Records registered in system.</x-slot>

    <div class="space-y-6">
        <!-- Filters Bar -->
        <div class="card p-4 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                    </span>
                    <input class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-md focus:ring-1 focus:ring-primary focus:border-primary outline-none text-slate-900 dark:text-white" placeholder="Search by ID, name, or phone..." type="text"/>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">date_range</span>
                    </span>
                    <select class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-md appearance-none focus:ring-1 focus:ring-primary outline-none text-slate-900 dark:text-white">
                        <option>All Time</option>
                        <option>Last 30 Days</option>
                        <option>Last 6 Months</option>
                        <option>Year to Date</option>
                    </select>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">clinical_notes</span>
                    </span>
                    <select class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-md appearance-none focus:ring-1 focus:ring-primary outline-none text-slate-900 dark:text-white">
                        <option>Status: All</option>
                        <option>Inpatient</option>
                        <option>Outpatient</option>
                        <option>Emergency</option>
                        <option>Discharged</option>
                    </select>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">medical_services</span>
                    </span>
                    <select class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-md appearance-none focus:ring-1 focus:ring-primary outline-none text-slate-900 dark:text-white">
                        <option>Disease: All</option>
                        <option>Cardiology</option>
                        <option>Diabetes</option>
                        <option>Hypertension</option>
                        <option>Respiratory</option>
                    </select>
                </div>
            </div>

            <!-- Batch Actions & Secondary Controls -->
            <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4">
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input class="rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
                        <span class="text-sm font-medium text-slate-600 dark:text-slate-400">Select All</span>
                    </label>
                    <div class="h-4 w-[1px] bg-slate-200 dark:bg-slate-700"></div>
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">0 Selected</span>
                </div>
                <div class="flex items-center gap-2">
                    <button class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-slate-600 dark:text-slate-350 bg-slate-100 dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span> Export CSV
                    </button>
                    <button class="flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-slate-600 dark:text-slate-350 bg-slate-100 dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">picture_as_pdf</span> Export PDF
                    </button>
                    <a href="{{ route('patients.create') }}" class="bg-primary hover:bg-primary-700 text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span> New Patient
                    </a>
                </div>
            </div>
        </div>

        <!-- Patient Table -->
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-850/50 border-b border-slate-100 dark:border-slate-800">
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-12 text-center">
                                <input class="rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
                            </th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Patient ID</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Patient Details</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Contact</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Last Visit</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Condition</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($patients as $patient)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-850 transition-colors group">
                                <td class="px-4 py-4 text-center">
                                    <input class="rounded border-slate-300 text-primary focus:ring-primary" type="checkbox" value="{{ $patient->id }}"/>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="font-mono text-xs font-bold text-primary-500 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/30 px-2 py-1 rounded">{{ $patient->patient_code }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex-shrink-0 bg-cover bg-center" style="background-image: url('https://ui-avatars.com/api/?name={{ urlencode($patient->first_name . ' ' . $patient->last_name) }}&background=003366&color=fff')"></div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                                            <div class="text-[10px] text-slate-500 dark:text-slate-400">{{ substr($patient->gender, 0, 1) }} &bull; {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}y &bull; {{ $patient->blood_type ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-xs text-slate-600 dark:text-slate-300">{{ $patient->phone ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400 dark:text-slate-500">{{ $patient->email ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-xs font-medium text-slate-600 dark:text-slate-300">{{ $patient->updated_at->format('M d, Y') }}</div>
                                    <div class="text-[10px] text-slate-400 dark:text-slate-500">{{ $patient->updated_at->format('h:i A') }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="text-xs font-medium px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ empty($patient->chronic_conditions) ? 'None' : Str::limit($patient->chronic_conditions, 15) }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    @if($patient->status == 'emergency')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 dark:bg-red-950/20 dark:text-red-400"><span class="w-1 h-1 rounded-full bg-red-600"></span> Emergency</span>
                                    @elseif($patient->status == 'inactive')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400"><span class="w-1 h-1 rounded-full bg-slate-600"></span> Inactive</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700 dark:bg-green-950/20 dark:text-green-400"><span class="w-1 h-1 rounded-full bg-green-600"></span> Active</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('patients.show', $patient->id) }}" class="p-1.5 text-slate-450 dark:text-slate-400 hover:text-primary dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded transition-all"><span class="material-symbols-outlined text-[18px]">visibility</span></a>
                                        <a href="{{ route('patients.edit', $patient->id) }}" class="p-1.5 text-slate-450 dark:text-slate-400 hover:text-primary dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded transition-all"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                                        <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-450 dark:text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/20 rounded transition-all"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center">
                                    <div class="max-w-sm mx-auto">
                                        <span class="material-symbols-outlined text-slate-300 dark:text-slate-600 text-5xl block mb-3" aria-hidden="true">person_search</span>
                                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">No Patients Found</h3>
                                        <p class="text-xs text-slate-500 mt-1">There are no patient records matching the filter criteria or register a new one to begin.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="bg-slate-50 dark:bg-slate-850/30 px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-550 dark:text-slate-400 font-medium">Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} records</span>
                </div>
                <div class="flex items-center gap-1">
                    {{ $patients->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>