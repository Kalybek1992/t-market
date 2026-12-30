@php
    $supportTopicLabels = [
        'order' => 'Заказ',
        'delivery' => 'Доставка',
        'return' => 'Возврат товара',
        'product' => 'Товар',
        'other' => 'Другой вопрос',
    ];
    $supportIsOperator = (bool) ($supportIsOperator ?? false);
    $selectedTopic = $supportConversation->topic ?? 'other';
    $supportTitle = $supportIsOperator ? 'Обращения покупателей' : 'Чат поддержки';
    $supportSubtitle = $supportIsOperator
        ? 'Отвечайте покупателям в переписке. Ответ появится в их личном кабинете.'
        : 'Напишите нам — история обращения сохранится в личном кабинете.';
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
@endpush

@php
    $supportWsUrl = $supportIsAuthenticated
        ? \App\Project\Services\SupportRealtime::websocketUrl(\App\Project\Models\BuyerUsers::$user, $supportConversation ? (int) $supportConversation->id : null)
        : null;
@endphp
<section class="tm-support-chat{{ $supportIsOperator ? ' is-operator' : '' }}" data-support-chat
         data-mode="{{ $supportIsOperator ? 'operator' : 'customer' }}"
         data-inbox-url="{{ route('support.conversations.index') }}"
         data-inbox-next-page="2"
         data-inbox-has-more="{{ ($supportConversationsHasMore ?? false) ? 'true' : 'false' }}"
         @if($supportWsUrl) data-ws-url="{{ $supportWsUrl }}" @endif
         @if($supportConversation)
             data-conversation-id="{{ (int) $supportConversation->id }}"
             data-poll-url="{{ route('support.messages.index', ['conversation' => (int) $supportConversation->id]) }}"
         @endif>
    <header class="tm-support-chat__intro">
        <div>
            <h1>{{ $supportTitle }}</h1>
            <p>{{ $supportSubtitle }}</p>
        </div>
        <span class="tm-support-chat__availability"><i aria-hidden="true"></i> Обычно отвечаем в течение дня</span>
    </header>

    @if(session('support_notice'))
        <div class="tm-support-chat__notice" role="status">{{ session('support_notice') }}</div>
    @endif

    @if(!$supportIsAuthenticated)
        <section class="tm-support-login-prompt" aria-labelledby="tm-support-login-title">
            <span class="tm-support-login-prompt__mark" aria-hidden="true">✦</span>
            <div>
                <h2 id="tm-support-login-title">Войдите, чтобы написать в чат</h2>
                <p>Обращения и ответы будут храниться в вашем профиле.</p>
            </div>
            <a class="tm-btn tm-btn--primary" href="{{ url('/login?redirect=' . urlencode('/support')) }}">Войти в аккаунт</a>
        </section>
    @else
        <div class="tm-support-chat__workspace{{ $supportIsOperator ? ' is-operator' : '' }}">
            <aside class="tm-support-inbox" aria-label="Список обращений">
                <input class="tm-support-inbox__toggle-check tm-visually-hidden" type="checkbox"
                       id="tm-support-inbox-toggle" aria-label="Показать список переписок"
                       aria-controls="tm-support-inbox-list">
                <div class="tm-support-inbox__head">
                    <div class="tm-support-inbox__heading">
                        <span>Переписки</span>
                        <label class="tm-support-inbox__toggle" for="tm-support-inbox-toggle"
                               title="Показать или скрыть список переписок">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <span class="tm-visually-hidden">Показать или скрыть список переписок</span>
                        </label>
                        <small>{{ $supportIsOperator ? 'Входящие от покупателей' : 'Ваши обращения' }}</small>
                    </div>
                    @unless($supportIsOperator)
                        <a class="tm-support-new" href="{{ url('/support?new=1') }}" aria-label="Новое обращение" title="Новое обращение">+</a>
                    @endunless
                </div>
                <div class="tm-support-inbox__list" id="tm-support-inbox-list" data-inbox-list>
                    @foreach(($supportConversations ?? $conversations ?? collect()) as $item)
                        @php
                            $isCurrentConversation = $supportConversation && (int) $supportConversation->id === (int) $item->id;
                            $conversationUrl = $supportIsOperator
                                ? route('seller.support.show', ['conversation' => (int) $item->id])
                                : url('/support?conversation=' . (int) $item->id);
                            $snippet = trim((string) ($item->last_body ?? ''));
                            if ($snippet === '' && !empty($item->last_attachment)) $snippet = '📎 ' . $item->last_attachment;
                            if ($snippet === '') $snippet = 'Начните переписку';
                        @endphp
                        <a class="tm-support-thread{{ $isCurrentConversation ? ' is-active' : '' }}{{ $item->status === 'closed' ? ' is-closed' : '' }}" href="{{ $conversationUrl }}" data-conversation-id="{{ (int) $item->id }}" @if($isCurrentConversation) aria-current="page" @endif>
                            <span class="tm-support-thread__avatar" aria-hidden="true">{{ $supportIsOperator ? mb_substr(trim((string) ($item->customer_name ?? 'П')), 0, 1) : 'T' }}</span>
                            <span class="tm-support-thread__content">
                                <span class="tm-support-thread__line"><strong>{{ $supportIsOperator ? ($item->customer_name ?: 'Покупатель') : ($supportTopicLabels[$item->topic] ?? 'Обращение') }}</strong><small>{{ $item->last_message_at ? \Illuminate\Support\Carbon::parse($item->last_message_at, config('app.timezone'))->format('d.m') : '' }}</small></span>
                                <span class="tm-support-thread__subject">{{ $item->subject ?: ($supportTopicLabels[$item->topic] ?? 'Обращение') }}</span>
                                <span class="tm-support-thread__snippet">{{ \Illuminate\Support\Str::limit($snippet, 54) }}</span>
                            </span>
                            @if((int) ($item->unread_count ?? 0) > 0 && !$isCurrentConversation)
                                <span class="tm-support-thread__unread">{{ $item->unread_count > 9 ? '9+' : $item->unread_count }}</span>
                            @elseif($item->status === 'open')
                                <i class="tm-support-thread__state" title="Открыто" aria-label="Открыто"></i>
                            @endif
                        </a>
                    @endforeach
                    <button class="tm-support-inbox__more" type="button" data-inbox-more aria-live="polite"
                            @unless($supportConversationsHasMore ?? false) hidden @endunless>
                        Прокрутите вниз, чтобы загрузить ещё
                    </button>
                </div>
            </aside>

            <section class="tm-support-conversation" aria-label="Переписка с поддержкой">
                @if($supportIsNewConversation && !$supportIsOperator)
                    <header class="tm-support-conversation__head">
                        <span class="tm-support-conversation__avatar" aria-hidden="true">T</span>
                        <span><strong>Новое обращение</strong><small>Команда поддержки T-MARKET</small></span>
                        @php
                            $contextProduct = $supportContext['product'] ?? null;
                            $contextOrder = $supportContext['order'] ?? null;
                            $suggestedTopicKey = $supportContext['question_type'] ?? null;
                        @endphp
                        <label class="tm-support-topic-select tm-support-topic-select--header">
                            <span>Тема обращения</span>
                            <select name="topic" form="tm-support-composer" required>
                                <option value="" disabled @selected(!$suggestedTopicKey)>Выберите тему</option>
                                @foreach($supportTopicLabels as $topicKey => $topicLabel)
                                    <option value="{{ $topicKey }}" @selected($suggestedTopicKey === $topicKey)>{{ $topicLabel }}</option>
                                @endforeach
                            </select>
                        </label>
                    </header>
                    @if($contextProduct || $contextOrder)
                        <div class="tm-support-context" data-support-context>
                            <span class="tm-support-context__label">Вопрос по:</span>
                            @if($contextProduct)
                                <span class="tm-support-context__item">
                                    @include('Partials.icon', ['name' => 'tag', 'size' => 14])
                                    <span>Товар <b><a href="{{ url(product_path(['id' => $contextProduct->id, 'slug' => $contextProduct->slug ?? ''])) }}" target="_blank" rel="noopener">{{ $contextProduct->name }}</a></b></span>
                                </span>
                            @endif
                            @if($contextOrder)
                                <span class="tm-support-context__item">
                                    @include('Partials.icon', ['name' => 'package', 'size' => 14])
                                    <span>Заказ <b>№ {{ $contextOrder->id }}</b></span>
                                </span>
                                <span class="tm-support-context__meta">
                                    {{ $contextOrder->date_label }} · {{ $contextOrder->items_count }} {{ plural_ru($contextOrder->items_count, 'позиция', 'позиции', 'позиций') }} · {{ number_format((float) $contextOrder->total, 0, ',', ' ') }} KGS
                                </span>
                            @endif
                        </div>
                    @endif
                    <div class="tm-support-messages tm-support-messages--welcome" data-message-list aria-live="polite">
                        <div class="tm-support-welcome"><span aria-hidden="true">✦</span><strong>Здравствуйте!</strong><p>Выберите тему и расскажите, чем помочь. Можно прикрепить файл или фото.</p></div>
                    </div>
                @elseif($supportConversation)
                    <header class="tm-support-conversation__head">
                        <span class="tm-support-conversation__avatar{{ $supportIsOperator ? ' is-customer' : '' }}" aria-hidden="true">{{ $supportIsOperator ? mb_substr(trim((string) ($supportConversation->customer_name ?? 'П')), 0, 1) : 'T' }}</span>
                        <span><strong>{{ $supportIsOperator ? ($supportConversation->customer_name ?: 'Покупатель') : ($supportTopicLabels[$selectedTopic] ?? 'Поддержка') }}</strong><small>{{ $supportConversation->subject ?: ($supportTopicLabels[$selectedTopic] ?? 'Поддержка') }}</small></span>
                        <span class="tm-support-conversation__status{{ $supportConversation->status === 'closed' ? ' is-closed' : '' }}">{{ $supportConversation->status === 'closed' ? 'Завершено' : 'Открыто' }}</span>
                    </header>
                    <div class="tm-support-messages" data-message-list aria-live="polite" aria-relevant="additions">
                        @forelse($supportMessages as $message)
                            @php $outgoing = ($message->sender_type === 'customer') !== $supportIsOperator; @endphp
                            <article class="tm-chat-message{{ $outgoing ? ' is-outgoing' : ' is-incoming' }}" data-message-id="{{ (int) $message->id }}">
                                @if($message->reply_to_id && $message->reply_preview !== '')
                                    <div class="tm-chat-message__reply"><span>{{ $message->reply_sender_type === 'support' ? 'Поддержка' : 'Покупатель' }}</span><p>{{ \Illuminate\Support\Str::limit($message->reply_preview, 130) }}</p></div>
                                @endif
                                @if($message->body)<p class="tm-chat-message__body">{{ $message->body }}</p>@endif
                                @if($message->attachment_name)
                                    <a class="tm-chat-attachment" href="{{ $message->attachment_url }}" download>
                                        <span aria-hidden="true">↧</span><span><strong>{{ $message->attachment_name }}</strong><small>{{ number_format(($message->attachment_size ?? 0) / 1048576, 2, ',', ' ') }} МБ · Скачать файл</small></span>
                                    </a>
                                @endif
                                <footer class="tm-chat-message__foot"><time datetime="{{ $message->created_at }}">{{ $message->time_label }}</time><button type="button" data-reply-message="{{ (int) $message->id }}" data-reply-preview="{{ e($message->body ?: ('Файл: ' . ($message->attachment_name ?? 'вложение'))) }}" data-reply-sender="{{ $message->sender_type === 'support' ? 'Поддержка' : 'Покупатель' }}">Ответить</button>@if($outgoing)<span aria-label="Отправлено">✓</span>@endif</footer>
                            </article>
                        @empty
                            <div class="tm-support-welcome"><span aria-hidden="true">✦</span><strong>Обращение создано</strong><p>Напишите сообщение, чтобы продолжить.</p></div>
                        @endforelse
                    </div>
                @else
                    <div class="tm-support-welcome tm-support-welcome--empty"><span aria-hidden="true">✦</span><strong>{{ $supportIsOperator ? 'Выберите обращение' : 'Выберите переписку' }}</strong><p>{{ $supportIsOperator ? 'Откройте сообщение покупателя слева, чтобы ответить.' : 'Выберите обращение слева или создайте новое.' }}</p></div>
                @endif

                @if($supportIsOperator && $supportConversation && $supportConversation->status === 'open')
                    <form class="tm-support-close-form" method="post" action="{{ route('seller.support.close', ['conversation' => (int) $supportConversation->id]) }}">
                        @csrf @method('PATCH')
                        <button type="submit">Завершить обращение</button>
                    </form>
                @endif

                @if($supportIsAuthenticated && ($supportConversation || $supportIsNewConversation))
                    @if($supportConversation && $supportConversation->status === 'closed' && !$supportIsOperator)
                        <p class="tm-support-closed-note">Обращение завершено. Новое сообщение откроет его снова.</p>
                    @endif
                    <form id="tm-support-composer" class="tm-support-composer" data-chat-form
                          action="{{ $supportIsOperator && $supportConversation ? route('seller.support.messages.store', ['conversation' => (int) $supportConversation->id]) : route('support.messages.store') }}"
                          method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="conversation_id" value="{{ $supportConversation ? (int) $supportConversation->id : '' }}">
                        <input type="hidden" name="reply_to_id" value="" data-reply-input>
                        @if($supportIsNewConversation && !$supportIsOperator)
                            @if($supportContext['order'] ?? null)<input type="hidden" name="order_id" value="{{ (int) $supportContext['order']->id }}">@endif
                            @if($supportContext['product'] ?? null)<input type="hidden" name="product_id" value="{{ (int) $supportContext['product']->id }}">@endif
                        @endif
                        <div class="tm-support-replying" data-replying hidden>
                            <span><strong data-replying-sender></strong><small data-replying-text></small></span>
                            <button type="button" data-cancel-reply aria-label="Отменить ответ">×</button>
                        </div>
                        <div class="tm-support-composer__row">
                            <label class="tm-support-attach" title="Прикрепить файл">
                                <input type="file" name="attachment" data-attachment-input accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">
                                <span aria-hidden="true">＋</span><span class="tm-visually-hidden">Прикрепить файл</span>
                            </label>
                            <div class="tm-support-composer__field">
                                <textarea name="message" rows="1" maxlength="4000" placeholder="Напишите сообщение…" aria-label="Сообщение">@if($supportIsNewConversation && !$supportIsOperator){{ $supportContext['prefill'] ?? '' }}@endif</textarea>
                                <button class="tm-support-emoji-button" type="button" data-emoji-toggle aria-label="Выбрать эмодзи">☺</button>
                            </div>
                            <button class="tm-support-send" type="submit" aria-label="Отправить сообщение"><span aria-hidden="true">➤</span></button>
                        </div>
                        <div class="tm-support-composer__meta"><span data-file-name>Файл до 10 МБ</span><span>Enter — отправить · Shift + Enter — новая строка</span></div>
                        <div class="tm-support-emoji-picker" data-emoji-picker hidden aria-label="Выберите эмодзи">
                            @foreach(['🙂','😊','😃','😍','🥰','🤔','😔','😢','🙏','👍','👎','❤️','✨','🎉','📦','🚚','✅','❓','🤝','🙌'] as $emoji)
                                <button type="button" data-emoji="{{ $emoji }}" aria-label="{{ $emoji }}">{{ $emoji }}</button>
                            @endforeach
                        </div>
                        <p class="tm-support-chat__error" data-chat-error role="alert" hidden></p>
                    </form>
                @endif
            </section>
        </div>
    @endif
    @unless($supportIsOperator)
        <section class="tm-support-after-chat" aria-label="Дополнительная помощь">
            <div class="tm-support-after-chat__contacts">
                <article class="tm-bezel tm-bezel--accent">
                    <div class="tm-bezel__inner">
                        <div class="tm-panel-head">
                            <div>
                                <h2>Быстрее всего — в Telegram</h2>
                                <p>Ответим в рабочее время</p>
                            </div>
                            <span class="tm-tag">Онлайн</span>
                        </div>
                        <p class="tm-support-telegram-text">Напишите менеджеру T-MARKET напрямую: поможем с заказом, доставкой, оплатой и возвратом.</p>
                        <a href="https://t.me/Kali6789" target="_blank" rel="noopener" class="tm-btn tm-btn--primary tm-btn--wide tm-support-telegram-btn">
                            @include('Partials.icon', ['name' => 'send', 'size' => 17])
                            Написать в Telegram
                            <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                        </a>
                    </div>
                </article>

                <article class="tm-bezel">
                    <div class="tm-bezel__inner">
                        <div class="tm-panel-head">
                            <div>
                                <h2>Другие способы связи</h2>
                                <p>Телефон и электронная почта</p>
                            </div>
                        </div>
                        <nav class="tm-action-list tm-support-contact-list" aria-label="Контакты поддержки">
                            <a href="tel:+996558558899" class="tm-action-row tm-support-contact-row">
                                <span class="tm-action-row__label">
                                    <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'phone'])</span>
                                    <span class="tm-support-contact-row__text">
                                        <b>Телефон</b>
                                        <small>+996 (558) 558-899</small>
                                    </span>
                                </span>
                                <span class="tm-action-row__side">@include('Partials.icon', ['name' => 'chevron-right'])</span>
                            </a>
                            <a href="mailto:uzakbaevaanar60@gmail.com" class="tm-action-row tm-support-contact-row">
                                <span class="tm-action-row__label">
                                    <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'mail'])</span>
                                    <span class="tm-support-contact-row__text">
                                        <b>Электронная почта</b>
                                        <small>uzakbaevaanar60@gmail.com</small>
                                    </span>
                                </span>
                                <span class="tm-action-row__side">@include('Partials.icon', ['name' => 'chevron-right'])</span>
                            </a>
                        </nav>
                        <dl class="tm-info-list tm-support-hours">
                            <div>
                                <dt>График работы</dt>
                                <dd>Пн–Сб, 09:00–20:00</dd>
                            </div>
                            <div>
                                <dt>Среднее время ответа</dt>
                                <dd><span class="tm-info-value--accent">В течение дня</span></dd>
                            </div>
                        </dl>
                    </div>
                </article>
            </div>

            <article class="tm-bezel tm-bezel--soft tm-support-faq-card">
                <div class="tm-bezel__inner">
                    <div class="tm-panel-head">
                        <div>
                            <h2>Частые вопросы</h2>
                            <p>Короткие ответы на то, что спрашивают чаще всего</p>
                        </div>
                    </div>
                    <div class="tm-support-faq-grid">
                        <details class="tm-support-faq">
                            <summary><span>Где посмотреть статус заказа?</span>@include('Partials.icon', ['name' => 'chevron-down'])</summary>
                            <p>Откройте раздел <a href="{{ url('/orders') }}">«Мои заказы»</a> — там видны статус, состав заказа и сумма к оплате. Когда статус изменится, мы также пришлём уведомление.</p>
                        </details>
                        <details class="tm-support-faq">
                            <summary><span>Заказ задерживается. Что делать?</span>@include('Partials.icon', ['name' => 'chevron-down'])</summary>
                            <p>Проверьте <a href="{{ url('/notifications') }}">уведомления</a> — там может быть указана причина задержки. Если объяснения нет, напишите нам в Telegram или через чат поддержки.</p>
                        </details>
                        <details class="tm-support-faq">
                            <summary><span>Можно ли изменить адрес или телефон?</span>@include('Partials.icon', ['name' => 'chevron-down'])</summary>
                            <p>Контактные данные и адрес можно обновить в <a href="{{ url('/profile/settings') }}">настройках профиля</a>. Если заказ уже собран, напишите менеджеру — постараемся внести изменения до отправки заказа.</p>
                        </details>
                        <details class="tm-support-faq">
                            <summary><span>Что делать, если товар не подошёл?</span>@include('Partials.icon', ['name' => 'chevron-down'])</summary>
                            <p>Опишите ситуацию в обращении и укажите номер заказа — менеджер подскажет порядок возврата или обмена с учётом состояния товара.</p>
                        </details>
                    </div>
                </div>
            </article>
        </section>
    @endunless
</section>

<script src="{{ asset('js/tmarket-support.js') }}?v=20261230ws1" defer></script>
