/*
 * Navigasi halaman EduMindAI.
 *
 * - Prefetch halaman tujuan saat tautan diarahkan kursor, difokuskan, atau
 *   disentuh agar halaman berikutnya tampil lebih cepat.
 * - Bar tipis di atas layar sebagai umpan balik klik tanpa spinner besar.
 *
 * Semua fitur di sini bersifat tambahan: tanpa JavaScript pun tautan biasa
 * tetap berfungsi normal, termasuk tombol Back dan Forward browser.
 */

const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;

// Batas prefetch per halaman agar tidak membanjiri jaringan atau memori.
const PREFETCH_LIMIT = 4;

const prefersReducedData = () =>
    Boolean(connection?.saveData) || ['slow-2g', '2g', '3g'].includes(connection?.effectiveType ?? '');

// Rute yang tidak boleh di-prefetch: autentikasi, avatar/gambar, dan aksi
// yang mengubah data saat halaman dibuka (misalnya membuka notifikasi).
const PREFETCH_EXCLUDED = /^\/(logout|login|register|forgot-password|reset-password|auth\/|avatars\/|notifikasi\/|email\/|app\/version)/;

// Rute yang tidak perlu menampilkan bar navigasi (bukan perpindahan halaman).
const PROGRESS_EXCLUDED = /^\/(logout|login|register|forgot-password|reset-password|auth\/|avatars\/)/;

const prefetched = new Set();
let hoverTimer = null;
let initialized = false;

const isNavigating = () => document.documentElement.classList.contains('is-navigating');

const resolveUrl = (link) => {
    if (!(link instanceof HTMLAnchorElement)) {
        return null;
    }

    if (link.hasAttribute('download') || link.hasAttribute('data-no-prefetch')) {
        return null;
    }

    const target = link.getAttribute('target');

    if (target && target !== '_self') {
        return null;
    }

    const href = link.getAttribute('href');

    if (!href || href.startsWith('#') || /^(mailto|tel|javascript):/i.test(href)) {
        return null;
    }

    let url;

    try {
        url = new URL(href, window.location.href);
    } catch (error) {
        return null;
    }

    if (url.origin !== window.location.origin) {
        return null;
    }

    // Tautan ke bagian halaman yang sama tidak memuat ulang halaman.
    if (url.pathname === window.location.pathname && url.search === window.location.search) {
        return null;
    }

    return url;
};

// Halaman dengan Turbo Drive memakai prefetch bawaan Turbo (snapshot halaman).
// Prefetch <link rel="prefetch"> lama dimatikan di sana agar satu URL tidak
// diambil dua kali. Halaman tanpa Turbo (auth dan landing) tetap memakai
// prefetch lama.
const turboDriveActive = () =>
    document.querySelector('meta[name="turbo-drive"]')?.getAttribute('content') === 'on';

const prefetch = (url) => {
    if (prefetched.has(url.href) || prefetched.size >= PREFETCH_LIMIT) {
        return;
    }

    if (turboDriveActive() || prefersReducedData() || isNavigating() || document.visibilityState !== 'visible') {
        return;
    }

    prefetched.add(url.href);

    const hint = document.createElement('link');
    hint.rel = 'prefetch';
    hint.as = 'document';
    hint.href = url.href;
    document.head.appendChild(hint);
};

const handleIntent = (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const link = event.target.closest('a[href]');
    const url = resolveUrl(link);

    if (!url || PREFETCH_EXCLUDED.test(url.pathname)) {
        return;
    }

    if (event.type === 'pointerover') {
        window.clearTimeout(hoverTimer);
        hoverTimer = window.setTimeout(() => prefetch(url), 65);

        return;
    }

    prefetch(url);
};

const handlePointerOut = (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    // Kursor keluar dari tautan ke area kosong: batalkan prefetch yang tertunda.
    if (!(event.relatedTarget instanceof Element) || !event.relatedTarget.closest('a[href]')) {
        window.clearTimeout(hoverTimer);
    }
};

const startProgress = () => {
    document.documentElement.classList.add('is-navigating');
};

const stopProgress = () => {
    document.documentElement.classList.remove('is-navigating');
};

const handleClick = (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    if (!(event.target instanceof Element)) {
        return;
    }

    const url = resolveUrl(event.target.closest('a[href]'));

    if (!url || PROGRESS_EXCLUDED.test(url.pathname)) {
        return;
    }

    startProgress();
};

// Turbo Drive mengganti seluruh <body>, sehingga bar progres perlu dipasang
// ulang pada setiap kunjungan. Fungsi ini aman dipanggil berkali-kali.
export function ensureNavigationProgress() {
    if (!document.body || document.getElementById('nav-progress')) {
        return;
    }

    const progress = document.createElement('div');
    progress.id = 'nav-progress';
    progress.setAttribute('aria-hidden', 'true');
    document.body.appendChild(progress);
}

export function initNavigation() {
    // Cegah listener terpasang dua kali bila modul dimuat ulang.
    if (initialized || document.getElementById('nav-progress')) {
        return;
    }

    initialized = true;

    ensureNavigationProgress();

    document.addEventListener('pointerover', handleIntent, { capture: true, passive: true });
    document.addEventListener('pointerout', handlePointerOut, { capture: true, passive: true });
    document.addEventListener('pointerdown', handleIntent, { capture: true, passive: true });
    document.addEventListener('touchstart', handleIntent, { capture: true, passive: true });
    document.addEventListener('focusin', handleIntent, { capture: true, passive: true });
    // Fase bubble: menghormati tautan yang memanggil preventDefault.
    document.addEventListener('click', handleClick, { passive: true });

    // Kembali lewat tombol Back/Forward (termasuk bfcache) menghentikan bar
    // dan prefetch dihentikan sampai halaman aktif kembali.
    window.addEventListener('pageshow', stopProgress);

    // Turbo Drive: dokumen tidak dimuat ulang, jadi bar progres dan prefetch
    // lama perlu disesuaikan dengan siklus kunjungan Turbo. Bila Turbo tidak
    // aktif, event ini tidak pernah terpicu dan perilaku lama tidak berubah.
    document.addEventListener('turbo:before-visit', startProgress);
    document.addEventListener('turbo:load', () => {
        stopProgress();
        ensureNavigationProgress();
        // Prefetch tertunda tidak boleh menyeberang ke halaman berikutnya.
        window.clearTimeout(hoverTimer);
    });
}
