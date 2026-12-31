<?php

$S = [
    'app' => [
        'name' => 'Проно́', // Prono
        'lang' => 'ru',           // en-GB
    ],

    'nav' => [
        'home' => 'Главная',                  // Home
        'dms' => 'Личные сообщения',  // Direct Messages
        'groups' => 'Группы',                  // Groups
        'servers' => 'Серверы',               // Servers
        'theatres' => 'Театры',                // Theatres
        'settings' => 'Настройки',          // Settings
        'notifications' => 'Уведомления', // Notifications
    ],

    'auth' => [
        'login_title' => 'ВХОД',                             // LOG-IN
        'enlist_title' => 'РЕГИСТРАЦИЯ',              // EN-LIST
        'email_placeholder' => 'Электронная почта', // Electronic Mail
        'password_placeholder' => 'Пароль',                // Password
        'password_confirm_placeholder' => 'Подтвердите пароль', // Confirm Password
        'name_placeholder' => 'Отображаемое имя', // Display Name
        'login_button' => 'Войти',                          // Enter
        'enlist_button' => 'Создать аккаунт',      // Create Account
        'link_to_enlist' => 'Создать аккаунт',     // Create account
        'link_to_login' => 'Уже есть аккаунт',     // Already have account
        'error_fill_fields' => 'Заполните все поля', // Fill all fields
        'error_invalid_credentials' => 'Неверные данные', // Invalid credentials
        'error_too_many' => 'Слишком много попыток. Подождите несколько минут и попробуйте снова.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Имя должно быть от 2 до 32 символов', // Name must be 2-32 characters
        'error_invalid_email' => 'Неверный формат почты', // Invalid email format
        'error_password_length' => 'Пароль должен быть не менее 8 символов', // Password must be at least 8 characters
        'error_password_mismatch' => 'Пароли не совпадают', // Passwords do not match
        'error_email_exists' => 'Почта уже зарегистрирована', // Email already registered
        'error_email_banned' => 'Эта почта заблокирована.', // This mail is banned.
        'link_to_forgot' => 'Я забыл пароль',        // I forgot my password
        'download_client' => 'Скачать про́нный клиент для Windows', // Download pronal client for Windows
        'download_client_android' => 'Скачать про́нный клиент для Android', // Download pronal client for Android
        'open_in_client' => 'Открыть в клиенте',  // Open in client
        'forgot_title' => 'СБРОС',                          // RE-SET
        'forgot_instruction' => 'Укажите вашу электронную почту. Если она зарегистрирована, ссылка для сброса придёт на неё.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Отправить ссылку для сброса', // Send resetting link
        'forgot_sent' => 'Если эта почта зарегистрирована, ссылка для сброса уже в пути. Проверьте входящие.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Письмо не удалось отправить сейчас. Попробуйте позже.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Назад ко входу',         // Back to log-in
        'reset_title' => 'НОВЫЙ ПАРОЛЬ',              // NEW PASS-WORD
        'reset_button' => 'Сохранить и войти',    // Save & Log-in
        'reset_invalid' => 'Эта ссылка для сброса недействительна или истекла.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Проно́ — сброс пароля', // Prono — pass-word reset
        'reset_mail_intro' => 'Кто-то запросил сброс пароля для этого про́нного аккаунта.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Задать новый пароль', // Set a new pass-word
        'reset_mail_ignore' => 'Если это были не вы, проигнорируйте письмо. Не отвечайте на него.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Электронная почта или П.И.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Вы ещё не входили в первый раз. Откройте письмо, которое мы отправили.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Этот аккаунт заблокирован.', // This account is locked.
        'enlist_check_mail' => 'Аккаунт создан. Письмо с вашим П.И.-№ и одноразовым кодом входа уже в пути. Откройте его, чтобы войти в первый раз.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'ПЕРВЫЙ ВХОД',               // FIRST ENTRY
        'verify_instruction' => 'Воспроизведите ваш П.И.-№ и четырёхбуквенный код из письма.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'П.И.-№',                // P.I.-№
        'verify_code_placeholder' => 'Четырёхбуквенный код', // Four-letter code
        'verify_button' => 'Войти',                         // Enter
        'verify_invalid_link' => 'Эта ссылка для входа недействительна или истекла.', // This entry link is void or has expired.
        'verify_burnt' => 'Заблокировано.',         // Banned.
        'verify_mail_subject' => 'Проно́ — ваш П.И.-№ и код входа', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Добро пожаловать. Вот ключи к вашему новому про́нному аккаунту.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'Ваш П.И.-№',          // Your P.I.-№
        'verify_mail_code_label' => 'Ваш одноразовый код входа', // Your one-time entry code
        'verify_mail_cta' => 'Войти в первый раз', // Enter for the first time
        'verify_mail_warn' => 'Воспроизведите оба точно на странице входа. Одна ошибка сжигает аккаунт и блокирует почту. Не отвечайте на это письмо.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Добро пожаловать, {name}', // Welcome, {name}
        'subtitle' => 'Выберите беседу на боковой панели или начните новую.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => '{друг.N.NOM@friends}',                   // Friends
        'count' => '{друг.N.NOM@friends} ({count})',         // Friends ({count})
        'empty' => 'Пока нет друзей',               // No friends yet
        'add_button' => 'Добавить {друг.N.ACC@target}', // Add Friend
        'status_friends' => '{друг.N.NOM@pair}',             // Friends
        'status_pending' => 'Ожидает',                    // Pending
        'status_declined' => 'Отклонено',               // Declined
        'status_blocked' => '{заблокирован.V.PTCP@blocked}', // Blocked
        'request_pending' => 'Запрос ожидает',      // Request Pending
        'accept' => 'Принять',                            // Accept
        'decline' => 'Отклонить',                       // Decline
        'retract' => 'Отозвать',                         // Retract
        'retract_confirm' => 'Отозвать этот запрос в друзья? Он будет отменён.', // Retract this friend request? It will be withdrawn.
        'all' => 'Все',                                       // All
        'incoming' => 'Входящий запрос в друзья', // Incoming Friend Request
        'outgoing' => 'Исходящий запрос в друзья', // Outgoing Friend Request
        'empty_all' => 'Драккару нужна команда.', // A longship needs a crew.
        'empty_online' => 'В чертоге всё тихо.',  // All is quiet in the hall.
        'empty_pending' => 'Ворону Прону́ нечего нести.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Ваша дверь ни для кого не заперта.', // Your door is barred to no one.
        'gather_crew' => 'Собрать команду',        // Gather a crew
        'error_no_request' => 'Нет ожидающего запроса, который вы могли бы принять', // No pending request for you to accept
        'error_not_yours' => 'Это не ваш ожидающий запрос', // Not your pending request
        'send_message' => 'Отправить сообщение', // Send Message
        'ignore' => 'Игнорировать',                  // Ignore
    ],

    'dms' => [
        'title' => 'Личные сообщения',            // Direct Messages
        'empty' => 'Добавьте друзей, чтобы начать общение', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Серверы',                             // Servers
        'count' => 'Серверы ({count})',                   // Servers ({count})
        'empty' => 'Присоединитесь к серверу или создайте его', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Театры',                               // Theatres
        'count' => 'Театры ({count})',                     // Theatres ({count})
        'empty' => 'Нет театров',                      // No theatres
        'role_speaker' => 'ГОВОРЯЩИЙ',                  // SPEAKER
        'role_listener' => 'СЛУШАТЕЛЬ',                 // LISTENER
        'create' => 'Создать театр',                 // Create Theatre
        'name_placeholder' => 'Название театра',   // Theatre name
        'add' => 'Добавить слушателя',          // Add listener
        'settings' => 'Настройки театра',         // Theatre settings
        'leave' => 'Покинуть театр',                // Leave theatre
        'leave_confirm' => 'Покинуть этот театр?', // Leave this theatre?
        'rename_prompt' => 'Новое название театра', // New theatre name
        'broadcast_placeholder' => 'Транслировать в театр...', // Broadcast to the theatre...
        'send' => 'Передать',                            // Transmit
        'no_friends_to_add' => 'Нет {друг.N.GEN@friends} для добавления', // No friends to add
        'promote' => 'Сделать {говорящий.N.INS@target}', // Make SPEAKER
        'demote' => 'Сделать {слушатель.N.INS@target}', // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Отмена',            // Cancel
        'yes' => 'Да',                       // Yes
        'no' => 'Нет',                      // No
        'confirm' => 'Подтвердить', // Confirm
    ],

    'connection' => [
        'connecting' => 'Подключение…', // Connecting...
        'offline' => 'Сетевое подключение ограничено или недоступно.',    // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Звонок',                               // Call
        'incoming' => 'Звонок от {name}{GEN@name}',      // Call from {name}
        'accept' => 'Принять',                            // Accept
        'decline' => 'Отклонить',                       // Decline
        'calling' => 'Вызов…',                            // Calling…
        'connecting' => 'Соединение…',               // Connecting…
        'failed' => 'Не удалось соединиться (реле)', // Could not connect (relay)
        'in_call' => 'В разговоре',                    // In call
        'mute' => 'Выключить микрофон',         // Mute
        'unmute' => 'Включить микрофон',         // Unmute
        'hang_up' => 'Завершить',                       // Hang up
        'unavailable' => '{пользователь.N.NOM@peer} не в сети', // User is offline
        'busy' => '{пользователь.N.NOM@peer} {занят.ADJ@peer}', // User is busy
        'declined' => 'Звонок отклонён',           // Call declined
        'ended' => 'Звонок завершён',              // Call ended
        'mic_denied' => 'Доступ к микрофону запрещён', // Microphone access denied
        'ringing' => 'Идёт вызов',                      // Ringing
        'call_starter' => 'ИЗ',                                // CS
        'group_incoming' => 'Групповой звонок: {group}', // Group call in {group}
        'quality_good' => 'Соединение: {ms} мс, оно хорошее', // Connection is {ms} ms, it's good
        'quality_fair' => 'Соединение: {ms} мс, оно среднее', // Connection is {ms} ms, it's fair
        'quality_poor' => 'Соединение: {ms} мс, оно слабое', // Connection is {ms} ms, it's poor
        'quality_bad' => 'Соединение: {ms} мс, оно плохое', // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Микрофон',                 // Microphone
        'menu_speaker' => 'Динамик',                      // Speaker
        'menu_noise' => 'Шумоподавление',          // Noise suppression
        'menu_echo' => 'Эхоподавление',             // Echo cancellation
        'menu_gain' => 'Автоусиление',               // Auto gain
        'menu_ptt' => 'Режим рации',                   // Push to talk
        'menu_sensitivity' => 'Чувствительность ввода', // Input sensitivity
        'menu_call_code' => 'Код звонка',               // Call code
        'menu_camera' => 'Камера',                                     // Camera
        'menu_front' => 'Фронтальная',                                      // Front
        'menu_back' => 'Основная',                                       // Back
        'menu_audio' => 'Аудио',                                      // Audio
        'menu_video' => 'Видео',                                      // Video
        'menu_stream' => 'Трансляция',                                     // Stream
        'menu_mirror' => 'Зеркало',                                     // Mirror
        'menu_resolution' => 'Разрешение',                                 // Resolution
        'menu_fps' => 'FPS',                                        // FPS
        'menu_source' => 'Источник',                                     // Source
        'menu_change_source' => 'Сменить источник',                              // Change source
        'menu_voice' => 'Голос',                                      // Voice
        'cap_screens' => 'Экраны',                         // Screens
        'cap_programs' => 'Программы',                  // Programs
        'cap_start' => 'Начать',                                       // Start
    ],

    'activity' => [
        'heading' => 'Сейчас {активен.ADJ@name}', // Now active
        'elapsed' => 'прошло',                           // elapsed
        'left' => 'осталось',                          // left
        'paused' => 'На паузе.',                        // Paused.
        'playing' => 'Играет',                           // Playing
        'streaming' => 'Транслирует',               // Streaming
        'listening' => 'Слушает',                       // Listening
        'watching' => 'Смотрит',                        // Watching
        'competing' => 'Соревнуется',               // Competing
        'listening_to' => 'Слушает',                    // Listening to
        'competing_in' => 'Соревнуется в',         // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Введите сообщение...', // Type a message...
        'filelarge' => 'Файл № {n} слишком большой, загрузить нельзя.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Не удалось загрузить вложение', // Attachment could not be loaded
        'previewuploadattachment' => 'Загрузка {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Вы {слушатель.N.NOM@you}', // You are a LISTENER
        'edited' => '(изменено)',                        // (edited)
        'untrusten_media' => 'Ненадёжные медиа — нажмите, чтобы загрузить', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Вы уверены? Медиа будут загружены напрямую из источника, который увидит ваш IP-адрес.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'печатает...',                    // is typing...
        'are_typing' => 'печатают...',                   // are typing...
        'replying_to' => 'Ответ на',                      // Replying to
        'like' => 'Нравится',                            // Like
        'paste_too_long_as_file' => 'Это сообщение слишком длинное для чата. Отправить его как файл?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Ответить',                           // Reply
        'edit' => 'Изменить',                            // Edit
        'delete' => 'Удалить',                            // Delete
        'copy' => 'Копировать',                        // Copy
        'copy_raw' => 'Копировать исходник',   // Copy raw
        'remove_like' => 'Убрать оценку',            // Remove like
        'remove_likes' => 'Убрать оценки',           // Remove likes
        'cut' => 'Вырезать',                             // Cut
        'paste' => 'Вставить',                           // Paste
        'copy_image' => 'Копировать изображение', // Copy image
        'copy_frame' => 'Копировать кадр',         // Copy frame
        'copy_link' => 'Копировать ссылку',      // Copy link
        'open' => 'Открыть',                              // Open
        'star' => 'Добавить в понравившиеся', // Add to liked
        'unstar' => 'Убрать из понравившихся', // Remove from liked
        'copied' => 'Скопировано',                    // Copied
        'morethan10items' => 'Нельзя вложить более 10 файлов!', // You can not embed more than 10 files !
        'editing_message' => 'Редактирование сообщения', // Editing Message
        'editing_with_attachment_error' => 'Во время редактирования нельзя добавлять вложения', // Attachments cannot be added while editing
        'overlayupload' => 'Отпустите, чтобы вложить файл', // Stop dragging to embed the file
        'unknown' => 'Неизвестно',                     // Unknown
        'said' => 'сказал',                                // said
        'reply_text' => '{actor} {сказал.V.PST@actor} в {time}: {quote}',
        'reply_empty' => '{actor} {сказал.V.PST@actor}: {quote}',
        'reply_preview' => '{author}: {quote}',
        'reply_media' => '{actor} {отправил.V.PST@actor} {kind} в {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor} {отправил.V.PST@actor} вложение в {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Исходное сообщение недоступно', // Original message unavailable
        'reply_far' => 'Слишком далеко вверху чата. Нажмите, чтобы перейти туда.', // Too far up the chat. Click to go there.
        'media_image' => 'изображение',               // image
        'media_video' => 'видео',                           // video
        'media_audio' => 'аудио',                           // audio
        'media_file' => 'файл',                              // file
        'download' => 'Нажмите, чтобы скачать загруженный файл', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {файл.N@n} @ {size} КБ',     // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} КБ',                  // {name} @ {size} KB
        'create_group' => 'Создать группу',         // Create Group
        'add_to_group' => 'Добавить в группу',    // Add to Group
        'likes' => 'Оценки',                               // Likes
        'new_message_scroll_klick' => '{n} {новый.ADJ@n} {сообщение.N@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Вложение @ {time}',       // Attachment @ {time}
        'no_likes' => 'Нет оценённых сообщений', // No liked messages
        'group_settings' => 'Настройки группы',   // Group Settings
        'leave_group' => 'Покинуть группу',        // Leave Group
        'leave_confirm' => 'Покинуть эту группу?', // Leave this group?
        'go_to_latest' => 'Нажмите, чтобы вернуться к последним сообщениям', // Click to go back to Latest chat
        'empty' => 'Сообщений пока нет. Напишите что-нибудь, чтобы начать.', // No messages yet. Say something to get started.
        'start_dm' => 'Это начало истории ваших личных сообщений с {name}{INS@name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Добро пожаловать в начало группы {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Добро пожаловать в начало канала {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Не удалось загрузить сообщения. Нажмите, чтобы повторить.', // Could not load messages. Click to retry.
        'send_failed' => 'Не удалось отправить сообщение. Удерживайте, чтобы повторить.', // Failed to send message. Hold to retry.
        'resend' => 'Отправить сообщение повторно', // Resend message
        'send_refused' => 'Ваше сообщение не удалось доставить, потому что у вас нет общего сервера с {получатель.N.INS@peer} или вы отключили личные сообщения на общем сервере, {получатель.N.NOM@peer} принимает личные сообщения только от друзей или {получатель.N.NOM@peer} вас {заблокировал.V.PST@peer}.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Вы отправляете сообщения слишком быстро!', // You're sending messages too quickly!
        'send_too_long' => 'Пожалуйста, сократите своё сообщение. Из вежливости к другим мы установили ограничение в {n} {символ.N.ACC@n}.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Поиск',                                 // Search
        'dm_with' => 'Поиск в ЛС с {name}{INS@name}',   // Search DM with {name}
        'in' => 'Поиск в {name}',                          // Search in {name}
        'filter_from' => 'от',                                 // from
        'filter_mentions' => 'упоминает',               // mentions
        'filter_has' => 'содержит',                      // has
        'answer_user' => 'пользователь',             // user
        'answer_has' => 'ссылка, встраивание или файл', // link, embed or file
        'has_link' => 'ссылка',                            // link
        'has_embed' => 'встраивание',                 // embed
        'has_file' => 'файл',                                // file
        'has_video' => 'видео',                             // video
        'has_image' => 'изображение',                 // image
        'has_sound' => 'звук',                               // sound
        'header_options' => 'Параметры поиска',   // Search Options
        'header_from' => 'От пользователя',        // From User
        'header_mentions' => 'Упоминает пользователя', // Mentions User
        'header_has' => 'Сообщение содержит',   // Message Contains
        'header_history' => 'История',                    // History
        'clear_history' => 'Очистить историю поиска', // Clear Search History
        'no_results' => 'Мы искали повсюду. К сожалению, мы ничего не нашли.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Блин, мы уронили лупу. Эм… попробуете поискать ещё раз?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Сведения о профиле',       // Profile details
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
        'message_button' => 'Сообщение',                // Message
        'block_button' => 'Заблокировать',          // Block
        'unblock_button' => 'Разблокировать',      // Unblock
        'block_confirm' => 'Заблокировать этого пользователя?', // Block this user?
        'shared_friends' => 'Общие {друг.N.NOM.LOW@shared}', // Shared Friends
        'shared_servers' => 'Общие серверы',         // Shared Servers
        'shared_theatres' => 'Общие театры',          // Shared Theatres
        'no_shared_friends' => 'Нет общих друзей', // No shared friends
        'no_shared_servers' => 'Нет общих серверов', // No shared servers
        'no_shared_theatres' => 'Нет общих театров', // No shared theatres
        'pin_limit' => 'Вы достигли лимита закреплённых сообщений. Убрать самое старое, чтобы закрепить это сообщение?',                                       // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => 'Дата регистрации:',                                          // Joined:
        'friends_since' => 'В друзьях с:',                                   // Friends since:
        'go_to_message' => 'Перейти к сообщению',                                   // Go to message
        'add_comment' => 'Добавить комментарий',                                     // Add comment
        'post' => 'Опубликовать',                                            // Post
    ],

    'settings' => [
        'title' => 'Настройки',                         // Settings
        'account_section' => 'Аккаунт',                   // Account & Security
        'session_section' => 'Сессия',                     // Session
        'images_section' => 'Изображения',            // Images
        'profile_section' => 'Профиль',                   // Profile
        'description' => 'Описание',                     // Description
        'description_placeholder' => 'Напишите что-нибудь о себе…', // Write something about yourself…
        'description_preview' => 'Предпросмотр',     // Preview
        'preview_profile' => 'Профиль',                   // Profile
        'preview_friend' => 'Список {друг.N.GEN@friends}', // Friend list
        'preview_speaker' => '{говорящий.N.NOM@you} в театре', // Theatre speaker
        'preview_chat' => 'Сообщение в чате',      // Chat message
        'language' => 'Язык',                                // Language
        'dialect' => 'Диалект',                                         // Dialect
        'lang_auto' => 'Автоматически',             // Automatic
        'seperator' => 'Разделитель',                 // Separator
        'sex' => 'Пол',                                       // Sex
        'sex_female' => 'Ж',                                    // M
        'sex_male' => 'М',                                      // K
        'dm' => 'Тёмная тема',                         // Dark Mode
        'appearance' => 'Внешний вид',                 // Appearance
        'theme' => 'Тема',                                   // Theme
        'theme_light' => 'Светлая',                       // Light
        'theme_dark' => 'Тёмная',                          // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Своя',                            // Custom
        'fonts_reading' => 'Шрифты и чтение',       // Fonts & reading
        'font_size' => 'Размер шрифта',              // Font size
        'message_spacing' => 'Интервал между сообщениями', // Message spacing
        'line_height' => 'Высота строки',            // Line height
        'letter_spacing' => 'Межбуквенный интервал', // Letter spacing
        'chat_group' => 'Чат',                                // Chat
        'emoji_convert' => 'Преобразовывать текст в эмодзи', // Convert text to emoji
        'v31np_down' => 'Открывать .v31np вниз',    // Open .v31np downwards
        'show_blocked' => 'Показывать заблокированные сообщения', // Show blocked messages
        'storage' => 'Хранилище',                       // Storage
        'storage_device' => 'Проно́ занимает {p} этого устройства', // Prono uses {p} of this device
        'storage_videos' => 'Видео',                        // Videos
        'storage_photos' => 'Фото',                          // Photos
        'storage_files' => 'Файлы',                         // Files
        'storage_packs' => 'Наборы',                       // Packs
        'storage_pfps' => 'Фото профиля',             // Profile photos
        'storage_gifs' => 'GIF и эмодзи',                 // GIFs & emojis
        'storage_mesh' => 'Переносимое по mesh-сети', // Mesh carry
        'storage_messages' => 'Сообщения',              // Messages
        'storage_other' => 'Другое',                       // Other
        'storage_autodelete' => 'Автоматически удалять кэшированные медиа', // Auto-delete cached media
        'storage_direct' => 'Личные',                      // Direct
        'storage_groups' => 'Группы',                      // Groups
        'storage_servers' => 'Серверы',                   // Servers
        'storage_cap' => 'Максимальный размер кэша', // Maximum cache size
        'storage_on_device' => 'На этом устройстве', // On this device
        'storage_chat_days' => 'Срок до удаления неоткрытых чатов', // Drop chats unopened for
        'storage_chat_msgs' => 'Сообщения, сохраняемые в каждом чате', // Messages kept per chat
        'storage_gif_history' => 'История GIF',           // GIF history
        'storage_gif_searches' => 'Сохраняемые поисковые запросы GIF', // GIF searches kept
        'storage_emoji_days' => 'Период недавних эмодзи', // Recent emojis span
        'storage_embeds' => 'Предпросмотр ссылок', // Link previews
        'storage_avatars' => 'Фото профиля других людей', // Profile photos of others
        'storage_my_pfps' => 'Мои старые фотографии профиля', // My old profile photos
        'storage_chats' => 'Чаты',                           // Chats
        'storage_media' => 'Медиа',                         // Media
        'storage_audio' => 'Аудио',                         // Audio
        'storage_size' => 'Размер',                        // Size
        'storage_date' => 'Дата',                            // Date
        'storage_large' => '> 5 МБ',                           // > 5 MB
        'step_day' => '1 день',                              // 1 day
        'step_week' => '1 неделя',                         // 1 week
        'step_month' => '1 месяц',                          // 1 month
        'step_months' => '{n} {месяц.N@n}',                 // {n} {month.N@n}
        'step_days' => '{n} {день.N@n}',                     // {n} {day.N@n}
        'step_year' => '1 год',                               // 1 year
        'step_never' => 'Никогда',                        // Never
        'step_all' => 'Все',                                  // All
        'step_last' => '{последний.ADJ@n} {n}',         // Last {n}
        'overlay_position' => 'Положение оверлея', // Overlay position
        'pangram_1' => 'Съешь же ещё этих мягких французских булок, да выпей чаю.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Широкая электрификация южных губерний даст мощный толчок подъёму сельского хозяйства.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Эй, жлоб! Где туз? Прячь юных съёмщиц в шкаф.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Эх, чужак, общий съём цен шляп (юфть) — вдрызг!', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Чушь: гид вёз кэб цапф, юный жмот съел хрящ.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Южно-эфиопский грач увёл мышь за хобот на съезд ящериц.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Экс-граф? Плюш изъят. Бьём чуждый цен хвощ!', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Эх, чужд кайф, сплющь объём вши, грызя цент.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Аэрофотосъёмка ландшафта уже выявила земли богачей и процветающих крестьян.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Подъехал шофёр на рефрижераторе грузить яйца для обучающихся элитных медиков.', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Разрешить отображение активности?', // Allow rich presence?
        'close' => 'Закрыть',                             // Close
        'your_pin' => 'Ваш PIN',                              // Your PIN
        'frni_label' => 'FRNÍ',                                      // FRNÍ
        'public_pin_label' => 'PIN',                                // PIN
        'private_pin_label' => 'PPIN',                               // PPIN
        'your_pin_warn' => 'Ваш PIN — это личный идентификатор. Делитесь им только с доверенными источниками.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Отображаемое имя',     // Display Name
        'change_name' => 'Изменить имя',              // Change Name
        'localsettings' => 'Локаль',                       // Locale
        'change_password' => 'Изменить пароль',    // Change Password
        'current_password' => 'Текущий пароль',     // Current Password
        'new_password' => 'Новый пароль',             // New Password
        'confirm_password' => 'Подтвердите пароль', // Confirm Password
        'avatar' => 'Аватар',                              // Avatar
        'ambiance' => 'Фоновое изображение',   // Ambiance Image
        'upload_avatar' => 'Загрузить аватар',    // Upload Avatar
        'upload_ambiance' => 'Загрузить фон',        // Upload Ambiance
        'max_size' => 'Макс. 500 КБ',                      // Max 500 KB
        'logout' => 'Выйти',                                // Logout
        'logout_desc' => 'Завершить текущую сессию', // End your current session
        'save' => 'Сохранить',                          // Save
        'saved' => 'Сохранено',                         // Saved
        'error_name_taken' => 'Имя уже занято',      // Name already taken
        'error_wrong_password' => 'Неверный пароль', // Wrong password
        'error_file_too_large' => 'Файл слишком большой (макс. 500 КБ)', // File too large (max 500 KB)
        'error_invalid_file' => 'Недопустимый тип файла', // Invalid file type
        'notifications' => 'УВЕДОМЛЕНИЯ',             // Notifications
        'global_mute' => 'Отключить все звуки', // Global Mute
        'notification_types' => 'Типы уведомлений', // Notification Types
        'friend_requests' => 'Запросы в друзья',   // Friend Requests
        'muting_settings' => 'Настройки отключения звука', // Muting Settings
        'friend_mute' => 'Отключить уведомления о заявках в друзья', // Friend request notification mute
        'friend_change_mute' => 'Отключить уведомления об изменениях в друзьях', // Friend change notification mute
        'message_mute' => 'Отключить уведомления о сообщениях', // Message notification mute
        'call_mute' => 'Отключить уведомления о звонках', // Call notification mute
        'friend_changes' => 'Друг принят или удалён', // Friend accepted or removed
        'wall_posts' => 'Записи на моей стене',                                      // Posts on my wall
        'wall_replies' => 'Ответы мне на стенах',                                    // Replies to me on walls
        'wall_mentions' => 'Упоминания на стенах',                                   // Mentions on walls
        'direct_messages' => 'Личные сообщения',  // Direct Messages
        'server_mentions' => 'Упоминания',             // Mentions
        'mention_mute_prompt' => 'Отключить уведомления об упоминаниях', // Mention notification mute
        'lock_preview' => 'Предпросмотр на экране блокировки', // Lock screen preview
        'lock_full' => 'Показывать отправителя и сообщение', // Show sender and message
        'lock_sender' => 'Показывать только отправителя', // Show sender only
        'lock_none' => 'Ничего не показывать', // Show nothing
        'account_settings' => 'НАСТРОЙКИ АККАУНТА', // ACCOUNT SETTINGS
        'current_email' => 'Текущая электронная почта', // Current Electronic Mail
        'friend_request_filtering' => 'Фильтрация запросов в друзья', // Friend Request Filtering
        'filter_everyone' => 'Все',                           // Everyone
        'filter_fof' => 'Только друзья {друг.N.GEN@friends}', // Only friends of friends
        'dm_permissions' => 'Разрешения личных сообщений', // Direct Message Permissions
        'dm_server_members' => 'Разрешить ЛС от участников сервера', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Разрешить ЛС от говорящих в театре', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Разрешить ЛС от слушателей театра', // Allow DMs from Theatre listeners
        'dm_groups' => 'Разрешить ЛС из групп', // Allow DMs from groups
        'dm_strangers' => 'Разрешить личные сообщения от незнакомцев', // Allow DMs from strangers
        'can_be_callen_by' => 'Разрешения голосового чата', // Voice Chat Permissions
        'vc_server_members' => 'Разрешить голосовые чаты от участников сервера', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Разрешить голосовые чаты от ораторов театра', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Разрешить голосовые чаты от слушателей театра', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Разрешить голосовые чаты от групп', // Allow Voice Chats from groups
        'vc_strangers' => 'Разрешить голосовые чаты от незнакомцев', // Allow Voice Chats from strangers
        'wall_permissions' => 'Кто может писать на моей стене',                                // Writers of My Wall
        'wall_friends' => '{друг.N.NOM@friends}',                                    // Friends
        'wall_fof' => 'Друзья {друг.N.GEN@friends}',                                        // Friends of friends
        'wall_all' => 'Все',                                        // Everyone
        'chat_settings' => 'Настройки чата',        // Chat Settings
        'split_text_prompt' => 'Разделять длинные сообщения', // Split long messages
        'setting_apperance' => 'Показывать все настройки на одной странице', // Show all settings on one page
        'junicode_show_prompt' => 'Использовать версию сайта с засечками', // Use the serif version of the website
        'maru_marks' => 'Использовать версии мару', // Use the maru versions
        'off_set' => 'Смещение времени',          // Time offset
        'day_time_saving' => 'Летнее время',          // Daylight saving time
        'session_management' => 'Управление сессиями', // Session Management
        'log_all_out' => 'ВЫЙТИ ВЕЗДЕ [ ЗАВЕРШИТЬ ВСЕ СЕССИИ ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Устройства',             // Devices
        'this_device' => 'это устройство',          // This device
        'log_out_device' => 'Выйти',                        // Log out
        'devices_empty' => 'Нет активных устройств', // No active devices
        'view_people' => 'Показать участников', // Show members
        'delete_account' => 'Удалить аккаунт',     // Delete account
        'node_section' => 'Узел',                            // Node
        'node_carry' => 'Переносить для других', // Carry for others
        'node_cap' => 'Хранилище для переносимых пакетов', // Storage for carried packets
        'node_links' => 'Связи',                            // Links
        'node_lan' => 'Та же сеть',                      // Same network
        'node_radio' => 'Bluetooth и Wi-Fi Direct',             // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Интернет',                   // Internet
        'node_order' => 'Порядок отправки',       // Send order
        'node_order_api1' => 'Сначала API1',              // API1 first
        'node_order_mesh' => 'Сначала от узла к узлу', // Node to node first
        'delete_account_confirm' => 'Осиротить этот аккаунт? Ваше имя, почта и изображения будут стёрты без возможности восстановления. Ваши сообщения останутся, приписанные {анонимный.ADJ.DAT@you} сироте. Вы уверены?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Про́нная сеть исправила уже виденные вами сообщения или уже виденных вами участников.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Исправить сейчас',       // Correct now
        'prompt_later' => 'Позже',                          // Later
    ],

    'groups' => [
        'title' => 'Группы',                               // Groups
        'count' => 'Группы ({count})',                     // Groups ({count})
        'empty' => 'Пока нет групп',                 // No groups yet
        'group_of' => 'Группа: {names}',                   // Group of : {names}
        'create' => 'Введите название группы', // Enter a name for the group
    ],

    'status' => [
        'online' => 'В сети',                   // Online
        'away' => '{отошёл.V@name}',           // Away
        'dnd' => 'Не беспокоить',        // Do Not Disturb
        'offline' => 'Не в сети',             // Offline
        'set_status' => 'Задать статус', // Set Status
    ],

    'notifications' => [
        'title' => 'Уведомления',                     // Notifications
        'empty' => 'Нет уведомлений',              // No notifications
        'friend_request' => '{name} {отправил.V.PST@name} вам запрос в друзья', // {name} sent you a friend request
        'friend_accept' => 'Теперь вы друзья с {name}{INS@name}', // You are now friends with {name}
        'friend_remove' => '{name} {удалил.V.PST@name} вас из друзей', // {name} removed you as a friend
        'mention' => '{name} {упомянул.V.PST@name} вас', // {name} mentioned you
        'wall_post' => '{name} {написал.V.PST@name} на вашей стене',                                       // {name} wrote on your wall
        'wall_reply' => '{name} {ответил.V.PST@name} вам на стене',                                      // {name} replied to you on a wall
        'wall_mention' => '{name} {упомянул.V.PST@name} вас на стене',                                    // {name} mentioned you on a wall
        'server_invite' => '{name} {пригласил.V.PST@name} вас в {server}', // {name} invited you to {server}
        'mark_read' => 'Отметить прочитанным', // Mark as read
        'clear_all' => 'Очистить всё',                // Clear all
        'as_of' => 'По состоянию на {date}',        // As of {date}
        'channel_messages' => 'Сообщения',              // Messages
        'channel_calls' => 'Звонки',                       // Calls
        'channel_service' => 'Фоновое соединение', // Background connection
        'service_text' => 'Получение уведомлений', // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'имя#1234',                          // username#1234
        'button' => 'Добавить',                          // Add
        'success' => 'Запрос в друзья отправлен', // Friend request sent
        'error_not_found' => 'Пользователь не найден', // User not found
        'error_invalid_format' => 'Используйте формат: имя#1234', // Use format: username#1234
        'error_self' => 'Нельзя добавить себя', // Cannot add yourself
        'error_already_friends' => 'Уже {друг.N.NOM.LOW@pair}', // Already friends
        'error_pending' => 'Запрос ожидает',        // Request pending
        'error_blocked' => 'Заблокировано',         // Blocked
        'error_system' => 'Систему нельзя добавить в друзья', // Cannot friend system
        'error_other' => 'Хм, не получилось. Проверьте, что регистр букв, написание, все пробелы и цифры указаны верно.', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Настройки',                      // Settings
        'set_status' => 'Задать статус',             // Set Status
        'view_profile' => 'Открыть профиль',       // View Profile
        'open_my_profile' => 'Открыть мой профиль', // Open my profile
    ],

    'recent' => [
        'title' => 'Недавние беседы', // Recent Conversations
        'empty' => 'Пока нет бесед',    // No conversations yet
    ],

    'people' => [
        'title' => 'Люди и серверы', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Открыть профиль',       // Open profile
        'search_from' => 'Искать сообщения',      // Search messages
        'read_all' => 'Прочитать всё',               // Read all
        'silence' => 'Отключить уведомления', // Silence
        'unsilence' => 'Включить уведомления', // Unsilence
        'pin' => 'Закрепить',                           // Pin
        'unpin' => 'Открепить',                         // Unpin
        'close' => 'Закрыть',                             // Close
        'remove_friend' => 'Удалить из {друзья.N.GEN@target}', // Remove Friend
        'leave_group' => 'Покинуть группу',        // Leave group
        'remove_from_group' => 'Удалить из группы', // Remove from group
        'set_owner' => 'Сделать {владелец.N.INS@target}', // Make owner
        'set_owner_confirm' => 'Сделать этого человека {владелец.N.INS@target}? Вы передадите свои права {владелец.N.GEN@you}.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Удалить этого человека из группы?', // Remove this person from the group?
        'block_confirm' => 'Заблокировать {этот_пользователь.N.ACC@target}? Вы больше не будете видеть друг друга.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} {добавил.V.PST@actor} {target}{ACC@target}', // {actor} added {target}
        'member_remove' => '{actor} {удалил.V.PST@actor} {target}{ACC@target}', // {actor} removed {target}
        'member_leave' => '{actor} {покинул.V.PST@actor}', // {actor} left
        'member_join' => '{actor} {присоединился.V.PST@actor}', // {actor} joined
        'call' => '{actor} {начал.V.PST@actor} звонок, который длился {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Вы пропустили звонок от {actor}{GEN@actor}', // You missed a call from {actor}
        'group_rename' => '{actor} {назвал.V.PST@actor} группу « {name} »', // {actor} named the group « {name} »
        'group_icon' => '{actor} {изменил.V.PST@actor} значок группы', // {actor} changed the group icon
        'group_create' => '{actor} {создал.V.PST@actor} группу', // {actor} created the group
        'owner_change' => 'Теперь {target} — {владелец.N.NOM@target}', // {target} is now the owner
        'friend' => '{actor} и {target} теперь {друг.N.NOM.LOW@pair}', // {actor} and {target} are now friends
        'like' => '{actor} {оценил.V.PST@actor} {n} {сообщение.N@n}', // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'ПОИСК ЭМОДЗИ...',           // SEARCH EMOJIS...
        'not_found' => 'ЭМОДЗИ НЕ НАЙДЕНЫ',  // NO EMOJIS FOUND
        'recents' => 'НЕДАВНИЕ ЭМОДЗИ',       // RECENT EMOJIS
        'smileys' => 'СМАЙЛИКИ И ЭМОЦИИ',    // SMILEYS AND EMOTION
        'people' => 'ЛЮДИ И ТЕЛО',                 // PEOPLE AND BODY
        'animals' => 'ЖИВОТНЫЕ И ПРИРОДА',  // ANIMALS AND NATURE
        'food' => 'ЕДА И НАПИТКИ',               // FOOD AND DRINK
        'activities' => 'АКТИВНОСТИ',             // ACTIVITIES
        'travel' => 'ПУТЕШЕСТВИЯ И МЕСТА', // TRAVEL & PLACES
        'objects' => 'ПРЕДМЕТЫ',                    // OBJECTS
        'symbols' => 'СИМВОЛЫ',                      // SYMBOLS
        'flags' => 'ФЛАГИ',                            // FLAGS
        'custom' => 'СВОИ',                             // CUSTOM
        'user' => 'ВАШИ ЭМОДЗИ',                  // YOUR EMOJIS
        'tabs_emojis' => 'ЭМОДЗИ',                    // EMOJIS
        'tabs_gifs' => 'GIF',                               // GIFS
    ],

    'gif' => [
        'tab_history' => 'ИСТОРИЯ',                       // HISTORY
        'tab_liked' => 'ПОНРАВИВШИЕСЯ',             // LIKED
        'tab_tenor' => 'GIF',                                    // GIFS
        'search' => 'ПОИСК GIF...',                         // SEARCH GIFS...
        'loading' => 'Загрузка...',                      // Loading...
        'error' => 'Не удалось загрузить GIF', // Could not load GIFs
        'empty' => 'Здесь пока ничего нет',    // Nothing here yet
        'powered_by' => 'Работает на KLIPY',           // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Настроить изображение',  // Adjust image
        'apply' => 'Применить',                         // Apply
        'cancel' => 'Отмена',                              // Cancel
        'reset' => 'Сбросить',                           // Reset
        'zoom' => 'Масштаб',                              // Zoom
        'trim' => 'Обрезка',                              // Trim
        'processing' => 'Обработка…',                 // Processing…
        'drag_hint' => 'Перетащите для перемещения · прокрутка для масштаба', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Закрыть',                          // Close
        'download' => 'Скачать',                       // Download
        'open_original' => 'Открыть оригинал', // Open original
    ],

    'image' => [
        'change' => 'Изменить',       // Change
        'view' => 'Просмотр',         // View
        'revert' => 'Вернуть',         // Revert
        'uploading' => 'Загрузка…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Не авторизованы',       // Unauthorised
        'invalid_pin' => 'Неверный PIN',                 // Invalid PIN
        'user_not_found' => 'Пользователь не найден', // User not found
        'talk_not_found' => 'Беседа не найдена',  // Talk not found
        'invalid_talk' => 'Недопустимая беседа', // Invalid talk
        'access_denied' => 'Доступ запрещён',      // Access denied
    ],

    'names' => [
        'cases' => 'ACC GEN INS', // (not in base English)
        'join' => '-', // (not in base English)
        'compound' => [
            'ACC' => '234', // (not in base English)
        ],
        'plural' => [
            '1' => 'SG', // (not in base English)
            '2' => 'PAUC', // (not in base English)
            '3' => 'PAUC', // (not in base English)
            '4' => 'PAUC', // (not in base English)
            '11' => 'PL', // (not in base English)
            '12' => 'PL', // (not in base English)
            '13' => 'PL', // (not in base English)
            '14' => 'PL', // (not in base English)
            'other' => 'PL', // (not in base English)
        ],
        'number' => [
            '0' => [
                'word' => 'ноль', // (not in base English)
                'MASC' => [
                    'GEN' => 'я', // (not in base English)
                    'INS' => 'ём', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'я', // (not in base English)
                    'INS' => 'ём', // (not in base English)
                ],
            ],
            '1' => [
                'word' => 'один', // (not in base English)
                'MASC' => [
                    'ACC' => 'ного', // (not in base English)
                    'GEN' => 'ного', // (not in base English)
                    'INS' => 'ним', // (not in base English)
                ],
                'FEM' => [
                    'ACC' => 'у', // (not in base English)
                    'GEN' => 'ой', // (not in base English)
                    'INS' => 'ой', // (not in base English)
                ],
            ],
            '2' => [
                'word' => 'два', // (not in base English)
                'MASC' => [
                    'ACC' => 'ух', // (not in base English)
                    'GEN' => 'ух', // (not in base English)
                    'INS' => 'умя', // (not in base English)
                ],
                'FEM' => [
                    'ACC' => 'ух', // (not in base English)
                    'GEN' => 'ух', // (not in base English)
                    'INS' => 'умя', // (not in base English)
                ],
            ],
            '3' => [
                'word' => 'три', // (not in base English)
                'MASC' => [
                    'ACC' => 'ёх', // (not in base English)
                    'GEN' => 'ёх', // (not in base English)
                    'INS' => 'емя', // (not in base English)
                ],
                'FEM' => [
                    'ACC' => 'ёх', // (not in base English)
                    'GEN' => 'ёх', // (not in base English)
                    'INS' => 'емя', // (not in base English)
                ],
            ],
            '4' => [
                'word' => 'четыре', // (not in base English)
                'MASC' => [
                    'ACC' => 'ёх', // (not in base English)
                    'GEN' => 'ёх', // (not in base English)
                    'INS' => 'ьмя', // (not in base English)
                ],
                'FEM' => [
                    'ACC' => 'ёх', // (not in base English)
                    'GEN' => 'ёх', // (not in base English)
                    'INS' => 'ьмя', // (not in base English)
                ],
            ],
            '5' => [
                'word' => 'пять', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '6' => [
                'word' => 'шесть', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '7' => [
                'word' => 'семь', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '8' => [
                'word' => 'восемь', // (not in base English)
                'MASC' => [
                    'GEN' => 'ьми', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ьми', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '9' => [
                'word' => 'девять', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '10' => [
                'word' => 'десять', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '11' => [
                'word' => 'одиннадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '12' => [
                'word' => 'двенадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '13' => [
                'word' => 'тринадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '14' => [
                'word' => 'четырнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '15' => [
                'word' => 'пятнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '16' => [
                'word' => 'шестнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '17' => [
                'word' => 'семнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '18' => [
                'word' => 'восемнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '19' => [
                'word' => 'девятнадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '20' => [
                'word' => 'двадцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '30' => [
                'word' => 'тридцать', // (not in base English)
                'MASC' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ю', // (not in base English)
                ],
            ],
            '40' => [
                'word' => 'сорок', // (not in base English)
                'MASC' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
            ],
            '50' => [
                'word' => 'пятьдесят', // (not in base English)
                'MASC' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
            ],
            '60' => [
                'word' => 'шестьдесят', // (not in base English)
                'MASC' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
            ],
            '70' => [
                'word' => 'семьдесят', // (not in base English)
                'MASC' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'идесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
            ],
            '80' => [
                'word' => 'восемьдесят', // (not in base English)
                'MASC' => [
                    'GEN' => 'ьмидесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ьмидесяти', // (not in base English)
                    'INS' => 'юдесятью', // (not in base English)
                ],
            ],
            '90' => [
                'word' => 'девяносто', // (not in base English)
                'MASC' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
            ],
            '100' => [
                'word' => 'сто', // (not in base English)
                'MASC' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'а', // (not in base English)
                ],
            ],
            '200' => [
                'word' => 'двести', // (not in base English)
                'MASC' => [
                    'GEN' => 'ухсот', // (not in base English)
                    'INS' => 'умястами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ухсот', // (not in base English)
                    'INS' => 'умястами', // (not in base English)
                ],
            ],
            '300' => [
                'word' => 'триста', // (not in base English)
                'MASC' => [
                    'GEN' => 'ёхсот', // (not in base English)
                    'INS' => 'емястами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ёхсот', // (not in base English)
                    'INS' => 'емястами', // (not in base English)
                ],
            ],
            '400' => [
                'word' => 'четыреста', // (not in base English)
                'MASC' => [
                    'GEN' => 'ёхсот', // (not in base English)
                    'INS' => 'ьмястами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ёхсот', // (not in base English)
                    'INS' => 'ьмястами', // (not in base English)
                ],
            ],
            '500' => [
                'word' => 'пятьсот', // (not in base English)
                'MASC' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
            ],
            '600' => [
                'word' => 'шестьсот', // (not in base English)
                'MASC' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
            ],
            '700' => [
                'word' => 'семьсот', // (not in base English)
                'MASC' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
            ],
            '800' => [
                'word' => 'восемьсот', // (not in base English)
                'MASC' => [
                    'GEN' => 'ьмисот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ьмисот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
            ],
            '900' => [
                'word' => 'девятьсот', // (not in base English)
                'MASC' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'исот', // (not in base English)
                    'INS' => 'юстами', // (not in base English)
                ],
            ],
            '1000' => [
                'word' => 'тысяча', // (not in base English)
                'SG' => [
                    'ACC' => 'у', // (not in base English)
                    'GEN' => 'и', // (not in base English)
                    'INS' => 'ей', // (not in base English)
                ],
                'PAUC' => [
                    'INS' => 'ами', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
            '1000000' => [
                'word' => 'миллион', // (not in base English)
                'SG' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'ом', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ов', // (not in base English)
                    'INS' => 'ми', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
            '1000000000' => [
                'word' => 'миллиард', // (not in base English)
                'SG' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'ом', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ов', // (not in base English)
                    'INS' => 'ми', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
            '1000000000000' => [
                'word' => 'триллион', // (not in base English)
                'SG' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'ом', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ов', // (not in base English)
                    'INS' => 'ми', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
            '1000000000000000' => [
                'word' => 'квадриллион', // (not in base English)
                'SG' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'ом', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ов', // (not in base English)
                    'INS' => 'ми', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
            '1000000000000000000' => [
                'word' => 'квинтиллион', // (not in base English)
                'SG' => [
                    'GEN' => 'а', // (not in base English)
                    'INS' => 'ом', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ов', // (not in base English)
                    'INS' => 'ми', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ами', // (not in base English)
                ],
            ],
        ],
        'script' => 'абвгдежзийклмнопрстуфхцчшэ', // (not in base English)
        'pair' => [
            'th' => 'þ', // (not in base English)
            'sh' => 'ș', // (not in base English)
            'ch' => 'č', // (not in base English)
            'zh' => 'ż', // (not in base English)
            'ya' => 'я', // (not in base English)
            'yo' => 'ё', // (not in base English)
            'yu' => 'ю', // (not in base English)
            'ye' => 'е', // (not in base English)
            'ck' => 'k', // (not in base English)
            'ee' => 'i', // (not in base English)
            'oo' => 'u', // (not in base English)
            'ph' => 'f', // (not in base English)
            'ts' => 'ț', // (not in base English)
            'tz' => 'ț', // (not in base English)
            'kh' => 'h', // (not in base English)
            'tch' => 'č', // (not in base English)
            'chr' => 'kr', // (not in base English)
            'sch' => 'ș', // (not in base English)
            'shch' => 'щ', // (not in base English)
        ],
        'when' => [
            'y' => [
                'prev' => 'bcdfghjklmnpqrstvwxz', // (not in base English)
                'to' => 'i', // (not in base English)
            ],
            'c' => [
                'next' => 'eiy', // (not in base English)
                'to' => 's', // (not in base English)
            ],
            'i' => [
                'prev' => 'aeo', // (not in base English)
                'to' => 'й', // (not in base English)
            ],
        ],
        'letter' => [
            'c' => 'k', // (not in base English)
            'q' => 'k', // (not in base English)
            'x' => 'ks', // (not in base English)
            'w' => 'v', // (not in base English)
            'ù' => 'v', // (not in base English)
            'ç' => 'č', // (not in base English)
            'ć' => 'č', // (not in base English)
            'ş' => 'ș', // (not in base English)
            'š' => 'ș', // (not in base English)
            'ž' => 'ż', // (not in base English)
            'ä' => 'э', // (not in base English)
            'æ' => 'э', // (not in base English)
            'ö' => 'ё', // (not in base English)
            'ø' => 'ё', // (not in base English)
            'œ' => 'ё', // (not in base English)
            'ü' => 'ю', // (not in base English)
            'ı' => 'ы', // (not in base English)
            'ß' => 'ss', // (not in base English)
            'ł' => 'l', // (not in base English)
            'đ' => 'd', // (not in base English)
            'ð' => 'd', // (not in base English)
        ],
        'end' => [
            'ia' => 'ия', // (not in base English)
        ],
        'close' => [
            'MASC' => [
                'i' => [
                    'after' => 'бвгджзклмнпрстфхцчшщ', // (not in base English)
                    'to' => 'ий', // (not in base English)
                ],
                'ii' => [
                    'after' => 'бвгджзклмнпрстфхцчшщ', // (not in base English)
                    'to' => 'ий', // (not in base English)
                ],
            ],
        ],
        'decline' => [
            '1' => [
                'end' => 'уа', // (not in base English)
            ],
            '2' => [
                'end' => 'ия', // (not in base English)
                'ACC' => 'ию', // (not in base English)
                'GEN' => 'ии', // (not in base English)
                'INS' => 'ией', // (not in base English)
            ],
            '3' => [
                'after' => 'гкх', // (not in base English)
                'end' => 'а', // (not in base English)
                'ACC' => 'у', // (not in base English)
                'GEN' => 'и', // (not in base English)
                'INS' => 'ой', // (not in base English)
            ],
            '4' => [
                'after' => 'жчшщ', // (not in base English)
                'end' => 'а', // (not in base English)
                'ACC' => 'у', // (not in base English)
                'GEN' => 'и', // (not in base English)
                'INS' => 'ей', // (not in base English)
            ],
            '5' => [
                'after' => 'ц', // (not in base English)
                'end' => 'а', // (not in base English)
                'ACC' => 'у', // (not in base English)
                'GEN' => 'ы', // (not in base English)
                'INS' => 'ей', // (not in base English)
            ],
            '6' => [
                'end' => 'а', // (not in base English)
                'ACC' => 'у', // (not in base English)
                'GEN' => 'ы', // (not in base English)
                'INS' => 'ой', // (not in base English)
            ],
            '7' => [
                'end' => 'я', // (not in base English)
                'ACC' => 'ю', // (not in base English)
                'GEN' => 'и', // (not in base English)
                'INS' => 'ей', // (not in base English)
            ],
            '8' => [
                'only' => 'FEM', // (not in base English)
                'end' => 'ь', // (not in base English)
                'ACC' => 'ь', // (not in base English)
                'GEN' => 'и', // (not in base English)
                'INS' => 'ью', // (not in base English)
            ],
            '9' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ь', // (not in base English)
                'ACC' => 'я', // (not in base English)
                'GEN' => 'я', // (not in base English)
                'INS' => 'ем', // (not in base English)
            ],
            '10' => [
                'only' => 'MASC', // (not in base English)
                'after' => 'аеёиоуыэюя', // (not in base English)
                'end' => 'й', // (not in base English)
                'ACC' => 'я', // (not in base English)
                'GEN' => 'я', // (not in base English)
                'INS' => 'ем', // (not in base English)
            ],
            '11' => [
                'only' => 'MASC', // (not in base English)
                'after' => 'жчшщц', // (not in base English)
                'ACC' => 'а', // (not in base English)
                'GEN' => 'а', // (not in base English)
                'INS' => 'ем', // (not in base English)
            ],
            '12' => [
                'only' => 'MASC', // (not in base English)
                'after' => 'бвгдзклмнпрстфх', // (not in base English)
                'ACC' => 'а', // (not in base English)
                'GEN' => 'а', // (not in base English)
                'INS' => 'ом', // (not in base English)
            ],
        ],
    ],

    'ru' => [
        'choice' => [
            'vy' => 'Вы', // (not in base English)
            'ty' => 'Ты', // (not in base English)
        ],
        'app_label' => 'Про́нное обращение', // (not in base English)
    ],

    'prono' => [
        'ty' => [
            'welcome.subtitle' => 'Выбери беседу на боковой панели или начни новую.', // (not in base English)
            'friends.empty_blocked' => 'Твоя дверь ни для кого не заперта.', // (not in base English)
            'friends.error_no_request' => 'Нет ожидающего запроса, который ты {мог.V.PST@you} бы принять', // (not in base English)
            'friends.error_not_yours' => 'Это не твой ожидающий запрос', // (not in base English)
            'dms.empty' => 'Добавь друзей, чтобы начать общение', // (not in base English)
            'servers.empty' => 'Присоединись к серверу или создай его', // (not in base English)
            'chat.input_placeholder' => 'Введи сообщение...', // (not in base English)
            'chat.listener_notice' => 'Ты {слушатель.N.NOM@you}', // (not in base English)
            'chat.untrusten_media' => 'Ненадёжные медиа — нажми, чтобы загрузить', // (not in base English)
            'chat.untrusten_media_confirm' => 'Ты {уверен.ADJ@you}? Медиа будут загружены напрямую из источника, который увидит твой IP-адрес.', // (not in base English)
            'chat.overlayupload' => 'Отпусти, чтобы вложить файл', // (not in base English)
            'chat.reply_far' => 'Слишком далеко вверху чата. Нажми, чтобы перейти туда.', // (not in base English)
            'chat.download' => 'Нажми, чтобы скачать загруженный файл', // (not in base English)
            'chat.go_to_latest' => 'Нажми, чтобы вернуться к последним сообщениям', // (not in base English)
            'chat.empty' => 'Сообщений пока нет. Напиши что-нибудь, чтобы начать.', // (not in base English)
            'chat.start_dm' => 'Это начало истории твоих личных сообщений с {name}{INS@name}.', // (not in base English)
            'chat.load_failed' => 'Не удалось загрузить сообщения. Нажми, чтобы повторить.', // (not in base English)
            'chat.send_failed' => 'Не удалось отправить сообщение. Удерживай, чтобы повторить.', // (not in base English)
            'chat.send_refused' => 'Твоё сообщение не удалось доставить, потому что у тебя нет общего сервера с {получатель.N.INS@peer} или ты {отключил.V.PST@you} личные сообщения на общем сервере, {получатель.N.NOM@peer} принимает личные сообщения только от друзей или {получатель.N.NOM@peer} тебя {заблокировал.V.PST@peer}.', // (not in base English)
            'chat.send_rate_limited' => 'Ты отправляешь сообщения слишком быстро!', // (not in base English)
            'chat.send_too_long' => 'Пожалуйста, сократи своё сообщение. Из вежливости к другим мы установили ограничение в {n} {символ.N.ACC@n}.', // (not in base English)
            'search.error' => 'Блин, мы уронили лупу. Эм… попробуешь поискать ещё раз?', // (not in base English)
            'settings.description_placeholder' => 'Напиши что-нибудь о себе…', // (not in base English)
            'settings.your_pin' => 'Твой PIN', // (not in base English)
            'settings.your_pin_warn' => 'Твой PIN — это личный идентификатор. Делись им только с доверенными источниками.', // (not in base English)
            'settings.confirm_password' => 'Подтверди пароль', // (not in base English)
            'settings.delete_account_confirm' => 'Осиротить этот аккаунт? Твоё имя, почта и изображения будут стёрты без возможности восстановления. Твои сообщения останутся, приписанные {анонимный.ADJ.DAT@you} сироте. Ты {уверен.ADJ@you}?', // (not in base English)
            'mesh.prompt_text' => 'Про́нная сеть исправила уже виденные тобой сообщения или уже виденных тобой участников.', // (not in base English)
            'groups.create' => 'Введи название группы', // (not in base English)
            'notifications.friend_request' => '{name} {отправил.V.PST@name} тебе запрос в друзья', // (not in base English)
            'notifications.friend_accept' => 'Теперь ты дружишь с {name}{INS@name}', // (not in base English)
            'notifications.friend_remove' => '{name} {удалил.V.PST@name} тебя из друзей', // (not in base English)
            'notifications.mention' => '{name} {упомянул.V.PST@name} тебя', // (not in base English)
            'notifications.wall_post' => '{name} {написал.V.PST@name} на твоей стене', // (not in base English)
            'notifications.wall_reply' => '{name} {ответил.V.PST@name} тебе на стене', // (not in base English)
            'notifications.wall_mention' => '{name} {упомянул.V.PST@name} тебя на стене', // (not in base English)
            'profile.pin_limit' => 'Ты достиг лимита закреплённых сообщений. Убрать самое старое, чтобы закрепить это сообщение?', // (not in base English)
            'notifications.server_invite' => '{name} {пригласил.V.PST@name} тебя в {server}', // (not in base English)
            'add_friend.error_invalid_format' => 'Используй формат: имя#1234', // (not in base English)
            'add_friend.error_other' => 'Хм, не получилось. Проверь, что регистр букв, написание, все пробелы и цифры указаны верно.', // (not in base English)
            'action_menu.set_owner_confirm' => 'Сделать этого человека {владелец.N.INS@target}? Ты передашь свои права {владелец.N.GEN@you}.', // (not in base English)
            'system.call_missed' => 'Ты {пропустил.V.PST@you} звонок от {actor}{GEN@actor}', // (not in base English)
            'emoji.user' => 'ТВОИ ЭМОДЗИ', // (not in base English)
            'crop.drag_hint' => 'Перетащи для перемещения · прокрутка для масштаба', // (not in base English)
            'errors.unauthorized' => 'Не {авторизован.V.PTCP@you}', // (not in base English)
        ],
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n % 10 = 1 and n % 100 != 11',          // n = 1
        'PAUC' => 'n % 10 = 2..4 and n % 100 != 12..14', // (not in base English)
        'PL' => '',                                      // 
        'quote' => [
            '1' => '«…»',   // ‘…’
            '2' => '„…“', // “…”
        ],
        'apostrophe' => '’',                           // ’
    ],

    'forms' => [
        'уверен.ADJ.MASC.SG' => 'уверен', // (not in base English)
        'уверен.ADJ.FEM.SG' => 'уверена', // (not in base English)
        'мог.V.PST.MASC.SG' => 'мог', // (not in base English)
        'мог.V.PST.FEM.SG' => 'могла', // (not in base English)
        'отключил.V.PST.MASC.SG' => 'отключил', // (not in base English)
        'отключил.V.PST.FEM.SG' => 'отключила', // (not in base English)
        'пропустил.V.PST.MASC.SG' => 'пропустил', // (not in base English)
        'пропустил.V.PST.FEM.SG' => 'пропустила', // (not in base English)
        'новый.ADJ.SG' => 'новое', // (not in base English)
        'новый.ADJ.PAUC' => 'новых', // (not in base English)
        'новый.ADJ.PL' => 'новых', // (not in base English)
        'сообщение.N.SG' => 'сообщение', // (not in base English)
        'сообщение.N.PAUC' => 'сообщения', // (not in base English)
        'сообщение.N.PL' => 'сообщений', // (not in base English)
        'файл.N.SG' => 'файл', // (not in base English)
        'файл.N.PAUC' => 'файла', // (not in base English)
        'файл.N.PL' => 'файлов', // (not in base English)
        'символ.N.ACC.SG' => 'символ', // (not in base English)
        'символ.N.ACC.PAUC' => 'символа', // (not in base English)
        'символ.N.ACC.PL' => 'символов', // (not in base English)
        'месяц.N.SG' => 'месяц', // (not in base English)
        'месяц.N.PAUC' => 'месяца', // (not in base English)
        'месяц.N.PL' => 'месяцев', // (not in base English)
        'день.N.SG' => 'день', // (not in base English)
        'день.N.PAUC' => 'дня', // (not in base English)
        'день.N.PL' => 'дней', // (not in base English)
        'последний.ADJ.SG' => 'Последняя', // (not in base English)
        'последний.ADJ.PAUC' => 'Последние', // (not in base English)
        'последний.ADJ.PL' => 'Последние', // (not in base English)
        'сказал.V.PST.MASC.SG' => 'сказал', // (not in base English)
        'сказал.V.PST.FEM.SG' => 'сказала', // (not in base English)
        'отправил.V.PST.MASC.SG' => 'отправил', // (not in base English)
        'отправил.V.PST.FEM.SG' => 'отправила', // (not in base English)
        'удалил.V.PST.MASC.SG' => 'удалил', // (not in base English)
        'удалил.V.PST.FEM.SG' => 'удалила', // (not in base English)
        'упомянул.V.PST.MASC.SG' => 'упомянул', // (not in base English)
        'упомянул.V.PST.FEM.SG' => 'упомянула', // (not in base English)
        'написал.V.PST.MASC.SG' => 'написал', // (not in base English)
        'написал.V.PST.FEM.SG' => 'написала', // (not in base English)
        'ответил.V.PST.MASC.SG' => 'ответил', // (not in base English)
        'ответил.V.PST.FEM.SG' => 'ответила', // (not in base English)
        'пригласил.V.PST.MASC.SG' => 'пригласил', // (not in base English)
        'пригласил.V.PST.FEM.SG' => 'пригласила', // (not in base English)
        'добавил.V.PST.MASC.SG' => 'добавил', // (not in base English)
        'добавил.V.PST.FEM.SG' => 'добавила', // (not in base English)
        'покинул.V.PST.MASC.SG' => 'покинул', // (not in base English)
        'покинул.V.PST.FEM.SG' => 'покинула', // (not in base English)
        'присоединился.V.PST.MASC.SG' => 'присоединился', // (not in base English)
        'присоединился.V.PST.FEM.SG' => 'присоединилась', // (not in base English)
        'начал.V.PST.MASC.SG' => 'начал', // (not in base English)
        'начал.V.PST.FEM.SG' => 'начала', // (not in base English)
        'назвал.V.PST.MASC.SG' => 'назвал', // (not in base English)
        'назвал.V.PST.FEM.SG' => 'назвала', // (not in base English)
        'изменил.V.PST.MASC.SG' => 'изменил', // (not in base English)
        'изменил.V.PST.FEM.SG' => 'изменила', // (not in base English)
        'создал.V.PST.MASC.SG' => 'создал', // (not in base English)
        'создал.V.PST.FEM.SG' => 'создала', // (not in base English)
        'оценил.V.PST.MASC.SG' => 'оценил', // (not in base English)
        'оценил.V.PST.FEM.SG' => 'оценила', // (not in base English)
        'заблокировал.V.PST.MASC.SG' => 'заблокировал', // (not in base English)
        'заблокировал.V.PST.FEM.SG' => 'заблокировала', // (not in base English)
        'друг.N.ACC.MASC.SG' => 'друга', // (not in base English)
        'друг.N.ACC.FEM.SG' => 'подругу', // (not in base English)
        'друзья.N.GEN.MASC.SG' => 'друзей', // (not in base English)
        'друзья.N.GEN.FEM.SG' => 'подруг', // (not in base English)
        'говорящий.N.INS.MASC.SG' => 'ГОВОРЯЩИМ', // (not in base English)
        'говорящий.N.INS.FEM.SG' => 'ГОВОРЯЩЕЙ', // (not in base English)
        'говорящий.N.NOM.MASC.SG' => 'Говорящий', // (not in base English)
        'говорящий.N.NOM.FEM.SG' => 'Говорящая', // (not in base English)
        'слушатель.N.INS.MASC.SG' => 'СЛУШАТЕЛЕМ', // (not in base English)
        'слушатель.N.INS.FEM.SG' => 'СЛУШАТЕЛЬНИЦЕЙ', // (not in base English)
        'слушатель.N.NOM.MASC.SG' => 'СЛУШАТЕЛЬ', // (not in base English)
        'слушатель.N.NOM.FEM.SG' => 'СЛУШАТЕЛЬНИЦА', // (not in base English)
        'пользователь.N.NOM.MASC.SG' => 'Пользователь', // (not in base English)
        'пользователь.N.NOM.FEM.SG' => 'Пользовательница', // (not in base English)
        'занят.ADJ.MASC.SG' => 'занят', // (not in base English)
        'занят.ADJ.FEM.SG' => 'занята', // (not in base English)
        'получатель.N.NOM.MASC.SG' => 'получатель', // (not in base English)
        'получатель.N.NOM.FEM.SG' => 'получательница', // (not in base English)
        'получатель.N.INS.MASC.SG' => 'получателем', // (not in base English)
        'получатель.N.INS.FEM.SG' => 'получательницей', // (not in base English)
        'этот_пользователь.N.ACC.MASC.SG' => 'этого пользователя', // (not in base English)
        'этот_пользователь.N.ACC.FEM.SG' => 'эту пользовательницу', // (not in base English)
        'владелец.N.NOM.MASC.SG' => 'владелец', // (not in base English)
        'владелец.N.NOM.FEM.SG' => 'владелица', // (not in base English)
        'владелец.N.GEN.MASC.SG' => 'владельца', // (not in base English)
        'владелец.N.GEN.FEM.SG' => 'владелицы', // (not in base English)
        'владелец.N.INS.MASC.SG' => 'владельцем', // (not in base English)
        'владелец.N.INS.FEM.SG' => 'владелицей', // (not in base English)
        'анонимный.ADJ.DAT.MASC.SG' => 'анонимному', // (not in base English)
        'анонимный.ADJ.DAT.FEM.SG' => 'анонимной', // (not in base English)
        'авторизован.V.PTCP.MASC.SG' => 'авторизован', // (not in base English)
        'авторизован.V.PTCP.FEM.SG' => 'авторизована', // (not in base English)
        'друг.N.NOM.MASC.PL' => 'Друзья', // (not in base English)
        'друг.N.NOM.FEM.PL' => 'Подруги', // (not in base English)
        'друг.N.NOM.LOW.MASC.PL' => 'друзья', // (not in base English)
        'друг.N.NOM.LOW.FEM.PL' => 'подруги', // (not in base English)
        'друг.N.GEN.MASC.PL' => 'друзей', // (not in base English)
        'друг.N.GEN.FEM.PL' => 'подруг', // (not in base English)
        'заблокирован.V.PTCP.MASC.PL' => 'Заблокирован', // (not in base English)
        'заблокирован.V.PTCP.FEM.PL' => 'Заблокирована', // (not in base English)
        'активен.ADJ.MASC.SG' => 'активен', // (not in base English)
        'активен.ADJ.FEM.SG' => 'активна', // (not in base English)
        'отошёл.V.MASC.SG' => 'Отошёл', // (not in base English)
        'отошёл.V.FEM.SG' => 'Отошла', // (not in base English)
    ],
];
