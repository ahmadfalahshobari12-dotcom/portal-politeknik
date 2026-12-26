import Alpine from 'alpinejs';

/**
 * Drawer navigasi mobile: buka/tutup, kunci scroll body, dan tutup dengan Escape.
 */
Alpine.data('mobileDrawer', () => ({
    open: false,

    init() {
        this.$watch('open', (value) => {
            document.documentElement.classList.toggle('overflow-hidden', value);
        });
    },

    show() {
        this.open = true;
    },

    hide() {
        this.open = false;
    },

    destroy() {
        document.documentElement.classList.remove('overflow-hidden');
    },
}));

/**
 * Hero slider beranda: slide berikutnya/sebelumnya, indikator dot,
 * putar otomatis yang berhenti saat kursor atau fokus berada di area slider,
 * serta menghormati preferensi prefers-reduced-motion.
 */
Alpine.data('heroSlider', () => ({
    current: 0,
    total: 0,
    timer: null,
    paused: false,

    init() {
        this.total = this.$el.querySelectorAll('[data-hero-slide]').length;

        if (this.total < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        this.start();

        this.$el.addEventListener('mouseenter', () => this.pause());
        this.$el.addEventListener('mouseleave', () => this.resume());
        this.$el.addEventListener('focusin', () => this.pause());
        this.$el.addEventListener('focusout', () => this.resume());
        document.addEventListener('visibilitychange', () => {
            document.hidden ? this.pause() : this.resume();
        });
    },

    go(index) {
        if (this.total === 0) {
            return;
        }

        this.current = (index + this.total) % this.total;
        this.restart();
    },

    next() {
        this.go(this.current + 1);
    },

    prev() {
        this.go(this.current - 1);
    },

    start() {
        this.timer = window.setInterval(() => {
            if (!this.paused) {
                this.current = (this.current + 1) % this.total;
            }
        }, 7000);
    },

    stop() {
        if (this.timer) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    restart() {
        if (this.timer) {
            this.stop();
            this.start();
        }
    },

    pause() {
        this.paused = true;
    },

    resume() {
        this.paused = false;
    },

    destroy() {
        this.stop();
    },
}));

window.Alpine = Alpine;

Alpine.start();
