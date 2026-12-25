/*
 * Komponen Alpine halaman Study Planner.
 *
 * Registrasi dipindah dari Blade ke modul ini karena event `alpine:init`
 * hanya terpicu sekali per dokumen. Dengan begitu komponen tetap tersedia
 * setelah Turbo Drive mengganti isi halaman.
 */
export function studyPlanner(options = {}) {
    return {
        tab: options?.tab ?? 'hari-ini',
        detail: null,
        deleteTarget: null,
        startedAt: null,
        intervalId: null,
        timer: { running: false, elapsed: 0, subject: '', notes: '' },
        payload: { study_date: '', start_time: '', end_time: '', duration_minutes: '' },

        // Fokus Timer dan modal ditutup sebelum halaman disimpan sebagai
        // snapshot Turbo, agar snapshot tidak menyimpan UI yang sedang terbuka.
        init() {
            this.handlePrepareCache = () => {
                this.detail = null;
                this.deleteTarget = null;
                this.cancelTimer();
            };

            document.addEventListener('edumind:prepare-cache', this.handlePrepareCache);
        },

        pad(value) {
            return String(value).padStart(2, '0');
        },
        localDate(date) {
            return date.getFullYear() + '-' + this.pad(date.getMonth() + 1) + '-' + this.pad(date.getDate());
        },
        localTime(date) {
            return this.pad(date.getHours()) + ':' + this.pad(date.getMinutes());
        },
        elapsedLabel() {
            const hours = Math.floor(this.timer.elapsed / 3600);
            const minutes = Math.floor((this.timer.elapsed % 3600) / 60);
            const seconds = this.timer.elapsed % 60;

            return (hours > 0 ? hours + 'j ' : '') + this.pad(minutes) + ':' + this.pad(seconds);
        },
        startTimer() {
            this.startedAt = new Date();
            this.timer.elapsed = 0;
            this.timer.running = true;

            clearInterval(this.intervalId);
            this.intervalId = setInterval(() => {
                this.timer.elapsed = Math.floor((Date.now() - this.startedAt.getTime()) / 1000);
            }, 1000);
        },
        cancelTimer() {
            clearInterval(this.intervalId);
            this.timer.running = false;
            this.timer.elapsed = 0;
            this.startedAt = null;
        },
        finishTimer() {
            if (! this.startedAt) {
                return;
            }

            clearInterval(this.intervalId);

            const minutes = Math.max(1, Math.round(this.timer.elapsed / 60));
            const start = this.startedAt;
            const end = new Date(start.getTime() + minutes * 60000);

            this.payload = {
                study_date: this.localDate(start),
                start_time: this.localTime(start),
                end_time: this.localTime(end),
                duration_minutes: minutes,
            };
            this.timer.running = false;

            this.$nextTick(() => this.$refs.sessionForm.submit());
        },
        setTab(value) {
            this.tab = value;

            const url = new URL(window.location.href);
            url.searchParams.set('tab', value);
            window.history.replaceState({}, '', url);
        },
        confirmDelete(title, action) {
            this.deleteTarget = { title, action };
        },
        runDelete() {
            this.$refs.deleteForm.action = this.deleteTarget.action;
            this.$refs.deleteForm.submit();
        },
        // Dipanggil Alpine saat elemen komponen dilepas dari halaman.
        destroy() {
            clearInterval(this.intervalId);
            document.removeEventListener('edumind:prepare-cache', this.handlePrepareCache);
        },
    };
}
