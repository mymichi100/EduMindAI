/*
 * Chatbot publik EduMindAI untuk halaman Login dan Register.
 * Riwayat disimpan sementara di sessionStorage; tidak ada data yang masuk ke DB.
 */
let messageCounter = 0;

const nextMessageId = () => `guest-${Date.now()}-${messageCounter++}`;

const currentTime = () => {
    try {
        return new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
        });
    } catch (error) {
        return '';
    }
};

export function guestAssistant(config = {}) {
    return {
        open: false,
        messages: [],
        input: '',
        sending: false,
        error: '',
        failedMessage: '',
        welcome: config.welcome ?? '',
        quickQuestions: config.quickQuestions ?? [],
        routes: config.routes ?? {},
        strings: config.strings ?? {},
        maxLength: config.maxLength ?? 1000,
        storageKey: config.storageKey ?? 'edumind.guest-assistant.v1',

        init() {
            this.restore();

            if (this.messages.length === 0) {
                this.resetMessages();
            } else if (this.messages[0]?.welcome) {
                this.messages[0].content = this.welcome;
            }
        },

        get hasUserMessage() {
            return this.messages.some((message) => message.role === 'user');
        },

        get canSend() {
            return this.input.trim().length > 0 && !this.sending;
        },

        t(key, fallback) {
            return this.strings[key] || fallback;
        },

        resetMessages() {
            this.messages = [{
                id: 'welcome',
                role: 'assistant',
                content: this.welcome,
                time: currentTime(),
                welcome: true,
            }];

            this.persist();
        },

        restore() {
            try {
                const raw = sessionStorage.getItem(this.storageKey);

                if (!raw) {
                    return;
                }

                const parsed = JSON.parse(raw);

                if (!Array.isArray(parsed)) {
                    return;
                }

                this.messages = parsed
                    .filter((message) => message
                        && ['user', 'assistant'].includes(message.role)
                        && typeof message.content === 'string')
                    .slice(-40)
                    .map((message) => ({
                        id: typeof message.id === 'string' ? message.id : nextMessageId(),
                        role: message.role,
                        content: message.content.slice(0, 4000),
                        time: typeof message.time === 'string' ? message.time : currentTime(),
                        welcome: Boolean(message.welcome),
                    }));
            } catch (error) {
                this.messages = [];
            }
        },

        persist() {
            try {
                sessionStorage.setItem(this.storageKey, JSON.stringify(this.messages.slice(-40)));
            } catch (error) {
                // Chat tetap berjalan di memori meski storage diblokir browser.
            }
        },

        historyPayload() {
            return this.messages
                .filter((message) => !message.welcome && ['user', 'assistant'].includes(message.role))
                .slice(-10)
                .map((message) => ({
                    role: message.role,
                    content: message.content.slice(0, 4000),
                }));
        },

        openChat() {
            this.open = true;

            this.$nextTick(() => {
                this.scrollToBottom(false);
                this.autosize();
                this.focusInput();
                this.refreshIcons();
            });
        },

        closeChat() {
            this.open = false;

            this.$nextTick(() => {
                this.$refs.launcher?.focus({ preventScroll: true });
            });
        },

        ask(question) {
            if (this.sending) {
                return;
            }

            this.input = question;
            this.send();
        },

        async send() {
            if (!this.canSend) {
                return;
            }

            const text = this.input.trim();

            if (text.length > this.maxLength) {
                this.error = this.t('tooLong', `Pertanyaan terlalu panjang. Maksimal ${this.maxLength} karakter.`);
                return;
            }

            const history = this.historyPayload();

            this.messages.push({
                id: nextMessageId(),
                role: 'user',
                content: text,
                time: currentTime(),
            });

            this.input = '';
            this.error = '';
            this.failedMessage = text;
            this.sending = true;
            this.persist();

            this.$nextTick(() => {
                this.resetInputHeight();
                this.scrollToBottom(true);
                this.refreshIcons();
            });

            try {
                const reply = await this.request(text, history);

                this.messages.push({
                    id: nextMessageId(),
                    role: 'assistant',
                    content: reply,
                    time: currentTime(),
                });

                this.failedMessage = '';
            } catch (error) {
                this.error = this.errorMessage(error);
            } finally {
                this.sending = false;
                this.persist();

                this.$nextTick(() => {
                    this.scrollToBottom(true);
                    this.refreshIcons();
                    this.focusInput();
                });
            }
        },

        async request(message, history) {
            const response = await fetch(this.routes.send, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken(),
                },
                body: JSON.stringify({ message, history }),
            });

            let data = {};

            try {
                data = await response.json();
            } catch (error) {
                data = {};
            }

            if (!response.ok) {
                const requestError = new Error(data.message || 'request-failed');

                requestError.status = response.status;
                requestError.serverMessage = data.message;

                throw requestError;
            }

            if (typeof data.reply !== 'string' || data.reply.trim() === '') {
                const requestError = new Error('empty-reply');

                requestError.status = 500;

                throw requestError;
            }

            return data.reply.trim();
        },

        errorMessage(error) {
            if (error.status === 429) {
                return this.t('rateLimit', 'Terlalu banyak pertanyaan dalam waktu singkat. Tunggu sebentar lalu coba lagi.');
            }

            if (error.status === 422) {
                return error.serverMessage || this.t('invalid', 'Pertanyaan tidak valid. Periksa kembali lalu coba lagi.');
            }

            if (error.status === 419) {
                return this.t('session', 'Sesi halaman sudah berakhir. Muat ulang halaman lalu coba lagi.');
            }

            if (error.status === 503) {
                return this.t('unavailable', 'Asisten AI sedang sibuk atau tidak tersedia. Coba lagi beberapa saat lagi.');
            }

            return this.t('network', 'Koneksi ke asisten AI gagal. Periksa internetmu lalu coba lagi.');
        },

        retry() {
            if (this.sending || this.failedMessage === '') {
                return;
            }

            const last = this.messages[this.messages.length - 1];

            if (last && last.role === 'user' && last.content === this.failedMessage) {
                this.messages.pop();
            }

            this.input = this.failedMessage;
            this.failedMessage = '';
            this.error = '';

            this.$nextTick(() => this.send());
        },

        clearChat() {
            this.error = '';
            this.failedMessage = '';
            this.input = '';
            this.resetMessages();

            this.$nextTick(() => {
                this.resetInputHeight();
                this.scrollToBottom(false);
                this.refreshIcons();
                this.focusInput();
            });
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        },

        scrollToBottom(smooth = true) {
            const scroller = this.$refs.scroller;

            if (!scroller) {
                return;
            }

            scroller.scrollTo({
                top: scroller.scrollHeight,
                behavior: smooth ? 'smooth' : 'auto',
            });
        },

        autosize() {
            const input = this.$refs.input;

            if (!input) {
                return;
            }

            input.style.height = 'auto';
            input.style.height = `${Math.min(input.scrollHeight, 96)}px`;
        },

        resetInputHeight() {
            if (this.$refs.input) {
                this.$refs.input.style.height = '';
            }
        },

        focusInput() {
            try {
                this.$refs.input?.focus({ preventScroll: true });
            } catch (error) {
                // Fokus opsional; chat tetap bisa dipakai lewat klik.
            }
        },

        refreshIcons() {
            window.EduMindIcons?.refresh?.();
        },
    };
}
