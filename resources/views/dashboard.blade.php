<x-app-layout>
    @section('title', 'Dashboard')

    <x-slot name="header">Dashboard Overview</x-slot>
    <x-slot name="subtitle">Live hospital performance and resource management metrics.</x-slot>

    <div class="space-y-6">
        <!-- Key Metrics Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Total Patients Card -->
            <div class="card p-5">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-2xl" aria-hidden="true">groups</span>
                    </div>
                    <span class="text-xs font-bold text-green-700 dark:text-green-400 bg-green-50 dark:bg-green-900/20 px-2.5 py-1 rounded-full">+12%</span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Patients Today</p>
                <div class="flex items-end gap-2 mt-1">
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $totalPatients }}</p>
                    <div class="flex -space-x-2 pb-1 overflow-hidden">
                        <img class="inline-block h-6 w-6 rounded-full ring-2 ring-white dark:ring-slate-900" alt="Patient avatar 1" src="https://ui-avatars.com/api/?name=P1&background=0F4C81&color=fff"/>
                        <img class="inline-block h-6 w-6 rounded-full ring-2 ring-white dark:ring-slate-900" alt="Patient avatar 2" src="https://ui-avatars.com/api/?name=P2&background=2563EB&color=fff"/>
                        <img class="inline-block h-6 w-6 rounded-full ring-2 ring-white dark:ring-slate-900" alt="Patient avatar 3" src="https://ui-avatars.com/api/?name=P3&background=10B981&color=fff"/>
                    </div>
                </div>
            </div>

            <!-- Appointments Card -->
            <div class="card p-5">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-2xl" aria-hidden="true">event_available</span>
                    </div>
                    <span class="text-xs font-bold text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-900/20 px-2.5 py-1 rounded-full">-5%</span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Appointments Today</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $todayAppointments }}</p>
                <p class="text-[11px] text-slate-450 dark:text-slate-400 mt-1 font-medium">Next: 11:30 AM (Cardiology)</p>
            </div>

            <!-- Available Beds Card -->
            <div class="card p-5">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-2xl" aria-hidden="true">bed</span>
                    </div>
                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 px-2.5 py-1 rounded-full">Normal</span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Available Beds</p>
                <div class="mt-1">
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $availableBeds }}/50</p>
                    <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-3 overflow-hidden">
                        <div class="bg-primary h-full rounded-full" style="width: {{ $availableBeds > 0 ? ($availableBeds / 50) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="flex items-center gap-3 card px-6 py-4">
                <div class="size-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-600">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">stethoscope</span>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white leading-tight">{{ $doctorsOnline }}</p>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Doctors Online</p>
                </div>
            </div>
            <div class="flex items-center gap-3 card px-6 py-4">
                <div class="size-10 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-600">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">schedule</span>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white leading-tight">{{ $avgWaitTime }} <span class="text-xs font-medium">mins</span></p>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Avg. Wait Time</p>
                </div>
            </div>
            <div class="flex items-center gap-3 card px-6 py-4">
                <div class="size-10 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-600">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">emergency_home</span>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white leading-tight">{{ $activeEmergencies }}</p>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Active Emergencies</p>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Patient Footfall (Bar) -->
            <div class="lg:col-span-2 card p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Patient Footfall</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-450 mt-0.5">Last 7 days — <span class="font-semibold text-primary-500">{{ $thisWeekTotal }} total visits</span></p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $footfallTrend >= 0 ? 'text-green-700 bg-green-100 dark:text-green-400 dark:bg-green-950/20' : 'text-red-700 bg-red-100 dark:text-red-400 dark:bg-red-950/20' }}">
                        {{ $footfallTrend >= 0 ? '+' : '' }}{{ $footfallTrend }}% vs last week
                    </span>
                </div>
                {{-- Chart area: fixed height, bars grow upward from the bottom --}}
                <div class="relative h-48 mt-4">
                    {{-- Horizontal guide lines --}}
                    @foreach([75, 50, 25] as $line)
                        <div class="absolute inset-x-0 border-t border-dashed border-slate-100 dark:border-slate-800" style="bottom: {{ $line }}%"></div>
                    @endforeach

                    {{-- Bar group --}}
                    <div class="absolute inset-0 flex items-end justify-between gap-2 px-1">
                        @foreach($footfall as $dayData)
                            <div class="flex-1 flex flex-col items-center gap-0 group relative" style="height: 100%;">
                                {{-- Tooltip --}}
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-900 dark:bg-slate-700 text-white text-[10px] font-bold px-2 py-1 rounded whitespace-nowrap
                                            opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                                    {{ $dayData['count'] }} visit{{ $dayData['count'] !== 1 ? 's' : '' }}
                                </div>
                                {{-- Bar --}}
                                <div class="w-full flex flex-col justify-end" style="height: 100%;">
                                    @if($dayData['count'] > 0)
                                        <div class="w-full rounded-t bg-primary-500/30 group-hover:bg-primary-500 transition-all duration-300 ease-out"
                                             style="height: {{ $dayData['height'] }}%">
                                        </div>
                                    @else
                                        <div class="w-full rounded-t bg-slate-100 dark:bg-slate-800" style="height: 4px"></div>
                                    @endif
                                </div>
                                {{-- Count label --}}
                                <p class="text-[9px] font-bold {{ $dayData['count'] > 0 ? 'text-primary-500' : 'text-slate-300 dark:text-slate-700' }} mt-1.5 leading-none">
                                    {{ $dayData['count'] > 0 ? $dayData['count'] : '-' }}
                                </p>
                                <p class="text-[9px] font-semibold text-slate-400 dark:text-slate-500 leading-none mt-0.5">{{ $dayData['day'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <p class="text-[10px] text-slate-400 dark:text-slate-500 text-right mt-8 font-medium">Hover a bar to see details</p>
            </div>

            <!-- Bed Occupancy (Doughnut style) -->
            <div class="card p-6 flex flex-col">
                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Bed Occupancy</h3>
                <p class="text-xs text-slate-500 dark:text-slate-450 mb-8">Current usage by category</p>
                <div class="flex-1 flex items-center justify-center relative">
                    <!-- Circular Graphic -->
                    <div class="size-40 rounded-full border-[12px] border-primary flex items-center justify-center border-l-slate-200 dark:border-l-slate-800">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $bedOccupancy }}%</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 uppercase font-bold tracking-widest">Occupied</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="flex items-center gap-2">
                        <div class="size-2 rounded-full bg-primary"></div>
                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">ICU (0%)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-2 rounded-full bg-primary/60"></div>
                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">General (0%)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-2 rounded-full bg-primary/30"></div>
                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Surgery (0%)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-2 rounded-full bg-slate-200 dark:bg-slate-700"></div>
                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Others (0%)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>