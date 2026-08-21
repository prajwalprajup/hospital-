<?php
$file = __DIR__ . '/resources/views/patients/index.blade.php';
$html = file_get_contents($file);

// Replace total records badge
$html = preg_replace(
    '/<span[^>]*>1,284 Total Records<\/span>/',
    '<span class="bg-primary/10 text-primary text-[11px] font-bold px-2 py-0.5 rounded">{{ number_format($totalRecords) }} Total Records</span>',
    $html
);

// We need to perfectly extract and replace the tbody.
$startPattern = '/<tbody class="divide-y divide-primary\/5">/';
$endPattern = '/<\/tbody>/';

$startPos = strpos($html, '<tbody class="divide-y divide-primary/5">');
$endPos = strpos($html, '</tbody>', $startPos);

if ($startPos !== false && $endPos !== false) {
    $bladeLoop = '
    <tbody class="divide-y divide-primary/5">
        @forelse($patients as $patient)
        <tr class="hover:bg-primary/5 transition-colors group">
            <td class="px-4 py-4 text-center">
                <input class="rounded border-slate-300 text-primary focus:ring-primary" type="checkbox" value="{{ $patient->id }}"/>
            </td>
            <td class="px-4 py-4">
                <span class="font-mono text-xs font-bold text-primary dark:text-primary-300 bg-primary/5 px-2 py-1 rounded">{{ $patient->patient_code }}</span>
            </td>
            <td class="px-4 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-200 flex-shrink-0 bg-cover bg-center" style="background-image: url(\'https://ui-avatars.com/api/?name={{ urlencode($patient->first_name . \' \' . $patient->last_name) }}&background=003366&color=fff\')"></div>
                    <div>
                        <div class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                        <div class="text-[10px] text-slate-500">{{ substr($patient->gender, 0, 1) }} &bull; {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}y &bull; {{ $patient->blood_type ?? \'N/A\' }}</div>
                    </div>
                </div>
            </td>
            <td class="px-4 py-4">
                <div class="text-xs text-slate-600 dark:text-slate-400">{{ $patient->phone ?? \'-\' }}</div>
                <div class="text-[10px] text-slate-400">{{ $patient->email ?? \'- \' }}</div>
            </td>
            <td class="px-4 py-4">
                <div class="text-xs font-medium text-slate-600 dark:text-slate-400">{{ $patient->updated_at->format(\'M d, Y\') }}</div>
                <div class="text-[10px] text-slate-400">{{ $patient->updated_at->format(\'h:i A\') }}</div>
            </td>
            <td class="px-4 py-4">
                <span class="text-xs font-medium px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ empty($patient->chronic_conditions) ? \'None\' : Str::limit($patient->chronic_conditions, 15) }}</span>
            </td>
            <td class="px-4 py-4">
                @if($patient->status == \'emergency\')
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400"><span class="w-1 h-1 rounded-full bg-red-600"></span> Emergency</span>
                @elseif($patient->status == \'inactive\')
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400"><span class="w-1 h-1 rounded-full bg-slate-600"></span> Inactive</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400"><span class="w-1 h-1 rounded-full bg-green-600"></span> Active</span>
                @endif
            </td>
            <td class="px-4 py-4 text-right">
                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route(\'patients.show\', $patient->id) }}" class="p-1.5 text-slate-400 hover:text-primary hover:bg-primary/10 rounded transition-all"><span class="material-symbols-outlined text-[18px]">visibility</span></a>
                    <a href="{{ route(\'patients.edit\', $patient->id) }}" class="p-1.5 text-slate-400 hover:text-primary hover:bg-primary/10 rounded transition-all"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                    <form action="{{ route(\'patients.destroy\', $patient->id) }}" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\');">
                        @csrf
                        @method(\'DELETE\')
                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded transition-all"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">No patients found.</td></tr>
        @endforelse
    ';

    $content = substr($html, 0, $startPos) . trim($bladeLoop) . "\n" . substr($html, $endPos);
    
    // Fix pagination controls by completely replacing the bottom bar
    $paginatorOld = '<div class="bg-slate-50 dark:bg-slate-800/50 px-6 py-4 border-t border-primary/10 flex items-center justify-between">';
    $paginatorEnd = '</div>
</div>
</main>';
    
    $paginatorPos = strpos($content, $paginatorOld);
    $mainEndPos = strpos($content, '</main>', $paginatorPos);
    
    if ($paginatorPos !== false && $mainEndPos !== false) {
        $bladePaginator = '
        <div class="bg-slate-50 dark:bg-slate-800/50 px-6 py-4 border-t border-primary/10 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 font-medium">Showing {{ $patients->firstItem() ?? 0 }} to {{ $patients->lastItem() ?? 0 }} of {{ $patients->total() }} records</span>
            </div>
            <div class="flex items-center gap-1">
                {{ $patients->links(\'pagination::tailwind\') }}
            </div>
        </div>
        ';
        $content = substr($content, 0, $paginatorPos) . rtrim($bladePaginator) . "\n</div>\n" . substr($content, $mainEndPos);
    }
    
    file_put_contents($file, $content);
    echo "Patients successfully bound!";
} else {
    echo "Could not find tbody markers.";
}
