import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* ─── Global Alpine stores & helpers ────────────────────────────────────── */
document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        items: [],
        show(message, type = 'success', duration = 3500) {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => this.dismiss(id), duration);
        },
        dismiss(id) {
            this.items = this.items.filter((t) => t.id !== id);
        },
    });

    Alpine.store('compare', {
        items: JSON.parse(localStorage.getItem('edugate_compare') || '[]'),
        type: localStorage.getItem('edugate_compare_type') || 'universities',
        add(item, type = 'universities') {
            if (this.type !== type) {
                this.items = [];
                this.type = type;
            }
            if (this.items.find((i) => i.id === item.id)) return;
            if (this.items.length >= 4) {
                Alpine.store('toast').show('Maximum 4 items to compare', 'warning');
                return;
            }
            this.items.push(item);
            this.persist();
        },
        remove(id) {
            this.items = this.items.filter((i) => i.id !== id);
            this.persist();
        },
        clear() {
            this.items = [];
            this.persist();
        },
        has(id) {
            return this.items.some((i) => i.id === id);
        },
        persist() {
            localStorage.setItem('edugate_compare', JSON.stringify(this.items));
            localStorage.setItem('edugate_compare_type', this.type);
        },
    });

    Alpine.data('countUp', (target, duration = 1800) => ({
        value: 0,
        started: false,
        init() {
            const el = this.$el;
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries[0].isIntersecting && !this.started) {
                        this.started = true;
                        this.animate(Number(target), duration);
                        observer.disconnect();
                    }
                },
                { threshold: 0.4 }
            );
            observer.observe(el);
        },
        animate(end, ms) {
            const start = performance.now();
            const step = (now) => {
                const p = Math.min((now - start) / ms, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                this.value = Math.floor(eased * end);
                if (p < 1) requestAnimationFrame(step);
                else this.value = end;
            };
            requestAnimationFrame(step);
        },
    }));

    Alpine.data('revealOnScroll', () => ({
        shown: false,
        init() {
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries[0].isIntersecting) {
                        this.shown = true;
                        observer.disconnect();
                    }
                },
                { threshold: 0.15 }
            );
            observer.observe(this.$el);
        },
    }));
});

Alpine.start();

/* ─── Lucide icons (re-init after DOM / Alpine morphs) ───────────────────── */
function initIcons() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', initIcons);
document.addEventListener('alpine:initialized', initIcons);

// Re-init icons when Alpine updates DOM
const iconObserver = new MutationObserver(() => {
    clearTimeout(window.__lucideTimer);
    window.__lucideTimer = setTimeout(initIcons, 50);
});
document.addEventListener('DOMContentLoaded', () => {
    iconObserver.observe(document.body, { childList: true, subtree: true });
});
