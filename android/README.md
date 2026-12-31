# T-MARKET Android (TWA)

Android-приложение T-MARKET — это **Trusted Web Activity (TWA)**-обёртка над `https://tmarket.kg`, собранная через Bubblewrap CLI. Оно открывает живой сайт в полноэкранном standalone-режиме без адресной строки и поддерживает **системные Web Push-уведомления** (делегирование уведомлений Chrome → Android).

## Что внутри

- Package ID: `kg.tmarket.app`
- Название: `T-MARKET`
- Версия: `1.0.1` (versionCode `2`)
- `targetSdkVersion` / `compileSdkVersion`: `36`, `minSdkVersion`: `24`
- Start URL: `https://tmarket.kg/?source=android-app` (scope: `https://tmarket.kg/`)
- Ориентация: `portrait-primary`, тема: `#008148`, фон сплеша: `#F4F7F5`
- Иконки: фирменная зелёная буква T крупного размера на светлом фоне без внутреннего круга (обычная, adaptive/maskable на белом, монохромная для уведомлений)
- Делегирование уведомлений включено: `enableNotifications: true` (`POST_NOTIFICATIONS`, `DelegationService`, `ic_notification_icon`)
- Ярлыки: Каталог, Корзина, Заказы, Поддержка
- Исходные настройки: `android/twa-manifest.json` (используется Bubblewrap как источник при генерации/обновлении проекта)

## Скачать и установить на Android

Готовая подписанная сборка APK для тестирования:

**https://tmarket.kg/download/tmarket-1.0.1.apk**

1. Откройте ссылку на Android-телефоне (Chrome).
2. Разрешите установку из этого источника, если система спросит.
3. Откройте T-MARKET, войдите в аккаунт.
4. Разрешите уведомления, когда система спросит. Если не спросила — откройте «Уведомления» в приложении и нажмите «Включить уведомления».
5. Проверочная доставка: зайдите в `/notifications` в браузере или в приложении; при новых заказах/сообщениях поддержки уведомление придёт в верхнюю шторку Android под именем и иконкой T-MARKET.

> Для работы TWA на телефоне должен быть установлен Chrome (или другой браузер с поддержкой Trusted Web Activity). Если его нет, приложение откроет сайт в Custom Tabs, но делегирование уведомлений в этом режиме недоступно.

## Подписанные артефакты и ключ

Ключ подписи и готовые сборки лежат **вне репозитория** (не коммитить!):

- Keystore: `C:\Users\Den\Desktop\PHPproject\tmarket-android-signing\tmarket-release.keystore`
- Пароли: `C:\Users\Den\Desktop\PHPproject\tmarket-android-signing\keystore-credentials.txt`
- APK / AAB / SHA256: `C:\Users\Den\Desktop\PHPproject\tmarket-android-signing\releases\1.0.1\`

Отпечаток сертификата подписи (upload key):

- SHA-256: `87:3A:58:57:0B:E9:C9:6B:4E:E3:E3:1B:17:A0:91:6E:C0:A3:B8:18:94:E0:19:63:B3:17:EF:14:50:68:8D:1C`
- SHA-1: `98:C7:26:D4:42:28:AE:D9:2B:BA:B7:45:38:D0:08:66:84:63:F2:BD`
- Alias: `tmarket`
- DN: `CN=T-MARKET, OU=Mobile, O=T-MARKET, L=Bishkek, C=KG`

**Обязательно сделайте резервную копию keystore и файла с паролями.** Потеря ключа не позволит выпускать обновления приложения в Google Play под тем же package ID.

## Digital Asset Links

Файл `public/.well-known/assetlinks.json` уже опубликован на `https://tmarket.kg/.well-known/assetlinks.json` и содержит SHA-256 upload-сертификата выше. Google Digital Asset Links API подтверждает связь `https://tmarket.kg` ↔ `kg.tmarket.app`.

Если при публикации в Google Play включено **Play App Signing**, Google подписывает релизы своим ключом. В этом случае в `public/.well-known/assetlinks.json` нужно добавить также SHA-256 сертификата подписи приложения из Play Console (App integrity → App signing key certificate), иначе TWA на установленных из Play устройствах может открываться с адресной строкой.

## Сборка на этом компьютере

Окружение (уже установлено):

