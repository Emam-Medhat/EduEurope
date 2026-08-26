{{-- Global toast container — include once in layout --}}
<div
    class="pointer-events-none fixed inset-x-0 top-4 z-[200] flex flex-col items-center gap-2 px-4 sm:items-end sm:px-6"
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="toast in $store.toast.items" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="pointer-events-auto flex max-w-sm items-center gap-3 rounded-2xl border bg-white px-4 py-3 shadow-xl"
            :class="{
                'border-emerald-200 text-success-600': toast.type === 'success',
                'border-red-200 text-danger-600': toast.type === 'error',
                'border-amber-200 text-warning-600': toast.type === 'warning',
                'border-primary-200 text-primary-700': toast.type === 'info',
            }"
        >
            <span class="text-sm font-semibold" x-text="toast.message"></span>
            <button type="button" class="ms-auto opacity-50 hover:opacity-100" @click="$store.toast.dismiss(toast.id)" aria-label="Dismiss">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
    </template>
</div>
