/*
 * Turbo Drive sebagai fondasi navigasi EduMindAI.
 *
 * Cakupan saat ini sengaja dibatasi:
 * - Hanya tautan (link) yang diambil alih Turbo Drive.
 * - Semua <form> tetap dikirim lewat submit browser biasa
 *   (Turbo.setFormMode('off')), sehingga login, logout, upload, dan
 *   streaming AI tidak berubah perilakunya.
 * - Hanya halaman yang memakai <meta name="turbo-drive" content="on">
 *   yang memakai Turbo. Halaman auth dan landing memakai muat ulang penuh.
 *
 * Modul ini hanya diinisialisasi sekali oleh resources/js/app.js.
 */
import * as Turbo from '@hotwired/turbo';

const DRIVE_META = 'meta[name="turbo-drive"]';

// Event publik untuk komponen yang perlu menutup UI sementara atau
// menghentikan proses sebelum DOM disimpan Turbo sebagai snapshot.
// Nama event ini juga dipakai oleh resources/js/study-planner.js,
// activity-planner.js, dan ai-assistant.js.
const PREPARE_CACHE_EVENT = 'edumind:prepare-cache';

let initialized = false;

const driveAllowed = () => document.querySelector(DRIVE_META)?.getAttribute('content') === 'on';

// Status Drive mengikuti meta di <head> halaman yang sedang tampil.
const applyDrivePolicy = () => {
    const enabled = driveAllowed();

    Turbo.session.drive = enabled;

    if (!enabled) {
        // Halaman tanpa Turbo tidak boleh memakai snapshot halaman sebelumnya
        // (mis. dashboard pengguna lain setelah logout lalu login).
        Turbo.cache.clear();
    }
};

// Token CSRF di meta bisa berbeda dari token pada form hasil snapshot cache.
// Samakan keduanya agar form lama tidak ditolak 419.
const syncCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!token) {
        return;
    }

    document.querySelectorAll('input[name="_token"]').forEach((input) => {
        if (input.value !== token) {
            input.value = token;
        }
    });
};

const refreshIcons = () => {
    if (typeof window.EduMindIcons?.refresh !== 'function') {
        return;
    }

    try {
        window.EduMindIcons.refresh();
    } catch (error) {
        // Ikon hanyalah pelengkap tampilan; jangan hentikan navigasi.
    }
};

// Alpine menandai elemen yang sudah diinisialisasi (_x_marker), sehingga
// initTree aman dipanggil berulang. Ini menutup kemungkinan konten baru
// terlewat oleh MutationObserver milik Alpine.
const initAlpineTree = () => {
    const Alpine = window.Alpine;

    if (!Alpine || typeof Alpine.initTree !== 'function' || !document.body) {
        return;
    }

    try {
        Alpine.initTree(document.body);
    } catch (error) {
        // Biarkan Alpine menangani inisialisasi lewat observer-nya sendiri.
    }
};

const handleTurboLoad = () => {
    applyDrivePolicy();
    syncCsrfToken();
    initAlpineTree();
    refreshIcons();
};

// Logout memakai submit form biasa (dokumen dimuat ulang penuh), jadi cache
// Turbo sudah hilang. Masalahnya browser dapat memulihkan halaman akun dari
// bfcache saat tombol Back ditekan. Penanda di sessionStorage + reload pada
// pageshow membuat halaman akun tidak tampil lagi setelah logout.
const SIGNED_OUT_KEY = 'edumind:signed-out';

const handleLogoutSubmit = (event) => {
    if (!(event.target instanceof HTMLFormElement)) {
        return;
    }

    const action = event.target.getAttribute('action') ?? '';

    if (!/\/logout\/?$/.test(action)) {
        return;
    }

    try {
        window.sessionStorage.setItem(SIGNED_OUT_KEY, '1');
    } catch (error) {
        // Tanpa sessionStorage, penanda dilewati.
    }

    Turbo.cache.clear();
};

const handlePageShow = (event) => {
    if (!event.persisted) {
        return;
    }

    try {
        if (window.sessionStorage.getItem(SIGNED_OUT_KEY) !== '1') {
            return;
        }

        window.sessionStorage.removeItem(SIGNED_OUT_KEY);
        window.location.reload();
    } catch (error) {
        // Halaman tetap memakai pemeriksaan sesi di server pada navigasi berikutnya.
    }
};

const handleBeforeCache = () => {
    // Turbo menyimpan salinan DOM saat ini. Komponen menutup menu, modal, dan
    // menghentikan proses yang masih berjalan agar snapshot bersih.
    document.dispatchEvent(new CustomEvent(PREPARE_CACHE_EVENT));
};

export function initTurbo() {
    if (initialized) {
        return;
    }

    initialized = true;

    // Form sengaja tidak diambil alih Turbo.
    Turbo.setFormMode('off');
    applyDrivePolicy();

    // Listener dipasang sekali pada document; document tidak diganti Turbo.
    document.addEventListener('turbo:load', handleTurboLoad);
    document.addEventListener('turbo:before-cache', handleBeforeCache);
    document.addEventListener('submit', handleLogoutSubmit, true);
    window.addEventListener('pageshow', handlePageShow);
}
