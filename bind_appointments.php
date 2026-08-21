<?php
$file = __DIR__ . '/resources/views/appointments/index.blade.php';
$html = file_get_contents($file);

// --- 1. Fix Controller missed Sunday ---
$ctrlFile = __DIR__ . '/app/Http/Controllers/AppointmentController.php';
$ctrl = file_get_contents($ctrlFile);
if (strpos($ctrl, "7 => ['label' => 'Sun'") === false) {
    $ctrl = str_replace(
        "6 => ['label' => 'Sat', 'date' => \$startOfWeek->copy()->addDays(5)],",
        "6 => ['label' => 'Sat', 'date' => \$startOfWeek->copy()->addDays(5)],\n            7 => ['label' => 'Sun', 'date' => \$startOfWeek->copy()->addDays(6)],",
        $ctrl
    );
    file_put_contents($ctrlFile, $ctrl);
}

// --- 2. Today's Queue Sub-Template ---
$queueBlade = '
<div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar">
    @forelse($todayQueue as $appt)
        @php $isEmergency = strtolower($appt->type) == \'emergency\'; @endphp
        <div class="p-3 {{ $isEmergency ? \'bg-red-50 dark:bg-red-900/10 border-red-500\' : \'bg-slate-50 dark:bg-slate-800 border-primary\' }} rounded-lg border-l-4">
            <div class="flex justify-between items-start mb-1">
                <p class="text-xs font-bold {{ $isEmergency ? \'text-red-600\' : \'text-primary\' }}">{{ \Carbon\Carbon::parse($appt->appointment_time)->format(\'h:i A\') }}</p>
                <span class="material-symbols-outlined text-slate-400 text-sm">{{ $isEmergency ? \'emergency\' : \'more_vert\' }}</span>
            </div>
            <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}</p>
            <p class="text-[11px] text-slate-500">{{ ucfirst($appt->type) }} - {{ Str::limit($appt->chief_complaint ?? \'N/A\', 20) }}</p>
        </div>
    @empty
        <div class="p-4 text-center">
            <span class="material-symbols-outlined text-slate-300 text-4xl mb-2">event_busy</span>
            <p class="text-sm text-slate-500 font-medium">No pending appointments today</p>
        </div>
    @endforelse
</div>
';
$html = preg_replace('/<div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar">.*?<\/div>\s*<\/div>\s*<\/div>/s', trim($queueBlade) . "\n</div>\n</div>", $html, 1);
$html = preg_replace('/12 Pending/', '{{ $todayQueue->count() }} Pending', $html);


// --- 3. Calendar Grid Sub-Template ---
$calendarToolbarRepl = '
<div class="flex items-center gap-2">
    <a href="?week={{ $startOfWeek->copy()->subWeek()->format(\'Y-m-d\') }}" class="p-1 hover:bg-slate-100 rounded-md"><span class="material-symbols-outlined text-xl">chevron_left</span></a>
    <h3 class="font-bold text-slate-800 dark:text-white px-2">{{ $startOfWeek->format(\'M d\') }} - {{ $endOfWeek->format(\'M d, Y\') }}</h3>
    <a href="?week={{ $startOfWeek->copy()->addWeek()->format(\'Y-m-d\') }}" class="p-1 hover:bg-slate-100 rounded-md"><span class="material-symbols-outlined text-xl">chevron_right</span></a>
</div>
';
$html = preg_replace('/<div class="flex items-center gap-2">\s*<button class="p-1.*?<\/div>/s', trim($calendarToolbarRepl), $html, 1);

// Replace Table Header
$theadBlade = '
<thead>
    <tr class="bg-slate-50 dark:bg-slate-800/50 sticky top-0 z-10 border-b border-primary/10">
        <th class="w-20 py-4 px-2 border-r border-primary/5"></th>
        @foreach($days as $dayIndex => $dayInfo)
        <th class="py-4 px-2 border-r border-primary/5 text-center {{ $dayInfo[\'date\']->isToday() ? \'bg-primary/5\' : \'\' }}">
            <p class="text-[10px] {{ $dayInfo[\'date\']->isToday() ? \'text-primary\' : \'text-slate-400\' }} uppercase font-bold tracking-wider">{{ $dayInfo[\'label\'] }}</p>
            <p class="text-xl font-black {{ $dayInfo[\'date\']->isToday() ? \'text-primary\' : \'text-slate-800 dark:text-white\' }} leading-none mt-1">{{ $dayInfo[\'date\']->format(\'d\') }}</p>
        </th>
        @endforeach
    </tr>
</thead>
';
$html = preg_replace('/<thead>.*?<\/thead>/s', trim($theadBlade), $html, 1);

// Replace Table Body
$tbodyBlade = '
<tbody>
    @for ($hour = 8; $hour <= 18; $hour++)
        @if($hour == 12)
        <tr class="border-b border-primary/5 bg-slate-50/50">
            <td class="py-4 px-2 border-r border-primary/5 text-[10px] font-black text-slate-300 text-center uppercase">Break</td>
            <td class="p-2 text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.3em]" colspan="7">Lunch Intermission</td>
        </tr>
        @php continue; @endphp
        @endif
        
        <tr class="border-b border-primary/5 group">
            <td class="py-5 px-2 border-r border-primary/5 text-[11px] font-bold text-slate-400 text-center uppercase">{{ sprintf(\'%02d\', $hour > 12 ? $hour - 12 : $hour) }}:00 {{ $hour >= 12 ? \'PM\' : \'AM\' }}</td>
            @foreach($days as $dayIndex => $dayInfo)
                @php 
                    $key = $dayIndex . \'_\' . sprintf(\'%02d\', $hour);
                    $appts = $weeklyAppointments->get($key);
                @endphp
                <td class="p-1 border-r border-primary/5 relative {{ $dayInfo[\'date\']->isToday() ? \'bg-primary/[0.02]\' : \'\' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" onclick="document.getElementById(\'bookingModal\').classList.remove(\'hidden\');">
                    @if($appts)
                        @foreach($appts as $idx => $appt)
                            @php
                                $isEm = strtolower($appt->type) === \'emergency\';
                                $bgClass = $isEm ? \'bg-red-500/10 border-red-500\' : \'bg-blue-500/10 border-blue-500\';
                                $textClass = $isEm ? \'text-red-700 dark:text-red-400\' : \'text-blue-700 dark:text-blue-400\';
                            @endphp
                            <div class="absolute inset-x-1 {{ $bgClass }} border-l-4 p-1.5 rounded shadow-sm z-10" style="top: {{ 4 + ($idx * 35) }}px; min-height: 40px; z-index: {{ 10 + $idx }}">
                                <p class="text-[9px] font-bold {{ $textClass }} leading-tight uppercase">{{ $appt->type }}</p>
                                <p class="text-[10px] font-bold text-slate-800 dark:text-white truncate" title="{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}">{{ mb_strimwidth($appt->patient->first_name . \' \' . $appt->patient->last_name, 0, 15, \'...\') }}</p>
                            </div>
                        @endforeach
                    @endif
                </td>
            @endforeach
        </tr>
    @endfor
</tbody>
';
$html = preg_replace('/<tbody>.*?<\/tbody>/s', trim($tbodyBlade), $html, 1);

// --- 4. Booking Modal Sub-Template ---
$modalContentStart = '<form action="{{ route(\'appointments.store\') }}" method="POST" class="p-8 space-y-6">
    @csrf
    <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2">
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Patient Name</label>
            <select name="patient_id" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" required>
                <option value="">Select a Patient</option>
                @foreach($patients as $p)
                <option value="{{ $p->id }}">{{ $p->first_name }} {{ $p->last_name }} ({{ $p->patient_code }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Department</label>
            <select name="department_id" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" required>
                @foreach($departments as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Doctor</label>
            <select name="doctor_id" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" required>
                @foreach($doctors as $doc)
                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Date</label>
            <input name="appointment_date" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" type="date" value="{{ date(\'Y-m-d\') }}" required/>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Time</label>
            <input name="appointment_time" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" type="time" value="09:00" required/>
        </div>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Type</label>
        <div class="flex gap-4">
            <label class="flex-1 flex items-center justify-center gap-2 py-3 border-2 border-blue-500/20 bg-blue-500/5 rounded-xl cursor-pointer ring-offset-2 ring-blue-500">
                <input class="text-blue-500 focus:ring-blue-500" name="type" value="consultation" type="radio" checked/>
                <span class="text-sm font-bold text-blue-700">Consultation</span>
            </label>
            <label class="flex-1 flex items-center justify-center gap-2 py-3 border-2 border-red-500/20 bg-red-500/5 rounded-xl cursor-pointer">
                <input class="text-red-500 focus:ring-red-500" name="type" value="emergency" type="radio"/>
                <span class="text-sm font-bold text-red-700">Emergency</span>
            </label>
        </div>
    </div>
    <div class="pt-4 flex gap-4">
        <button type="button" onclick="document.getElementById(\'bookingModal\').classList.add(\'hidden\');" class="flex-1 py-4 text-slate-500 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">Cancel</button>
        <button type="submit" class="flex-[2] py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform">Confirm Booking</button>
    </div>
</form>';
$html = preg_replace('/<div class="p-8 space-y-6">.*?<\/div>\s*<\/div>\s*<\/div>/s', trim($modalContentStart) . "\n</div>\n</div>", $html, 1);

// Hide modal close button action
$html = str_replace('<button class="hover:bg-white/10 p-1 rounded-full"><span class="material-symbols-outlined">close</span></button>', '<button type="button" onclick="document.getElementById(\'bookingModal\').classList.add(\'hidden\');" class="hover:bg-white/10 p-1 rounded-full"><span class="material-symbols-outlined">close</span></button>', $html);

// Button action for modal open
$html = str_replace('<button class="flex items-center gap-2 px-5 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">', '<button onclick="document.getElementById(\'bookingModal\').classList.remove(\'hidden\');" class="flex items-center gap-2 px-5 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">', $html);

file_put_contents($file, $html);
echo "Appointments Dashboard successfully bound!\n";
