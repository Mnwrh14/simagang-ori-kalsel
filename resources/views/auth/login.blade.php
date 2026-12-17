<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMAGANG ORI KALSEL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- Sisi Kiri: Branding & Logo -->
        <div class="bg-blue-900 bg-linear-to-br from-blue-950 via-blue-900 to-indigo-900 flex flex-col justify-center items-center text-white p-8 lg:p-12 text-center relative overflow-hidden">
            <!-- Background Decoration Circles -->
            <div class="absolute -top-12 -left-12 w-64 h-64 bg-white/5 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-12 -right-12 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 flex flex-col items-center max-w-md">
                <!-- Logo Container -->
                <div class="w-28 h-28 bg-white/10 backdrop-blur-md rounded-3xl p-4 mb-6 border border-white/20 shadow-2xl flex items-center justify-center">
                    <img src="{{ asset('images/logo-ombudsman.png') }}" alt="Logo Ombudsman RI" class="w-20 h-20 object-contain">
                </div>

                <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight mb-2 text-white drop-shadow-md">
                    SIMAGANG ORI KALSEL
                </h1>
                <p class="text-blue-100 text-sm lg:text-base font-medium drop-shadow">
                    Sistem Informasi Magang Ombudsman RI Kalimantan Selatan
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="flex items-center justify-center p-6 sm:p-12 bg-slate-50">
            <div class="w-full max-w-md bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100">

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800">Masuk ke Sistem</h2>
                    <p class="text-sm text-slate-500 mt-1">Masukkan kredensial Anda untuk melanjutkan</p>
                </div>

                <!-- Pesan Notifikasi Sukses -->
                @if(session('status'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium p-3 rounded-2xl mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Pesan Error Umum -->
                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-600 text-xs font-medium p-3 rounded-2xl mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="ombudsman@gmail.com" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition font-medium text-slate-800 placeholder:text-slate-400">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" required placeholder="••••••••" class="w-full pl-11 pr-11 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition font-medium text-slate-800 placeholder:text-slate-400">

                            <!-- Toggle View Password Button -->
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                                <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me Option -->
                    <div class="flex items-center justify-between text-xs font-medium">
                        <label class="flex items-center text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-2xl shadow-lg shadow-blue-600/30 transition duration-200 hover:shadow-none">
                        Masuk
                    </button>
                </form>

                <div class="mt-8 text-center text-xs text-slate-500">
                    SIMAGANG ORI KALSEL &bull; Ombudsman RI Kalimantan Selatan
                </div>

            </div>
        </div>

    </div>

    <!-- Script Password Toggle -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('stroke', '#2563eb');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('stroke', 'currentColor');
            }
        }
    </script>
</body>
</html>