- JDK 17: `D:\Android\jdk-17` (Temurin 17.0.21.1; Bubblewrap 1.28.1 требует именно JDK 17)
- Android SDK: `D:\Android\Sdk` (platform `android-36`, build-tools `36.1.0`, platform-tools; `D:\Android\Sdk\bin` — junction на `cmdline-tools\latest\bin` для Bubblewrap)
- Gradle cache: `D:\Android\.gradle`
- Bubblewrap CLI 1.28.1: `C:\Users\Den\AppData\Roaming\npm\bubblewrap.cmd`
- Конфиг Bubblewrap: `C:\Users\Den\.bubblewrap\config.json`

Быстрая пересборка:

```powershell
powershell -ExecutionPolicy Bypass -File android\build-release.ps1
```

Или вручную из папки `android`:

```powershell
$cred = Get-Content 'C:\Users\Den\Desktop\PHPproject\tmarket-android-signing\keystore-credentials.txt'
$pw = ([regex]::Match(($cred -join "`n"), 'Store pw:\s*(\S+)')).Groups[1].Value
$env:JAVA_HOME = 'D:\Android\jdk-17'
$env:ANDROID_HOME = 'D:\Android\Sdk'
$env:ANDROID_SDK_ROOT = 'D:\Android\Sdk'
$env:GRADLE_USER_HOME = 'D:\Android\.gradle'
$env:BUBBLEWRAP_KEYSTORE_PASSWORD = $pw
$env:BUBBLEWRAP_KEY_PASSWORD = $pw
$env:Path = "D:\Android\jdk-17\bin;$env:Path"
cd android
& 'C:\Users\Den\AppData\Roaming\npm\bubblewrap.cmd' build
```

Результат:

- `android\app-release-signed.apk` — подписанный APK (v2/v3)
- `android\app-release-bundle.aab` — подписанный Android App Bundle для Google Play

Проверка подписи и метаданных:

```powershell
& 'D:\Android\Sdk\build-tools\36.1.0\apksigner.bat' verify --verbose --print-certs android\app-release-signed.apk
& 'D:\Android\Sdk\build-tools\36.1.0\aapt2.exe' dump badging android\app-release-signed.apk | Select-String 'package:|targetSdkVersion|uses-permission:|application-label:'
```

### Обновление версии/иконок/настроек

`twa-manifest.json` — источник правды. После его изменения нужно перегенерировать Android-проект и обновить `manifest-checksum.txt`:

```powershell
cd android
& 'C:\Users\Den\AppData\Roaming\npm\bubblewrap.cmd' update
```

(Либо перегенерировать проект тем же способом, которым он создавался: через `@bubblewrap/core` `TwaManifest` + `TwaGenerator`, затем пересчитать SHA-1 от `twa-manifest.json` в `manifest-checksum.txt`.) После этого — `bubblewrap build`. Не редактируйте `app/build.gradle` вручную для версии: при следующей регенерации изменения затрутся; меняйте `twa-manifest.json`.

## Как работают уведомления

1. На сайте зарегистрирован Service Worker `public/sw.js` и VAPID-ключи Web Push (`.env`: `VAPID_SUBJECT`, `VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY`; приватный ключ в git не хранится).
2. Браузер/приложение подписывается через `GET /push/status` и `POST /push/subscribe`; подписка хранится в таблице `push_subscriptions` (endpoint, p256dh, auth, user_id).
3. Сервер отправляет push через `App\Project\Services\WebPushService` (`minishlink/web-push`) при:
   - заказах и смене их статусов — `SellerWorkspaceEvents` (покупателю и продавцу);
   - новых сообщениях поддержки — `SupportChatController` (оператору и покупателю);
   - ответах поддержки из Telegram — `TelegramWebhookController` (покупателю).
4. `sw.js` показывает уведомление; в TWA с `enableNotifications: true` Android-оболочка делегирует его системе — оно появляется в шторке/трее с именем и иконкой приложения.
5. Просроченные подписки (404/410 от push-сервиса) автоматически удаляются.

## Публикация в Google Play (когда будет аккаунт)

1. Создайте приложение в Play Console (package ID `kg.tmarket.app`, название `T-MARKET`, язык ru).
2. Загрузите `tmarket-1.0.1.aab` в раздел Production/Internal testing.
3. Включите Play App Signing; скопируйте SHA-256 сертификата подписи приложения из Play Console и добавьте его вторым значением в `sha256_cert_fingerprints` в `public/.well-known/assetlinks.json`, задеплойте сайт.
4. Для личного аккаунта разработчика Google требует 12 тестировщиков в закрытом тесте перед production-релизом (правила могут меняться — проверяйте актуальные в Play Console).
5. Нужен платёж $25 за аккаунт и верификация личности.

До публикации в Play для тестирования используется APK по ссылке выше.
