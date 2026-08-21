<?php

$templatesDir = __DIR__ . '/1.Templates';
$viewsDir = __DIR__ . '/resources/views';

function processWelcome($html) {
    // Replace hardcoded login links
    $html = str_replace('href="/login"', 'href="{{ route(\'login\') }}"', $html);
    return $html;
}

function processLogin($html) {
    // 1. Add form method, action, and CSRF token
    $html = str_replace(
        '<form id="login-form" class="px-8 pb-8 space-y-5">',
        '<form method="POST" action="{{ route(\'login\') }}" class="px-8 pb-8 space-y-5">' . "\n" . '                @csrf',
        $html
    );

    // 2. Add name attributes to inputs
    $html = str_replace('id="email-input"', 'id="email-input" name="email" value="{{ old(\'email\') }}"', $html);
    $html = str_replace('id="password-input"', 'id="password-input" name="password"', $html);

    // 3. Inject Blade error handling
    $bladeError = '
                <!-- Error Message from Laravel -->
                @if ($errors->any())
                <div class="px-4 py-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                ';
    $html = str_replace('<!-- Error Message -->', $bladeError . "\n" . '                <!-- Old JS Error Message (Hidden) -->', $html);

    // 4. Remove the JS for the login form (since standard form submission handles it)
    $html = preg_replace('/\/\/ Handle Login Form Submission.*?\}\);/s', '', $html);

    return $html;
}

function processDashboardApp($html) {
    // Update navigation links
    $html = str_replace('href="/maindashboard"', 'href="{{ route(\'dashboard\') }}"', $html);
    $html = str_replace('href="/patient"', 'href="{{ route(\'patients.index\') }}"', $html);
    $html = str_replace('href="/appointment"', 'href="{{ route(\'appointments.index\') }}"', $html);

    // Update User Profile display
    $html = str_replace('<p id="user-name" class="text-xs font-semibold text-white truncate">Loading...</p>', '<p id="user-name" class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? \'Staff\' }}</p>', $html);
    $html = str_replace('<p id="user-role" class="text-[10px] text-white/50 truncate">User Role</p>', '<p id="user-role" class="text-[10px] text-white/50 truncate">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'Staff\' }}</p>', $html);

    // Update Logout
    $logoutHtml = '
<button onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-red-600/20 hover:text-red-300 transition-colors text-sm font-medium">
<span class="material-symbols-outlined text-[20px]">logout</span>
<span>Logout</span>
</button>
<form id="logout-form" action="{{ route(\'logout\') }}" method="POST" class="hidden">
    @csrf
</form>
';
    // Replace existing logout button
    $html = preg_replace('/<button onclick="logout\(\)".*?<\/button>/s', trim($logoutHtml), $html);

    // Remove old loadUserProfile and logout JS functions entirely as we use Blade
    $html = preg_replace('/<script>\s*\/\/\s*Fetch and display user profile information.*?<\/script>/s', '', $html);

    return $html;
}

// 1. Welcome
$welcomeHtml = file_get_contents($templatesDir . '/index.html');
file_put_contents($viewsDir . '/welcome.blade.php', processWelcome($welcomeHtml));

// 2. Login
$loginHtml = file_get_contents($templatesDir . '/login.html');
file_put_contents($viewsDir . '/auth/login.blade.php', processLogin($loginHtml));

// 3. Dashboard
$dashboardHtml = file_get_contents($templatesDir . '/maindashboard.html');
file_put_contents($viewsDir . '/dashboard.blade.php', processDashboardApp($dashboardHtml));

// 4. Patients
$patientHtml = file_get_contents($templatesDir . '/patient.html');
if (!is_dir($viewsDir . '/patients')) mkdir($viewsDir . '/patients');
file_put_contents($viewsDir . '/patients/index.blade.php', processDashboardApp($patientHtml));

// 5. Appointments
$appointmentHtml = file_get_contents($templatesDir . '/appointment.html');
if (!is_dir($viewsDir . '/appointments')) mkdir($viewsDir . '/appointments');
file_put_contents($viewsDir . '/appointments/index.blade.php', processDashboardApp($appointmentHtml));

echo "Frontend templates successfully integrated!\n";
