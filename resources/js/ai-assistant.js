/*
 * State dan perilaku halaman AI Assistant EduMindAI.
 * Markdown library dimuat dinamis agar hanya halaman chat yang mengunduhnya.
 */
export function aiAssistant(config = {}) {
    return {
        conversations: config.conversations ?? [],
        activeId: config.activeConversation?.id ?? null,
        activeTitle: config.activeConversation?.title ?? '',
        messages: [],
        input: '',
        sending: false,
        regenerating: false,
        loadingConversation: false,
        error: '',
        retryable: false,
        streamingId: null,
        streamStarted: false,
        streamTimer: null,
        controller: null,
        atBottom: true,
        copiedId: null,
        historyOpen: false,
        deleteTarget: null,
        deleting: false,
        aiConfigured: Boolean(config.aiConfigured),
        maxLength: config.maxLength ?? 4000,
        routes: config.routes ?? {},
        suggestions: config.suggestions ?? [],
        libs: null,

        init() {
            const initial = (config.initialMessages ?? []).map((message) => ({ ...message, html: '' }));
            this.messages = initial.map((message) => this.decorate(message));
            this.loadMarkdown();
            this.$nextTick(() => {
                // Tanpa riwayat, mulai dari atas agar sambutan tidak terpotong di layar kecil.
                if (this.messages.length > 0) {
                    this.scrollToBottom(false);
                }
                this.refreshIcons();
            });

            // Tutup panel riwayat dan hentikan jawaban yang masih streaming
            // sebelum halaman disimpan sebagai snapshot Turbo.
            this.handlePrepareCache = () => {
                this.historyOpen = false;
                this.deleteTarget = null;
                this.copiedId = null;
                this.controller?.abort();
                this.clearStreamTimer();
            };

            document.addEventListener('edumind:prepare-cache', this.handlePrepareCache);
        },

        // Dipanggil Alpine saat halaman ditinggalkan.
        destroy() {
            this.controller?.abort();
            this.clearStreamTimer();
            document.removeEventListener('edumind:prepare-cache', this.handlePrepareCache);
        },

        async loadMarkdown() {
            try {
                const [markedModule, purifyModule] = await Promise.all([
                    import('marked'),
                    import('dompurify'),
                ]);
                const marked = markedModule.marked ?? markedModule.default;
                const DOMPurify = purifyModule.default ?? purifyModule;

                marked.setOptions({ gfm: true, breaks: true });
                this.libs = { marked, DOMPurify };
                this.messages = this.messages.map((message) => this.decorate(message));
            } catch (error) {
                // Teks biasa tetap terbaca meski library markdown gagal dimuat.
                this.libs = null;
            }
        },

        decorate(message) {
            return {
                ...message,
                html: message.role === 'assistant' ? this.renderMarkdown(message.content) : '',
            };
        },

        renderMarkdown(content) {
            if (!content) {
                return '';
            }

            if (!this.libs) {
                return this.escapeHtml(content).replace(/\r?\n/g, '<br>');
            }

            const { marked, DOMPurify } = this.libs;
            const clean = DOMPurify.sanitize(marked.parse(content), {
                USE_PROFILES: { html: true },
                FORBID_TAGS: ['style', 'form', 'input', 'button', 'textarea', 'select'],
                FORBID_ATTR: ['style', 'onerror', 'onclick'],
            });

            // Semua tautan dibuka di tab baru tanpa memberi akses ke halaman ini.
            const template = document.createElement('template');
            template.innerHTML = clean;
            template.content.querySelectorAll('a[href]').forEach((link) => {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener noreferrer nofollow');
            });

            return template.innerHTML;
        },

        escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },

        headers(json = false) {
            const headers = { Accept: 'application/json' };
            const token = document.querySelector('meta[name="csrf-token"]')?.content;

            if (token) {
                headers['X-CSRF-TOKEN'] = token;
            }

            if (json) {
                headers['Content-Type'] = 'application/json';
            }

            return headers;
        },

        get lastAssistantId() {
            for (let index = this.messages.length - 1; index >= 0; index -= 1) {
                if (this.messages[index].role === 'assistant') {
                    return this.messages[index].id;
                }
            }

            return null;
        },

        get canSend() {
            return this.input.trim().length > 0 && !this.sending && !this.regenerating;
        },

        get overLimit() {
            return this.input.length > this.maxLength;
        },

        conversationUrl(id) {
            return this.routes.show.replace('__ID__', id);
        },

        updateUrl() {
            const url = this.activeId
                ? `${this.routes.page}?conversation=${this.activeId}`
                : this.routes.page;

            window.history.replaceState({}, '', url);
        },

        mergeConversation(conversation) {
            if (!conversation) {
                return;
            }

            this.conversations = [conversation, ...this.conversations.filter((item) => item.id !== conversation.id)];
        },

        async openConversation(id) {
            this.historyOpen = false;

            if (this.sending || this.regenerating || this.loadingConversation || this.activeId === id) {
                return;
            }

            this.loadingConversation = true;
            this.error = '';
            this.retryable = false;

            try {
                const response = await fetch(this.conversationUrl(id), { headers: this.headers() });

                if (!response.ok) {
                    throw new Error('load-failed');
                }

                const data = await response.json();

                this.activeId = data.conversation.id;
                this.activeTitle = data.conversation.title;
                this.mergeConversation(data.conversation);
                this.messages = (data.messages ?? []).map((message) => this.decorate({ ...message, html: '' }));
                this.updateUrl();
                this.$nextTick(() => {
                    this.scrollToBottom(false);
                    this.refreshIcons();
                });
            } catch (error) {
                this.error = 'Percakapan gagal dimuat. Periksa koneksimu lalu coba lagi.';
            } finally {
                this.loadingConversation = false;
            }
        },

        newChat() {
            if (this.sending || this.regenerating) {
                return;
            }

            this.activeId = null;
            this.activeTitle = '';
            this.messages = [];
            this.error = '';
            this.retryable = false;
            this.historyOpen = false;
            this.input = '';
            this.updateUrl();
            this.$nextTick(() => {
                this.resetInputHeight();
                this.$refs.input?.focus();
                this.scrollToBottom(false);
            });
        },

        useSuggestion(prompt) {
            this.input = prompt;
            this.$nextTick(() => {
                this.autosize();
                this.$refs.input?.focus();
            });
        },

        async send() {
            if (!this.canSend) {
                return;
            }

            const text = this.input.trim();

            if (this.overLimit) {
                this.error = `Pesan terlalu panjang. Maksimal ${this.maxLength.toLocaleString('id-ID')} karakter.`;
                return;
            }

            if (!this.aiConfigured) {
                this.error = 'Fitur AI belum dikonfigurasi. Admin perlu mengisi GEMINI_API_KEY terlebih dahulu.';
                return;
            }

            const stickToBottom = this.atBottom;
            const outgoing = this.optimisticMessage(text);

            this.messages.push(outgoing);
            this.input = '';
            this.error = '';
            this.retryable = false;
            this.sending = true;
            this.streamStarted = false;
            this.streamingId = null;
            this.controller = new AbortController();
            this.$nextTick(() => {
                this.resetInputHeight();
                if (stickToBottom) {
                    this.scrollToBottom(true);
                }
                this.refreshIcons();
            });

            try {
                if (this.routes.stream && typeof ReadableStream !== 'undefined') {
                    await this.sendStream(outgoing, text, stickToBottom);
                } else {
                    await this.sendJson(outgoing, text, stickToBottom);
                }
            } catch (error) {
                this.cleanupStreamPlaceholder();

                if (error?.name === 'AbortError') {
                    this.error = 'Jawaban dihentikan. Tekan Coba lagi untuk meminta jawaban baru.';
                    this.retryable = Boolean(this.activeId);
                } else {
                    this.error = 'Koneksi ke server terputus. Muat ulang halaman untuk memeriksa apakah pesanmu sudah tersimpan.';
                }
            } finally {
                this.clearStreamTimer();
                this.sending = false;
                this.streamStarted = false;
                this.streamingId = null;
                this.controller = null;
                this.$nextTick(() => this.refreshIcons());
            }
        },

        async sendJson(outgoing, text, stickToBottom) {
            const response = await fetch(this.routes.send, {
                method: 'POST',
                headers: this.headers(true),
                body: JSON.stringify({ conversation_id: this.activeId, message: text }),
                signal: this.controller?.signal,
            });
            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                this.handleSendFailure(response.status, data, outgoing, text);
                return;
            }

            this.activeId = data.conversation.id;
            this.activeTitle = data.conversation.title;
            this.mergeConversation(data.conversation);
            this.replaceMessage(outgoing.id, data.user_message);
            this.messages.push(this.decorate({ ...data.assistant_message, html: '' }));
            this.updateUrl();

            if (stickToBottom || this.atBottom) {
                this.$nextTick(() => this.scrollToBottom(true));
            }
        },

        async sendStream(outgoing, text, stickToBottom) {
            const response = await fetch(this.routes.stream, {
                method: 'POST',
                headers: { ...this.headers(true), Accept: 'application/json, text/event-stream' },
                body: JSON.stringify({ conversation_id: this.activeId, message: text }),
                signal: this.controller?.signal,
            });

            if (!response.ok) {
                const data = await response.json().catch(() => ({}));
                this.handleSendFailure(response.status, data, outgoing, text);
                return;
            }

            if (!response.body) {
                throw new Error('stream-unavailable');
            }

            const reader = response.body.getReader();
            const decoder = new TextDecoder('utf-8');
            let buffer = '';
            let finished = false;
            let failed = null;

            while (!finished && !failed) {
                const { value, done } = await reader.read();

                if (done) {
                    break;
                }

                buffer += decoder.decode(value, { stream: true });

                let match;

                while ((match = buffer.match(/\r?\n\r?\n/))) {
                    const frame = buffer.slice(0, match.index);
                    buffer = buffer.slice(match.index + match[0].length);
                    const event = this.parseSseFrame(frame);

                    if (!event) {
                        continue;
                    }

                    const payload = event.data ?? {};

                    if (event.name === 'meta') {
                        this.handleStreamMeta(payload, outgoing);
                    } else if (event.name === 'delta') {
                        this.handleStreamDelta(payload.text ?? '');
                    } else if (event.name === 'done') {
                        this.handleStreamDone(payload, stickToBottom);
                        finished = true;
                        break;
                    } else if (event.name === 'error') {
                        failed = payload;
                        break;
                    }
                }
            }

            if (failed) {
                this.cleanupStreamPlaceholder();
                this.activeId = failed.conversation?.id ?? this.activeId;
                this.activeTitle = failed.conversation?.title ?? this.activeTitle;
                this.mergeConversation(failed.conversation);
                this.replaceMessage(outgoing.id, failed.user_message ?? outgoing);
                this.error = failed.message || 'Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.';
                this.retryable = Boolean(failed.retryable);
                this.updateUrl();
                return;
            }

            if (!finished) {
                this.cleanupStreamPlaceholder();
                this.error = 'Koneksi ke Mindy terputus sebelum jawaban selesai. Tekan Coba lagi untuk meminta jawaban baru.';
                this.retryable = Boolean(this.activeId);
                return;
            }

            reader.cancel().catch(() => {});
        },

        parseSseFrame(frame) {
            if (!frame || !frame.trim()) {
                return null;
            }

            let name = 'message';
            const dataLines = [];

            for (const line of frame.split(/\r?\n/)) {
                if (line.startsWith('event:')) {
                    name = line.slice(6).trim();
                } else if (line.startsWith('data:')) {
                    dataLines.push(line.slice(5).trim());
                }
            }

            try {
                return { name, data: JSON.parse(dataLines.join('\n') || '{}') };
            } catch (error) {
                return null;
            }
        },

        handleStreamMeta(payload, outgoing) {
            if (payload.conversation) {
                this.activeId = payload.conversation.id;
                this.activeTitle = payload.conversation.title;
                this.mergeConversation(payload.conversation);
                this.updateUrl();
            }

            if (payload.user_message) {
                this.replaceMessage(outgoing.id, payload.user_message);
            }
        },

        handleStreamDelta(chunk) {
            if (!chunk) {
                return;
            }

            this.ensureStreamPlaceholder();
            const message = this.messages.find((item) => item.id === this.streamingId);

            if (!message) {
                return;
            }

            message.content += chunk;
            this.streamStarted = true;
            this.scheduleStreamRender();
        },

        handleStreamDone(payload, stickToBottom) {
            this.clearStreamTimer();

            if (this.streamingId !== null) {
                const message = this.messages.find((item) => item.id === this.streamingId);

                if (message) {
                    message.html = this.renderMarkdown(message.content);
                }
            }

            if (payload.conversation) {
                this.activeId = payload.conversation.id;
                this.activeTitle = payload.conversation.title;
                this.mergeConversation(payload.conversation);
                this.updateUrl();
            }

            if (payload.assistant_message) {
                const finalMessage = this.decorate({ ...payload.assistant_message, html: '' });
                const index = this.messages.findIndex((item) => item.id === this.streamingId);

                if (index >= 0) {
                    this.messages.splice(index, 1, finalMessage);
                } else {
                    this.messages.push(finalMessage);
                }
            }

            this.streamingId = null;

            if (stickToBottom || this.atBottom) {
                this.$nextTick(() => this.scrollToBottom(true));
            }
        },

        ensureStreamPlaceholder() {
            if (this.streamingId !== null) {
                return;
            }

            const placeholder = {
                id: `stream-${Date.now()}`,
                role: 'assistant',
                content: '',
                time: this.clock(),
                html: '',
            };

            this.streamingId = placeholder.id;
            this.messages.push(placeholder);

            this.$nextTick(() => {
                if (this.atBottom) {
                    this.scrollToBottom(false);
                }
                this.refreshIcons();
            });
        },

        scheduleStreamRender() {
            if (this.streamTimer) {
                return;
            }

            this.streamTimer = window.setTimeout(() => {
                this.streamTimer = null;
                this.renderStreamMessage();
            }, 60);
        },

        renderStreamMessage() {
            if (this.streamingId === null) {
                return;
            }

            const message = this.messages.find((item) => item.id === this.streamingId);

            if (!message) {
                return;
            }

            message.html = this.renderMarkdown(message.content);

            if (this.atBottom) {
                this.scrollToBottom(false);
            }
        },

        clearStreamTimer() {
            if (this.streamTimer) {
                window.clearTimeout(this.streamTimer);
                this.streamTimer = null;
            }
        },

        cleanupStreamPlaceholder() {
            this.clearStreamTimer();

            if (this.streamingId !== null) {
                this.messages = this.messages.filter((item) => item.id !== this.streamingId);
                this.streamingId = null;
            }

            this.streamStarted = false;
        },

        cancel() {
            if (!this.sending && !this.regenerating) {
                return;
            }

            this.controller?.abort();
        },

        handleSendFailure(status, data, outgoing, text) {
            if (status === 503 && data.conversation) {
                // Pesan pengguna sudah tersimpan di server; tampilkan error jujur,
                // bukan jawaban AI palsu, dan izinkan mencoba lagi.
                this.activeId = data.conversation.id;
                this.activeTitle = data.conversation.title;
                this.mergeConversation(data.conversation);
                this.replaceMessage(outgoing.id, data.user_message ?? outgoing);
                this.error = data.message || 'Layanan AI sedang bermasalah. Coba lagi beberapa saat lagi.';
                this.retryable = Boolean(data.retryable);
                this.updateUrl();
                return;
            }

            if (status === 422) {
                this.messages = this.messages.filter((message) => message.id !== outgoing.id);
                this.input = text;
                this.error = data.errors?.message?.[0] ?? data.message ?? 'Pesan tidak valid.';
                return;
            }

            this.messages = this.messages.filter((message) => message.id !== outgoing.id);
            this.input = text;
            this.error = data.message || 'Pesan gagal dikirim. Coba lagi beberapa saat lagi.';
        },

        optimisticMessage(text) {
            return {
                id: `tmp-${Date.now()}`,
                role: 'user',
                content: text,
                time: this.clock(),
                html: '',
            };
        },

        replaceMessage(id, message) {
            this.messages = this.messages.map((item) => (item.id === id ? this.decorate({ ...message, html: '' }) : item));
        },

        async regenerate() {
            if (!this.activeId || this.sending || this.regenerating) {
                return;
            }

            const stickToBottom = this.atBottom;

            this.error = '';
            this.retryable = false;
            this.regenerating = true;
            this.controller = new AbortController();
            this.$nextTick(() => this.scrollToBottom(true));

            try {
                const response = await fetch(this.routes.regenerate.replace('__ID__', this.activeId), {
                    method: 'POST',
                    headers: this.headers(true),
                    signal: this.controller.signal,
                });
                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    this.error = data.message || 'Jawaban gagal dibuat ulang. Coba lagi beberapa saat lagi.';
                    this.retryable = response.status === 503;
                    return;
                }

                const lastIndex = this.messages.length - 1;

                if (lastIndex >= 0 && this.messages[lastIndex].role === 'assistant') {
                    this.messages.pop();
                }

                this.messages.push(this.decorate({ ...data.assistant_message, html: '' }));
                this.mergeConversation(data.conversation);

                if (stickToBottom) {
                    this.$nextTick(() => this.scrollToBottom(true));
                }
            } catch (error) {
                if (error?.name === 'AbortError') {
                    this.error = 'Pembuatan ulang jawaban dihentikan. Tekan Coba lagi untuk meminta jawaban baru.';
                    this.retryable = Boolean(this.activeId);
                } else {
                    this.error = 'Koneksi ke server terputus. Coba lagi beberapa saat lagi.';
                }
            } finally {
                this.regenerating = false;
                this.controller = null;
                this.$nextTick(() => this.refreshIcons());
            }
        },

        retry() {
            if (this.activeId) {
                this.regenerate();
            }
        },

        askDelete(id) {
            this.deleteTarget = id;
        },

        cancelDelete() {
            if (!this.deleting) {
                this.deleteTarget = null;
            }
        },

        async confirmDelete() {
            const id = this.deleteTarget;

            if (!id || this.deleting) {
                return;
            }

            this.deleting = true;

            try {
                const response = await fetch(this.routes.destroy.replace('__ID__', id), {
                    method: 'DELETE',
                    headers: this.headers(true),
                });

                if (!response.ok) {
                    throw new Error('delete-failed');
                }

                this.conversations = this.conversations.filter((conversation) => conversation.id !== id);

                if (this.activeId === id) {
                    this.newChat();
                }

                this.deleteTarget = null;
                this.$dispatch('toast', { message: 'Percakapan berhasil dihapus.' });
                this.$nextTick(() => this.refreshIcons());
            } catch (error) {
                this.$dispatch('toast', { message: 'Percakapan gagal dihapus. Coba lagi.' });
            } finally {
                this.deleting = false;
            }
        },

        async copy(message) {
            try {
                await navigator.clipboard.writeText(message.content);
                this.copiedId = message.id;
                window.setTimeout(() => {
                    if (this.copiedId === message.id) {
                        this.copiedId = null;
                    }
                }, 1800);
            } catch (error) {
                this.$dispatch('toast', { message: 'Gagal menyalin otomatis. Pilih dan salin teks secara manual.' });
            }
        },

        onKeydown(event) {
            if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                event.preventDefault();
                this.send();
            }
        },

        autosize() {
            const element = this.$refs.input;

            if (!element) {
                return;
            }

            element.style.height = 'auto';
            element.style.height = `${Math.min(element.scrollHeight, 168)}px`;
        },

        resetInputHeight() {
            const element = this.$refs.input;

            if (element) {
                element.style.height = 'auto';
            }
        },

        onScroll() {
            const element = this.$refs.scroller;

            if (!element) {
                return;
            }

            this.atBottom = element.scrollHeight - element.scrollTop - element.clientHeight < 96;
        },

        scrollToBottom(smooth = true) {
            const element = this.$refs.scroller;

            if (!element) {
                return;
            }

            element.scrollTo({ top: element.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
            this.atBottom = true;
        },

        clock() {
            const date = new Date();
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');

            return `${hours}:${minutes}`;
        },

        refreshIcons() {
            window.EduMindIcons?.refresh?.();
        },
    };
}
