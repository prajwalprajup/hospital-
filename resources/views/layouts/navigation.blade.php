<header class="h-16 flex-shrink-0 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-4 px-4 md:px-8 z-10" role="banner">

    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile sidebar toggle -->
        <button type="button" id="sidebarCollapse"
                class="p-2 -ml-2 text-slate-500 dark:text-slate-450 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-md lg:hidden"
                @click="sidebarOpen = !sidebarOpen"
                :aria-expanded="sidebarOpen ? 'true' : 'false'"
                aria-controls="sidebar"
                aria-label="Toggle navigation menu">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
        </button>

        <h2 class="text-base md:text-lg font-bold text-slate-800 dark:text-slate-100 truncate">{{ $title ?? $header ?? '' }}</h2>
    </div>

    <div class="flex items-center gap-2 md:gap-4">
        <div class="hidden md:block text-right">
            <p class="text-xs font-bold text-slate-900 dark:text-slate-100 leading-tight">{{ now()->format('l, d M') }}</p>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">{{ now()->format('h:i A') }}</p>
        </div>

        <div class="h-8 w-px bg-slate-200 dark:bg-slate-800 hidden md:block"></div>

        <!-- Theme Toggle -->
        <button type="button"
                @click="
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                "
                class="p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                aria-label="Toggle visual theme">
            <!-- Sun Icon (visible in dark mode) -->
            <span class="material-symbols-outlined hidden dark:block text-[20px]" aria-hidden="true">light_mode</span>
            <!-- Moon Icon (visible in light mode) -->
            <span class="material-symbols-outlined block dark:hidden text-[20px]" aria-hidden="true">dark_mode</span>
        </button>

        <!-- User menu (Alpine, accessible) -->
        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
            <button type="button" @click="open = !open"
                    class="flex items-center gap-2 px-2 py-1.5 rounded-md text-sm font-semibold text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    :aria-expanded="open ? 'true' : 'false'"
                    aria-haspopup="menu">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Staff') }}&background=003366&color=fff"
                     alt="" class="w-8 h-8 rounded-full object-cover" aria-hidden="true">
                <span class="hidden sm:block max-w-[140px] truncate">{{ Auth::user()->name ?? 'User' }}</span>
                <span class="material-symbols-outlined text-[18px] text-slate-400" aria-hidden="true">expand_more</span>
            </button>

            <div x-show="open" x-transition.origin.top.right style="display: none"
                 class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-900 rounded-lg shadow-lg border border-slate-100 dark:border-slate-850 py-1 z-50"
                 role="menu" @click="open = false">
                <a href="{{ route('profile.edit') }}" role="menuitem"
                   class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-[18px] text-slate-400" aria-hidden="true">person</span>
                    Profile
                </a>
                <hr class="my-1 border-slate-100 dark:border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" role="menuitem"
                            class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
