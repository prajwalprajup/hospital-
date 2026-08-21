<?php
$source = __DIR__ . '/1.Templates/appointment.html';
$target = __DIR__ . '/resources/views/appointments/index.blade.php';

$html = file_get_contents($source);

// 1. Transform basic links
$html = str_replace('href="maindashboard.html"', 'href="{{ route(\'dashboard\') }}"', $html);
$html = str_replace('href="patient.html"', 'href="{{ route(\'patients.index\') }}"', $html);
$html = str_replace('href="appointment.html"', 'href="{{ route(\'appointments.index\') }}"', $html);

// 2. Transform Sidebar Auth details
$html = preg_replace('/<p id="user-name".*?>.*?<\/p>/', '<p id="user-name" class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? \'Staff\' }}</p>', $html);
$html = preg_replace('/<p id="user-role".*?>.*?<\/p>/', '<p id="user-role" class="text-[10px] text-white/50 truncate">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'Staff\' }}</p>', $html);

// 3. Transform Logout Button
$logoutBtnOld = '<button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-red-600/20 hover:text-red-300 transition-colors text-sm font-medium">
<span class="material-symbols-outlined text-[20px]">logout</span>
<span>Logout</span>
</button>';
$logoutBtnNew = '<button onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-red-600/20 hover:text-red-300 transition-colors text-sm font-medium">
<span class="material-symbols-outlined text-[20px]">logout</span>
<span>Logout</span>
</button>
<form id="logout-form" action="{{ route(\'logout\') }}" method="POST" class="hidden">
    @csrf
</form>';
$html = str_replace($logoutBtnOld, $logoutBtnNew, $html);

// 4. Transform Header Dr. Puneeth Raj Kumar -> Auth User exactly like requested
$staticHeader = '<div class="text-right hidden sm:block">
<p class="text-sm font-bold leading-tight">Dr. Puneeth Raj Kumar</p>
<p class="text-xs text-slate-500">Chief Registrar</p>
</div>';
$dynamicHeader = '<div class="text-right hidden sm:block">
<p class="text-sm font-bold leading-tight whitespace-nowrap">{{ Auth::user()->name ?? \'Staff\' }}</p>
<p class="text-xs text-slate-500 whitespace-nowrap">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'\' }}</p>
</div>';
$html = str_replace($staticHeader, $dynamicHeader, $html);

file_put_contents($target, $html);
echo "Reconstruction and patching complete.\n";
