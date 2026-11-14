<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    @include('partials.head')
</head>

<body class="min-h-full bg-[#F8FAFC] text-slate-800 flex flex-col antialiased selection:bg-lime-400 selection:text-slate-950">
    
    <!-- Top Pill Navbar -->
    @include('partials.navbar')

    <!-- Flash Messages -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-center justify-between p-4 rounded-2xl bg-emerald-50 border border-emerald-200/60 text-emerald-900 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-500/10 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1.5 rounded-lg hover:bg-emerald-100/50 transition-colors">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-center justify-between p-4 rounded-2xl bg-rose-50 border border-rose-200/60 text-rose-900 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-rose-500/10 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1.5 rounded-lg hover:bg-rose-100/50 transition-colors">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    
    <script>
        function confirmLogout(event) {
            if (event) event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda yakin ingin keluar dari sesi aplikasi Nandurin?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3xl border border-slate-100 shadow-2xl p-6',
                    confirmButton: 'rounded-full px-5 py-2.5 font-bold',
                    cancelButton: 'rounded-full px-5 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>

    @stack('scripts')
</body>

</html>
