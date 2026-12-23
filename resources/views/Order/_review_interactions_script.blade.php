        function redirectToLogin() {
            window.location.href = loginUrl;
        }

        function commentsWord(number) {
            let n = Math.abs(number) % 100;
            if (n >= 11 && n <= 14) return 'комментариев';
            n %= 10;
            if (n === 1) return 'комментарий';
            if (n >= 2 && n <= 4) return 'комментария';
            return 'комментариев';
        }

        function createElement(tag, className, text) {
            const element = document.createElement(tag);
            if (className) element.className = className;
            if (text !== undefined && text !== null) element.textContent = text;
            return element;
        }

        function commentsUrl(reviewIndex, page) {
            const base = '/reviews/' + productId + '/' + reviewIndex + '/comments';
            return page ? base + '?page=' + page : base;
        }

        function extractError(data) {
            if (!data) return '';
            if (data.errors) {
                const firstKey = Object.keys(data.errors)[0];
                if (firstKey) {
                    const value = data.errors[firstKey];
                    if (Array.isArray(value) && value.length) return String(value[0]);
                    if (typeof value === 'string') return value;
                }
            }
            if (typeof data.message === 'string' && data.message) return data.message;
            return '';
        }

        function autoResizeTextarea(textarea) {
            if (!textarea) return;
            textarea.style.height = 'auto';
            const nextHeight = Math.min(Math.max(textarea.scrollHeight, 34), 140);
            textarea.style.height = nextHeight + 'px';
        }

        const USER_ICON_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.2 3.1-5.2 7-5.2s7 2 7 5.2"/></svg>';

        function createCommentElement(comment) {
            const item = createElement('div', 'review-comment');
            item.dataset.commentId = String(comment.id);

            const main = createElement('div', 'review-comment__main');
            const author = (comment.author || 'Покупатель').trim() || 'Покупатель';
            const avatar = createElement('span', 'review-comment__avatar', comment.initial || author.slice(0, 1).toUpperCase());
            const body = createElement('div', 'review-comment__body');

            const head = createElement('div', 'review-comment__head');
            head.appendChild(createElement('span', 'review-comment__author', author));
            if (comment.date) {
                head.appendChild(createElement('span', 'review-comment__date', comment.date));
            }

            const text = createElement('p', 'review-comment__text', comment.text || '');
            const replyButton = createElement('button', 'review-comment__reply-btn', 'Ответить');
            replyButton.type = 'button';
            replyButton.dataset.commentReply = String(comment.id);

            body.append(head, text, replyButton);
            main.append(avatar, body);

            const repliesWrap = createElement('div', 'review-comment__replies');
            (comment.replies || []).forEach(reply => {
                repliesWrap.appendChild(createCommentElement(reply));
            });
            repliesWrap.hidden = repliesWrap.children.length === 0;

            item.append(main, repliesWrap);
            return item;
        }

        function initReviewItem(article) {
            const reviewIndex = parseInt(article.dataset.reviewIndex || '0', 10) || 0;
            const toggle = article.querySelector('[data-review-comments-toggle]');
            const replyTrigger = article.querySelector('[data-review-reply-trigger]');
            const panel = article.querySelector('[data-review-comments]');
            const scrollBox = article.querySelector('[data-review-comments-scroll]');
            const list = article.querySelector('[data-review-comments-list]');
            const status = article.querySelector('[data-review-comments-status]');
            const form = article.querySelector('[data-review-comment-form]');
            const composer = article.querySelector('[data-review-composer]');

            if (!toggle || !panel || !scrollBox || !list || !status) {
                return;
            }

            const countEls = article.querySelectorAll('[data-review-comments-count]');
            const wordEls = article.querySelectorAll('[data-review-comments-word]');
            const labelEls = article.querySelectorAll('[data-review-comments-label]');
            const headCountEl = article.querySelector('[data-review-comments-head-count]');

            let isOpen = false;
            let loaded = false;
            let loading = false;
            let page = 0;
            let hasMore = false;
            let total = parseInt(article.dataset.commentCount || '0', 10) || 0;
            let activeReplyBox = null;

            function updateCount(nextTotal) {
                total = Math.max(0, parseInt(nextTotal, 10) || 0);
                const hasComments = total > 0;
                article.dataset.commentCount = String(total);
                countEls.forEach(el => {
                    el.textContent = hasComments ? String(total) : '';
                    el.hidden = !hasComments;
                });
                wordEls.forEach(el => {
                    el.textContent = hasComments ? commentsWord(total) : '';
                    el.hidden = !hasComments;
                });
                labelEls.forEach(el => { el.hidden = hasComments; });
                if (headCountEl) {
                    headCountEl.textContent = hasComments ? '(' + total + ')' : '';
                    headCountEl.hidden = !hasComments;
                }
            }

            function setStatus(message, isError) {
                status.textContent = message || '';
                status.hidden = !message;
                status.classList.toggle('is-error', !!isError);
            }

            function loadPage(nextPage) {
                if (loading || !productId) return;
                if (nextPage > 1 && !hasMore) return;

                loading = true;
                setStatus('Загрузка комментариев...', false);

                if (nextPage === 1) {
                    list.innerHTML = '';
                }

                let needMore = false;

                fetch(commentsUrl(reviewIndex, nextPage), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('load_failed');
                        return response.json();
                    })
                    .then(data => {
                        loaded = true;
                        page = parseInt(data.page || nextPage, 10) || nextPage;
                        hasMore = !!data.has_more;
                        if (typeof data.total === 'number') {
                            updateCount(data.total);
                        }

                        const comments = Array.isArray(data.comments) ? data.comments : [];
                        comments.forEach(comment => {
                            if (list.querySelector('.review-comment[data-comment-id="' + comment.id + '"]')) {
                                return;
                            }
                            list.appendChild(createCommentElement(comment));
                        });

                        setStatus('', false);

                        if (hasMore && scrollBox.scrollHeight <= scrollBox.clientHeight + 4) {
                            needMore = true;
                        }
                    })
                    .catch(() => {
                        setStatus('Не удалось загрузить комментарии. Попробуйте обновить страницу.', true);
                    })
                    .finally(() => {
                        loading = false;
                        if (needMore && isOpen) {
                            loadPage(page + 1);
                        }
                    });
            }

            function openPanel(focusForm) {
                if (!isOpen) {
                    isOpen = true;
                    panel.hidden = false;
                    toggle.setAttribute('aria-expanded', 'true');
                    if (!loaded) {
                        loadPage(1);
                    }
                    window.requestAnimationFrame(() => {
                        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    });
                }

                if (focusForm && isAuthorized && form) {
                    composer?.classList.add('is-active');
                    const rootTextInput = form.querySelector('textarea[name="text"]');
                    window.setTimeout(() => {
                        rootTextInput?.focus({ preventScroll: true });
                    }, 40);
                }
            }

            function closePanel() {
                isOpen = false;
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                composer?.classList.remove('is-active');
                if (activeReplyBox) {
                    activeReplyBox.remove();
                    activeReplyBox = null;
                }
            }

            function showFormError(formEl, message) {
                const errorEl = formEl.querySelector('[data-review-comment-error]');
                if (!errorEl) return;
                errorEl.textContent = message || '';
                errorEl.hidden = !message;
            }

            function buildReplyBox(parentId) {
                const box = createElement('div', 'review-comment-composer review-comment-composer--reply is-active');
                box.dataset.reviewReplyBox = '';

                const avatar = createElement('span', 'review-comment-composer__avatar');
                avatar.setAttribute('aria-hidden', 'true');
                avatar.innerHTML = USER_ICON_SVG;

                const replyForm = document.createElement('form');
                replyForm.className = 'review-comment-form review-comment-form--reply';
                replyForm.dataset.reviewReplyForm = '';
                replyForm.dataset.parentId = String(parentId);
                replyForm.noValidate = true;

                const textInput = document.createElement('textarea');
                textInput.className = 'review-comment-form__text';
                textInput.name = 'text';
                textInput.rows = 1;
                textInput.maxLength = 1000;
                textInput.placeholder = 'Ответить...';
                textInput.setAttribute('aria-label', 'Текст ответа');

                const foot = createElement('div', 'review-comment-form__foot');
                const errorEl = createElement('span', 'review-comment-form__error');
                errorEl.dataset.reviewCommentError = '';
                errorEl.hidden = true;

                const cancelButton = createElement('button', 'review-comment-form__cancel', 'Отмена');
                cancelButton.type = 'button';

                const submitButton = createElement('button', 'review-comment-form__submit', 'Ответить');
                submitButton.type = 'submit';

                foot.append(errorEl, cancelButton, submitButton);
                replyForm.append(textInput, foot);
                box.append(avatar, replyForm);

                cancelButton.addEventListener('click', function () {
                    if (activeReplyBox === box) activeReplyBox = null;
                    box.remove();
                });

                textInput.addEventListener('input', function () {
                    autoResizeTextarea(textInput);
                });

                return box;
            }

            function openReplyForm(commentElement, commentId) {
                if (activeReplyBox) {
                    activeReplyBox.remove();
                    activeReplyBox = null;
                }

                const box = buildReplyBox(commentId);
                const repliesWrap = commentElement.querySelector(':scope > .review-comment__replies');
                if (repliesWrap) {
                    commentElement.insertBefore(box, repliesWrap);
                } else {
                    commentElement.appendChild(box);
                }
                activeReplyBox = box;

                const textInput = box.querySelector('textarea[name="text"]');
                box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                window.setTimeout(() => {
                    textInput?.focus({ preventScroll: true });
                }, 30);
            }

            function submitComment(formEl, parentId) {
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }

                const textInput = formEl.querySelector('textarea[name="text"]');
                const submitButton = formEl.querySelector('button[type="submit"]');
                if (!textInput || !submitButton || submitButton.disabled) return;

                const text = textInput.value.trim();
                if (!text) {
                    showFormError(formEl, 'Напишите текст комментария.');
                    textInput.focus();
                    return;
                }
                if (text.length > 1000) {
                    showFormError(formEl, 'Комментарий не должен превышать 1000 символов.');
                    textInput.focus();
                    return;
                }

                showFormError(formEl, '');
                const originalLabel = submitButton.textContent;
                submitButton.disabled = true;
                submitButton.textContent = 'Отправляем...';

                fetch(commentsUrl(reviewIndex), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        text: text,
                        parent_id: parentId
                    })
                })
                    .then(async response => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        if (!response.ok) {
                            const message = extractError(data) || 'Не удалось отправить комментарий. Попробуйте ещё раз.';
                            const error = new Error(message);
                            error.userMessage = message;
                            if (response.status === 401) {
                                error.redirect = (data && data.redirect) || loginUrl;
                            }
                            throw error;
                        }
                        return data;
                    })
                    .then(data => {
                        if (typeof data.total === 'number') {
                            updateCount(data.total);
                        }
                        if (!data.comment) return;

                        const commentElement = createCommentElement({ ...data.comment, replies: [] });

                        if (parentId) {
                            const parentElement = list.querySelector('.review-comment[data-comment-id="' + parentId + '"]');
                            if (parentElement) {
                                let repliesWrap = parentElement.querySelector(':scope > .review-comment__replies');
                                if (!repliesWrap) {
                                    repliesWrap = createElement('div', 'review-comment__replies');
                                    parentElement.appendChild(repliesWrap);
                                }
                                repliesWrap.hidden = false;
                                repliesWrap.appendChild(commentElement);
                                commentElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            } else {
                                list.prepend(commentElement);
                            }

                            const replyBox = formEl.closest('[data-review-reply-box]');
                            if (replyBox) {
                                if (activeReplyBox === replyBox) activeReplyBox = null;
                                replyBox.remove();
                            } else {
                                formEl.remove();
                            }
                        } else {
                            list.prepend(commentElement);
                            textInput.value = '';
                            textInput.style.height = '';
                            showFormError(formEl, '');
                            composer?.classList.remove('is-active');
                            scrollBox.scrollTop = 0;
                            loaded = true;
                        }
                    })
                    .catch(error => {
                        if (error && error.redirect) {
                            window.location.href = error.redirect;
                            return;
                        }
                        showFormError(
                            formEl,
                            error && error.userMessage
                                ? error.userMessage
                                : 'Не удалось отправить комментарий. Попробуйте ещё раз.'
                        );
                    })
                    .finally(() => {
                        submitButton.disabled = false;
                        submitButton.textContent = originalLabel;
                    });
            }

            updateCount(total);

            const voteButtons = Array.from(article.querySelectorAll('[data-review-vote]'));
            let votePending = false;

            voteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    if (votePending) return;
                    if (!isAuthorized) {
                        redirectToLogin();
                        return;
                    }

                    const desiredVote = parseInt(this.dataset.reviewVote || '0', 10) || 0;
                    if (!desiredVote || !productId) return;

                    votePending = true;
                    voteButtons.forEach(btn => {
                        btn.disabled = true;
                        btn.classList.add('is-loading');
                    });

                    fetch('/reviews/' + productId + '/' + reviewIndex + '/vote', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ vote: desiredVote })
                    })
                        .then(async response => {
                            let data = null;
                            try {
                                data = await response.json();
                            } catch (error) {
                                data = null;
                            }
                            if (!response.ok) {
                                const message = extractError(data) || 'Не удалось сохранить оценку. Попробуйте ещё раз.';
                                const err = new Error(message);
                                err.userMessage = message;
                                if (response.status === 401) {
                                    err.redirect = (data && data.redirect) || loginUrl;
                                }
                                throw err;
                            }
                            return data || {};
                        })
                        .then(data => {
                            const likeButton = article.querySelector('[data-review-vote="1"]');
                            const dislikeButton = article.querySelector('[data-review-vote="-1"]');
                            const likeCount = article.querySelector('[data-review-like-count]');
                            const dislikeCount = article.querySelector('[data-review-dislike-count]');
                            const userVote = parseInt(data.user_vote, 10) || 0;

                            if (likeCount && typeof data.likes === 'number') {
                                likeCount.textContent = String(data.likes);
                            }
                            if (dislikeCount && typeof data.dislikes === 'number') {
                                dislikeCount.textContent = String(data.dislikes);
                            }

                            [likeButton, dislikeButton].forEach(btn => {
                                if (!btn) return;
                                const value = parseInt(btn.dataset.reviewVote || '0', 10) || 0;
                                const active = value === userVote;
                                btn.classList.toggle('is-active', active);
                                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                                const icon = btn.querySelector('[data-vote-icon]');
                                if (icon) {
                                    const isLike = value === 1;
                                    icon.src = active
                                        ? (isLike ? '/icon/like-active.svg' : '/icon/dislike-active.svg')
                                        : (isLike ? '/icon/like.svg' : '/icon/dislike.svg');
                                }
                            });
                        })
                        .catch(error => {
                            if (error && error.redirect) {
                                window.location.href = error.redirect;
                                return;
                            }
                            const likeButton = article.querySelector('[data-review-vote="1"]');
                            if (likeButton && error && error.userMessage) {
                                likeButton.title = error.userMessage;
                            }
                        })
                        .finally(() => {
                            votePending = false;
                            voteButtons.forEach(btn => {
                                btn.disabled = false;
                                btn.classList.remove('is-loading');
                            });
                        });
                });
            });

            if (form) {
                const rootTextInput = form.querySelector('textarea[name="text"]');
                const rootCancel = form.querySelector('[data-review-comment-cancel]');

                const activateComposer = () => {
                    composer?.classList.add('is-active');
                };

                rootTextInput?.addEventListener('focus', activateComposer);
                rootTextInput?.addEventListener('input', function () {
                    activateComposer();
                    autoResizeTextarea(rootTextInput);
                });
                form.addEventListener('focusin', activateComposer);
                rootTextInput?.addEventListener('blur', function () {
                    window.setTimeout(function () {
                        if (
                            document.activeElement !== rootTextInput &&
                            !form.contains(document.activeElement) &&
                            !rootTextInput.value.trim()
                        ) {
                            composer?.classList.remove('is-active');
                        }
                    }, 0);
                });

                rootCancel?.addEventListener('click', function () {
                    if (!rootTextInput) return;
                    rootTextInput.value = '';
                    rootTextInput.style.height = '';
                    showFormError(form, '');
                    composer?.classList.remove('is-active');
                    rootTextInput.blur();
                });

                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    submitComment(form, null);
                });
            }

            toggle.addEventListener('click', function () {
                if (isOpen) {
                    closePanel();
                } else {
                    openPanel(false);
                }
            });

            replyTrigger?.addEventListener('click', function () {
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }
                openPanel(true);
            });

            scrollBox.addEventListener('scroll', function () {
                if (!isOpen || loading || !hasMore) return;
                if (scrollBox.scrollTop + scrollBox.clientHeight >= scrollBox.scrollHeight - 60) {
                    loadPage(page + 1);
                }
            }, { passive: true });

            list.addEventListener('click', function (event) {
                const replyButton = event.target.closest('[data-comment-reply]');
                if (!replyButton) return;
                event.preventDefault();

                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }

                const commentElement = replyButton.closest('.review-comment');
                if (!commentElement) return;
                openReplyForm(commentElement, replyButton.dataset.commentReply);
            });

            list.addEventListener('submit', function (event) {
                const replyForm = event.target.closest('[data-review-reply-form]');
                if (!replyForm) return;
                event.preventDefault();
                const parentId = parseInt(replyForm.dataset.parentId || '0', 10) || 0;
                if (!parentId) return;
                if (!isAuthorized) {
                    redirectToLogin();
                    return;
                }
                submitComment(replyForm, parentId);
            });
        }

        document.querySelectorAll('[data-review-item]').forEach(initReviewItem);
        window.tmInitReviewItem = initReviewItem;
