import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('heroSlider', (slides = [], interval = 7000) => ({
    slides,
    current: 0,
    paused: false,
    timer: null,

    init() {
        const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

        if (this.slides.length > 1 && !reduceMotion) {
            this.start();
        }
    },

    start() {
        this.stop();
        this.timer = window.setInterval(() => {
            if (!this.paused) {
                this.next();
            }
        }, interval);
    },

    stop() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    goTo(index) {
        const total = this.slides.length;

        if (total === 0) {
            return;
        }

        this.current = ((index % total) + total) % total;
    },

    next() {
        this.goTo(this.current + 1);
    },

    prev() {
        this.goTo(this.current - 1);
    },

    destroy() {
        this.stop();
    },
}));

window.Alpine = Alpine;

Alpine.start();
