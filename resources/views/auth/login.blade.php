<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk ke Sistem | Nandurin</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>

<body class="h-full bg-white antialiased text-slate-800">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- Kolom 1: Visual Branding & Latar Foto (Desktop & Tablet) -->
        <div class="hidden md:flex md:w-1/2 lg:w-7/12 relative flex-col justify-between p-8 lg:p-12 text-white overflow-hidden bg-slate-950">
            <!-- Background Image with Gradient Overlay -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('nandurin-bg.jpg') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950/95 via-slate-950/80 to-slate-900/40"></div>

            <!-- Top Brand -->
            <div class="relative z-10 flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-lime-500 to-lime-300 flex items-center justify-center shadow-lg shadow-lime-500/20">
                    <svg class="w-5 h-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-white">Nandurin</span>
            </div>

            <!-- Center Value Proposition -->
            <div class="relative z-10 max-w-lg my-auto py-12">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-lime-400/20 text-lime-300 border border-lime-400/30 uppercase tracking-widest mb-4">
                    Agro-Management Platform
                </span>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight mb-4">
                    Pengelolaan Persediaan & HPP Lahan Perkebunan
                </h1>
                <p class="text-slate-300 text-sm lg:text-base leading-relaxed">
                    Sistem kendali inventaris pupuk dan sarana produksi pertanian, valuasi moving average otomatis, serta pemantauan serapan biaya per blok lahan secara presisi.
                </p>
            </div>

            <!-- Bottom Copyright -->
            <div class="relative z-10 text-xs text-slate-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} Nandurin. Seluruh hak cipta dilindungi.</span>
                <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-slate-300 text-[10px] font-bold">v1.2</span>
            </div>
        </div>

        <!-- Kolom 2: Form Login -->
        <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-16 bg-white">
            <div class="w-full max-w-md space-y-8">
                
                <!-- Mobile Logo -->
                <div class="md:hidden flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-lime-500 to-lime-300 flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">Nandurin</span>
                </div>

                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                        Masukkan email dan kata sandi Anda untuk mengakses sistem.
                    </p>
                </div>

                <!-- Error Flash Alert -->
                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-medium flex items-center space-x-3">
                        <i class="fas fa-exclamation-circle text-rose-600 text-sm flex-shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" id="login-form" class="space-y-5">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 text-sm">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                   placeholder="nama@perkebunan.com"
                                   class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-slate-50 border @error('email') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 block">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 text-sm">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" id="password" required
                                   placeholder="Masukkan password akun"
                                   class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-slate-50 border @error('password') border-rose-300 @else border-slate-200 @enderror text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition-all">
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center space-x-2 text-slate-600 font-medium cursor-pointer">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded-md border-slate-300 text-slate-900 focus:ring-slate-900">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="btn-login"
                            class="w-full py-3 px-6 rounded-full bg-slate-950 text-white font-bold text-sm hover:bg-slate-800 shadow-md transition-all hover:scale-[1.01] flex items-center justify-center space-x-2">
                        <span>Masuk ke Sistem</span>
                        <i class="fas fa-arrow-right text-xs text-lime-400"></i>
                    </button>
                </form>

                <div class="pt-6 border-t border-slate-100 text-center text-xs text-slate-400 md:hidden">
                    &copy; {{ date('Y') }} Nandurin. Seluruh hak cipta dilindungi.
                </div>

            </div>
        </div>

    </div>

    <!-- Script to disable submit button -->
    <script>
        document.getElementById('login-form').addEventListener('submit', function() {
            const btn = document.getElementById('btn-login');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i><span>Memproses...</span>';
        });
    </script>
</body>

</html>
