import Alpine from 'alpinejs';

// Muncul saat masuk layar. Tanpa JS atau dengan gerak dikurangi, elemen langsung tampil (CSS hanya
// menyembunyikan di dalam prefers-reduced-motion: no-preference, dan kelas ditambahkan di sini).
function reveal() {
    clearTimeout(window.__revealFallback);
    const items = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    io.unobserve(e.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );
    items.forEach((el) => io.observe(el));
}

// Angka statistik naik dari 0 sekali saat terlihat; teks akhir sudah ada di HTML (aman tanpa JS).
Alpine.data('countUp', (target) => ({
    shown: target,
    init() {
        const m = String(target).match(/^(\D*)(\d+)(.*)$/);
        if (!m || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const [, pre, num, post] = m;
        const end = parseInt(num, 10);
        const io = new IntersectionObserver(([e]) => {
            if (!e.isIntersecting) return;
            io.disconnect();
            const t0 = performance.now();
            const step = (t) => {
                const p = Math.min(1, (t - t0) / 900);
                this.shown = pre + Math.round(end * (1 - Math.pow(1 - p, 3))) + post;
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
        io.observe(this.$el);
    },
}));

// Pemutar video dalam <dialog> bawaan browser: Escape menutup, fokus kembali ke tombol pembuka.
// Pengganti GLightbox (lebih ringan, tanpa CSS tambahan).
Alpine.data('player', () => ({
    src: '',
    kind: '',
    title: '',
    opener: null,
    open(el) {
        this.opener = el;
        this.kind = el.dataset.kind;
        this.src = el.dataset.src;
        this.title = el.dataset.title || '';
        this.$refs.dialog.showModal();
    },
    close() {
        this.$refs.dialog.close();
    },
    onClose() {
        this.src = '';
        this.kind = '';
        this.opener?.focus();
    },
}));

// Slider portofolio unggulan: scroll-snap CSS + tombol sebelumnya/berikutnya (pengganti Swiper).
Alpine.data('snapSlider', () => ({
    index: 0,
    count: 0,
    init() {
        this.count = this.$refs.track.children.length;
        this.$refs.track.addEventListener(
            'scroll',
            () => {
                const w = this.$refs.track.clientWidth;
                this.index = Math.round(this.$refs.track.scrollLeft / Math.max(1, w));
            },
            { passive: true },
        );
    },
    go(i) {
        const n = Math.max(0, Math.min(this.count - 1, i));
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.$refs.track.scrollTo({ left: n * this.$refs.track.clientWidth, behavior: reduce ? 'auto' : 'smooth' });
        this.index = n;
    },
}));

// Marquee logo klien dengan tombol jeda (R-39: gerak > 5 detik wajib bisa dijeda).
Alpine.data('marquee', () => ({
    paused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
}));

// Video latar hero: dimuat setelah halaman selesai, hanya di layar >= 768 px, tanpa mode hemat data,
// dan tidak saat pengguna meminta gerak dikurangi. Di ponsel hanya poster yang tampil.
function heroVideo() {
    const ok =
        window.matchMedia('(min-width: 768px)').matches &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
        !(navigator.connection && navigator.connection.saveData);
    if (!ok) return;
    document.querySelectorAll('video[data-hero-video]').forEach((v) => {
        v.src = v.dataset.src;
        v.addEventListener('playing', () => (v.style.opacity = '1'), { once: true });
        v.play().catch(() => {});
    });
}
window.addEventListener('load', heroVideo);

window.Alpine = Alpine;
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', reveal);
} else {
    reveal();
}
