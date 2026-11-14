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
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 flex items-center justify-between p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-700 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-sm"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" aria-label="Tutup notifikasi" class="text-emerald-600 hover:text-emerald-800 p-1.5 rounded-lg hover:bg-emerald-100 transition-colors">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 flex items-center justify-between p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-500/15 text-rose-700 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-sm"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('error') }}</span>
                </div>
                <button @click="show = false" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 p-1.5 rounded-lg hover:bg-rose-100 transition-colors">
                    <i class="fas fa-times text-xs"></i>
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

    <!-- Global Confirmation Modal -->
    @include('partials.confirm-modal')

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>

    <script>
        window.openConfirmModal = function (options) {
            window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: options }));
        };

        window.confirmLogout = function (event) {
            if (event) event.preventDefault();
            window.openConfirmModal({
                tone: 'dark',
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda yakin ingin keluar dari sesi aplikasi Nandurin?',
                confirmText: 'Ya, Keluar',
                cancelText: 'Batal',
                onConfirm: function () {
                    document.getElementById('logout-form')?.submit();
                }
            });
        };

        window.confirmDelete = function (trigger) {
            const formId = trigger.dataset.confirmForm;
            window.openConfirmModal({
                tone: 'danger',
                title: trigger.dataset.confirmTitle || 'Konfirmasi Hapus',
                text: trigger.dataset.confirmText || 'Yakin ingin menghapus data ini?',
                confirmText: trigger.dataset.confirmButton || 'Ya, Hapus',
                cancelText: trigger.dataset.cancelButton || 'Batal',
                onConfirm: function () {
                    document.getElementById(formId)?.submit();
                }
            });
        };

        window.showInfoModal = function (title, text) {
            window.openConfirmModal({
                tone: 'info',
                title: title || 'Informasi',
                text: text || '',
                confirmText: 'Mengerti',
                showCancel: false
            });
        };
    </script>

    @stack('scripts')
</body>

</html>
