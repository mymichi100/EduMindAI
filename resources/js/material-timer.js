/*
 * Pencatat waktu baca materi (halaman library/material).
 *
 * Logika ini dulu berada di dalam <script> Blade. Setelah Turbo Drive aktif,
 * script halaman tidak dijalankan ulang ketika halaman dipulihkan dari cache,
 * sehingga pencatat harus bisa dinyalakan dan dihentikan lewat event Turbo.
 *
 * Penanda di Blade: <div data-material-time-endpoint="...">
 */

let stopCurrent = null;

const readEndpoint = () => {
    const marker = document.querySelector('[data-material-time-endpoint]');

    return marker?.getAttribute('data-material-time-endpoint') || '';
};

export function stopMaterialTimer() {
    if (typeof stopCurrent === 'function') {
        const stop = stopCurrent;
        stopCurrent = null;
        stop();
    }
}

export function initMaterialTimer() {
    stopMaterialTimer();

    const endpoint = readEndpoint();
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!endpoint || !token) {
        return;
    }

    let seconds = 0;

    const flush = () => {
        if (seconds < 5) {
            return;
        }

        const chunk = seconds;
        seconds = 0;

        fetch(endpoint, {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ seconds: chunk }),
        }).catch(() => {});
    };

    const countInterval = window.setInterval(() => {
        if (document.visibilityState === 'visible') {
            seconds += 5;
        }
    }, 5000);

    const flushInterval = window.setInterval(flush, 15000);

    const onVisibilityChange = () => {
        if (document.visibilityState === 'hidden') {
            flush();
        }
    };

    document.addEventListener('visibilitychange', onVisibilityChange);
    window.addEventListener('pagehide', flush);

    stopCurrent = () => {
        flush();
        window.clearInterval(countInterval);
        window.clearInterval(flushInterval);
        document.removeEventListener('visibilitychange', onVisibilityChange);
        window.removeEventListener('pagehide', flush);
    };
}
