/*
 * Perilaku halaman WhatsApp CS (inbox & panel percakapan).
 *
 * - Polling: memuat ulang halaman ini sendiri lalu mengganti container yang
 *   dirender server (#wa-conversation-list, #wa-thread, #wa-thread-header),
 *   sehingga markup tetap satu sumber (Blade) dan data tetap berasal dari DB.
 * - Aksi tulis: memakai API JSON backend Agent 1 (/admin/whatsapp/api/*).
 */
export function whatsappInbox(config = {}) {
    return {
        refreshUrl: config.refreshUrl ?? window.location.href,
        conversationId: config.conversationId ?? null,
        interval: Number(config.interval ?? 10000),
        windowOpen: config.windowOpen !== false,
        routes: config.routes ?? {},
        maxLength: Number(config.maxLength ?? 4096),
        draft: '',
        sending: false,
        syncing: false,
        lastSyncedAt: config.initialSyncedAt ?? null,
        error: '',
        online: true,
        timer: null,
        nearBottom: true,
        pendingAction: null,

        init() {
            this.$nextTick(() => {
                this.scrollToBottom(false);
                this.syncLastUpdated();
            });

            this.schedule();

            // Disimpan agar bisa dilepas saat halaman ditinggalkan; listener
            // anonim akan menumpuk di setiap kunjungan Turbo.
            this.handleVisibilityChange = () => {
                if (!document.hidden) {
                    this.refresh();
                }
            };

            document.addEventListener('visibilitychange', this.handleVisibilityChange);
        },

        destroy() {
            clearTimeout(this.timer);
            document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        },

        schedule() {
            clearTimeout(this.timer);

            if (this.interval > 0) {
                this.timer = setTimeout(() => this.refresh(), this.interval);
            }
        },

        async refresh() {
            if (this.syncing || document.hidden) {
                return this.schedule();
            }

            this.syncing = true;

            try {
                const response = await fetch(this.refreshUrl, {
                    headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store',
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error('Permintaan gagal dengan status ' + response.status);
                }

                const html = await response.text();
                const fresh = new DOMParser().parseFromString(html, 'text/html');

                this.replaceSection('wa-conversation-list', fresh);
                this.replaceSection('wa-thread-header', fresh);

                const thread = document.getElementById('wa-thread');
                const freshThread = fresh.getElementById('wa-thread');
                const stick = this.nearBottom;

                if (thread && freshThread && thread.innerHTML !== freshThread.innerHTML) {
                    thread.innerHTML = freshThread.innerHTML;

                    if (stick) {
                        this.$nextTick(() => this.scrollToBottom(false));
                    }
                }

                window.EduMindIcons?.refresh();

                this.error = '';
                this.online = true;
                this.lastSyncedAt = new Date().toISOString();
                this.syncLastUpdated();
            } catch (error) {
                this.error = 'Tidak dapat memperbarui percakapan. Data terakhir yang dimuat tetap ditampilkan.';
                this.online = false;
            } finally {
                this.syncing = false;
                this.schedule();
            }
        },

        replaceSection(id, fresh) {
            const current = document.getElementById(id);
            const incoming = fresh.getElementById(id);

            if (!current || !incoming || current.innerHTML === incoming.innerHTML) {
                return;
            }

            const scroller = current.closest('[data-scroll-region]');
            const offset = scroller?.scrollTop ?? 0;

            current.innerHTML = incoming.innerHTML;

            if (scroller) {
                scroller.scrollTop = offset;
            }
        },

        syncLastUpdated() {
            const target = document.getElementById('wa-last-synced');

            if (!target || !this.lastSyncedAt) {
                return;
            }

            const date = new Date(this.lastSyncedAt);
            target.textContent = Number.isNaN(date.getTime())
                ? ''
                : date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        scrollToBottom(smooth = true) {
            const thread = this.$refs.thread ?? document.getElementById('wa-thread');

            if (!thread) {
                return;
            }

            thread.scrollTo({
                top: thread.scrollHeight,
                behavior: smooth ? 'smooth' : 'auto',
            });

            this.nearBottom = true;
        },

        onThreadScroll() {
            const thread = this.$refs.thread ?? document.getElementById('wa-thread');

            if (!thread) {
                return;
            }

            this.nearBottom = thread.scrollHeight - thread.scrollTop - thread.clientHeight < 80;
        },

        async send() {
            const body = this.draft.trim();

            if (body === '' || this.sending || !this.routes.reply) {
                return;
            }

            this.sending = true;
            this.error = '';

            try {
                const response = await this.request(this.routes.reply, 'POST', { body });
                const data = await this.json(response);

                if (!response.ok) {
                    const failure = new Error(data?.message ?? 'Pesan belum bisa dikirim.');
                    failure.code = data?.code ?? null;

                    throw failure;
                }

                const sent = data?.data ?? [];
                const failed = sent.find((message) => message?.status === 'failed');
                const delivered = sent.length > 0 && sent.every((message) => ['sent', 'delivered', 'read'].includes(message?.status));

                this.draft = '';

                if (failed) {
                    this.error = 'Pesan tersimpan di dashboard, tetapi WhatsApp menolak pengiriman (kode ' + (failed.error_code || 'tidak diketahui') + '). Periksa token/kredensial WhatsApp Business.';
                    this.notify('Pesan GAGAL terkirim ke WhatsApp. Periksa token WhatsApp Business.');
                } else {
                    this.notify(delivered ? 'Pesan terkirim ke pelanggan.' : 'Pesan masuk antrean pengiriman.');
                }

                await this.refresh();
                this.$nextTick(() => this.scrollToBottom(true));
            } catch (error) {
                this.error = error.message || 'Pesan gagal dikirim. Periksa koneksi lalu coba lagi.';

                // Notifikasi khusus jika pesan gagal terkirim ke WhatsApp
                if (error.code === 'window_expired') {
                    this.windowOpen = false;
                } else if (error.code === 'whatsapp_unavailable') {
                    this.notify('WhatsApp menolak kredensial. Perbarui token WhatsApp Business lalu coba lagi.');
                } else if (error.message.includes('WhatsApp') || error.message.includes('200') || error.message.includes('WhatsApp API')) {
                    this.notify('Pesan tersimpan di dashboard, tetapi GAGAL terkirim ke WhatsApp. Periksa konfigurasi WhatsApp Business.');
                }
            } finally {
                this.sending = false;
            }
        },

        async runAction(action) {
            const requests = {
                takeover: [this.routes.mode, 'PATCH', { mode: 'admin' }],
                reactivate: [this.routes.mode, 'PATCH', { mode: 'ai' }],
                close: [this.routes.status, 'PATCH', { status: 'selesai' }],
            };

            const request = requests[action];

            if (!request || request[0] === undefined || this.pendingAction) {
                return;
            }

            this.pendingAction = action;
            this.error = '';

            try {
                const response = await this.request(request[0], request[1], request[2]);
                const data = await this.json(response);

                if (!response.ok) {
                    const failure = new Error(data?.message ?? 'Aksi gagal diproses.');
                    failure.code = data?.code ?? null;

                    throw failure;
                }

                this.notify(
                    action === 'takeover'
                        ? 'Percakapan diambil alih. AI berhenti membalas.'
                        : (action === 'reactivate'
                            ? 'AI kembali aktif pada percakapan ini.'
                            : 'Percakapan ditandai selesai.')
                );

                await this.refresh();
            } catch (error) {
                this.error = error.message || 'Aksi gagal diproses. Coba lagi sebentar.';
            } finally {
                this.pendingAction = null;
            }
        },

        request(url, method, payload) {
            return fetch(url, {
                method,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken(),
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload),
            });
        },

        async json(response) {
            try {
                return await response.json();
            } catch (error) {
                return null;
            }
        },

        notify(message) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { message } }));
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        },

        get canSend() {
            return this.windowOpen && this.draft.trim().length > 0 && !this.sending;
        },
    };
}
