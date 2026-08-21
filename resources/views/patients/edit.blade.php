<x-app-layout>
    @section('title', 'Edit Patient Profile')

    <x-slot name="header">Edit Patient Profile</x-slot>
    <x-slot name="subtitle">Modify demographics, contact info, and clinical profile details.</x-slot>

    <!-- Content Area -->
    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Any Validation Errors -->
        @if (isset($errors) && (is_array($errors) ? count($errors) > 0 : $errors->any()))
            <div class="bg-red-50 dark:bg-red-950/20 border-l-4 border-red-550 p-4 rounded-lg">
                <div class="flex items-start">
                    <span class="material-symbols-outlined text-red-550 mr-3" aria-hidden="true">error</span>
                    <div>
                        <h3 class="text-sm font-bold text-red-800 dark:text-red-300">There were errors with your submission</h3>
                        <ul class="mt-2 text-xs text-red-700 dark:text-red-400 list-disc list-inside">
                            @foreach (is_array($errors) ? $errors : $errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Patient ID Card (Prominent) -->
            <div class="bg-gradient-to-r from-primary to-blue-800 rounded-lg shadow-lg p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 opacity-10 select-none pointer-events-none">
                    <span class="material-symbols-outlined" style="font-size: 15rem;">badge</span>
                </div>
                <div class="relative z-10 text-white flex-1 mb-4 sm:mb-0">
                    <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-1">Registered Patient ID</p>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-3xl" aria-hidden="true">fingerprint</span>
                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight font-mono">{{ $patient->patient_code }}</h1>
                    </div>
                    <p class="text-blue-200/80 text-[10px] mt-2 max-w-sm">This unique identifier was permanently assigned to this patient upon registration. Status: <span class="uppercase font-bold text-white">{{ $patient->status }}</span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column (Personal Info) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="card p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg" aria-hidden="true">person</span> Personal Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">First Name *</label>
                                <input name="first_name" value="{{ old('first_name', $patient->first_name) }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" required placeholder="e.g. John"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Last Name *</label>
                                <input name="last_name" value="{{ old('last_name', $patient->last_name) }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" required placeholder="e.g. Doe"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Date of Birth *</label>
                                <input name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}" type="date" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" required/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Gender *</label>
                                <select name="gender" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" required>
                                    <option value="" disabled>Select Gender</option>
                                    <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $patient->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg" aria-hidden="true">contact_mail</span> Contact Details
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Phone Number</label>
                                <input name="phone" value="{{ old('phone', $patient->phone) }}" type="tel" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" placeholder="+1 (555) 000-0000"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Email Address</label>
                                <input name="email" value="{{ old('email', $patient->email) }}" type="email" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" placeholder="patient@example.com"/>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Residential Address</label>
                                <textarea name="address" rows="3" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" placeholder="Full street address">{{ old('address', $patient->address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Medical & Actions) -->
                <div class="space-y-6">
                    <div class="card p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg" aria-hidden="true">medical_information</span> Medical Profile
                        </h3>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Blood Type</label>
                                <select name="blood_type" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white">
                                    <option value="">Unknown</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                                        <option value="{{ $type }}" {{ old('blood_type', $patient->blood_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Insurance Provider</label>
                                <input name="insurance_provider" value="{{ old('insurance_provider', $patient->insurance_provider) }}" type="text" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" placeholder="e.g. BlueCross BlueShield"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase mb-2">Chronic Conditions</label>
                                <textarea name="chronic_conditions" rows="3" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white" placeholder="e.g. Hypertension, Asthma (Leave blank if none)">{{ old('chronic_conditions', is_array($patient->chronic_conditions) ? implode(', ', $patient->chronic_conditions) : $patient->chronic_conditions) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card p-6">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                            <span class="material-symbols-outlined text-primary text-lg" aria-hidden="true">admin_panel_settings</span> Account Status
                        </h3>
                        <div>
                            <select name="status" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md px-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-slate-900 dark:text-white">
                                <option value="active" {{ old('status', $patient->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $patient->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card p-6 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-primary hover:bg-primary-700 text-white font-bold py-3 px-4 rounded-md shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">save</span> Save Changes
                        </button>
                        <a href="{{ route('patients.index') }}" class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold py-3 px-4 rounded-md transition-all flex items-center justify-center gap-2 text-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
