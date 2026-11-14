<div x-data="{
        isOpen: false,
        title: '',
        text: '',
        tone: 'danger',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        showCancel: true,
        onConfirm: null,
        open(detail) {
            this.title = detail.title || 'Konfirmasi';
            this.text = detail.text || '';
            this.tone = detail.tone || 'danger';
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.showCancel = detail.showCancel !== undefined ? detail.showCancel : true;
            this.onConfirm = typeof detail.onConfirm === 'function' ? detail.onConfirm : null;
            this.isOpen = true;
            this.$nextTick(() => {
                if (this.showCancel && this.$refs.cancelBtn) {
                    this.$refs.cancelBtn.focus();
                } else if (this.$refs.confirmBtn) {
                    this.$refs.confirmBtn.focus();
                }
            });
        },
        close() {
            this.isOpen = false;
            this.onConfirm = null;
        },
        confirm() {
            const callback = this.onConfirm;
            this.close();
            if (callback) callback();
        }
    }"
    @open-confirm-modal.window="open($event.detail)"
    @keydown.escape.window="if (isOpen) close()"
    x-show="isOpen"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center p-4">

    <!-- Backdrop -->
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="close()"
         class="fixed inset-0 bg-slate-950/50 backdrop-blur-[2px]"></div>

    <!-- Dialog Card -->
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="relative w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 shadow-xl z-10">

        <div class="flex items-start space-x-4">
            <!-- Tone Icon -->
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                 :class="{
                     'bg-rose-50 text-rose-600 border border-rose-200': tone === 'danger',
                     'bg-slate-100 text-slate-900 border border-slate-200': tone === 'dark',
                     'bg-amber-50 text-amber-600 border border-amber-200': tone === 'warning',
                     'bg-sky-50 text-sky-600 border border-sky-200': tone === 'info'
                 }">
                <i class="fas text-base"
                   :class="{
                       'fa-trash-alt': tone === 'danger',
                       'fa-sign-out-alt': tone === 'dark',
                       'fa-exclamation-triangle': tone === 'warning',
                       'fa-info-circle': tone === 'info'
                   }"></i>
            </div>

            <!-- Copy -->
            <div class="flex-1 min-w-0">
                <h3 id="confirm-modal-title" class="text-base font-bold text-slate-950 leading-snug" x-text="title"></h3>
                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed" x-text="text"></p>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-6 flex items-center justify-end space-x-2.5">
            <button type="button"
                    x-ref="cancelBtn"
                    x-show="showCancel"
                    @click="close()"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-slate-300"
                    x-text="cancelText"></button>

            <button type="button"
                    x-ref="confirmBtn"
                    @click="confirm()"
                    class="px-5 py-2.5 rounded-xl text-white text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2"
                    :class="{
                        'bg-rose-600 hover:bg-rose-700 focus:ring-rose-500': tone === 'danger',
                        'bg-slate-950 hover:bg-slate-800 focus:ring-slate-900': tone === 'dark' || tone === 'info',
                        'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500': tone === 'warning'
                    }"
                    x-text="confirmText"></button>
        </div>
    </div>
</div>
