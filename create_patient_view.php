<?php

$srcFile = __DIR__ . '/resources/views/patients/index.blade.php';
$html = file_get_contents($srcFile);

// Extract the header and sidebar parts (everything up to <main class="flex-1 ...">)
$mainTagPos = strpos($html, '<main class="flex-1 flex flex-col overflow-hidden">');
if ($mainTagPos === false) {
    die("Could not find main tag.");
}

// We also need the header portion inside main, but let's just rewrite the main container purely.
$topSection = substr($html, 0, $mainTagPos);

// Our new main content
$newMain = '
<main class="flex-1 flex flex-col overflow-hidden bg-background-light dark:bg-background-dark">
    <!-- Header -->
    <header class="h-16 bg-white dark:bg-slate-900 border-b border-primary/10 flex items-center justify-between px-6 flex-shrink-0 z-10">
        <div class="flex items-center gap-4">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <a href="{{ route(\'patients.index\') }}" class="text-slate-400 hover:text-primary transition-colors"><span class="material-symbols-outlined">arrow_back</span></a>
                New Patient Registration
            </h2>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold leading-tight whitespace-nowrap">{{ Auth::user()->name ?? \'Staff\' }}</p>
                <p class="text-xs text-slate-500 whitespace-nowrap">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'\' }}</p>
            </div>
            <img class="w-10 h-10 rounded-full border-2 border-primary/20 object-cover bg-slate-200" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? \'Staff\') }}&background=003366&color=fff"/>
        </div>
    </header>

    <!-- Content Area -->
    <div class="flex-1 overflow-auto p-6 md:p-8">
        
        <!-- Any Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                <div class="flex items-start">
                    <span class="material-symbols-outlined text-red-500 mr-3">error</span>
                    <div>
                        <h3 class="text-sm font-bold text-red-800 dark:text-red-400">There were errors with your submission</h3>
                        <ul class="mt-2 text-xs text-red-700 dark:text-red-300 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route(\'patients.store\') }}" method="POST" class="max-w-5xl mx-auto space-y-6">
            @csrf

            <!-- Patient ID Card (Prominent) -->
            <div class="bg-gradient-to-r from-primary to-blue-800 rounded-xl shadow-lg p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 opacity-10">
                    <span class="material-symbols-outlined" style="font-size: 15rem;">badge</span>
                </div>
                <div class="relative z-10 text-white flex-1 mb-4 sm:mb-0">
                    <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-1">System Generated Patient ID</p>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-3xl">fingerprint</span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight font-mono">{{ $nextId }}</h1>
                    </div>
                    <p class="text-blue-200/80 text-[10px] mt-2 max-w-sm">This unique sequential identifier will be permanently assigned to the patient record upon successful registration.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column (Personal Info) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/10 p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-primary/5 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg">person</span>
                            Personal Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">First Name *</label>
                                <input name="first_name" value="{{ old(\'first_name\') }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" required placeholder="e.g. John"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Last Name *</label>
                                <input name="last_name" value="{{ old(\'last_name\') }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" required placeholder="e.g. Doe"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Date of Birth *</label>
                                <input name="date_of_birth" value="{{ old(\'date_of_birth\') }}" type="date" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" required/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Gender *</label>
                                <select name="gender" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" required>
                                    <option value="" disabled selected>Select Gender</option>
                                    <option value="Male" {{ old(\'gender\') == \'Male\' ? \'selected\' : \'\' }}>Male</option>
                                    <option value="Female" {{ old(\'gender\') == \'Female\' ? \'selected\' : \'\' }}>Female</option>
                                    <option value="Other" {{ old(\'gender\') == \'Other\' ? \'selected\' : \'\' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/10 p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-primary/5 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg">contact_mail</span>
                            Contact Details
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Phone Number</label>
                                <input name="phone" value="{{ old(\'phone\') }}" type="tel" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="+1 (555) 000-0000"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Email Address</label>
                                <input name="email" value="{{ old(\'email\') }}" type="email" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="patient@example.com"/>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Residential Address</label>
                                <textarea name="address" rows="3" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="Full street address">{{ old(\'address\') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Medical & Actions) -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/10 p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-primary/5 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg">medical_information</span>
                            Medical Profile
                        </h3>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Blood Type</label>
                                <select name="blood_type" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary">
                                    <option value="" selected>Unknown</option>
                                    @foreach([\'A+\', \'A-\', \'B+\', \'B-\', \'AB+\', \'AB-\', \'O+\', \'O-\'] as $type)
                                        <option value="{{ $type }}" {{ old(\'blood_type\') == $type ? \'selected\' : \'\' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Insurance Provider</label>
                                <input name="insurance_provider" value="{{ old(\'insurance_provider\') }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="e.g. BlueCross BlueShield"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Chronic Conditions</label>
                                <textarea name="chronic_conditions" rows="3" class="w-full bg-slate-50 dark:bg-slate-800 border-primary/10 rounded-lg px-4 py-2.5 text-sm focus:ring-primary focus:border-primary" placeholder="e.g. Hypertension, Asthma (Leave blank if none)">{{ old(\'chronic_conditions\') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-primary/10 p-6 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            Register Patient
                        </button>
                        <a href="{{ route(\'patients.index\') }}" class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold py-3 px-4 rounded-lg transition-all flex items-center justify-center gap-2 text-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
</div>
</body>
</html>
';

file_put_contents(__DIR__ . '/resources/views/patients/create.blade.php', $topSection . $newMain);
echo "Create Patient view built successfully.\\n";
