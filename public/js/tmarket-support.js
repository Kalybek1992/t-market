(() => {
    const root = document.querySelector('[data-support-chat]');
    if (!root || root.dataset.supportInitialized === 'true') return;
    root.dataset.supportInitialized = 'true';

    const form = root.querySelector('[data-chat-form]');
    const messageList = root.querySelector('[data-message-list]');
    const textarea = form?.querySelector('textarea[name="message"]');
    const fileInput = form?.querySelector('[data-attachment-input]');
    const fileName = form?.querySelector('[data-file-name]');
    const replyInput = form?.querySelector('[data-reply-input]');
    const replyPanel = form?.querySelector('[data-replying]');
    const errorText = form?.querySelector('[data-chat-error]');
    const emojiPicker = form?.querySelector('[data-emoji-picker]');
    const operatorMode = root.dataset.mode === 'operator';
    const inboxList = root.querySelector('[data-inbox-list]');
    const inboxMoreButton = root.querySelector('[data-inbox-more]');
    let latestMessageId = Number(root.dataset.latestMessageId || 0);
    let refreshingInbox = false;
    let realtimeConnected = false;
    let lastPollAt = 0;
    let lastInboxRefreshAt = 0;

    const setBadgeCount = (selector, count) => {
        const safeCount = Math.max(0, Number(count) || 0);
        root.ownerDocument.querySelectorAll(selector).forEach((badge) => {
            badge.textContent = String(safeCount);
            badge.classList.toggle('active', safeCount > 0);
            if (badge.hasAttribute('hidden') || badge.closest('[data-cabinet-badge]')) {
                badge.hidden = safeCount === 0;
            }
        });
    };

    const seenConversationIds = new Set(
        Array.from(inboxList?.querySelectorAll('[data-conversation-id]') || [])
            .map((thread) => Number(thread.dataset.conversationId))
            .filter((id) => id > 0)
    );
    const topicLabels = {
        order: 'Заказ',
        delivery: 'Доставка',
        return: 'Возврат товара',
        product: 'Товар',
        other: 'Другой вопрос'
    };

    const buildConversation = (item) => {
        const id = Number(item?.id || 0);
        if (!inboxList || !inboxMoreButton || id < 1 || seenConversationIds.has(id)) return;
        seenConversationIds.add(id);

        const topic = topicLabels[item.topic] || 'Обращение';
        const currentId = Number(root.dataset.conversationId || 0);
        const isCurrent = id === currentId;
        const thread = document.createElement('a');
        thread.className = `tm-support-thread${isCurrent ? ' is-active' : ''}${item.status === 'closed' ? ' is-closed' : ''}`;
        thread.href = operatorMode ? `/seller/support/${id}` : `/support?conversation=${id}`;
        thread.dataset.conversationId = String(id);
        if (isCurrent) thread.setAttribute('aria-current', 'page');

        const avatar = document.createElement('span');
        avatar.className = 'tm-support-thread__avatar';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.textContent = operatorMode ? (String(item.customer_name || 'П').trim().charAt(0) || 'П') : 'T';

        const content = document.createElement('span');
        content.className = 'tm-support-thread__content';
        const line = document.createElement('span');
        line.className = 'tm-support-thread__line';
        const title = document.createElement('strong');
        title.textContent = operatorMode ? (item.customer_name || 'Покупатель') : topic;
        const date = document.createElement('small');
        date.textContent = item.date_label || '';
        line.append(title, date);

        const subject = document.createElement('span');
        subject.className = 'tm-support-thread__subject';
        subject.textContent = item.subject || topic;
        const snippet = document.createElement('span');
        snippet.className = 'tm-support-thread__snippet';
        let preview = String(item.last_body || '').trim();
        if (!preview && item.last_attachment) preview = `📎 ${item.last_attachment}`;
        if (!preview) preview = 'Начните переписку';
        snippet.textContent = preview.length > 54 ? `${preview.slice(0, 53)}…` : preview;
        content.append(line, subject, snippet);
        thread.append(avatar, content);

        const unreadCount = Number(item.unread_count || 0);
        if (unreadCount > 0 && !isCurrent) {
            const unread = document.createElement('span');
            unread.className = 'tm-support-thread__unread';
            unread.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            thread.append(unread);
        } else if (item.status === 'open') {
            const state = document.createElement('i');
            state.className = 'tm-support-thread__state';
            state.title = 'Открыто';
            state.setAttribute('aria-label', 'Открыто');
            thread.append(state);
        } else {
            thread.append(document.createElement('span'));
        }

        inboxList.insertBefore(thread, inboxMoreButton);
    };

    const syncConversation = (item) => {
        const id = Number(item?.id || 0);
        if (!inboxList || id < 1) return;
        let thread = Array.from(inboxList.querySelectorAll('[data-conversation-id]'))
            .find((candidate) => Number(candidate.dataset.conversationId) === id);
        if (!thread) {
            buildConversation(item);
            return;
        }

        const current = id === Number(root.dataset.conversationId || 0);
        const unreadCount = Number(item.unread_count || 0);
        const unread = thread.querySelector('.tm-support-thread__unread');
        const state = thread.querySelector('.tm-support-thread__state');
        if (unreadCount > 0 && !current) {
            const badge = unread || document.createElement('span');
            badge.className = 'tm-support-thread__unread';
            badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            if (!unread) thread.append(badge);
            state?.remove();
        } else {
            unread?.remove();
            if (item.status === 'open' && !state) {
                const marker = document.createElement('i');
                marker.className = 'tm-support-thread__state';
                marker.title = 'Открыто';
                marker.setAttribute('aria-label', 'Открыто');
                thread.append(marker);
            } else if (item.status !== 'open') {
                state?.remove();
            }
        }

        thread.classList.toggle('is-closed', item.status === 'closed');
        const date = thread.querySelector('.tm-support-thread__line small');
        if (date) date.textContent = item.date_label || '';
        const subject = thread.querySelector('.tm-support-thread__subject');
        if (subject) subject.textContent = item.subject || topicLabels[item.topic] || 'Обращение';
        const snippet = thread.querySelector('.tm-support-thread__snippet');
        if (snippet) {
            let preview = String(item.last_body || '').trim();
            if (!preview && item.last_attachment) preview = `📎 ${item.last_attachment}`;
            if (!preview) preview = 'Начните переписку';
            snippet.textContent = preview.length > 54 ? `${preview.slice(0, 53)}…` : preview;
        }
    };

    const refreshInbox = async () => {
        if (!inboxList || refreshingInbox || !root.dataset.inboxUrl || document.hidden || root.closest('[hidden]')) return;
        if (realtimeConnected && Date.now() - lastInboxRefreshAt < 25000) return;
        refreshingInbox = true;
        lastInboxRefreshAt = Date.now();
        try {
            const url = new URL(root.dataset.inboxUrl, window.location.href);
            url.searchParams.set('page', '1');
            url.searchParams.set('mode', operatorMode ? 'operator' : 'customer');
            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store'
            });
            if (!response.ok) return;
            const data = await response.json();
            (data.items || []).forEach(syncConversation);
        } catch (_) {
            // The next inbox refresh will retry without interrupting the conversation.
        } finally {
            refreshingInbox = false;
        }
    };

    let nextInboxPage = Number(root.dataset.inboxNextPage || 2);
    let inboxHasMore = root.dataset.inboxHasMore === 'true';
    let loadingInboxPage = false;

    const loadNextInboxPage = async () => {
        if (!inboxList || !inboxMoreButton || !inboxHasMore || loadingInboxPage || !root.dataset.inboxUrl) return;
        loadingInboxPage = true;
        inboxMoreButton.disabled = true;
        inboxMoreButton.classList.remove('has-error');
        inboxMoreButton.textContent = 'Загружаем обращения…';
        try {
            const url = new URL(root.dataset.inboxUrl, window.location.href);
            url.searchParams.set('page', String(nextInboxPage));
            url.searchParams.set('mode', operatorMode ? 'operator' : 'customer');
            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !Array.isArray(data.items)) {
                throw new Error(data.message || 'Не удалось загрузить обращения.');
            }

            data.items.forEach(buildConversation);
            inboxHasMore = Boolean(data.has_more) && data.items.length > 0;
            nextInboxPage = Number(data.next_page || (nextInboxPage + 1));
            inboxMoreButton.hidden = !inboxHasMore;
            inboxMoreButton.textContent = 'Прокрутите вниз, чтобы загрузить ещё';
        } catch (_) {
            inboxMoreButton.classList.add('has-error');
            inboxMoreButton.textContent = 'Не удалось загрузить. Нажмите ещё раз.';
        } finally {
            loadingInboxPage = false;
            inboxMoreButton.disabled = false;
        }
    };

    inboxMoreButton?.addEventListener('click', loadNextInboxPage);
    if (inboxList && inboxMoreButton && 'IntersectionObserver' in window) {
        const inboxObserver = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) loadNextInboxPage();
        }, { root: inboxList, rootMargin: '0px 0px 72px 0px' });
        inboxObserver.observe(inboxMoreButton);
    }

    messageList?.querySelectorAll('[data-message-id]').forEach((message) => {
        latestMessageId = Math.max(latestMessageId, Number(message.dataset.messageId || 0));
    });

    const scrollToBottom = () => {
        if (messageList) messageList.scrollTop = messageList.scrollHeight;
    };
    let pollConversation = null;
    const activateSupportView = () => {
        if (root.closest('[hidden]')) return;
        window.requestAnimationFrame(() => {
            scrollToBottom();
            window.setTimeout(scrollToBottom, 80);
        });
        if (typeof pollConversation === 'function') pollConversation();
    };
    document.addEventListener('tm:cabinet-tab-activated', (event) => {
        if (event.detail?.tab && event.detail.tab !== 'support') return;
        activateSupportView();
    });
    window.setTimeout(activateSupportView, 150);

    const formatSize = (bytes) => {
        if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} КБ`;
        return `${(bytes / (1024 * 1024)).toFixed(2).replace('.', ',')} МБ`;
    };

    const setReply = (id, sender, preview) => {
        if (!form || !replyInput || !replyPanel) return;
        replyInput.value = id;
        replyPanel.hidden = false;
        const senderNode = replyPanel.querySelector('[data-replying-sender]');
        const textNode = replyPanel.querySelector('[data-replying-text]');
        if (senderNode) senderNode.textContent = sender || 'Сообщение';
        if (textNode) textNode.textContent = preview || 'Вложение';
        textarea?.focus();
    };

    const clearReply = () => {
        if (replyInput) replyInput.value = '';
        if (replyPanel) replyPanel.hidden = true;
    };

    const addReplyButtonHandler = (button) => {
        button.addEventListener('click', () => {
            setReply(button.dataset.replyMessage, button.dataset.replySender, button.dataset.replyPreview);
        });
    };
    root.querySelectorAll('[data-reply-message]').forEach(addReplyButtonHandler);

    const buildMessage = (message) => {
        if (!messageList || !message || Number(message.id) <= latestMessageId) return;
        messageList.querySelector('.tm-support-welcome')?.remove();
        const isOutgoing = operatorMode ? message.sender_type === 'support' : message.sender_type === 'customer';
        const article = document.createElement('article');
        article.className = `tm-chat-message ${isOutgoing ? 'is-outgoing' : 'is-incoming'}`;
        article.dataset.messageId = String(message.id);

        if (message.reply_to_id && message.reply_preview) {
            const reply = document.createElement('div');
            reply.className = 'tm-chat-message__reply';
            const replySender = document.createElement('span');
            replySender.textContent = message.reply_sender_type === 'support' ? 'Поддержка' : 'Покупатель';
            const replyText = document.createElement('p');
            replyText.textContent = message.reply_preview;
            reply.append(replySender, replyText);
            article.append(reply);
        }

        if (message.body) {
            const body = document.createElement('p');
            body.className = 'tm-chat-message__body';
            body.textContent = message.body;
            article.append(body);
        }

        if (message.attachment_name && message.attachment_url) {
            const attachment = document.createElement('a');
            attachment.className = 'tm-chat-attachment';
            attachment.href = message.attachment_url;
            attachment.setAttribute('download', '');
            const mark = document.createElement('span');
            mark.setAttribute('aria-hidden', 'true');
            mark.textContent = '↧';
            const details = document.createElement('span');
            const name = document.createElement('strong');
            name.textContent = message.attachment_name;
            const meta = document.createElement('small');
            meta.textContent = `${formatSize(Number(message.attachment_size || 0))} · Скачать файл`;
            details.append(name, meta);
            attachment.append(mark, details);
            article.append(attachment);
        }

        const foot = document.createElement('footer');
        foot.className = 'tm-chat-message__foot';
        const time = document.createElement('time');
        time.textContent = message.time_label || '';
        foot.append(time);
        const replyButton = document.createElement('button');
        replyButton.type = 'button';
        replyButton.textContent = 'Ответить';
        replyButton.dataset.replyMessage = String(message.id);
        replyButton.dataset.replyPreview = message.body || (message.attachment_name ? `Файл: ${message.attachment_name}` : 'Сообщение');
        replyButton.dataset.replySender = message.sender_type === 'support' ? 'Поддержка' : 'Покупатель';
        addReplyButtonHandler(replyButton);
        foot.append(replyButton);
        if (isOutgoing) {
            const sent = document.createElement('span');
            sent.setAttribute('aria-label', 'Отправлено');
            sent.textContent = '✓';
            foot.append(sent);
        }
        article.append(foot);
        messageList.append(article);
        latestMessageId = Number(message.id);
        scrollToBottom();
    };

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (file && file.size > 10 * 1024 * 1024) {
            fileInput.value = '';
            if (fileName) fileName.textContent = 'Файл больше 10 МБ — выберите другой';
            fileName?.classList.add('has-error');
            return;
        }
        if (fileName) fileName.textContent = file ? `${file.name} · ${formatSize(file.size)}` : 'Файл до 10 МБ';
        fileName?.classList.remove('has-error');
        errorText && (errorText.hidden = true);
    });

    form?.querySelector('[data-cancel-reply]')?.addEventListener('click', clearReply);
    form?.querySelector('[data-emoji-toggle]')?.addEventListener('click', () => {
        if (emojiPicker) emojiPicker.hidden = !emojiPicker.hidden;
    });
    emojiPicker?.querySelectorAll('[data-emoji]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!textarea) return;
            const emoji = button.dataset.emoji || '';
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            textarea.setRangeText(emoji, start, end, 'end');
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
            textarea.focus();
            if (emojiPicker) emojiPicker.hidden = true;
        });
    });

    textarea?.addEventListener('input', () => {
        textarea.style.height = 'auto';
        textarea.style.height = `${Math.min(textarea.scrollHeight, 140)}px`;
    });
    textarea?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form?.requestSubmit();
        }
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!form || !textarea) return;
        const topicSelect = form.elements.namedItem('topic');
        if (topicSelect && !topicSelect.value) {
            topicSelect.focus();
            if (errorText) {
                errorText.textContent = 'Выберите тему обращения.';
                errorText.hidden = false;
            }
            return;
        }
        if (!textarea.value.trim() && !fileInput?.files?.length) {
            textarea.focus();
            if (errorText) {
                errorText.textContent = 'Напишите сообщение или прикрепите файл.';
                errorText.hidden = false;
            }
            return;
        }

        const submit = form.querySelector('button[type="submit"]');
        if (submit) submit.disabled = true;
        if (errorText) errorText.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.success) {
                const validationMessage = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(validationMessage || data.message || 'Не удалось отправить сообщение. Попробуйте ещё раз.');
            }
            if (!root.dataset.conversationId) {
                window.location.assign(`/support?conversation=${encodeURIComponent(data.conversation_id)}`);
                return;
            }
            buildMessage(data.message);
            textarea.value = '';
            textarea.style.height = 'auto';
            if (fileInput) fileInput.value = '';
            if (fileName) fileName.textContent = 'Файл до 10 МБ';
            clearReply();
            textarea.focus();
        } catch (error) {
            if (errorText) {
                errorText.textContent = error instanceof Error ? error.message : 'Не удалось отправить сообщение. Попробуйте ещё раз.';
                errorText.hidden = false;
            }
        } finally {
            if (submit) submit.disabled = false;
        }
    });

    if (root.dataset.pollUrl) {
        const poll = async () => {
            if (document.hidden || root.closest('[hidden]')) return;
            if (realtimeConnected && Date.now() - lastPollAt < 60000) return;
            lastPollAt = Date.now();
            try {
                const separator = root.dataset.pollUrl.includes('?') ? '&' : '?';
                const response = await fetch(`${root.dataset.pollUrl}${separator}after_id=${latestMessageId}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });
                if (!response.ok) return;
                const data = await response.json();
                (data.messages || []).forEach(buildMessage);
                if (!operatorMode && data.unread_notifications !== undefined) {
                    setBadgeCount('[data-notifications-badge]', data.unread_notifications);
                    setBadgeCount('[data-cabinet-badge="notifications"]', data.unread_notifications);
                    setBadgeCount('[data-cabinet-badge="support"]', data.support_unread_count);
                } else if (operatorMode && data.operator_support_unread_count !== undefined) {
                    setBadgeCount('[data-support-operator-badge]', data.operator_support_unread_count);
                }
            } catch (_) {
                // The next poll will retry without interrupting the conversation.
            }
        };
        pollConversation = poll;
        window.setInterval(poll, 8000);
    }
    if (inboxList) window.setInterval(refreshInbox, 8000);

    if (root.dataset.wsUrl && 'WebSocket' in window) {
        let socket = null;
        let reconnectTimer = null;
        let reconnectDelay = 1000;
        let manuallyClosed = false;

        const connectRealtime = () => {
            if (manuallyClosed || document.hidden) return;
            if (socket && (socket.readyState === WebSocket.OPEN || socket.readyState === WebSocket.CONNECTING)) return;
            try {
                socket = new WebSocket(root.dataset.wsUrl);
            } catch (_) {
                scheduleReconnect();
                return;
            }
            socket.addEventListener('open', () => {
                realtimeConnected = true;
                reconnectDelay = 1000;
            });
            socket.addEventListener('message', (event) => {
                let packet = null;
                try { packet = JSON.parse(event.data); } catch (_) { return; }
                if (!packet || packet.type === 'connected' || packet.type === 'pong') return;
                if (packet.event !== 'support.message.created') return;
                const payload = packet.data || {};
                const conversationId = Number(payload.conversation_id || 0);
                const currentId = Number(root.dataset.conversationId || 0);
                if (payload.message && conversationId > 0 && conversationId === currentId) {
                    buildMessage(payload.message);
                }
                refreshInbox();
            });
            socket.addEventListener('close', () => {
                realtimeConnected = false;
                socket = null;
                scheduleReconnect();
            });
            socket.addEventListener('error', () => {
                if (socket && socket.readyState !== WebSocket.OPEN) {
                    realtimeConnected = false;
                }
            });
        };

        const scheduleReconnect = () => {
            if (manuallyClosed || reconnectTimer || document.hidden) return;
            reconnectTimer = window.setTimeout(() => {
                reconnectTimer = null;
                connectRealtime();
            }, reconnectDelay);
            reconnectDelay = Math.min(15000, reconnectDelay * 2);
        };

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                if (!realtimeConnected) connectRealtime();
                if (typeof pollConversation === 'function') pollConversation();
                refreshInbox();
            }
        });
        window.addEventListener('pagehide', () => {
            manuallyClosed = true;
            realtimeConnected = false;
            if (socket) {
                try { socket.close(); } catch (_) {}
            }
        });
        connectRealtime();
    }
})();
