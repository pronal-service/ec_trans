<?php

$S = [
    'app' => [
        'name' => 'Pırana', // Prono
        'lang' => 'tr',
    ],

    'nav' => [
        'home' => 'Ana Sayfa',            // Home
        'dms' => 'Doğrudan Mesajlar',    // Direct Messages
        'groups' => 'Gruplar',            // Groups
        'servers' => 'Sunucular',         // Servers
        'theatres' => 'Tiyatrolar',       // Theatres
        'settings' => 'Ayarlar',          // Settings
        'notifications' => 'Bildirimler', // Notifications
    ],

    'auth' => [
        'login_title' => 'GİRİŞ',                             // LOG-IN
        'enlist_title' => 'KAYIT',                               // EN-LIST
        'email_placeholder' => 'Elektronik Posta',               // Electronic Mail
        'password_placeholder' => 'Parola',                      // Password
        'password_confirm_placeholder' => 'Parolayı Onaylayın',    // Confirm Password
        'name_placeholder' => 'Görünen Ad',                    // Display Name
        'login_button' => 'Girin',                                 // Enter
        'enlist_button' => 'Hesap Oluşturun',                     // Create Account
        'link_to_enlist' => 'Hesap oluşturun',                    // Create account
        'link_to_login' => 'Zaten hesabım var',                 // Already have account
        'error_fill_fields' => 'Tüm alanları doldurun',        // Fill all fields
        'error_invalid_credentials' => 'Geçersiz kimlik bilgileri', // Invalid credentials
        'error_too_many' => 'Çok fazla deneme. Lütfen birkaç dakika bekleyip tekrar deneyin.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Ad 2-32 karakter olmalıdır',   // Name must be 2-32 characters
        'error_invalid_email' => 'Geçersiz e-posta biçimi',    // Invalid email format
        'error_password_length' => 'Parola en az 8 karakter olmalıdır', // Password must be at least 8 characters
        'error_password_mismatch' => 'Parolalar eşleşmiyor',   // Passwords do not match
        'error_email_exists' => 'E-posta zaten kayıtlı',       // Email already registered
        'error_email_banned' => 'Bu posta yasaklanmış.',       // This mail is banned.
        'link_to_forgot' => 'Parolamı unuttum',                 // I forgot my password
        'download_client' => 'Windows için pırana istemcisini indirin', // Download pronal client for Windows
        'download_client_android' => 'Android için pırana istemcisini indirin', // Download pronal client for Android
        'open_in_client' => 'İstemcide açın',                    // Open in client
        'forgot_title' => 'SIFIRLAYIN',                             // RE-SET
        'forgot_instruction' => 'Elektronik postanızı verin. Kayıtlıysa, ona bir sıfırlama bağlantısı yolculuk eder.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Sıfırlama bağlantısı gönderin',  // Send resetting link
        'forgot_sent' => 'O posta kayıtlıysa, bir sıfırlama bağlantısı yolda. Gelen kutunuza bakın.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Mektup şu anda gönderilemedi. Daha sonra tekrar deneyin.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Girişe dönün',                       // Back to log-in
        'reset_title' => 'YENİ PAROLA',                         // NEW PASS-WORD
        'reset_button' => 'Kaydedin ve Giriş Yapın',                // Save & Log-in
        'reset_invalid' => 'Bu sıfırlama bağlantısı geçersiz veya süresi dolmuş.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Pırana — parola sıfırlama',  // Prono — pass-word reset
        'reset_mail_intro' => 'Birisi bu pırana hesabı için parolanın sıfırlanmasını istedi.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Yeni bir parola belirleyin',           // Set a new pass-word
        'reset_mail_ignore' => 'Bu siz değilseniz, aldırmayın. Bu mektubu yanıtlamayın.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Elektronik Posta veya K.T.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Henüz ilk kez giriş yapmadınız. Size gönderdiğimiz mektubu açın.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Bu hesap kilitli.',           // This account is locked.
        'enlist_check_mail' => 'Hesap oluşturuldu. K.T.-№-nızı ve tek kullanımlık bir giriş kodunu taşıyan bir mektup yolda. İlk kez girmek için onu açın.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'İLK GİRİŞ',                       // FIRST ENTRY
        'verify_instruction' => 'K.T.-№-nızı ve mektuptaki dört harfli kodu yeniden girin.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'K.T.-№',                  // P.I.-№
        'verify_code_placeholder' => 'Dört harfli kod',         // Four-letter code
        'verify_button' => 'Girin',                                // Enter
        'verify_invalid_link' => 'Bu giriş bağlantısı geçersiz veya süresi dolmuş.', // This entry link is void or has expired.
        'verify_burnt' => 'Yasaklandı.',                        // Banned.
        'verify_mail_subject' => 'Pırana — K.T.-№-nız ve giriş kodunuz', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Hoş geldiniz. İşte yeni pırana hesabınızın anahtarları.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'K.T.-№-nız',             // Your P.I.-№
        'verify_mail_code_label' => 'Tek kullanımlık giriş kodunuz', // Your one-time entry code
        'verify_mail_cta' => 'İlk kez giriş yapın',              // Enter for the first time
        'verify_mail_warn' => 'İkisini de giriş sayfasında tam olarak yeniden girin. Tek yanlış vuruş hesabı yakar ve postayı kilitler. Bu mektubu yanıtlamayın.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Hoş geldiniz, {name}',                     // Welcome, {name}
        'subtitle' => 'Kenar çubuğundan bir sohbet seçin veya yeni bir tane başlatın.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => 'Arkadaşlar',                                // Friends
        'count' => 'Arkadaşlar ({count})',                      // Friends ({count})
        'empty' => 'Henüz arkadaş yok',                        // No friends yet
        'add_button' => 'Arkadaş Ekleyin',                         // Add Friend
        'status_friends' => 'Arkadaş',                          // Friends
        'status_pending' => 'Beklemede',                         // Pending
        'status_declined' => 'Reddedildi',                       // Declined
        'status_blocked' => 'Engellendi',                        // Blocked
        'request_pending' => 'İstek Beklemede',                 // Request Pending
        'accept' => 'Kabul Edin',                                  // Accept
        'decline' => 'Reddedin',                                   // Decline
        'retract' => 'Geri Çekin',                                // Retract
        'retract_confirm' => 'Bu arkadaşlık isteği geri çekilsin mi? Geri alınacaktır.', // Retract this friend request? It will be withdrawn.
        'all' => 'Tümü',                                       // All
        'incoming' => 'Gelen Arkadaşlık İsteği',             // Incoming Friend Request
        'outgoing' => 'Giden Arkadaşlık İsteği',             // Outgoing Friend Request
        'empty_all' => 'Bir uzun gemiye mürettebat gerekir.',   // A longship needs a crew.
        'empty_online' => 'Salonda çıt çıkmıyor.',          // All is quiet in the hall.
        'empty_pending' => 'Kuzgun pırananın taşıyacak bir şeyi yok.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Kapınız kimseye sürgülü değil.', // Your door is barred to no one.
        'gather_crew' => 'Mürettebat toplayın',                    // Gather a crew
        'error_no_request' => 'Kabul edebileceğiniz bekleyen bir istek yok', // No pending request for you to accept
        'error_not_yours' => 'Bu bekleyen istek size ait değil', // Not your pending request
        'send_message' => 'Mesaj Gönderin',                       // Send Message
        'ignore' => 'Yok Sayın',                                   // Ignore
    ],

    'dms' => [
        'title' => 'Doğrudan Mesajlar',                         // Direct Messages
        'empty' => 'Mesajlaşmaya başlamak için arkadaş ekleyin', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Sunucular',                         // Servers
        'count' => 'Sunucular ({count})',               // Servers ({count})
        'empty' => 'Bir sunucuya katılın veya oluşturun', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Tiyatrolar',                               // Theatres
        'count' => 'Tiyatrolar ({count})',                     // Theatres ({count})
        'empty' => 'Tiyatro yok',                              // No theatres
        'role_speaker' => 'KONUŞMACI',                        // SPEAKER
        'role_listener' => 'DİNLEYİCİ',                     // LISTENER
        'create' => 'Tiyatro Oluşturun',                        // Create Theatre
        'name_placeholder' => 'Tiyatro adı',                  // Theatre name
        'add' => 'Dinleyici ekleyin',                             // Add listener
        'settings' => 'Tiyatro ayarları',                     // Theatre settings
        'leave' => 'Tiyatrodan ayrılın',                        // Leave theatre
        'leave_confirm' => 'Bu tiyatrodan ayrılınsın mı?', // Leave this theatre?
        'rename_prompt' => 'Yeni tiyatro adı',                // New theatre name
        'broadcast_placeholder' => 'Tiyatroya yayınlayın...',    // Broadcast to the theatre...
        'send' => 'İletin',                                     // Transmit
        'no_friends_to_add' => 'Eklenecek arkadaş yok',       // No friends to add
        'promote' => 'KONUŞMACI Yapın',                         // Make SPEAKER
        'demote' => 'DİNLEYİCİ Yapın',                        // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'İptal',  // Cancel
        'yes' => 'Evet',       // Yes
        'no' => 'Hayır',      // No
        'confirm' => 'Onaylayın', // Confirm
    ],

    'call' => [
        'start' => 'Arayın',                               // Call
        'incoming' => '{name} arıyor',                 // Call from {name}
        'accept' => 'Kabul Edin',                         // Accept
        'decline' => 'Reddedin',                          // Decline
        'calling' => 'Aranıyor…',                    // Calling…
        'connecting' => 'Bağlanıyor…',              // Connecting…
        'failed' => 'Bağlanılamadı (aktarıcı)',    // Could not connect (relay)
        'in_call' => 'Aramada',                         // In call
        'mute' => 'Sessize Alın',                         // Mute
        'unmute' => 'Sesi Açın',                         // Unmute
        'hang_up' => 'Kapatın',                           // Hang up
        'unavailable' => 'Kullanıcı çevrimdışı',  // User is offline
        'busy' => 'Kullanıcı meşgul',                // User is busy
        'declined' => 'Arama reddedildi',               // Call declined
        'ended' => 'Arama sona erdi',                   // Call ended
        'mic_denied' => 'Mikrofon erişimi reddedildi', // Microphone access denied
        'ringing' => 'Çalıyor',                       // Ringing
        'call_starter' => 'AB',                         // CS
        'group_incoming' => 'Grup araması: {group}',   // Group call in {group}
        'quality_good' => 'Bağlantı {ms} ms, iyi',    // Connection is {ms} ms, it's good
        'quality_fair' => 'Bağlantı {ms} ms, orta',   // Connection is {ms} ms, it's fair
        'quality_poor' => 'Bağlantı {ms} ms, zayıf', // Connection is {ms} ms, it's poor
        'quality_bad' => 'Bağlantı {ms} ms, kötü',  // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon',                // Microphone
        'menu_speaker' => 'Hoparlör',                  // Speaker
        'menu_noise' => 'Gürültü engelleme',         // Noise suppression
        'menu_echo' => 'Yankı giderme',                // Echo cancellation
        'menu_gain' => 'Otomatik kazanç',              // Auto gain
        'menu_ptt' => 'Bas konuş',                     // Push to talk
        'menu_sensitivity' => 'Giriş hassasiyeti',     // Input sensitivity
        'menu_call_code' => 'Arama kodu',               // Call code
        'cap_screens' => 'Ekranlar',                    // Screens
        'cap_programs' => 'Programlar',                 // Programs
    ],

    'activity' => [
        'heading' => 'Şimdi etkin',   // Now active
        'elapsed' => 'geçti',         // elapsed
        'left' => 'kaldı',            // left
        'paused' => 'Duraklatıldı.', // Paused.
        'playing' => 'Oynuyor',        // Playing
        'streaming' => 'Yayında',     // Streaming
        'listening' => 'Dinliyor',     // Listening
        'watching' => 'İzliyor',      // Watching
        'competing' => 'Yarışıyor', // Competing
        'listening_to' => 'Dinliyor',
        'competing_in' => 'Yarışıyor',
    ],

    'chat' => [
        'input_placeholder' => 'Bir mesaj yazın...',            // Type a message...
        'filelarge' => '{n}{LGSPEC1@n} dosya çok büyük, yüklenemiyor.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Ek yüklenemedi',           // Attachment could not be loaded
        'previewuploadattachment' => 'Yükleniyor %{percentage}', // Up-loading {percentage} %
        'listener_notice' => 'Bir DİNLEYİCİSİNİZ',          // You are a LISTENER
        'edited' => '(düzenlendi)',                             // (edited)
        'untrusten_media' => 'Güvenilmeyen medya — yüklemek için tıklayın', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Emin misiniz? Bu, medyayı doğrudan IP adresinizi görecek olan kaynağından yükler.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'yazıyor...',                            // is typing...
        'are_typing' => 'yazıyorlar...',                        // are typing...
        'replying_to' => 'Yanıtlanıyor',                       // Replying to
        'like' => 'Beğenin',                                      // Like
        'paste_too_long_as_file' => 'Bu mesaj sohbet için çok uzun. Bunun yerine bir dosya olarak göndermek ister misiniz?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Yanıtlayın',                                   // Reply
        'edit' => 'Düzenleyin',                                    // Edit
        'delete' => 'Silin',                                       // Delete
        'copy' => 'Kopyalayın',                                     // Copy
        'copy_raw' => 'Ham kopyalayın',                             // Copy raw
        'remove_like' => 'Beğeniyi kaldırın',                    // Remove like
        'remove_likes' => 'Beğenileri kaldırın',                 // Remove likes
        'cut' => 'Kesin',                                          // Cut
        'paste' => 'Yapıştırın',                                // Paste
        'copy_image' => 'Görseli kopyalayın',                      // Copy image
        'copy_frame' => 'Kareyi kopyalayın',
        'copy_link' => 'Bağlantıyı kopyalayın',
        'open' => 'Açın',
        'star' => 'Beğenilenlere ekleyin',
        'unstar' => 'Beğenilenlerden kaldırın',
        'copied' => 'Kopyalandı',                               // Copied
        'morethan10items' => '10-dan fazla dosya gömemezsiniz!', // You can not embed more than 10 files !
        'editing_message' => 'Mesaj Düzenleniyor',              // Editing Message
        'editing_with_attachment_error' => 'Düzenleme sırasında dosya eklenemez', // Attachments cannot be added while editing
        'overlayupload' => 'Dosyayı gömmek için sürüklemeyi bırakın', // Stop dragging to embed the file
        'unknown' => 'Bilinmiyor',                               // Unknown
        'said' => 'dedi',                                        // said
        'reply_said' => '{actor} dedi :',                        // {actor} said :
        'reply_media' => '{actor}{GEN@actor} {time} saatinde gönderdiği {kind}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor}{GEN@actor} {time} saatinde gönderdiği ek', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Özgün mesaj kullanılamıyor', // Original message unavailable
        'reply_far' => 'Sohbette çok yukarıda. Oraya gitmek için tıklayın.', // Too far up the chat. Click to go there.
        'media_image' => 'görsel',                              // image
        'media_video' => 'video',                                // video
        'media_audio' => 'ses',                                  // audio
        'media_file' => 'dosya',                                 // file
        'download' => 'Yüklenen dosyayı indirmek için tıklayın', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} dosya @ {size} KB',                // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Grup Oluşturun',                       // Create Group
        'add_to_group' => 'Gruba Ekleyin',                          // Add to Group
        'likes' => 'Beğeniler',                                 // Likes
        'new_message_scroll_klick' => '{n} yeni mesaj',          // {n} new {message.N@n}
        'liked_attachment' => 'Ek @ {time}',                     // Attachment @ {time}
        'no_likes' => 'Beğenilen mesaj yok',                    // No liked messages
        'group_settings' => 'Grup Ayarları',                    // Group Settings
        'leave_group' => 'Gruptan Ayrılın',                       // Leave Group
        'leave_confirm' => 'Bu gruptan ayrılınsın mı?',      // Leave this group?
        'go_to_latest' => 'En son sohbete geri dönmek için tıklayın', // Click to go back to Latest chat
        'empty' => 'Henüz mesaj yok. Başlamak için bir şeyler söyleyin.', // No messages yet. Say something to get started.
        'start_dm' => 'Bu, {name} ile doğrudan mesaj geçmişinizin başlangıcıdır.', // This is the beginning of your direct message history with {name}.
        'start_group' => '{name} grubunun başlangıcına hoş geldiniz.', // Welcome to the beginning of the {name} group.
        'start_channel' => '{name} kanalının başlangıcına hoş geldiniz.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Mesajlar yüklenemedi. Yeniden denemek için tıklayın.', // Could not load messages. Click to retry.
        'send_failed' => 'Mesaj gönderilemedi. Yeniden denemek için basılı tutun.', // Failed to send message. Hold to retry.
        'resend' => 'Mesajı yeniden gönderin',                   // Resend message
        'send_refused' => 'Mesajınız teslim edilemedi, çünkü alıcıyla ortak bir sunucunuz yok veya ortak sunucunuzda doğrudan mesajları kapattınız, alıcı yalnızca arkadaşlarından doğrudan mesaj kabul ediyor ya da alıcı sizi engelledi.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Mesajları çok hızlı gönderiyorsunuz!', // You're sending messages too quickly!
        'send_too_long' => 'Lütfen mesajınızı kısaltın. Başkalarına karşı nazik olmak için sınırı {n} karakter olarak belirledik.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Arayın',                                        // Search
        'dm_with' => '{name} ile doğrudan mesajlarda arayın',      // Search DM with {name}
        'in' => '{name} içinde arayın',                            // Search in {name}
        'filter_from' => 'kimden',                               // from
        'filter_mentions' => 'bahsedilen',                       // mentions
        'filter_has' => 'içerik',                               // has
        'answer_user' => 'kullanıcı',                          // user
        'answer_has' => 'bağlantı, gömülü içerik veya dosya', // link, embed or file
        'has_link' => 'bağlantı',                              // link
        'has_embed' => 'gömülü içerik',                      // embed
        'has_file' => 'dosya',                                   // file
        'has_video' => 'video',                                  // video
        'has_image' => 'görsel',                                // image
        'has_sound' => 'ses',                                    // sound
        'header_options' => 'Arama Seçenekleri',                // Search Options
        'header_from' => 'Gönderen Kullanıcı',                // From User
        'header_mentions' => 'Bahsedilen Kullanıcı',           // Mentions User
        'header_has' => 'Mesajın İçeriği',                   // Message Contains
        'header_history' => 'Geçmiş',                          // History
        'clear_history' => 'Arama Geçmişini Temizleyin',          // Clear Search History
        'no_results' => 'Her yeri didik didik aradık. Ne yazık ki hiçbir sonuç bulunamadı.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Hay aksi, büyüteci düşürdük. Şey… tekrar aramayı dener misiniz?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Profil ayrıntıları',                // Profile details
        'pin_label' => 'PIN: {pin}',                         // PIN: {pin}
        'message_button' => 'Mesaj',                         // Message
        'block_button' => 'Engelleyin',                         // Block
        'unblock_button' => 'Engeli Kaldırın',                // Unblock
        'block_confirm' => 'Bu kullanıcı engellensin mi?', // Block this user?
        'shared_friends' => 'Ortak Arkadaşlar',             // Shared Friends
        'shared_servers' => 'Ortak Sunucular',               // Shared Servers
        'shared_theatres' => 'Ortak Tiyatrolar',             // Shared Theatres
        'no_shared_friends' => 'Ortak arkadaş yok',         // No shared friends
        'no_shared_servers' => 'Ortak sunucu yok',           // No shared servers
        'no_shared_theatres' => 'Ortak tiyatro yok',         // No shared theatres
    ],

    'settings' => [
        'title' => 'Ayarlar',                                    // Settings
        'account_section' => 'Hesap ve Güvenlik',               // Account & Security
        'session_section' => 'Oturum',                           // Session
        'images_section' => 'Görseller',                        // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Açıklama',                           // Description
        'description_placeholder' => 'Kendiniz hakkında bir şeyler yazın…', // Write something about yourself…
        'description_preview' => 'Önizleme',                    // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Arkadaş listesi',                  // Friend list
        'preview_speaker' => 'Tiyatro konuşmacısı',           // Theatre speaker
        'preview_chat' => 'Sohbet mesajı',                      // Chat message
        'language' => 'Dil',                                     // Language
        'lang_auto' => 'Otomatik',                               // Automatic
        'seperator' => 'Ayırıcı',
        'sex' => 'Cinsiyet',
        'sex_female' => 'K',
        'sex_male' => 'E',
        'dm' => 'Karanlık Mod',                                 // Dark Mode
        'appearance' => 'Görünüm',                            // Appearance
        'theme' => 'Tema',                                       // Theme
        'theme_light' => 'Açık',                               // Light
        'theme_dark' => 'Koyu',                                  // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Özel',                               // Custom
        'fonts_reading' => 'Yazı tipleri ve okuma',             // Fonts & reading
        'font_size' => 'Yazı tipi boyutu',                      // Font size
        'message_spacing' => 'Mesaj aralığı',                 // Message spacing
        'line_height' => 'Satır yüksekliği',                  // Line height
        'letter_spacing' => 'Harf aralığı',                   // Letter spacing
        'chat_group' => 'Sohbet',                                // Chat
        'emoji_convert' => 'Metni emojiye dönüştürün',         // Convert text to emoji
        'v31np_down' => '.v31np dosyalarını aşağı doğru açın', // Open .v31np downwards
        'show_blocked' => 'Engellenen mesajları gösterin',       // Show blocked messages
        'storage' => 'Depolama',                                 // Storage
        'storage_device' => 'Pırana bu cihazın {p}{PSS3S.ACC@p} kullanıyor', // Prono uses {p} of this device
        'storage_videos' => 'Videolar',                          // Videos
        'storage_photos' => 'Fotoğraflar',                      // Photos
        'storage_files' => 'Dosyalar',                           // Files
        'storage_packs' => 'Paketler',                           // Packs
        'storage_pfps' => 'Profil fotoğrafları',               // Profile photos
        'storage_gifs' => 'GIF-ler ve emojiler',                // GIFs & emojis
        'storage_mesh' => 'Örgü ağda taşınanlar',           // Mesh carry
        'storage_messages' => 'Mesajlar',                        // Messages
        'storage_other' => 'Diğer',                             // Other
        'storage_autodelete' => 'Önbelleğe alınan medyayı otomatik silin', // Auto-delete cached media
        'storage_direct' => 'Doğrudan',                         // Direct
        'storage_groups' => 'Gruplar',                           // Groups
        'storage_servers' => 'Sunucular',                        // Servers
        'storage_cap' => 'En büyük önbellek boyutu',          // Maximum cache size
        'storage_on_device' => 'Bu cihazda',                     // On this device
        'storage_chat_days' => 'Şu süredir açılmayan sohbetleri kaldırın', // Drop chats unopened for
        'storage_chat_msgs' => 'Sohbet başına tutulan mesaj sayısı', // Messages kept per chat
        'storage_gif_history' => 'GIF geçmişi',                // GIF history
        'storage_gif_searches' => 'Tutulan GIF aramaları',      // GIF searches kept
        'storage_emoji_days' => 'Son emojilerin kapsadığı süre', // Recent emojis span
        'storage_embeds' => 'Bağlantı önizlemeleri',          // Link previews
        'storage_avatars' => 'Başkalarının profil fotoğrafları', // Profile photos of others
        'storage_my_pfps' => 'Eski profil fotoğraflarım',      // My old profile photos
        'storage_chats' => 'Sohbetler',                          // Chats
        'storage_media' => 'Medya',                              // Media
        'storage_audio' => 'Ses',                                // Audio
        'storage_size' => 'Boyut',                               // Size
        'storage_date' => 'Tarih',                               // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 gün',                                  // 1 day
        'step_week' => '1 hafta',                                // 1 week
        'step_month' => '1 ay',                                  // 1 month
        'step_months' => '{n} ay',                               // {n} {month.N@n}
        'step_days' => '{n} gün',                               // {n} {day.N@n}
        'step_year' => '1 yıl',                                 // 1 year
        'step_never' => 'Asla',                                  // Never
        'step_all' => 'Tümü',                                  // All
        'step_last' => 'Son {n}',                                // Last {n}
        'overlay_position' => 'Kaplama konumu',                  // Overlay position
        'pangram_1' => 'Pijamalı hasta yağız şoföre çabucak güvendi.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Saf ve haydut kız çocuğu bin plaj görmüş.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Öküz ajan hapse düştü yavrum, ocağı felç gibi.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Hayvancağız tüfekçide bagaj törpüsü olmuş.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Vakfın çoğu bu huysuz genci plajda görmüştü.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Fahiş bluz güvencesi yağdırma projesi çöktü.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Cümleten şef garsonun verdiği hafif jöle kıvamında poğaçaya bakıyoruz.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Bahçede acı jambonlu zayıf tavuk göğsü pişir.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Çoğu şef, garip bej cihazıyla müstakil eve döner.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Fütursuz kaçığa göre japon şemsiyeleri bedava, hacı!', // Mr. Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Zengin durum gösterimine izin verilsin mi?', // Allow rich presence?
        'close' => 'Kapatın',                                      // Close
        'your_pin' => 'PIN-iniz',                               // Your PIN
        'your_pin_warn' => 'PIN-iniz özel bir tanımlayıcıdır. Yalnızca güvendiğiniz kaynaklarla paylaşın.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Görünen Ad',                        // Display Name
        'change_name' => 'Adı Değiştirin',                      // Change Name
        'localsettings' => 'Yerel Ayar',                         // Locale
        'change_password' => 'Parolayı Değiştirin',             // Change Password
        'current_password' => 'Mevcut Parola',                   // Current Password
        'new_password' => 'Yeni Parola',                         // New Password
        'confirm_password' => 'Parolayı Onaylayın',                // Confirm Password
        'avatar' => 'Avatar',                                    // Avatar
        'ambiance' => 'Ortam Görseli',                          // Ambiance Image
        'upload_avatar' => 'Avatar Yükleyin',                      // Upload Avatar
        'upload_ambiance' => 'Ortam Görseli Yükleyin',            // Upload Ambiance
        'max_size' => 'En fazla 500 KB',                         // Max 500 KB
        'logout' => 'Çıkış Yapın',                             // Logout
        'logout_desc' => 'Mevcut oturumunuzu sonlandırın',     // End your current session
        'save' => 'Kaydedin',                                      // Save
        'saved' => 'Kaydedildi',                                 // Saved
        'error_name_taken' => 'Bu ad zaten alınmış',          // Name already taken
        'error_wrong_password' => 'Yanlış parola',             // Wrong password
        'error_file_too_large' => 'Dosya çok büyük (en fazla 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Geçersiz dosya türü',        // Invalid file type
        'notifications' => 'Bildirimler',                        // Notifications
        'global_mute' => 'Genel Sessize Alma',                   // Global Mute
        'notification_types' => 'Bildirim Türleri',             // Notification Types
        'friend_requests' => 'Arkadaşlık İstekleri',          // Friend Requests
        'muting_settings' => 'Sessize Alma Ayarları',           // Muting Settings
        'friend_mute' => 'Arkadaşlık isteği bildirimlerini sessize alın', // Friend request notification mute
        'friend_change_mute' => 'Arkadaş değişikliği bildirimlerini sessize alın', // Friend change notification mute
        'message_mute' => 'Mesaj bildirimlerini sessize alın',     // Message notification mute
        'call_mute' => 'Arama bildirimlerini sessize alın',        // Call notification mute
        'friend_changes' => 'Arkadaş kabul edildi veya kaldırıldı', // Friend accepted or removed
        'direct_messages' => 'Doğrudan Mesajlar',               // Direct Messages
        'server_mentions' => 'Bahsetmeler',                      // Mentions
        'mention_mute_prompt' => 'Bahsetme bildirimlerini sessize alın', // Mention notification mute
        'lock_preview' => 'Kilit ekranı önizlemesi',           // Lock screen preview
        'lock_full' => 'Göndereni ve mesajı gösterin',          // Show sender and message
        'lock_sender' => 'Yalnızca göndereni gösterin',         // Show sender only
        'lock_none' => 'Hiçbir şey göstermeyin',                 // Show nothing
        'account_settings' => 'HESAP AYARLARI',                  // ACCOUNT SETTINGS
        'current_email' => 'Mevcut Elektronik Posta',            // Current Electronic Mail
        'friend_request_filtering' => 'Arkadaşlık İsteği Filtreleme', // Friend Request Filtering
        'filter_everyone' => 'Herkes',                           // Everyone
        'filter_fof' => 'Yalnızca arkadaşların arkadaşları', // Only friends of friends
        'dm_permissions' => 'Doğrudan Mesaj İzinleri',         // Direct Message Permissions
        'dm_server_members' => 'Sunucu Üyelerinden DM-lere izin verin', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Tiyatro konuşmacılarından DM-lere izin verin', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Tiyatro dinleyicilerinden DM-lere izin verin', // Allow DMs from Theatre listeners
        'dm_groups' => 'Gruplardan DM-lere izin verin',           // Allow DMs from groups
        'dm_strangers' => 'Yabancılardan gelen doğrudan mesajlara izin verin', // Allow DMs from strangers
        'can_be_callen_by' => 'Sesli Sohbet İzinleri',          // Voice Chat Permissions
        'vc_server_members' => 'Sunucu üyelerinden gelen sesli sohbetlere izin verin', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Tiyatro konuşmacılarından gelen sesli sohbetlere izin verin', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Tiyatro dinleyicilerinden gelen sesli sohbetlere izin verin', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Gruplardan gelen sesli sohbetlere izin verin', // Allow Voice Chats from groups
        'vc_strangers' => 'Yabancılardan gelen sesli sohbetlere izin verin', // Allow Voice Chats from strangers
        'chat_settings' => 'Sohbet Ayarları',                   // Chat Settings
        'split_text_prompt' => 'Uzun mesajları bölün',           // Split long messages
        'setting_apperance' => 'Tüm ayarları tek sayfada gösterin', // Show all settings on one page
        'junicode_show_prompt' => 'Sitenin tırnaklı (serif) sürümünü kullanın', // Use the serif version of the website
        'maru_marks' => 'Maru sürümlerini kullanın',             // Use the maru versions
        'off_set' => 'Saat farkı',                              // Time offset
        'day_time_saving' => 'Yaz saati uygulaması',            // Daylight saving time
        'session_management' => 'Oturum Yönetimi',              // Session Management
        'log_all_out' => 'TÜMÜNDEN ÇIKIŞ YAPIN [ TÜM OTURUMLARI SONLANDIRIN ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Cihazlar',                         // Devices
        'this_device' => 'Bu cihaz',                             // This device
        'log_out_device' => 'Çıkış yapın',                     // Log out
        'devices_empty' => 'Etkin cihaz yok',                    // No active devices
        'view_people' => 'Üyeleri gösterin',                     // Show members
        'delete_account' => 'Hesabı silin',                       // Delete account
        'node_section' => 'Düğüm',                            // Node
        'node_carry' => 'Başkaları için taşıyın',              // Carry for others
        'node_cap' => 'Taşınan paketler için depolama',       // Storage for carried packets
        'node_links' => 'Bağlantılar',                         // Links
        'node_lan' => 'Aynı ağ',                               // Same network
        'node_radio' => 'Bluetooth ve Wi-Fi Direct',             // Bluetooth and Wi-Fi Direct
        'node_internet' => 'İnternet',                          // Internet
        'node_order' => 'Gönderim sırası',                    // Send order
        'node_order_api1' => 'Önce API1',                       // API1 first
        'node_order_mesh' => 'Önce düğümden düğüme',      // Node to node first
        'delete_account_confirm' => 'Bu hesap sahipsiz bırakılsın mı? Adınız, postanız ve resimleriniz silinir ve kurtarılamaz. Mesajlarınız, sahipsiz bir kullanıcıya atfedilerek kalır. Emin misiniz?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Daha önce gördüğünüz mesajları veya üyeleri pırana ağı düzeltti.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Şimdi düzeltin',                        // Correct now
        'prompt_later' => 'Daha sonra',                          // Later
    ],

    'groups' => [
        'title' => 'Gruplar',                  // Groups
        'count' => 'Gruplar ({count})',        // Groups ({count})
        'empty' => 'Henüz grup yok',          // No groups yet
        'group_of' => 'Grup: {names}',         // Group of : {names}
        'create' => 'Grup için bir ad girin', // Enter a name for the group
    ],

    'status' => [
        'online' => 'Çevrimiçi',       // Online
        'away' => 'Uzakta',              // Away
        'dnd' => 'Rahatsız Etmeyin',    // Do Not Disturb
        'offline' => 'Çevrimdışı',   // Offline
        'set_status' => 'Durum Belirleyin', // Set Status
    ],

    'notifications' => [
        'title' => 'Bildirimler',                                // Notifications
        'empty' => 'Bildirim yok',                               // No notifications
        'friend_request' => '{name} size bir arkadaşlık isteği gönderdi', // {name} sent you a friend request
        'friend_accept' => 'Artık {name} ile arkadaşsınız',  // You are now friends with {name}
        'friend_remove' => '{name} sizi arkadaşlıktan çıkardı', // {name} removed you as a friend
        'mention' => '{name} sizden bahsetti',                   // {name} mentioned you
        'server_invite' => '{name} sizi {server} sunucusuna davet etti', // {name} invited you to {server}
        'mark_read' => 'Okundu olarak işaretleyin',                // Mark as read
        'clear_all' => 'Tümünü temizleyin',                      // Clear all
        'as_of' => '{date} itibarıyla',                         // As of {date}
        'channel_messages' => 'Mesajlar',                        // Messages
        'channel_calls' => 'Aramalar',                           // Calls
        'channel_service' => 'Arka plan bağlantısı',          // Background connection
        'service_text' => 'Bildirimler alınıyor',              // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'kullanıcıadı#1234',                 // username#1234
        'button' => 'Ekleyin',                                      // Add
        'success' => 'Arkadaşlık isteği gönderildi',         // Friend request sent
        'error_not_found' => 'Kullanıcı bulunamadı',          // User not found
        'error_invalid_format' => 'Şu biçimi kullanın: kullanıcıadı#1234', // Use format: username#1234
        'error_self' => 'Kendinizi ekleyemezsiniz',              // Cannot add yourself
        'error_already_friends' => 'Zaten arkadaşsınız',      // Already friends
        'error_pending' => 'İstek beklemede',                   // Request pending
        'error_blocked' => 'Engellendi',                         // Blocked
        'error_system' => 'Sistem arkadaş olarak eklenemez',    // Cannot friend system
        'error_other' => 'Hmm, olmadı. Büyük ve küçük harflerin, yazımın, boşlukların ve sayıların doğru olduğunu bir kez daha kontrol edin.', // Hm, didn't work. Double check that the capitalization, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Ayarlar',                  // Settings
        'set_status' => 'Durum Belirleyin',          // Set Status
        'view_profile' => 'Profili Görüntüleyin', // View Profile
        'open_my_profile' => 'Profilinizi açın',
    ],

    'recent' => [
        'title' => 'Son Sohbetler',     // Recent Conversations
        'empty' => 'Henüz sohbet yok', // No conversations yet
    ],

    'people' => [
        'title' => 'Kişiler ve Sunucular', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Profili açın',                         // Open profile
        'search_from' => 'Mesajları arayın',
        'read_all' => 'Tümünü okuyun',                           // Read all
        'silence' => 'Susturun',                                   // Silence
        'unsilence' => 'Susturmayı kaldırın',                    // Unsilence
        'pin' => 'Sabitleyin',                                      // Pin
        'unpin' => 'Sabitlemeyi kaldırın',                        // Unpin
        'close' => 'Kapatın',                                      // Close
        'remove_friend' => 'Arkadaşı Çıkarın',                 // Remove Friend
        'leave_group' => 'Gruptan ayrılın',                       // Leave group
        'remove_from_group' => 'Gruptan çıkarın',                // Remove from group
        'set_owner' => 'Sahip yapın',                              // Make owner
        'set_owner_confirm' => 'Bu kişi sahip yapılsın mı? Sahiplik haklarınızı devredeceksiniz.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Bu kişi gruptan çıkarılsın mı?', // Remove this person from the group?
        'block_confirm' => 'Bu kullanıcı engellensin mi? Artık birbirinizi göremeyeceksiniz.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor}, {target}{ACC@target} ekledi',    // {actor} added {target}
        'member_remove' => '{actor}, {target}{ACC@target} çıkardı', // {actor} removed {target}
        'member_leave' => '{actor} ayrıldı',                   // {actor} left
        'member_join' => '{actor} katıldı',                    // {actor} joined
        'call' => '{actor} {duration} süren bir arama başlattı', // {actor} started a call that lasted {duration}
        'call_missed' => '{actor}{ABL@actor} gelen aramayı kaçırdınız', // You missed a call from {actor}
        'group_rename' => '{actor}, gruba « {name} » adını verdi', // {actor} named the group « {name} »
        'group_icon' => '{actor}, grup simgesini değiştirdi',  // {actor} changed the group icon
        'group_create' => '{actor} grubu oluşturdu',            // {actor} created the group
        'owner_change' => 'Artık {target} sahip',               // {target} is now the owner
        'friend' => '{actor} ve {target} artık arkadaş',       // {actor} and {target} are now friends
        'like' => '{actor} {n} mesajı beğendi',                // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'EMOJİ ARAYIN...',               // SEARCH EMOJIS...
        'not_found' => 'EMOJİ BULUNAMADI',        // NO EMOJIS FOUND
        'recents' => 'SON EMOJİLER',              // RECENT EMOJIS
        'smileys' => 'GÜLEN YÜZLER VE DUYGULAR', // SMILEYS AND EMOTION
        'people' => 'İNSANLAR VE BEDEN',          // PEOPLE AND BODY
        'animals' => 'HAYVANLAR VE DOĞA',         // ANIMALS AND NATURE
        'food' => 'YİYECEK VE İÇECEK',          // FOOD AND DRINK
        'activities' => 'ETKİNLİKLER',           // ACTIVITIES
        'travel' => 'SEYAHAT VE YERLER',           // TRAVEL & PLACES
        'objects' => 'NESNELER',                   // OBJECTS
        'symbols' => 'SEMBOLLER',                  // SYMBOLS
        'flags' => 'BAYRAKLAR',                    // FLAGS
        'custom' => 'ÖZEL',                       // CUSTOM
        'user' => 'EMOJİLERİNİZ',               // YOUR EMOJIS
        'tabs_emojis' => 'EMOJİLER',              // EMOJIS
        'tabs_gifs' => 'GİFLER',                  // GIFS
    ],

    'gif' => [
        'tab_history' => 'GEÇMİŞ',                          // HISTORY
        'tab_liked' => 'BEĞENİLENLER',                       // LIKED
        'tab_tenor' => 'GİFLER',                              // GIFS
        'search' => 'GİF ARAYIN...',                             // SEARCH GIFS...
        'loading' => 'Yükleniyor...',                         // Loading...
        'error' => 'GIF-ler yüklenemedi',                    // Could not load GIFs
        'empty' => 'Henüz burada bir şey yok',               // Nothing here yet
        'powered_by' => 'KLIPY tarafından desteklenmektedir', // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Görseli ayarlayın',                            // Adjust image
        'apply' => 'Uygulayın',                                     // Apply
        'cancel' => 'İptal',                                    // Cancel
        'reset' => 'Sıfırlayın',                                  // Reset
        'zoom' => 'Yakınlaştırın',                              // Zoom
        'trim' => 'Kırpın',                                       // Trim
        'processing' => 'İşleniyor…',                        // Processing…
        'drag_hint' => 'Yeniden konumlandırmak için sürükleyin · yakınlaştırmak için kaydırın', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Kapatın',                 // Close
        'download' => 'İndirin',             // Download
        'open_original' => 'Orijinali açın', // Open original
    ],

    'image' => [
        'change' => 'Değiştirin',        // Change
        'view' => 'Görüntüleyin',        // View
        'revert' => 'Geri alın',           // Revert
        'uploading' => 'Yükleniyor…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Yetkisiz',                  // Unauthorized
        'invalid_pin' => 'Geçersiz PIN',              // Invalid PIN
        'user_not_found' => 'Kullanıcı bulunamadı', // User not found
        'talk_not_found' => 'Sohbet bulunamadı',      // Talk not found
        'invalid_talk' => 'Geçersiz sohbet',          // Invalid talk
        'access_denied' => 'Erişim reddedildi',       // Access denied
    ],

    'tr' => [
        'choice' => ['normal' => 'Normal', 'resmi' => 'Resmi'],
        'title' => ['MASC' => 'Beyler', 'FEM' => 'Hanımlar'],
        'ends' => 'Bey Hanım',
        'menu' => 'Hitap',
        'self_label' => 'Kendi hitabım',
        'app_label' => 'Pırananın üslubu',
        'full' => 'En fazla 100 kişiye hitap ayarlayabilirsiniz',
    ],

    'prono' => [
        'normal' => [
            'friends.add_button' => 'Arkadaş Ekle',
            'friends.accept' => 'Kabul Et',
            'friends.decline' => 'Reddet',
            'friends.retract' => 'Geri Çek',
            'friends.gather_crew' => 'Mürettebat topla',
            'friends.send_message' => 'Mesaj Gönder',
            'friends.ignore' => 'Yok Say',
            'theatres.create' => 'Tiyatro Oluştur',
            'theatres.add' => 'Dinleyici ekle',
            'theatres.leave' => 'Tiyatrodan ayrıl',
            'theatres.broadcast_placeholder' => 'Tiyatroya yayınla...',
            'theatres.send' => 'İlet',
            'theatres.promote' => 'KONUŞMACI Yap',
            'theatres.demote' => 'DİNLEYİCİ Yap',
            'generic.confirm' => 'Onayla',
            'call.start' => 'Ara',
            'call.accept' => 'Kabul Et',
            'call.decline' => 'Reddet',
            'call.mute' => 'Sessize Al',
            'call.unmute' => 'Sesi Aç',
            'call.hang_up' => 'Kapat',
            'chat.like' => 'Beğen',
            'chat.reply' => 'Yanıtla',
            'chat.edit' => 'Düzenle',
            'chat.delete' => 'Sil',
            'chat.copy' => 'Kopyala',
            'chat.copy_raw' => 'Ham kopyala',
            'chat.remove_like' => 'Beğeniyi kaldır',
            'chat.remove_likes' => 'Beğenileri kaldır',
            'chat.cut' => 'Kes',
            'chat.paste' => 'Yapıştır',
            'chat.copy_image' => 'Görseli kopyala',
            'chat.copy_frame' => 'Kareyi kopyala',
            'chat.copy_link' => 'Bağlantıyı kopyala',
            'chat.open' => 'Aç',
            'chat.star' => 'Beğenilenlere ekle',
            'chat.unstar' => 'Beğenilenlerden kaldır',
            'chat.create_group' => 'Grup Oluştur',
            'chat.add_to_group' => 'Gruba Ekle',
            'chat.leave_group' => 'Gruptan Ayrıl',
            'chat.resend' => 'Mesajı yeniden gönder',
            'search.title' => 'Ara',
            'search.dm_with' => '{name} ile doğrudan mesajlarda ara',
            'search.in' => '{name} içinde ara',
            'search.clear_history' => 'Arama Geçmişini Temizle',
            'profile.block_button' => 'Engelle',
            'profile.unblock_button' => 'Engeli Kaldır',
            'settings.emoji_convert' => 'Metni emojiye dönüştür',
            'settings.v31np_down' => '.v31np dosyalarını aşağı doğru aç',
            'settings.show_blocked' => 'Engellenen mesajları göster',
            'settings.storage_autodelete' => 'Önbelleğe alınan medyayı otomatik sil',
            'settings.storage_chat_days' => 'Şu süredir açılmayan sohbetleri kaldır',
            'settings.close' => 'Kapat',
            'settings.change_name' => 'Adı Değiştir',
            'settings.change_password' => 'Parolayı Değiştir',
            'settings.confirm_password' => 'Parolayı Onayla',
            'settings.upload_avatar' => 'Avatar Yükle',
            'settings.upload_ambiance' => 'Ortam Görseli Yükle',
            'settings.logout' => 'Çıkış Yap',
            'settings.save' => 'Kaydet',
            'settings.friend_mute' => 'Arkadaşlık isteği bildirimlerini sessize al',
            'settings.friend_change_mute' => 'Arkadaş değişikliği bildirimlerini sessize al',
            'settings.message_mute' => 'Mesaj bildirimlerini sessize al',
            'settings.call_mute' => 'Arama bildirimlerini sessize al',
            'settings.mention_mute_prompt' => 'Bahsetme bildirimlerini sessize al',
            'settings.lock_full' => 'Göndereni ve mesajı göster',
            'settings.lock_sender' => 'Yalnızca göndereni göster',
            'settings.lock_none' => 'Hiçbir şey gösterme',
            'settings.dm_server_members' => 'Sunucu Üyelerinden DM-lere izin ver',
            'settings.dm_theatre_speakers' => 'Tiyatro konuşmacılarından DM-lere izin ver',
            'settings.dm_theatre_listeners' => 'Tiyatro dinleyicilerinden DM-lere izin ver',
            'settings.dm_groups' => 'Gruplardan DM-lere izin ver',
            'settings.dm_strangers' => 'Yabancılardan gelen doğrudan mesajlara izin ver',
            'settings.vc_server_members' => 'Sunucu üyelerinden gelen sesli sohbetlere izin ver',
            'settings.vc_theatre_speakers' => 'Tiyatro konuşmacılarından gelen sesli sohbetlere izin ver',
            'settings.vc_theatre_listeners' => 'Tiyatro dinleyicilerinden gelen sesli sohbetlere izin ver',
            'settings.vc_groups' => 'Gruplardan gelen sesli sohbetlere izin ver',
            'settings.vc_strangers' => 'Yabancılardan gelen sesli sohbetlere izin ver',
            'settings.split_text_prompt' => 'Uzun mesajları böl',
            'settings.setting_apperance' => 'Tüm ayarları tek sayfada göster',
            'settings.junicode_show_prompt' => 'Sitenin tırnaklı (serif) sürümünü kullan',
            'settings.maru_marks' => 'Maru sürümlerini kullan',
            'settings.log_all_out' => 'TÜMÜNDEN ÇIKIŞ YAP [ TÜM OTURUMLARI SONLANDIR ]',
            'settings.log_out_device' => 'Çıkış yap',
            'settings.view_people' => 'Üyeleri göster',
            'settings.delete_account' => 'Hesabı sil',
            'settings.node_carry' => 'Başkaları için taşı',
            'mesh.prompt_now' => 'Şimdi düzelt',
            'status.set_status' => 'Durum Belirle',
            'notifications.mark_read' => 'Okundu olarak işaretle',
            'notifications.clear_all' => 'Tümünü temizle',
            'add_friend.button' => 'Ekle',
            'hover_profile.set_status' => 'Durum Belirle',
            'hover_profile.view_profile' => 'Profili Görüntüle',
            'hover_profile.open_my_profile' => 'Profilini aç',
            'action_menu.open_profile' => 'Profili aç',
            'action_menu.search_from' => 'Mesajları ara',
            'action_menu.read_all' => 'Tümünü oku',
            'action_menu.silence' => 'Sustur',
            'action_menu.unsilence' => 'Susturmayı kaldır',
            'action_menu.pin' => 'Sabitle',
            'action_menu.unpin' => 'Sabitlemeyi kaldır',
            'action_menu.close' => 'Kapat',
            'action_menu.remove_friend' => 'Arkadaşı Çıkar',
            'action_menu.leave_group' => 'Gruptan ayrıl',
            'action_menu.remove_from_group' => 'Gruptan çıkar',
            'action_menu.set_owner' => 'Sahip yap',
            'emoji.search' => 'EMOJİ ARA...',
            'gif.search' => 'GİF ARA...',
            'crop.title' => 'Görseli ayarla',
            'crop.apply' => 'Uygula',
            'crop.reset' => 'Sıfırla',
            'crop.zoom' => 'Yakınlaştır',
            'crop.trim' => 'Kırp',
            'viewer.close' => 'Kapat',
            'viewer.download' => 'İndir',
            'viewer.open_original' => 'Orijinali aç',
            'image.change' => 'Değiştir',
            'image.view' => 'Görüntüle',
            'image.revert' => 'Geri al',
            'status.dnd' => 'Rahatsız Etme',
            'welcome.greeting' => 'Hoş geldin, {name}',
            'welcome.subtitle' => 'Kenar çubuğundan bir sohbet seç veya yeni bir tane başlat.',
            'friends.empty_blocked' => 'Kapın kimseye sürgülü değil.',
            'friends.error_no_request' => 'Kabul edebileceğin bekleyen bir istek yok',
            'friends.error_not_yours' => 'Bu bekleyen istek sana ait değil',
            'dms.empty' => 'Mesajlaşmaya başlamak için arkadaş ekle',
            'servers.empty' => 'Bir sunucuya katıl veya oluştur',
            'chat.input_placeholder' => 'Bir mesaj yaz...',
            'chat.listener_notice' => 'Bir DİNLEYİCİSİN',
            'chat.untrusten_media' => 'Güvenilmeyen medya — yüklemek için tıkla',
            'chat.untrusten_media_confirm' => 'Emin misin? Bu, medyayı doğrudan IP adresini görecek olan kaynağından yükler.',
            'chat.paste_too_long_as_file' => 'Bu mesaj sohbet için çok uzun. Bunun yerine bir dosya olarak göndermek ister misin?',
            'chat.morethan10items' => '10-dan fazla dosya gömemezsin!',
            'chat.overlayupload' => 'Dosyayı gömmek için sürüklemeyi bırak',
            'chat.reply_far' => 'Sohbette çok yukarıda. Oraya gitmek için tıkla.',
            'chat.download' => 'Yüklenen dosyayı indirmek için tıkla',
            'chat.go_to_latest' => 'En son sohbete geri dönmek için tıkla',
            'chat.empty' => 'Henüz mesaj yok. Başlamak için bir şeyler söyle.',
            'chat.start_dm' => 'Bu, {name} ile doğrudan mesaj geçmişinin başlangıcıdır.',
            'chat.start_group' => '{name} grubunun başlangıcına hoş geldin.',
            'chat.start_channel' => '{name} kanalının başlangıcına hoş geldin.',
            'chat.load_failed' => 'Mesajlar yüklenemedi. Yeniden denemek için tıkla.',
            'chat.send_failed' => 'Mesaj gönderilemedi. Yeniden denemek için basılı tut.',
            'chat.send_refused' => 'Mesajın teslim edilemedi, çünkü alıcıyla ortak bir sunucun yok veya ortak sunucunda doğrudan mesajları kapattın, alıcı yalnızca arkadaşlarından doğrudan mesaj kabul ediyor ya da alıcı seni engelledi.',
            'chat.send_rate_limited' => 'Mesajları çok hızlı gönderiyorsun!',
            'chat.send_too_long' => 'Lütfen mesajını kısalt. Başkalarına karşı nazik olmak için sınırı {n} karakter olarak belirledik.',
            'search.error' => 'Hay aksi, büyüteci düşürdük. Şey… tekrar aramayı dener misin?',
            'settings.description_placeholder' => 'Kendin hakkında bir şeyler yaz…',
            'settings.your_pin' => 'PIN-in',
            'settings.your_pin_warn' => 'PIN-in özel bir tanımlayıcıdır. Yalnızca güvendiğin kaynaklarla paylaş.',
            'settings.logout_desc' => 'Mevcut oturumunu sonlandır',
            'settings.delete_account_confirm' => 'Bu hesap sahipsiz bırakılsın mı? Adın, postan ve resimlerin silinir ve kurtarılamaz. Mesajların, sahipsiz bir kullanıcıya atfedilerek kalır. Emin misin?',
            'mesh.prompt_text' => 'Daha önce gördüğün mesajları veya üyeleri pırana ağı düzeltti.',
            'groups.create' => 'Grup için bir ad gir',
            'notifications.friend_request' => '{name} sana bir arkadaşlık isteği gönderdi',
            'notifications.friend_accept' => 'Artık {name} ile arkadaşsın',
            'notifications.friend_remove' => '{name} seni arkadaşlıktan çıkardı',
            'notifications.mention' => '{name} senden bahsetti',
            'notifications.server_invite' => '{name} seni {server} sunucusuna davet etti',
            'add_friend.error_invalid_format' => 'Şu biçimi kullan: kullanıcıadı#1234',
            'add_friend.error_self' => 'Kendini ekleyemezsin',
            'add_friend.error_already_friends' => 'Zaten arkadaşsın',
            'add_friend.error_other' => 'Hmm, olmadı. Büyük ve küçük harflerin, yazımın, boşlukların ve sayıların doğru olduğunu bir kez daha kontrol et.',
            'action_menu.set_owner_confirm' => 'Bu kişi sahip yapılsın mı? Sahiplik haklarını devredeceksin.',
            'system.call_missed' => '{actor}{ABL@actor} gelen aramayı kaçırdın',
            'emoji.user' => 'EMOJİLERİN',
            'crop.drag_hint' => 'Yeniden konumlandırmak için sürükle · yakınlaştırmak için kaydır',
            'tr.full' => 'En fazla 100 kişiye hitap ayarlayabilirsin',
        ],
    ],

    'suffix' => [
        'ACC' => '-(y)I',
        'DAT' => '-(y)A',
        'LOC' => '-DA',
        'ABL' => '-DAn',
        'GEN' => '-(n)In',
        'INS' => '-(y)lA',
        'PSS3S' => '-(s)I',
        'PL' => '-lAr',
        'PSS3S.ACC' => '-(s)InI',
        'LGSPEC1' => '-[I]ncI',
    ],

    'percent' => '%{n}',

    'sound' => [
        'vowel' => [
            'a' => ['I' => 'ı', 'A' => 'a'],
            'ı' => ['I' => 'ı', 'A' => 'a'],
            'e' => ['I' => 'i', 'A' => 'e'],
            'i' => ['I' => 'i', 'A' => 'e'],
            'o' => ['I' => 'u', 'A' => 'a'],
            'u' => ['I' => 'u', 'A' => 'a'],
            'ö' => ['I' => 'ü', 'A' => 'e'],
            'ü' => ['I' => 'ü', 'A' => 'e'],
        ],
        'hard' => 'çfhkpqsştx',
        'D' => ['hard' => 't', 'other' => 'd'],
        'capital' => ['I' => 'ı', 'İ' => 'i'],
        'unread' => 'e',
        'letter' => ['q' => 'kü', 'x' => 'iks', 'other' => 'e'],
        'number' => [
            '0' => 'sıfır',
            '1' => 'bir',
            '2' => 'iki',
            '3' => 'üç',
            '4' => 'dört',
            '5' => 'beş',
            '6' => 'altı',
            '7' => 'yedi',
            '8' => 'sekiz',
            '9' => 'dokuz',
            '10' => 'on',
            '20' => 'yirmi',
            '30' => 'otuz',
            '40' => 'kırk',
            '50' => 'elli',
            '60' => 'altmış',
            '70' => 'yetmiş',
            '80' => 'seksen',
            '90' => 'doksan',
            '100' => 'yüz',
            '1000' => 'bin',
            '1000000' => 'milyon',
            '1000000000' => 'milyar',
            '1000000000000' => 'bilyon',
            '1000000000000000' => 'bilyar',
            '1000000000000000000' => 'trilyon',
            '1000000000000000000000' => 'trilyar',
            '1000000000000000000000000' => 'katrilyon',
            '1000000000000000000000000000' => 'katrilyar',
            '1000000000000000000000000000000' => 'kentilyon',
            '1000000000000000000000000000000000' => 'kentilyar',
            '1000000000000000000000000000000000000' => 'sekstilyon',
            '1000000000000000000000000000000000000000' => 'sekstilyar',
            '1000000000000000000000000000000000000000000' => 'septilyon',
            '1000000000000000000000000000000000000000000000' => 'septilyar',
        ],
    ],

    'rules' => [
        'quote' => [
            '1' => '“…”',
            '2' => '‘…’',
        ],
        'apostrophe' => '’',
    ],
];
