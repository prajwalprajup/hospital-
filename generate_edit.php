<?php

$srcFile = __DIR__ . '/resources/views/patients/create.blade.php';
$html = file_get_contents($srcFile);

// 1. Change title and breadcrumb
$html = str_replace('New Patient Registration', 'Edit Patient Profile', $html);

// 2. Form routing
$html = str_replace('action="{{ route(\'patients.store\') }}"', 'action="{{ route(\'patients.update\', $patient->id) }}"', $html);
$html = str_replace('@csrf', "@csrf\n            @method('PUT')", $html);

// 3. ID Card
$html = str_replace('<p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-1">System Generated Patient ID</p>', '<p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-1">Registered Patient ID</p>', $html);
$html = str_replace('{{ $nextId }}', '{{ $patient->patient_code }}', $html);
$html = str_replace('This unique sequential identifier will be permanently assigned to the patient record upon successful registration.', 'This unique identifier was permanently assigned to this patient upon registration. Status: <span class="uppercase font-bold text-white">{{ $patient->status }}</span>', $html);

// 4. Value matching using regular expressions for easy mapping
// E.g. value="{{ old('first_name') }}" -> value="{{ old('first_name', $patient->first_name) }}"
$fields = ['first_name', 'last_name', 'date_of_birth', 'phone', 'email', 'insurance_provider'];
foreach ($fields as $f) {
    if ($f === 'date_of_birth') {
        $html = str_replace("value=\"{{ old('$f') }}\"", "value=\"{{ old('$f', \$patient->date_of_birth ? \$patient->date_of_birth->format('Y-m-d') : '') }}\"", $html);
    } else {
        $html = str_replace("value=\"{{ old('$f') }}\"", "value=\"{{ old('$f', \$patient->$f) }}\"", $html);
    }
}

// 5. Textareas
$html = str_replace("{{ old('address') }}", "{{ old('address', \$patient->address) }}", $html);
$html = str_replace("{{ old('chronic_conditions') }}", "{{ old('chronic_conditions', is_array(\$patient->chronic_conditions) ? implode(', ', \$patient->chronic_conditions) : \$patient->chronic_conditions) }}", $html);

// 6. Select matching
// gender
$html = str_replace("old('gender') == 'Male'", "old('gender', \$patient->gender) == 'Male'", $html);
$html = str_replace("old('gender') == 'Female'", "old('gender', \$patient->gender) == 'Female'", $html);
$html = str_replace("old('gender') == 'Other'", "old('gender', \$patient->gender) == 'Other'", $html);

// blood_type
$html = str_replace("old('blood_type') == \$type", "old('blood_type', \$patient->blood_type) == \$type", $html);

// 7. Add Status selector before Action buttons
$statusSelector = '
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/10 p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-primary/5 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg">admin_panel_settings</span>
                            Account Status
                        </h3>
                        <div>
                            <select name="status" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                                <option value="active" {{ old(\'status\', $patient->status) == \'active\' ? \'selected\' : \'\' }}>Active</option>
                                <option value="inactive" {{ old(\'status\', $patient->status) == \'inactive\' ? \'selected\' : \'\' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
';

$html = str_replace('<!-- Action Buttons -->', $statusSelector . "\n                    <!-- Action Buttons -->", $html);
$html = str_replace('Register Patient', 'Save Changes', $html);

file_put_contents(__DIR__ . '/resources/views/patients/edit.blade.php', $html);
echo "Edit view generated successfully.\n";
