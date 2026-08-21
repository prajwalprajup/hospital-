<x-app-layout>
    @section('title', 'Appointments')

    <x-slot name="header">Appointment Management</x-slot>
    <x-slot name="subtitle">View patient queues, schedule and reschedule appointments.</x-slot>

    <!-- Main Content -->
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Left Side: Filters & Queue -->
        <div class="w-full lg:w-80 flex-shrink-0 flex flex-col gap-6">
            <!-- Filter Card -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg" aria-hidden="true">filter_list</span> Filter View
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Department</label>
                        <select class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2 px-3 focus:ring-primary focus:border-primary">
                            <option>Cardiology</option>
                            <option>Pediatrics</option>
                            <option>Neurology</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Select Doctor</label>
                        <select class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2 px-3 focus:ring-primary focus:border-primary">
                            <option>Dr. Julianne Moore</option>
                            <option>Dr. Alan Grant</option>
                            <option>Dr. Ellie Sattler</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 pt-2">
                        <label class="flex items-center gap-3 cursor-pointer p-2 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="w-3 h-3 rounded-full bg-blue-505 bg-blue-500"></span>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-350">Consultation</span>
                            <input checked class="ml-auto rounded text-primary focus:ring-primary" type="checkbox"/>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer p-2 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-350">Emergency</span>
                            <input checked class="ml-auto rounded text-primary focus:ring-primary" type="checkbox"/>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Today Queue List -->
            <div class="card p-5 flex flex-col min-h-0">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Today's Queue</h3>
                    <span class="text-xs font-bold px-2 py-0.5 bg-primary-50 dark:bg-primary-950/30 text-primary-500 dark:text-primary-300 rounded-full">{{ $todayQueue->count() }} Pending</span>
                </div>
                <div class="space-y-3 max-h-[380px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($todayQueue as $appt)
                        @php $isEmergency = strtolower($appt->type) == 'emergency'; @endphp
                        <div class="p-3 {{ $isEmergency ? 'bg-red-50 dark:bg-red-950/20 border-red-500 text-red-900 dark:text-red-300' : 'bg-slate-50 dark:bg-slate-800 border-primary dark:border-primary-500' }} rounded-lg border-l-4">
                            <div class="flex justify-between items-start mb-1">
                                <p class="text-xs font-bold {{ $isEmergency ? 'text-red-600 dark:text-red-400' : 'text-primary-500 dark:text-primary-300' }}">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</p>
                                <div class="relative dropdown-container" x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false">
                                    <button type="button" @click="dropdownOpen = !dropdownOpen" class="material-symbols-outlined text-slate-400 text-sm hover:text-slate-600 dark:hover:text-slate-200 transition-colors cursor-pointer">{{ $isEmergency ? 'emergency' : 'more_vert' }}</button>
                                    <div x-show="dropdownOpen" x-transition.origin.top.right style="display: none;" class="absolute right-0 mt-1 w-36 bg-white dark:bg-slate-900 rounded-lg shadow-lg border border-slate-100 dark:border-slate-800 z-50 overflow-hidden py-1">
                                        <button type="button" onclick="openRescheduleModal({{ $appt->id }}, '{{ \Carbon\Carbon::parse($appt->appointment_date)->format('Y-m-d') }}', '{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}')" class="w-full text-left px-3 py-2 text-xs font-medium hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300">Reschedule</button>
                                        <form action="{{ route('appointments.status', $appt->id) }}" method="POST" class="m-0">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" onclick="return confirm('Cancel this appointment?')" class="w-full text-left px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20">Cancel Appt</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}</p>
                            <p class="text-[11px] text-slate-550 dark:text-slate-400">{{ ucfirst($appt->type) }} - {{ Str::limit($appt->chief_complaint ?? 'N/A', 20) }}</p>
                        </div>
                    @empty
                        <div class="p-4 text-center">
                            <span class="material-symbols-outlined text-slate-300 dark:text-slate-600 text-4xl mb-2" aria-hidden="true">event_busy</span>
                            <p class="text-sm text-slate-500 font-medium">No pending appointments today</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Side: Calendar -->
        <div class="flex-1 flex flex-col card overflow-hidden">
            <!-- Calendar Toolbar -->
            <div class="p-5 flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-4">
                    <div class="flex bg-slate-100 dark:bg-slate-800 p-1 rounded-lg">
                        <button class="px-4 py-1.5 text-xs font-bold rounded-md bg-white dark:bg-slate-700 shadow-sm text-primary dark:text-white">Weekly</button>
                        <button class="px-4 py-1.5 text-xs font-bold text-slate-500 hover:text-primary dark:text-slate-400 transition-colors">Monthly</button>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="?week={{ $startOfWeek->copy()->subWeek()->format('Y-m-d') }}" class="p-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-md text-slate-500"><span class="material-symbols-outlined text-xl">chevron_left</span></a>
                        <h3 class="font-bold text-slate-800 dark:text-white px-2">{{ $startOfWeek->format('M d') }} - {{ $endOfWeek->format('M d, Y') }}</h3>
                        <a href="?week={{ $startOfWeek->copy()->addWeek()->format('Y-m-d') }}" class="p-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-md text-slate-500"><span class="material-symbols-outlined text-xl">chevron_right</span></a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="flex items-center gap-2 px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-850 transition-colors"><span class="material-symbols-outlined text-lg">print</span> Print</button>
                    <button onclick="document.getElementById('bookingModal').classList.remove('hidden');" class="flex items-center gap-2 px-5 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary-700 transition-all"><span class="material-symbols-outlined text-lg">add_circle</span> Book Appointment</button>
                </div>
            </div>

            <!-- Calendar Table -->
            <div class="flex-1 overflow-x-auto">
                <table class="w-full border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-850/50 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800">
                            <th class="w-20 py-4 px-2 border-r border-slate-100 dark:border-slate-850"></th>
                            @foreach($days as $dayIndex => $dayInfo)
                                <th class="py-4 px-2 border-r border-slate-100 dark:border-slate-850 text-center {{ $dayInfo['date']->isToday() ? 'bg-primary-500/5' : '' }}">
                                    <p class="text-[10px] {{ $dayInfo['date']->isToday() ? 'text-primary-500 font-bold' : 'text-slate-400 dark:text-slate-500' }} uppercase font-bold tracking-wider">{{ $dayInfo['label'] }}</p>
                                    <p class="text-xl font-black {{ $dayInfo['date']->isToday() ? 'text-primary-500' : 'text-slate-800 dark:text-white' }} leading-none mt-1">{{ $dayInfo['date']->format('d') }}</p>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @for ($hour = 8; $hour <= 18; $hour++)
                            @if($hour == 12)
                                <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-850/20">
                                    <td class="py-4 px-2 border-r border-slate-100 dark:border-slate-850 text-[10px] font-black text-slate-400 text-center uppercase">Break</td>
                                    <td class="p-2 text-center text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]" colspan="7">Lunch Intermission</td>
                                </tr>
                                @php continue; @endphp
                            @endif
                            <tr class="border-b border-slate-100 dark:border-slate-800 group">
                                <td class="py-5 px-2 border-r border-slate-100 dark:border-slate-850 text-[11px] font-bold text-slate-400 text-center uppercase">{{ sprintf('%02d', $hour > 12 ? $hour - 12 : $hour) }}:00 {{ $hour >= 12 ? 'PM' : 'AM' }}</td>
                                @foreach($days as $dayIndex => $dayInfo)
                                    @php
                                        $key = $dayIndex . '_' . sprintf('%02d', $hour);
                                        $appts = $weeklyAppointments->get($key);
                                    @endphp
                                    <td class="p-1 border-r border-slate-100 dark:border-slate-850 relative {{ $dayInfo['date']->isToday() ? 'bg-primary-500/[0.01]' : '' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" onclick="document.getElementById('bookingModal').classList.remove('hidden');">
                                        @if($appts)
                                            @foreach($appts as $idx => $appt)
                                                @php
                                                    $isEm = strtolower($appt->type) === 'emergency';
                                                    $bgClass = $isEm ? 'bg-red-500/10 dark:bg-red-950/20 border-red-500' : 'bg-blue-500/10 dark:bg-blue-950/20 border-blue-500';
                                                    $textClass = $isEm ? 'text-red-700 dark:text-red-400' : 'text-blue-700 dark:text-blue-455';
                                                @endphp
                                                <div class="absolute inset-x-1 {{ $bgClass }} border-l-4 p-1.5 rounded shadow-sm z-10 group/appt hover:z-50" style="top: {{ 4 + ($idx * 38) }}px; min-height: 40px;" onclick="event.stopPropagation();">
                                                    <div class="flex justify-between items-start">
                                                        <p class="text-[9px] font-bold {{ $textClass }} leading-tight uppercase">{{ $appt->type }}</p>
                                                        <form action="{{ route('appointments.status', $appt->id) }}" method="POST" class="m-0 hidden group-hover/appt:flex">
                                                            @csrf @method('PUT')
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" onclick="return confirm('Cancel this appointment?')" class="text-red-500 hover:text-red-700 bg-white/50 dark:bg-slate-800/50 hover:bg-white dark:hover:bg-slate-850 rounded p-0.5 leading-none transition-colors" title="Cancel Appointment">
                                                                <span class="material-symbols-outlined text-[10px] block">close</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <p class="text-[10px] font-bold text-slate-800 dark:text-slate-200 truncate" title="{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}">{{ mb_strimwidth($appt->patient->first_name . ' ' . $appt->patient->last_name, 0, 15, '...') }}</p>
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" id="bookingModal" role="dialog" aria-modal="true" aria-labelledby="bookingModalTitle">
        <div class="bg-white dark:bg-slate-900 w-full max-w-lg rounded-xl shadow-2xl overflow-hidden">
            <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-primary text-white">
                <h3 class="text-lg font-bold" id="bookingModalTitle">New Appointment</h3>
                <button type="button" onclick="document.getElementById('bookingModal').classList.add('hidden');" class="hover:bg-white/10 p-1 rounded-full text-white/80 hover:text-white"><span class="material-symbols-outlined">close</span></button>
            </div>
            <form action="{{ route('appointments.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Patient Name</label>
                        <select name="patient_id" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2.5 px-3 focus:ring-primary focus:border-primary" required>
                            <option value="">Select a Patient</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}">{{ $p->first_name }} {{ $p->last_name }} ({{ $p->patient_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Department</label>
                        <select name="department_id" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2.5 px-3 focus:ring-primary focus:border-primary" required>
                            <option value="">Select Department</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Doctor</label>
                        <select name="doctor_id" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2.5 px-3 focus:ring-primary focus:border-primary" required>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Date</label>
                        <input name="appointment_date" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2.5 px-3 focus:ring-primary focus:border-primary" type="date" value="{{ date('Y-m-d') }}" required/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Time</label>
                        <input name="appointment_time" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md text-sm py-2.5 px-3 focus:ring-primary focus:border-primary" type="time" value="09:00" required/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-1.5">Type</label>
                    <div class="flex gap-4">
                        <label class="flex-1 flex items-center justify-center gap-2 py-2.5 border-2 border-blue-500/20 bg-blue-500/5 rounded-lg cursor-pointer">
                            <input class="text-blue-500 focus:ring-blue-500" name="type" value="consultation" type="radio" checked/>
                            <span class="text-sm font-bold text-blue-700 dark:text-blue-400">Consultation</span>
                        </label>
                        <label class="flex-1 flex items-center justify-center gap-2 py-2.5 border-2 border-red-500/20 bg-red-500/5 rounded-lg cursor-pointer">
                            <input class="text-red-500 focus:ring-red-500" name="type" value="emergency" type="radio"/>
                            <span class="text-sm font-bold text-red-700 dark:text-red-400">Emergency</span>
                        </label>
                    </div>
                </div>
                <div class="pt-4 flex gap-4">
                    <button type="button" onclick="document.getElementById('bookingModal').classList.add('hidden');" class="flex-1 py-2.5 text-slate-500 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">Cancel</button>
                    <button type="submit" class="flex-[2] py-2.5 bg-primary text-white font-bold rounded-lg shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reschedule Modal -->
    <div class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" id="rescheduleModal" role="dialog" aria-modal="true" aria-labelledby="rescheduleModalTitle">
        <div class="bg-white dark:bg-slate-900 w-full max-w-sm rounded-xl shadow-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-primary text-white">
                <h3 class="text-base font-bold" id="rescheduleModalTitle">Reschedule Appointment</h3>
                <button type="button" onclick="document.getElementById('rescheduleModal').classList.add('hidden');" class="hover:bg-white/10 p-1 rounded-full text-white/80 hover:text-white"><span class="material-symbols-outlined text-sm">close</span></button>
            </div>
            <form id="rescheduleForm" action="" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">New Date</label>
                    <input name="appointment_date" id="reschedule_date" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary text-sm" type="date" required/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">New Time</label>
                    <input name="appointment_time" id="reschedule_time" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary text-sm" type="time" required/>
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="document.getElementById('rescheduleModal').classList.add('hidden');" class="flex-1 py-2.5 text-slate-500 text-sm font-bold hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 py-2.5 bg-primary text-white text-sm font-bold rounded-lg shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform">Update</button>
                </div>
            </form>
        </div>
    </div>

    @slot('script')
    <script>
        function openRescheduleModal(id, date, time) {
            const modal = document.getElementById('rescheduleModal');
            const form = document.getElementById('rescheduleForm');
            form.action = `/appointments/${id}`;
            document.getElementById('reschedule_date').value = date;
            document.getElementById('reschedule_time').value = time;
            modal.classList.remove('hidden');
        }

        // Close modal clicking outside
        window.addEventListener('click', function(e) {
            const bookingModal = document.getElementById('bookingModal');
            const rescheduleModal = document.getElementById('rescheduleModal');
            if (e.target === bookingModal) {
                bookingModal.classList.add('hidden');
            }
            if (e.target === rescheduleModal) {
                rescheduleModal.classList.add('hidden');
            }
        });
    </script>
    @endslot
</x-app-layout>