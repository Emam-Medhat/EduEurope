{{-- Floating compare bar --}}
<div
    x-show="$store.compare.items.length > 0"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    class="fixed inset-x-0 bottom-0 z-[90] border-t border-secondary-200 bg-white/95 shadow-2xl backdrop-blur-xl"
>
    <div class="container-app flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="flex flex-1 items-center gap-2 overflow-x-auto">
            <span class="shrink-0 text-sm font-bold text-secondary-800">
                <span x-text="$store.compare.items.length"></span>/4
            </span>
            <template x-for="item in $store.compare.items" :key="item.id">
                <div class="flex shrink-0 items-center gap-2 rounded-xl border border-secondary-200 bg-secondary-50 px-3 py-2">
                    <span class="max-w-[120px] truncate text-xs font-semibold text-secondary-800" x-text="item.name"></span>
                    <button type="button" @click="$store.compare.remove(item.id)" class="text-secondary-400 hover:text-danger-600" aria-label="Remove">
                        <i data-lucide="x" class="h-3.5 w-3.5"></i>
                    </button>
                </div>
            </template>
        </div>
        <div class="flex shrink-0 gap-2">
            <button type="button" @click="$store.compare.clear()" class="btn-ghost text-sm">Clear</button>
            <a
                :href="'/compare?type=' + $store.compare.type + '&ids=' + $store.compare.items.map(i => i.id).join(',')"
                class="btn-primary text-sm"
                :class="{ 'pointer-events-none opacity-50': $store.compare.items.length < 2 }"
            >
                {{ app()->getLocale() === 'ar' ? 'قارن الآن' : 'Compare now' }}
            </a>
        </div>
    </div>
</div>
