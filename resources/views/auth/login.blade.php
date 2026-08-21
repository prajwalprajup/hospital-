<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HMS Enterprise - Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#003366",
                        "background-light": "#f5f7f8",
                        "background-dark": "#0f1923",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" },
                },
            },
        }
    </script>
    <style>
        .medical-bg {
            background: radial-gradient(circle at top right, #004080, #001a33);
            position: relative;
            overflow: hidden;
        }

        .floating-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.05);
            user-select: none;
            pointer-events: none;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/editorial-dark.css') }}">
</head>

<body
    class="font-display bg-background-light dark:bg-background-dark min-h-screen flex items-center justify-center medical-bg">
    <!-- Decorative Floating Icons -->
    <span class="material-symbols-outlined floating-icon text-7xl top-10 left-10">stethoscope</span>
    <span class="material-symbols-outlined floating-icon text-8xl bottom-20 right-20">pill</span>
    <span class="material-symbols-outlined floating-icon text-6xl top-1/4 right-1/4">ecg_heart</span>
    <span class="material-symbols-outlined floating-icon text-9xl bottom-10 left-1/4">medical_services</span>
    <span class="material-symbols-outlined floating-icon text-5xl top-1/2 left-10">vaccines</span>
    <div class="relative z-10 w-full max-w-[400px] px-4">
        <div
            class="bg-white dark:bg-slate-900 shadow-2xl rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800">
            <!-- Header/Logo Area -->
            <div class="pt-8 pb-6 flex flex-col items-center">
                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-primary text-4xl">local_hospital</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">HMS Enterprise</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Hospital Management System</p>
            </div>
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="px-8 pb-8 space-y-5">
                @csrf
                <!-- Email Field -->
                <div>
                    <label for="email-input" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Hospital
                        Email</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">mail</span>
                        <input id="email-input" name="email" value="{{ old('email') }}"
                            class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all text-slate-900 dark:text-slate-100"
                            placeholder="name@hospital.com" type="email" required />
                    </div>
                </div>
                <!-- Password Field -->
                <div>
                    <label
                        class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">lock</span>
                        <input id="password-input" name="password"
                            class="w-full pl-10 pr-12 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all text-slate-900 dark:text-slate-100"
                            placeholder="••••••••" type="password" required />
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary"
                            type="button" onclick="togglePassword()">
                            <span id="visibility-icon" class="material-symbols-outlined text-xl">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input class="rounded border-slate-300 text-primary focus:ring-primary" type="checkbox" />
                        <span class="text-slate-600 dark:text-slate-400 group-hover:text-slate-900">Remember me</span>
                    </label>
                    <a class="text-primary font-semibold hover:underline" href="#">Forgot password?</a>
                </div>
                
                <!-- Error Message from Laravel -->
                @if (isset($errors) && (is_array($errors) ? count($errors) > 0 : $errors->any()))
                <div class="px-4 py-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 text-sm">
                    <ul>
                        @foreach (is_array($errors) ? $errors : $errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <!-- Old JS Error Message (Hidden) -->
                <div id="error-message" class="hidden px-4 py-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 text-sm"></div>
                
                <!-- Submit Button -->
                <button id="login-btn"
                    class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3.5 rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    type="submit">
                    <span id="btn-text">Sign In to Terminal</span>
                    <span class="material-symbols-outlined text-xl" id="btn-icon">login</span>
                </button>
                
                
            </form>
            <!-- Footer -->
            <div
                class="bg-slate-50 dark:bg-slate-800/50 px-8 py-4 border-t border-slate-200 dark:border-slate-700 text-center">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Authorized Personnel Only. <br />
                    © 2026 HMS Enterprise Global Solutions
                </p>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password-input');
            const visibilityIcon = document.getElementById('visibility-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                visibilityIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                visibilityIcon.textContent = 'visibility';
            }
        }

        
                
                
    </script>
</body>

</html>