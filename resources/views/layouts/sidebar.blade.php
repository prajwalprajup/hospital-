@php
    $navItems = [
        ['route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard', 'can' => null],
        ['route' => 'patients.index', 'active' => 'patients.*', 'icon' => 'group', 'label' => 'Patients', 'can' => 'patients.view'],
        ['route' => 'appointments.index', 'active' => 'appointments.*', 'icon' => 'calendar_month', 'label' => 'Appointments', 'can' => 'appointments.view'],
        ['route' => 'reports.index', 'active' => 'reports.*', 'icon' => 'clinical_notes', 'label' => 'Reports', 'can' => 'reports.view'],
    ];
@endphp

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 flex-shrink-0 bg-primary dark:bg-slate-900 flex flex-col border-r border-white/10 dark:border-slate-800
              transition-transform duration-200 lg:static lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       aria-label="Main navigation">

    <div class="p-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="bg-white/10 rounded-lg p-1.5">
                <span class="material-symbols-outlined text-white text-2xl" aria-hidden="true">medical_services</span>
            </div>
            <div>
                <h1 class="text-white text-base font-bold leading-tight uppercase tracking-wider">HMS Enterprise</h1>
                <p class="text-white/60 text-[10px] font-medium uppercase tracking-widest">Medical Admin Portal</p>
            </div>
        </div>
        <!-- Mobile close button for accessibility -->
        <button type="button" @click="sidebarOpen = false" 
                class="p-1.5 text-white/70 hover:bg-white/10 hover:text-white rounded-md lg:hidden transition-colors" 
                aria-label="Close navigation menu">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">close</span>
        </button>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto" aria-label="Primary">
        @foreach ($navItems as $item)
            @if ($item['can'] === null || Gate::check($item['can']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs($item['active']) ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}"
                   @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </nav>

    <div class="p-4 border-t border-white/10">
        <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-white/5 mb-3">
            <div class="h-8 w-8 rounded-full bg-primary-500/60 flex items-center justify-center text-xs font-bold text-white flex-shrink-0 overflow-hidden">
                <span class="material-symbols-outlined" aria-hidden="true">account_circle</span>
            </div>
            <div class="flex-1 overflow-hidden">
                <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Staff' }}</p>
                <p class="text-[10px] text-white/50 truncate">
                    {{ Auth::user() && count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : 'Staff' }}
                </p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-red-600/20 hover:text-red-300 transition-colors text-sm font-medium">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                Logout
            </button>
        </form>
    </div>
</aside>
