<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'pl',    // en-GB
    ],

    'nav' => [
        'home' => 'Strona główna',        // Home
        'dms' => 'Wiadomości prywatne',    // Direct Messages
        'groups' => 'Grupy',                // Groups
        'servers' => 'Serwery',             // Servers
        'theatres' => 'Teatry',             // Theatres
        'settings' => 'Ustawienia',         // Settings
        'notifications' => 'Powiadomienia', // Notifications
    ],

    'auth' => [
        'login_title' => 'LOGOWANIE',                            // LOG-IN
        'enlist_title' => 'REJESTRACJA',                         // EN-LIST
        'email_placeholder' => 'Poczta elektroniczna',           // Electronic Mail
        'password_placeholder' => 'Hasło',                      // Password
        'password_confirm_placeholder' => 'Proszę potwierdzić hasło', // Confirm Password
        'name_placeholder' => 'Nazwa wyświetlana',              // Display Name
        'login_button' => 'Proszę wejść',                     // Enter
        'enlist_button' => 'Proszę utworzyć konto',            // Create Account
        'link_to_enlist' => 'Proszę utworzyć konto',           // Create account
        'link_to_login' => 'Mam już konto',                     // Already have account
        'error_fill_fields' => 'Proszę wypełnić wszystkie pola', // Fill all fields
        'error_invalid_credentials' => 'Nieprawidłowe dane logowania', // Invalid credentials
        'error_too_many' => 'Zbyt wiele prób. Proszę poczekać kilka minut i spróbować ponownie.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Nazwa musi mieć od 2 do 32 znaków', // Name must be 2-32 characters
        'error_invalid_email' => 'Nieprawidłowy format adresu e-mail', // Invalid email format
        'error_password_length' => 'Hasło musi mieć co najmniej 8 znaków', // Password must be at least 8 characters
        'error_password_mismatch' => 'Hasła nie są identyczne', // Passwords do not match
        'error_email_exists' => 'Konto z tym adresem już istnieje', // Email already registered
        'error_email_banned' => 'Zablokowaliśmy tę pocztę.',  // This mail is banned.
        'link_to_forgot' => 'Zapomniałem hasła',               // I forgot my password
        'download_client' => 'Proszę pobrać klienta pronowego dla Windows', // Download pronal client for Windows
        'download_client_android' => 'Proszę pobrać klienta pronowego dla Androida', // Download pronal client for Android
        'open_in_client' => 'Proszę otworzyć w kliencie',      // Open in client
        'forgot_title' => 'RESETOWANIE',                         // RE-SET
        'forgot_instruction' => 'Proszę podać adres e-mail. Jeśli jest na niego konto, wyślemy link do zmiany hasła.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Proszę wysłać link resetujący',  // Send resetting link
        'forgot_sent' => 'Jeśli na ten adres jest konto, link jest już w drodze. Proszę sprawdzić skrzynkę.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Nie udało się teraz wysłać listu. Proszę spróbować później.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Powrót do logowania',               // Back to log-in
        'reset_title' => 'NOWE HASŁO',                          // NEW PASS-WORD
        'reset_button' => 'Proszę zapisać i się zalogować',  // Save & Log-in
        'reset_invalid' => 'Ten link nie działa albo już wygasł.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — resetowanie hasła',  // Prono — pass-word reset
        'reset_mail_intro' => 'Ktoś poprosił o zresetowanie hasła do tego konta pronowego.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Proszę ustawić nowe hasło',      // Set a new pass-word
        'reset_mail_ignore' => 'Jeśli ta prośba to pomyłka, proszę zignorować tę wiadomość. Proszę nie odpowiadać na ten list.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Poczta elektroniczna lub P.I.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Pierwsze wejście jeszcze nie nastąpiło. Proszę otworzyć wysłany list.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'To konto jest zablokowane.',  // This account is locked.
        'enlist_check_mail' => 'Konto zostało utworzone. Wysłaliśmy list z P.I.-№ i jednorazowym kodem wejścia. Proszę go otworzyć, żeby wejść pierwszy raz.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'PIERWSZE WEJŚCIE',                   // FIRST ENTRY
        'verify_instruction' => 'Proszę przepisać z listu P.I.-№ i czteroliterowy kod.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-№',                  // P.I.-№
        'verify_code_placeholder' => 'Czteroliterowy kod',       // Four-letter code
        'verify_button' => 'Proszę wejść',                    // Enter
        'verify_invalid_link' => 'Ten link wejścia jest nieważny lub wygasł.', // This entry link is void or has expired.
        'verify_burnt' => 'Zablokowane.',                        // Banned.
        'verify_mail_subject' => 'Prono — P.I.-№ i kod wejścia', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Witamy. Oto klucze do nowego konta pronowego.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'P.I.-№',                   // Your P.I.-№
        'verify_mail_code_label' => 'Jednorazowy kod wejścia',  // Your one-time entry code
        'verify_mail_cta' => 'Proszę wejść po raz pierwszy',  // Enter for the first time
        'verify_mail_warn' => 'Proszę przepisać je dokładnie na stronie wejścia. Jeden błędny znak spali konto i zablokuje pocztę. Proszę nie odpowiadać na ten list.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Witamy, {name}{VOC@name}',                // Welcome, {name}
        'subtitle' => 'Proszę wybrać rozmowę z paska bocznego lub rozpocząć nową.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => '{znajomy.N.NOM@friends}',                    // Friends
        'count' => '{znajomy.N.NOM@friends} ({count})',          // Friends ({count})
        'empty' => 'Brak znajomych',                             // No friends yet
        'add_button' => 'Proszę dodać {znajomy.N.ACC@target}', // Add Friend
        'status_friends' => '{znajomy.N.NOM@pair}',              // Friends
        'status_pending' => 'Oczekujące',                       // Pending
        'status_declined' => 'Odrzucone',                        // Declined
        'status_blocked' => '{zablokowany.ADJ@blocked}',         // Blocked
        'request_pending' => 'Prośba w toku',                   // Request Pending
        'accept' => 'Proszę zaakceptować',                     // Accept
        'decline' => 'Proszę odrzucić',                        // Decline
        'retract' => 'Proszę wycofać',                         // Retract
        'retract_confirm' => 'Wycofać to zaproszenie do znajomych? Przestanie obowiązywać.', // Retract this friend request? It will be withdrawn.
        'all' => '{wszyscy.DET@friends}',                        // All
        'incoming' => 'Przychodzące zaproszenie do znajomych',  // Incoming Friend Request
        'outgoing' => 'Wychodzące zaproszenie do znajomych',    // Outgoing Friend Request
        'empty_all' => 'Drakkar potrzebuje załogi.',            // A longship needs a crew.
        'empty_online' => 'W sali panuje cisza.',                // All is quiet in the hall.
        'empty_pending' => 'Kruk Prono nie ma czego nieść.',   // Prono the raven has nothing to carry.
        'empty_blocked' => '{Pan.NOM@you} nikomu nie zamyka drzwi.', // Your door is barred to no one.
        'gather_crew' => 'Proszę zebrać załogę',             // Gather a crew
        'error_no_request' => 'Brak oczekującej prośby do zaakceptowania', // No pending request for you to accept
        'error_not_yours' => 'To nie {Pan.GEN@you} oczekująca prośba', // Not your pending request
        'send_message' => 'Proszę wysłać wiadomość',        // Send Message
        'ignore' => 'Proszę zignorować',                       // Ignore
    ],

    'dms' => [
        'title' => 'Wiadomości prywatne',                       // Direct Messages
        'empty' => 'Proszę dodać znajomych, aby rozpocząć rozmowę', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Serwery',                                    // Servers
        'count' => 'Serwery ({count})',                          // Servers ({count})
        'empty' => 'Proszę dołączyć do serwera lub go utworzyć', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Teatry',                                     // Theatres
        'count' => 'Teatry ({count})',                           // Theatres ({count})
        'empty' => 'Brak teatrów',                              // No theatres
        'role_speaker' => 'MÓWCA',                              // SPEAKER
        'role_listener' => 'SŁUCHACZ',                          // LISTENER
        'create' => 'Proszę utworzyć teatr',                   // Create Theatre
        'name_placeholder' => 'Nazwa teatru',                    // Theatre name
        'add' => 'Proszę dodać słuchacza',                    // Add listener
        'settings' => 'Ustawienia teatru',                       // Theatre settings
        'leave' => 'Proszę opuścić teatr',                    // Leave theatre
        'leave_confirm' => 'Opuścić ten teatr?',               // Leave this theatre?
        'rename_prompt' => 'Nowa nazwa teatru',                  // New theatre name
        'broadcast_placeholder' => 'Proszę nadawać do teatru...', // Broadcast to the theatre...
        'send' => 'Proszę nadać',                              // Transmit
        'no_friends_to_add' => 'Brak znajomych do dodania',      // No friends to add
        'promote' => 'Proszę ustawić jako {mówca.N.ACC@target}', // Make SPEAKER
        'demote' => 'Proszę ustawić jako {słuchacz.N.ACC@target}', // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Proszę anulować',     // Cancel
        'yes' => 'Tak',                      // Yes
        'no' => 'Nie',                       // No
        'confirm' => 'Proszę potwierdzić', // Confirm
    ],

    'connection' => [
        'connecting' => 'Łączenie…',                         // Connecting...
        'offline' => 'Połączenie z siecią jest ograniczone lub niedostępne.', // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Proszę zadzwonić',                         // Call
        'incoming' => 'Połączenie od {name}{GEN@name}',        // Call from {name}
        'accept' => 'Proszę odebrać',                          // Accept
        'decline' => 'Proszę odrzucić',                        // Decline
        'calling' => 'Dzwonienie…',                            // Calling…
        'connecting' => 'Łączenie…',                         // Connecting…
        'failed' => 'Nie udało się połączyć (przekaźnik)', // Could not connect (relay)
        'in_call' => 'W trakcie połączenia',                   // In call
        'mute' => 'Proszę wyciszyć',                           // Mute
        'unmute' => 'Proszę wyłączyć wyciszenie',            // Unmute
        'hang_up' => 'Proszę się rozłączyć',                // Hang up
        'unavailable' => '{użytkownik.N.NOM@peer} jest offline', // User is offline
        'busy' => '{użytkownik.N.NOM@peer} jest {zajęty.ADJ@peer}', // User is busy
        'declined' => 'Połączenie odrzucone',                  // Call declined
        'ended' => 'Połączenie zakończone',                   // Call ended
        'mic_denied' => 'Brak dostępu do mikrofonu',            // Microphone access denied
        'ringing' => 'Dzwoni',                                   // Ringing
        'call_starter' => 'IP',                                  // CS
        'group_incoming' => 'Połączenie grupowe: {group}',     // Group call in {group}
        'quality_good' => 'Połączenie: {ms} ms, jest dobre',   // Connection is {ms} ms, it's good
        'quality_fair' => 'Połączenie: {ms} ms, jest przeciętne', // Connection is {ms} ms, it's fair
        'quality_poor' => 'Połączenie: {ms} ms, jest słabe',  // Connection is {ms} ms, it's poor
        'quality_bad' => 'Połączenie: {ms} ms, jest złe',     // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon',                         // Microphone
        'menu_speaker' => 'Głośnik',                           // Speaker
        'menu_noise' => 'Redukcja szumów',                      // Noise suppression
        'menu_echo' => 'Usuwanie echa',                          // Echo cancellation
        'menu_gain' => 'Automatyczne wzmocnienie',               // Auto gain
        'menu_ptt' => 'Proszę nacisnąć, aby mówić',         // Push to talk
        'menu_sensitivity' => 'Czułość wejścia',             // Input sensitivity
        'menu_call_code' => 'Kod połączenia',                  // Call code
        'menu_camera' => 'Kamera',                               // Camera
        'menu_front' => 'Przód',                                // Front
        'menu_back' => 'Tył',                                   // Back
        'menu_audio' => 'Audio',                                 // Audio
        'menu_video' => 'Wideo',                                 // Video
        'menu_stream' => 'Transmisja',                           // Stream
        'menu_mirror' => 'Lustro',                               // Mirror
        'menu_resolution' => 'Rozdzielczość',                  // Resolution
        'menu_fps' => 'FPS',                                     // FPS
        'menu_source' => 'Źródło',                             // Source
        'menu_change_source' => 'Proszę zmienić źródło',     // Change source
        'menu_voice' => 'Głos',                                 // Voice
        'cap_screens' => 'Ekrany',                               // Screens
        'cap_programs' => 'Programy',                            // Programs
        'cap_start' => 'Proszę rozpocząć',                    // Start
    ],

    'activity' => [
        'heading' => '{Aktywny.ADJ@name} teraz', // Now active
        'elapsed' => 'minęło',                 // elapsed
        'left' => 'pozostało',                  // left
        'paused' => 'Wstrzymano.',               // Paused.
        'playing' => 'Gra w',                    // Playing
        'streaming' => 'Transmituje',            // Streaming
        'listening' => 'Słucha',                // Listening
        'watching' => 'Ogląda',                 // Watching
        'competing' => 'Rywalizuje',             // Competing
        'listening_to' => 'Słucha',             // Listening to
        'competing_in' => 'Rywalizuje w',        // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Proszę napisać wiadomość...', // Type a message...
        'filelarge' => 'Plik nr {n} jest za duży, nie da się go wysłać.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Nie udało się wczytać załącznika', // Attachment could not be loaded
        'previewuploadattachment' => 'Wysyłanie {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Jest {Pan.NOM@you} {słuchacz.N.INS@you}', // You are a LISTENER
        'edited' => '(edytowano)',                               // (edited)
        'untrusten_media' => 'Niezaufane multimedia — proszę kliknąć, aby załadować', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Na pewno? Spowoduje to załadowanie multimediów bezpośrednio ze źródła, które zobaczy {Pan.GEN@you} adres IP.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'pisze...',                               // is typing...
        'are_typing' => 'piszą...',                             // are typing...
        'replying_to' => 'Odpowiedź do',                        // Replying to
        'like' => 'Proszę polubić',                            // Like
        'paste_too_long_as_file' => 'Ta wiadomość nie zmieści się na czacie. Wysłać ją jako plik?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Proszę odpowiedzieć',                      // Reply
        'edit' => 'Proszę edytować',                           // Edit
        'delete' => 'Proszę usunąć',                          // Delete
        'copy' => 'Proszę skopiować',                          // Copy
        'copy_raw' => 'Proszę skopiować surowy',               // Copy raw
        'remove_like' => 'Proszę usunąć polubienie',          // Remove like
        'remove_likes' => 'Proszę usunąć polubienia',         // Remove likes
        'cut' => 'Proszę wyciąć',                             // Cut
        'paste' => 'Proszę wkleić',                            // Paste
        'copy_image' => 'Proszę skopiować obraz',              // Copy image
        'copy_frame' => 'Proszę skopiować klatkę',            // Copy frame
        'copy_link' => 'Proszę skopiować link',                // Copy link
        'open' => 'Proszę otworzyć',                           // Open
        'star' => 'Proszę dodać do polubionych',               // Add to liked
        'unstar' => 'Proszę usunąć z polubionych',            // Remove from liked
        'copied' => 'Skopiowano',                                // Copied
        'morethan10items' => 'Nie może {Pan.NOM@you} dołączyć więcej niż 10 plików.', // You can not embed more than 10 files !
        'editing_message' => 'Edytowanie wiadomości',           // Editing Message
        'editing_with_attachment_error' => 'W trakcie edycji nie doda {Pan.NOM@you} załączników', // Attachments cannot be added while editing
        'overlayupload' => 'Proszę upuścić, aby dołączyć plik', // Stop dragging to embed the file
        'unknown' => 'Nieznany',                                 // Unknown
        'said' => 'powiedział',                                 // said
        'reply_text' => '{actor} {powiedział.V.PST@actor} o {time}: {quote}',
        'reply_empty' => '{actor} {powiedział.V.PST@actor}: {quote}',
        'reply_preview' => '{author}: {quote}',
        'reply_media' => '{actor} {wysłał.V.PST@actor} {kind} o {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor} {wysłał.V.PST@actor} załącznik o {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Oryginalna wiadomość niedostępna', // Original message unavailable
        'reply_far' => 'Za daleko w górę czatu. Proszę kliknąć, aby tam przejść.', // Too far up the chat. Click to go there.
        'media_image' => 'obraz',                                // image
        'media_video' => 'wideo',                                // video
        'media_audio' => 'audio',                                // audio
        'media_file' => 'plik',                                  // file
        'download' => 'Proszę kliknąć, aby pobrać przesłany plik', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {plik.N@n} @ {size} KB',           // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Proszę utworzyć grupę',            // Create Group
        'add_to_group' => 'Proszę dodać do grupy',             // Add to Group
        'likes' => 'Polubienia',                                 // Likes
        'new_message_scroll_klick' => '{n} {nowy.ADJ@n} {wiadomość.N@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Załącznik @ {time}',            // Attachment @ {time}
        'no_likes' => 'Brak polubionych wiadomości',            // No liked messages
        'group_settings' => 'Ustawienia grupy',                  // Group Settings
        'leave_group' => 'Proszę opuścić grupę',             // Leave Group
        'leave_confirm' => 'Opuścić tę grupę?',              // Leave this group?
        'go_to_latest' => 'Proszę kliknąć, aby przejść do najnowszej wiadomości', // Click to go back to Latest chat
        'empty' => 'Brak wiadomości. Proszę coś napisać, aby rozpocząć.', // No messages yet. Say something to get started.
        'start_dm' => 'To początek historii {Pan.GEN@you} wiadomości prywatnych z {name}{INS@name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Witamy na początku grupy {name}.',    // Welcome to the beginning of the {name} group.
        'start_channel' => 'Witamy na początku kanału {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Nie udało się wczytać wiadomości. Proszę kliknąć, aby spróbować ponownie.', // Could not load messages. Click to retry.
        'send_failed' => 'Nie udało się wysłać wiadomości. Proszę przytrzymać, aby spróbować ponownie.', // Failed to send message. Hold to retry.
        'resend' => 'Proszę wysłać ponownie',                 // Resend message
        'send_refused' => 'Nie udało się dostarczyć wiadomości. Możliwe powody: nie ma {Pan.NOM@you} z {adresat.N.INS@peer} wspólnego serwera, ma {Pan.NOM@you} tam wyłączone wiadomości prywatne, {adresat.N.NOM@peer} przyjmuje je tylko od znajomych albo {Pan.ACC@you} blokuje.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Wysyła {Pan.NOM@you} wiadomości zbyt szybko!', // You're sending messages too quickly!
        'send_too_long' => 'Proszę skrócić wiadomość. Z szacunku dla innych limit to {n} {znak.N@n}.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Proszę wyszukać',                          // Search
        'dm_with' => 'Proszę wyszukać w wiadomościach z {name}{INS@name}', // Search DM with {name}
        'in' => 'Proszę wyszukać w {name}',                    // Search in {name}
        'filter_from' => 'od',                                   // from
        'filter_mentions' => 'wspomina',                         // mentions
        'filter_has' => 'zawiera',                               // has
        'answer_user' => 'użytkownik',                          // user
        'answer_has' => 'link, osadzenie lub plik',              // link, embed or file
        'has_link' => 'link',                                    // link
        'has_embed' => 'osadzenie',                              // embed
        'has_file' => 'plik',                                    // file
        'has_video' => 'wideo',                                  // video
        'has_image' => 'obraz',                                  // image
        'has_sound' => 'dźwięk',                               // sound
        'header_options' => 'Opcje wyszukiwania',                // Search Options
        'header_from' => 'Od użytkownika',                      // From User
        'header_mentions' => 'Wspomina użytkownika',            // Mentions User
        'header_has' => 'Wiadomość zawiera',                   // Message Contains
        'header_history' => 'Historia',                          // History
        'clear_history' => 'Proszę wyczyścić historię wyszukiwania', // Clear Search History
        'no_results' => 'Szukaliśmy wszędzie. Niestety, nie ma żadnych wyników.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Kurczę, upuściliśmy lupę. Eee… spróbuje {Pan.NOM@you} wyszukać jeszcze raz?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Szczegóły profilu',                      // Profile details
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
        'message_button' => 'Wiadomość',                       // Message
        'block_button' => 'Proszę zablokować',                 // Block
        'unblock_button' => 'Proszę odblokować',               // Unblock
        'block_confirm' => 'Zablokować tego użytkownika?',     // Block this user?
        'shared_friends' => '{wspólny.ADJ@shared} {znajomy.N.NOM.LOW@shared}', // Shared Friends
        'shared_servers' => 'Wspólne serwery',                  // Shared Servers
        'shared_theatres' => 'Wspólne teatry',                  // Shared Theatres
        'no_shared_friends' => 'Brak wspólnych znajomych',      // No shared friends
        'no_shared_servers' => 'Brak wspólnych serwerów',      // No shared servers
        'no_shared_theatres' => 'Brak wspólnych teatrów',      // No shared theatres
        'pin_limit' => 'Limit przypiętych wiadomości jest pełny. Czy chce {Pan.NOM@you} odpiąć najstarszą, aby przypiąć tę wiadomość?', // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => 'Data dołączenia:',                        // Joined:
        'friends_since' => 'Znajomość od:',                    // Friends since:
        'go_to_message' => 'Proszę przejść do wiadomości',   // Go to message
        'add_comment' => 'Proszę dodać komentarz',             // Add comment
        'post' => 'Proszę opublikować',                        // Post
    ],

    'settings' => [
        'title' => 'Ustawienia',                                 // Settings
        'account_section' => 'Konto',                            // Account & Security
        'session_section' => 'Sesja',                            // Session
        'images_section' => 'Obrazy',                            // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Opis',                                 // Description
        'description_placeholder' => 'Proszę napisać coś o sobie…', // Write something about yourself…
        'description_preview' => 'Podgląd',                     // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Lista znajomych',                   // Friend list
        'preview_speaker' => '{mówca.N.NOM@you} teatru',        // Theatre speaker
        'preview_chat' => 'Wiadomość czatu',                   // Chat message
        'language' => 'Język',                                  // Language
        'dialect' => 'Dialekt',                                  // Dialect
        'lang_auto' => 'Automatycznie',                          // Automatic
        'seperator' => 'Separator',                              // Separator
        'sex' => 'Płeć',                                       // Sex
        'sex_female' => 'K',                                     // M
        'sex_male' => 'M',                                       // K
        'dm' => 'Tryb ciemny',                                   // Dark Mode
        'appearance' => 'Wygląd',                               // Appearance
        'theme' => 'Motyw',                                      // Theme
        'theme_light' => 'Jasny',                                // Light
        'theme_dark' => 'Ciemny',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Własny',                             // Custom
        'fonts_reading' => 'Czcionki i czytanie',                // Fonts & reading
        'font_size' => 'Rozmiar czcionki',                       // Font size
        'message_spacing' => 'Odstępy między wiadomościami',  // Message spacing
        'line_height' => 'Wysokość wiersza',                   // Line height
        'letter_spacing' => 'Odstępy między literami',         // Letter spacing
        'chat_group' => 'Czat',                                  // Chat
        'emoji_convert' => 'Proszę zamieniać tekst na emoji',  // Convert text to emoji
        'v31np_down' => 'Proszę otwierać .v31np w dół',      // Open .v31np downwards
        'show_blocked' => 'Proszę pokazywać zablokowane wiadomości', // Show blocked messages
        'storage' => 'Pamięć',                                 // Storage
        'storage_device' => 'Prono zajmuje {p} tego urządzenia', // Prono uses {p} of this device
        'storage_videos' => 'Filmy',                             // Videos
        'storage_photos' => 'Zdjęcia',                          // Photos
        'storage_files' => 'Pliki',                              // Files
        'storage_packs' => 'Paczki',                             // Packs
        'storage_pfps' => 'Zdjęcia profilowe',                  // Profile photos
        'storage_gifs' => 'GIF-y i emoji',                       // GIFs & emojis
        'storage_mesh' => 'Przenoszone w sieci mesh',            // Mesh carry
        'storage_messages' => 'Wiadomości',                     // Messages
        'storage_other' => 'Inne',                               // Other
        'storage_autodelete' => 'Proszę automatycznie usuwać multimedia z pamięci podręcznej', // Auto-delete cached media
        'storage_direct' => 'Prywatne',                          // Direct
        'storage_groups' => 'Grupy',                             // Groups
        'storage_servers' => 'Serwery',                          // Servers
        'storage_cap' => 'Maksymalny rozmiar pamięci podręcznej', // Maximum cache size
        'storage_on_device' => 'Na tym urządzeniu',             // On this device
        'storage_chat_days' => 'Proszę usuwać czaty nieotwierane przez', // Drop chats unopened for
        'storage_chat_msgs' => 'Liczba wiadomości zachowywanych w czacie', // Messages kept per chat
        'storage_gif_history' => 'Historia GIF-ów',             // GIF history
        'storage_gif_searches' => 'Zachowywane wyszukiwania GIF-ów', // GIF searches kept
        'storage_emoji_days' => 'Zakres ostatnich emoji',        // Recent emojis span
        'storage_embeds' => 'Podglądy linków',                 // Link previews
        'storage_avatars' => 'Zdjęcia profilowe innych',        // Profile photos of others
        'storage_my_pfps' => 'Moje stare zdjęcia profilowe',    // My old profile photos
        'storage_chats' => 'Czaty',                              // Chats
        'storage_media' => 'Multimedia',                         // Media
        'storage_audio' => 'Audio',                              // Audio
        'storage_size' => 'Rozmiar',                             // Size
        'storage_date' => 'Data',                                // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 dzień',                                // 1 day
        'step_week' => '1 tydzień',                             // 1 week
        'step_month' => '1 miesiąc',                            // 1 month
        'step_months' => '{n} {miesiąc.N@n}',                   // {n} {month.N@n}
        'step_days' => '{n} {dzień.N@n}',                       // {n} {day.N@n}
        'step_year' => '1 rok',                                  // 1 year
        'step_never' => 'Nigdy',                                 // Never
        'step_all' => 'Wszystko',                                // All
        'step_last' => 'Ostatnie {n}',                           // Last {n}
        'overlay_position' => 'Położenie nakładki',           // Overlay position
        'pangram_1' => 'Pchnąć w tę łódź jeża lub ośm skrzyń fig.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Zażółć gęślą jaźń, popchnij też fiskusowi bryłę dymu.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Mężny bądź, chroń pułk twój i sześć flag.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Jeżu klątw, spłódź Finom część gry hańb!', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Pójdźże, kiń tę chmurność w głąb flaszy!', // The five boxing wizards jump quickly.
        'pangram_6' => 'Filmuj rzeź żądań, pość, gnęb chłystków!', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Stróż pchnął kość w quiz gędźb vel fax myjń.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Pójdź w loch zbić małżeńską gęś futryn!', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Dość błazeństw, żrą mój pęk luźnych fig.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Dość gróźb fuzją, klnę, pych i małżeństw!', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Zezwolić na rozbudowaną obecność?', // Allow rich presence?
        'close' => 'Proszę zamknąć',                          // Close
        'your_pin' => '{Pan.GEN@you} PIN',                       // Your PIN
        'frni_label' => 'FRNÍ',                                 // FRNÍ
        'public_pin_label' => 'PIN',                             // PIN
        'private_pin_label' => 'PPIN',                           // PPIN
        'your_pin_warn' => '{Pan.GEN@you} PIN jest prywatnym identyfikatorem. Proszę udostępniać go tylko zaufanym osobom.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Nazwa wyświetlana',                  // Display Name
        'change_name' => 'Proszę zmienić nazwę',              // Change Name
        'localsettings' => 'Ustawienia regionalne',              // Locale
        'change_password' => 'Proszę zmienić hasło',          // Change Password
        'current_password' => 'Aktualne hasło',                 // Current Password
        'new_password' => 'Nowe hasło',                         // New Password
        'confirm_password' => 'Proszę potwierdzić hasło',     // Confirm Password
        'avatar' => 'Awatar',                                    // Avatar
        'ambiance' => 'Obraz tła',                              // Ambiance Image
        'upload_avatar' => 'Proszę przesłać awatar',          // Upload Avatar
        'upload_ambiance' => 'Proszę przesłać tło',          // Upload Ambiance
        'max_size' => 'Maks. 500 KB',                            // Max 500 KB
        'logout' => 'Proszę się wylogować',                   // Logout
        'logout_desc' => 'Proszę zakończyć bieżącą sesję', // End your current session
        'save' => 'Proszę zapisać',                            // Save
        'saved' => 'Zapisano',                                   // Saved
        'error_name_taken' => 'Nazwa jest już zajęta',         // Name already taken
        'error_wrong_password' => 'Nieprawidłowe hasło',       // Wrong password
        'error_file_too_large' => 'Plik jest za duży (maks. 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Nieprawidłowy typ pliku',      // Invalid file type
        'notifications' => 'Powiadomienia',                      // Notifications
        'global_mute' => 'Globalne wyciszenie',                  // Global Mute
        'notification_types' => 'Typy powiadomień',             // Notification Types
        'friend_requests' => 'Zaproszenia do znajomych',         // Friend Requests
        'muting_settings' => 'Ustawienia wyciszania',            // Muting Settings
        'friend_mute' => 'Wyciszenie powiadomień o zaproszeniach do znajomych', // Friend request notification mute
        'friend_change_mute' => 'Wyciszenie powiadomień o zmianach wśród znajomych', // Friend change notification mute
        'message_mute' => 'Wyciszenie powiadomień o wiadomościach', // Message notification mute
        'call_mute' => 'Wyciszenie powiadomień o połączeniach', // Call notification mute
        'friend_changes' => 'Znajomy zaakceptowany lub usunięty', // Friend accepted or removed
        'wall_posts' => 'Wpisy na mojej tablicy',                // Posts on my wall
        'wall_replies' => 'Odpowiedzi do mnie na tablicach',     // Replies to me on walls
        'wall_mentions' => 'Wzmianki na tablicach',              // Mentions on walls
        'direct_messages' => 'Wiadomości prywatne',             // Direct Messages
        'server_mentions' => 'Wzmianki',                         // Mentions
        'mention_mute_prompt' => 'Wyciszenie powiadomień o wzmiankach', // Mention notification mute
        'lock_preview' => 'Podgląd na ekranie blokady',         // Lock screen preview
        'lock_full' => 'Proszę pokazywać nadawcę i wiadomość', // Show sender and message
        'lock_sender' => 'Proszę pokazywać tylko nadawcę',    // Show sender only
        'lock_none' => 'Proszę niczego nie pokazywać',         // Show nothing
        'account_settings' => 'USTAWIENIA KONTA',                // ACCOUNT SETTINGS
        'current_email' => 'Aktualny adres e-mail',              // Current Electronic Mail
        'friend_request_filtering' => 'Filtrowanie zaproszeń',  // Friend Request Filtering
        'filter_everyone' => 'Wszyscy',                          // Everyone
        'filter_fof' => 'Tylko znajomi znajomych',               // Only friends of friends
        'dm_permissions' => 'Uprawnienia wiadomości prywatnych', // Direct Message Permissions
        'dm_server_members' => 'Proszę zezwalać na wiadomości od członków serwera', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Proszę zezwalać na wiadomości od mówców', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Proszę zezwalać na wiadomości od słuchaczy', // Allow DMs from Theatre listeners
        'dm_groups' => 'Proszę zezwalać na wiadomości od grup', // Allow DMs from groups
        'dm_strangers' => 'Proszę zezwalać na wiadomości prywatne od nieznajomych', // Allow DMs from strangers
        'can_be_callen_by' => 'Uprawnienia czatu głosowego',    // Voice Chat Permissions
        'vc_server_members' => 'Proszę zezwalać na czaty głosowe od członków serwera', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Proszę zezwalać na czaty głosowe od mówców teatru', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Proszę zezwalać na czaty głosowe od słuchaczy teatru', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Proszę zezwalać na czaty głosowe od grup', // Allow Voice Chats from groups
        'vc_strangers' => 'Proszę zezwalać na czaty głosowe od nieznajomych', // Allow Voice Chats from strangers
        'wall_permissions' => 'Piszący na mojej tablicy',       // Writers of My Wall
        'wall_friends' => '{znajomy.N.NOM@friends}',             // Friends
        'wall_fof' => 'Znajomi znajomych',                       // Friends of friends
        'wall_all' => 'Wszyscy',                                 // Everyone
        'chat_settings' => 'Ustawienia czatu',                   // Chat Settings
        'split_text_prompt' => 'Proszę dzielić długie wiadomości', // Split long messages
        'setting_apperance' => 'Proszę pokazać wszystkie ustawienia na jednej stronie', // Show all settings on one page
        'junicode_show_prompt' => 'Proszę używać wersji strony z szeryfami', // Use the serif version of the website
        'maru_marks' => 'Proszę używać wersji maru',          // Use the maru versions
        'off_set' => 'Przesunięcie czasu',                      // Time offset
        'day_time_saving' => 'Czas letni',                       // Daylight saving time
        'session_management' => 'Zarządzanie sesjami',          // Session Management
        'log_all_out' => 'PROSZĘ WYLOGOWAĆ WSZYSTKIE SESJE',   // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Urządzenia',                      // Devices
        'this_device' => 'To urządzenie',                       // This device
        'log_out_device' => 'Proszę się wylogować',           // Log out
        'devices_empty' => 'Brak aktywnych urządzeń',          // No active devices
        'view_people' => 'Proszę pokazać członków',          // Show members
        'delete_account' => 'Proszę usunąć konto',            // Delete account
        'node_section' => 'Węzeł',                             // Node
        'node_carry' => 'Proszę przenosić dla innych',         // Carry for others
        'node_cap' => 'Miejsce na przenoszone pakiety',          // Storage for carried packets
        'node_links' => 'Łącza',                               // Links
        'node_lan' => 'Ta sama sieć',                           // Same network
        'node_radio' => 'Bluetooth i Wi-Fi Direct',              // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Kolejność wysyłania',                // Send order
        'node_order_api1' => 'Najpierw API1',                    // API1 first
        'node_order_mesh' => 'Najpierw od węzła do węzła',   // Node to node first
        'delete_account_confirm' => 'Osierocić to konto? Wymażemy {Pan.GEN@you} nazwę, pocztę i zdjęcia i nie da się ich odzyskać. {Pan.GEN@you} wiadomości zostaną i będą należeć do {anonimowy.ADJ.GEN@you} sieroty. Na pewno?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Sieć pronowa poprawiła wiadomości lub członków, których {Pan.NOM@you} już {widział.V.PST@you}.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Proszę poprawić teraz',               // Correct now
        'prompt_later' => 'Później',                           // Later
    ],

    'groups' => [
        'title' => 'Grupy',                        // Groups
        'count' => 'Grupy ({count})',              // Groups ({count})
        'empty' => 'Brak grup',                    // No groups yet
        'group_of' => 'Grupa: {names}',            // Group of : {names}
        'create' => 'Proszę podać nazwę grupy', // Enter a name for the group
    ],

    'status' => [
        'online' => 'Online',                      // Online
        'away' => 'Zaraz wracam',                  // Away
        'dnd' => 'Nie przeszkadzać',              // Do Not Disturb
        'offline' => 'Offline',                    // Offline
        'set_status' => 'Proszę ustawić status', // Set Status
    ],

    'notifications' => [
        'title' => 'Powiadomienia',                              // Notifications
        'empty' => 'Brak powiadomień',                          // No notifications
        'friend_request' => '{name} {wysłał.V.PST@name} {Pan.DAT@you} zaproszenie do znajomych', // {name} sent you a friend request
        'friend_accept' => 'Jest {Pan.NOM@you} teraz {znajomym.N@you} {name}{GEN@name}', // You are now friends with {name}
        'friend_remove' => '{name} {usun.V.PST@name} {Pan.ACC@you} ze znajomych', // {name} removed you as a friend
        'mention' => '{name} {wspomniał.V.PST@name} o {Pan.LOC@you}', // {name} mentioned you
        'wall_post' => '{name} {napisał.V.PST@name} na {Pan.GEN@you} tablicy', // {name} wrote on your wall
        'wall_reply' => '{name} {odpowiedział.V.PST@name} {Pan.DAT@you} na tablicy', // {name} replied to you on a wall
        'wall_mention' => '{name} {wspomniał.V.PST@name} o {Pan.LOC@you} na tablicy', // {name} mentioned you on a wall
        'server_invite' => '{name} {zaprosił.V.PST@name} {Pan.ACC@you} do {server}', // {name} invited you to {server}
        'mark_read' => 'Proszę oznaczyć jako przeczytane',     // Mark as read
        'clear_all' => 'Proszę wyczyścić wszystko',           // Clear all
        'as_of' => 'Na dzień {date}',                           // As of {date}
        'channel_messages' => 'Wiadomości',                     // Messages
        'channel_calls' => 'Połączenia',                       // Calls
        'channel_service' => 'Połączenie w tle',               // Background connection
        'service_text' => 'Odbieranie powiadomień',             // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'nazwa#1234',                           // username#1234
        'button' => 'Proszę dodać',                            // Add
        'success' => 'Wysłano zaproszenie do znajomych',        // Friend request sent
        'error_not_found' => 'Nie znaleziono użytkownika',      // User not found
        'error_invalid_format' => 'Proszę użyć formatu: nazwa#1234', // Use format: username#1234
        'error_self' => 'Nie może {Pan.NOM@you} dodać {samego.ADJ@you} siebie', // Cannot add yourself
        'error_already_friends' => 'Są już Państwo znajomymi', // Already friends
        'error_pending' => 'Prośba w toku',                     // Request pending
        'error_blocked' => 'Zablokowano',                        // Blocked
        'error_system' => 'Nie można dodać systemu do znajomych', // Cannot friend system
        'error_other' => 'Hm, nie udało się. Proszę sprawdzić, czy wielkość liter, pisownia, spacje i liczby się zgadzają.', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Ustawienia',                            // Settings
        'set_status' => 'Proszę ustawić status',             // Set Status
        'view_profile' => 'Proszę zobaczyć profil',          // View Profile
        'open_my_profile' => 'Proszę otworzyć swój profil', // Open my profile
    ],

    'recent' => [
        'title' => 'Ostatnie rozmowy', // Recent Conversations
        'empty' => 'Brak rozmów',     // No conversations yet
    ],

    'people' => [
        'title' => 'Ludzie i serwery', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Proszę otworzyć profil',            // Open profile
        'search_from' => 'Proszę wyszukać wiadomości',        // Search messages
        'read_all' => 'Proszę oznaczyć jako przeczytane',      // Read all
        'silence' => 'Proszę wyciszyć',                        // Silence
        'unsilence' => 'Proszę wyłączyć wyciszenie',         // Unsilence
        'pin' => 'Proszę przypiąć',                           // Pin
        'unpin' => 'Proszę odpiąć',                           // Unpin
        'close' => 'Proszę zamknąć',                          // Close
        'remove_friend' => 'Proszę usunąć {znajomy.N.ACC@target}', // Remove Friend
        'leave_group' => 'Proszę opuścić grupę',             // Leave group
        'remove_from_group' => 'Proszę usunąć z grupy',       // Remove from group
        'set_owner' => 'Proszę ustawić {właściciel.N.ACC@target}', // Make owner
        'set_owner_confirm' => 'Uczynić tę osobę {właściciel.N@target}? Przekaże {Pan.NOM@you} swoje prawa {właściciel.N.GEN@you}.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Usunąć tę osobę z grupy?', // Remove this person from the group?
        'block_confirm' => 'Zablokować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Nie będą się już Państwo nawzajem widzieć.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} {dodał.V.PST@actor} {target}{ACC@target}', // {actor} added {target}
        'member_remove' => '{actor} {usun.V.PST@actor} {target}{ACC@target}', // {actor} removed {target}
        'member_leave' => '{actor} {opuścił.V.PST@actor} grupę', // {actor} left
        'member_join' => '{actor} {dołączył.V.PST@actor}',    // {actor} joined
        'call' => '{actor} {rozpocz.V.PST@actor} połączenie, które trwało {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Nieodebrane połączenie od {actor}{GEN@actor}', // You missed a call from {actor}
        'group_rename' => '{actor} {nazwał.V.PST@actor} grupę « {name} »', // {actor} named the group « {name} »
        'group_icon' => '{actor} {zmienił.V.PST@actor} ikonę grupy', // {actor} changed the group icon
        'group_create' => '{actor} {utworzył.V.PST@actor} grupę', // {actor} created the group
        'owner_change' => '{target} jest teraz {właściciel.N@target}', // {target} is now the owner
        'friend' => '{actor} i {target} są teraz znajomymi',    // {actor} and {target} are now friends
        'like' => '{actor} {polubił.V.PST@actor} {n} {wiadomość.N@n}', // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'PROSZĘ WYSZUKAĆ EMOJI...', // SEARCH EMOJIS...
        'not_found' => 'NIE ZNALEZIONO EMOJI',    // NO EMOJIS FOUND
        'recents' => 'OSTATNIE EMOJI',            // RECENT EMOJIS
        'smileys' => 'BUŹKI I EMOCJE',           // SMILEYS AND EMOTION
        'people' => 'LUDZIE I CIAŁO',            // PEOPLE AND BODY
        'animals' => 'ZWIERZĘTA I NATURA',       // ANIMALS AND NATURE
        'food' => 'JEDZENIE I NAPOJE',            // FOOD AND DRINK
        'activities' => 'AKTYWNOŚCI',            // ACTIVITIES
        'travel' => 'PODRÓŻE I MIEJSCA',        // TRAVEL & PLACES
        'objects' => 'PRZEDMIOTY',                // OBJECTS
        'symbols' => 'SYMBOLE',                   // SYMBOLS
        'flags' => 'FLAGI',                       // FLAGS
        'custom' => 'WŁASNE',                    // CUSTOM
        'user' => '{PAN.GEN@you} EMOJI',          // YOUR EMOJIS
        'tabs_emojis' => 'EMOJI',                 // EMOJIS
        'tabs_gifs' => 'GIF-Y',                   // GIFS
    ],

    'gif' => [
        'tab_history' => 'HISTORIA',                 // HISTORY
        'tab_liked' => 'POLUBIONE',                  // LIKED
        'tab_tenor' => 'GIF-Y',                      // GIFS
        'search' => 'PROSZĘ WYSZUKAĆ GIF-Y...',    // SEARCH GIFS...
        'loading' => 'Ładowanie...',                // Loading...
        'error' => 'Nie można załadować GIF-ów', // Could not load GIFs
        'empty' => 'Tu jeszcze nic nie ma',          // Nothing here yet
        'powered_by' => 'Obsługiwane przez KLIPY',  // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Proszę dostosować obraz',                  // Adjust image
        'apply' => 'Proszę zastosować',                        // Apply
        'cancel' => 'Proszę anulować',                         // Cancel
        'reset' => 'Proszę zresetować',                        // Reset
        'zoom' => 'Powiększenie',                               // Zoom
        'trim' => 'Proszę przyciąć',                          // Trim
        'processing' => 'Przetwarzanie…',                      // Processing…
        'drag_hint' => 'Proszę przeciągnąć, aby zmienić położenie · przewinąć, aby powiększyć', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Proszę zamknąć',                   // Close
        'download' => 'Proszę pobrać',                  // Download
        'open_original' => 'Proszę otworzyć oryginał', // Open original
    ],

    'image' => [
        'change' => 'Proszę zmienić',     // Change
        'view' => 'Proszę zobaczyć',      // View
        'revert' => 'Proszę przywrócić', // Revert
        'uploading' => 'Przesyłanie…',   // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Brak autoryzacji',              // Unauthorised
        'invalid_pin' => 'Nieprawidłowy PIN',             // Invalid PIN
        'user_not_found' => 'Nie znaleziono użytkownika', // User not found
        'talk_not_found' => 'Nie znaleziono rozmowy',      // Talk not found
        'invalid_talk' => 'Nieprawidłowa rozmowa',        // Invalid talk
        'access_denied' => 'Odmowa dostępu',              // Access denied
    ],

    'names' => [
        'cases' => 'ACC GEN INS VOC', // (not in base English)
        'join' => '-', // (not in base English)
        'compound' => [
            'ACC' => '1', // (not in base English)
            'GEN' => '1', // (not in base English)
            'INS' => '1', // (not in base English)
            'VOC' => '1', // (not in base English)
        ],
        'plural' => [
            '2' => 'PAUC', // (not in base English)
            '3' => 'PAUC', // (not in base English)
            '4' => 'PAUC', // (not in base English)
            '12' => 'PL', // (not in base English)
            '13' => 'PL', // (not in base English)
            '14' => 'PL', // (not in base English)
            '=1' => 'SG', // (not in base English)
            'other' => 'PL', // (not in base English)
        ],
        'decline' => [
            '1' => [
                'only' => 'FEM', // (not in base English)
                'end' => 'ska', // (not in base English)
                'ACC' => 'ską', // (not in base English)
                'GEN' => 'skiej', // (not in base English)
                'INS' => 'ską', // (not in base English)
            ],
            '2' => [
                'only' => 'FEM', // (not in base English)
                'end' => 'cka', // (not in base English)
                'ACC' => 'cką', // (not in base English)
                'GEN' => 'ckiej', // (not in base English)
                'INS' => 'cką', // (not in base English)
            ],
            '3' => [
                'only' => 'FEM', // (not in base English)
                'end' => 'dzka', // (not in base English)
                'ACC' => 'dzką', // (not in base English)
                'GEN' => 'dzkiej', // (not in base English)
                'INS' => 'dzką', // (not in base English)
            ],
            '4' => [
                'after' => 'sczn', // (not in base English)
                'end' => 'ia', // (not in base English)
                'ACC' => 'ię', // (not in base English)
                'GEN' => 'i', // (not in base English)
                'INS' => 'ią', // (not in base English)
                'VOC' => 'iu', // (not in base English)
            ],
            '5' => [
                'end' => 'ia', // (not in base English)
                'ACC' => 'ię', // (not in base English)
                'GEN' => 'ii', // (not in base English)
                'INS' => 'ią', // (not in base English)
                'VOC' => 'io', // (not in base English)
            ],
            '6' => [
                'after' => 'aeoóuy', // (not in base English)
                'end' => 'ja', // (not in base English)
                'ACC' => 'ję', // (not in base English)
                'GEN' => 'i', // (not in base English)
                'INS' => 'ją', // (not in base English)
                'VOC' => 'jo', // (not in base English)
            ],
            '7' => [
                'end' => 'ja', // (not in base English)
                'ACC' => 'ję', // (not in base English)
                'GEN' => 'ji', // (not in base English)
                'INS' => 'ją', // (not in base English)
                'VOC' => 'jo', // (not in base English)
            ],
            '8' => [
                'end' => 'la', // (not in base English)
                'ACC' => 'lę', // (not in base English)
                'GEN' => 'li', // (not in base English)
                'INS' => 'lą', // (not in base English)
                'VOC' => 'lo', // (not in base English)
            ],
            '9' => [
                'end' => 'ka', // (not in base English)
                'ACC' => 'kę', // (not in base English)
                'GEN' => 'ki', // (not in base English)
                'INS' => 'ką', // (not in base English)
                'VOC' => 'ko', // (not in base English)
            ],
            '10' => [
                'end' => 'ga', // (not in base English)
                'ACC' => 'gę', // (not in base English)
                'GEN' => 'gi', // (not in base English)
                'INS' => 'gą', // (not in base English)
                'VOC' => 'go', // (not in base English)
            ],
            '11' => [
                'after' => 'eou', // (not in base English)
                'end' => 'a', // (not in base English)
                'ACC' => 'ę', // (not in base English)
                'GEN' => 'i', // (not in base English)
                'INS' => 'ą', // (not in base English)
                'VOC' => 'o', // (not in base English)
            ],
            '12' => [
                'end' => 'a', // (not in base English)
                'ACC' => 'ę', // (not in base English)
                'GEN' => 'y', // (not in base English)
                'INS' => 'ą', // (not in base English)
                'VOC' => 'o', // (not in base English)
            ],
            '13' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'i', // (not in base English)
                'ACC' => 'iego', // (not in base English)
                'GEN' => 'iego', // (not in base English)
                'INS' => 'im', // (not in base English)
            ],
            '14' => [
                'only' => 'MASC', // (not in base English)
                'after' => 'aeou', // (not in base English)
                'end' => 'y', // (not in base English)
                'ACC' => 'ya', // (not in base English)
                'GEN' => 'ya', // (not in base English)
                'INS' => 'yem', // (not in base English)
                'VOC' => 'yu', // (not in base English)
            ],
            '15' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'rzy', // (not in base English)
                'ACC' => 'rzego', // (not in base English)
                'GEN' => 'rzego', // (not in base English)
                'INS' => 'rzym', // (not in base English)
            ],
            '16' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'czy', // (not in base English)
                'ACC' => 'czego', // (not in base English)
                'GEN' => 'czego', // (not in base English)
                'INS' => 'czym', // (not in base English)
            ],
            '17' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'szy', // (not in base English)
                'ACC' => 'szego', // (not in base English)
                'GEN' => 'szego', // (not in base English)
                'INS' => 'szym', // (not in base English)
            ],
            '18' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'dzy', // (not in base English)
                'ACC' => 'dzego', // (not in base English)
                'GEN' => 'dzego', // (not in base English)
                'INS' => 'dzym', // (not in base English)
            ],
            '19' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ży', // (not in base English)
                'ACC' => 'żego', // (not in base English)
                'GEN' => 'żego', // (not in base English)
                'INS' => 'żym', // (not in base English)
            ],
            '20' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'cy', // (not in base English)
                'ACC' => 'cego', // (not in base English)
                'GEN' => 'cego', // (not in base English)
                'INS' => 'cym', // (not in base English)
            ],
            '21' => [
                'only' => 'MASC', // (not in base English)
                'after' => 'bcćdfghjklłmnńpqrsśtvwxzźż', // (not in base English)
                'end' => 'y', // (not in base English)
                'ACC' => 'y-ego', // (not in base English)
                'GEN' => 'y-ego', // (not in base English)
                'INS' => 'ym', // (not in base English)
            ],
            '22' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'e', // (not in base English)
                'ACC' => 'e-a', // (not in base English)
                'GEN' => 'e-a', // (not in base English)
                'INS' => 'e-em', // (not in base English)
                'VOC' => 'e-u', // (not in base English)
            ],
            '23' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'szko', // (not in base English)
                'ACC' => 'szkę', // (not in base English)
                'GEN' => 'szki', // (not in base English)
                'INS' => 'szką', // (not in base English)
            ],
            '24' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'czko', // (not in base English)
                'ACC' => 'czkę', // (not in base English)
                'GEN' => 'czki', // (not in base English)
                'INS' => 'czką', // (not in base English)
            ],
            '25' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'śko', // (not in base English)
                'ACC' => 'śkę', // (not in base English)
                'GEN' => 'śki', // (not in base English)
                'INS' => 'śką', // (not in base English)
            ],
            '26' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'żko', // (not in base English)
                'ACC' => 'żkę', // (not in base English)
                'GEN' => 'żki', // (not in base English)
                'INS' => 'żką', // (not in base English)
            ],
            '27' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ko', // (not in base English)
                'ACC' => 'ka', // (not in base English)
                'GEN' => 'ka', // (not in base English)
                'INS' => 'kiem', // (not in base English)
            ],
            '28' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'go', // (not in base English)
                'ACC' => 'ga', // (not in base English)
                'GEN' => 'ga', // (not in base English)
                'INS' => 'giem', // (not in base English)
            ],
            '29' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'o', // (not in base English)
                'ACC' => 'a', // (not in base English)
                'GEN' => 'a', // (not in base English)
                'INS' => 'em', // (not in base English)
            ],
            '30' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'dź', // (not in base English)
                'ACC' => 'dzia', // (not in base English)
                'GEN' => 'dzia', // (not in base English)
                'INS' => 'dziem', // (not in base English)
                'VOC' => 'dziu', // (not in base English)
            ],
            '31' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ń', // (not in base English)
                'ACC' => 'nia', // (not in base English)
                'GEN' => 'nia', // (not in base English)
                'INS' => 'niem', // (not in base English)
                'VOC' => 'niu', // (not in base English)
            ],
            '32' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ć', // (not in base English)
                'ACC' => 'cia', // (not in base English)
                'GEN' => 'cia', // (not in base English)
                'INS' => 'ciem', // (not in base English)
                'VOC' => 'ciu', // (not in base English)
            ],
            '33' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ś', // (not in base English)
                'ACC' => 'sia', // (not in base English)
                'GEN' => 'sia', // (not in base English)
                'INS' => 'siem', // (not in base English)
                'VOC' => 'siu', // (not in base English)
            ],
            '34' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ź', // (not in base English)
                'ACC' => 'zia', // (not in base English)
                'GEN' => 'zia', // (not in base English)
                'INS' => 'ziem', // (not in base English)
                'VOC' => 'ziu', // (not in base English)
            ],
            '35' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ch', // (not in base English)
                'ACC' => 'cha', // (not in base English)
                'GEN' => 'cha', // (not in base English)
                'INS' => 'chem', // (not in base English)
                'VOC' => 'chu', // (not in base English)
            ],
            '36' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'cz', // (not in base English)
                'ACC' => 'cza', // (not in base English)
                'GEN' => 'cza', // (not in base English)
                'INS' => 'czem', // (not in base English)
                'VOC' => 'czu', // (not in base English)
            ],
            '37' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'sz', // (not in base English)
                'ACC' => 'sza', // (not in base English)
                'GEN' => 'sza', // (not in base English)
                'INS' => 'szem', // (not in base English)
                'VOC' => 'szu', // (not in base English)
            ],
            '38' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'rz', // (not in base English)
                'ACC' => 'rza', // (not in base English)
                'GEN' => 'rza', // (not in base English)
                'INS' => 'rzem', // (not in base English)
                'VOC' => 'rzu', // (not in base English)
            ],
            '39' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'dż', // (not in base English)
                'ACC' => 'dża', // (not in base English)
                'GEN' => 'dża', // (not in base English)
                'INS' => 'dżem', // (not in base English)
                'VOC' => 'dżu', // (not in base English)
            ],
            '40' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'dz', // (not in base English)
                'ACC' => 'dza', // (not in base English)
                'GEN' => 'dza', // (not in base English)
                'INS' => 'dzem', // (not in base English)
                'VOC' => 'dzu', // (not in base English)
            ],
            '41' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'st', // (not in base English)
                'ACC' => 'sta', // (not in base English)
                'GEN' => 'sta', // (not in base English)
                'INS' => 'stem', // (not in base English)
                'VOC' => 'ście', // (not in base English)
            ],
            '42' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'zd', // (not in base English)
                'ACC' => 'zda', // (not in base English)
                'GEN' => 'zda', // (not in base English)
                'INS' => 'zdem', // (not in base English)
                'VOC' => 'ździe', // (not in base English)
            ],
            '43' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'sł', // (not in base English)
                'ACC' => 'sła', // (not in base English)
                'GEN' => 'sła', // (not in base English)
                'INS' => 'słem', // (not in base English)
                'VOC' => 'śle', // (not in base English)
            ],
            '44' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'k', // (not in base English)
                'ACC' => 'ka', // (not in base English)
                'GEN' => 'ka', // (not in base English)
                'INS' => 'kiem', // (not in base English)
                'VOC' => 'ku', // (not in base English)
            ],
            '45' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'g', // (not in base English)
                'ACC' => 'ga', // (not in base English)
                'GEN' => 'ga', // (not in base English)
                'INS' => 'giem', // (not in base English)
                'VOC' => 'gu', // (not in base English)
            ],
            '46' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ż', // (not in base English)
                'ACC' => 'ża', // (not in base English)
                'GEN' => 'ża', // (not in base English)
                'INS' => 'żem', // (not in base English)
                'VOC' => 'żu', // (not in base English)
            ],
            '47' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'h', // (not in base English)
                'ACC' => 'ha', // (not in base English)
                'GEN' => 'ha', // (not in base English)
                'INS' => 'hem', // (not in base English)
                'VOC' => 'hu', // (not in base English)
            ],
            '48' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'c', // (not in base English)
                'ACC' => 'ca', // (not in base English)
                'GEN' => 'ca', // (not in base English)
                'INS' => 'cem', // (not in base English)
                'VOC' => 'cu', // (not in base English)
            ],
            '49' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'l', // (not in base English)
                'ACC' => 'la', // (not in base English)
                'GEN' => 'la', // (not in base English)
                'INS' => 'lem', // (not in base English)
                'VOC' => 'lu', // (not in base English)
            ],
            '50' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'j', // (not in base English)
                'ACC' => 'ja', // (not in base English)
                'GEN' => 'ja', // (not in base English)
                'INS' => 'jem', // (not in base English)
                'VOC' => 'ju', // (not in base English)
            ],
            '51' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'q', // (not in base English)
                'ACC' => 'qa', // (not in base English)
                'GEN' => 'qa', // (not in base English)
                'INS' => 'qem', // (not in base English)
                'VOC' => 'qu', // (not in base English)
            ],
            '52' => [
                'only' => 'MASC', // (not in base English)
                'end' => 't', // (not in base English)
                'ACC' => 'ta', // (not in base English)
                'GEN' => 'ta', // (not in base English)
                'INS' => 'tem', // (not in base English)
                'VOC' => 'cie', // (not in base English)
            ],
            '53' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'd', // (not in base English)
                'ACC' => 'da', // (not in base English)
                'GEN' => 'da', // (not in base English)
                'INS' => 'dem', // (not in base English)
                'VOC' => 'dzie', // (not in base English)
            ],
            '54' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'r', // (not in base English)
                'ACC' => 'ra', // (not in base English)
                'GEN' => 'ra', // (not in base English)
                'INS' => 'rem', // (not in base English)
                'VOC' => 'rze', // (not in base English)
            ],
            '55' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'ł', // (not in base English)
                'ACC' => 'ła', // (not in base English)
                'GEN' => 'ła', // (not in base English)
                'INS' => 'łem', // (not in base English)
                'VOC' => 'le', // (not in base English)
            ],
            '56' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'n', // (not in base English)
                'ACC' => 'na', // (not in base English)
                'GEN' => 'na', // (not in base English)
                'INS' => 'nem', // (not in base English)
                'VOC' => 'nie', // (not in base English)
            ],
            '57' => [
                'only' => 'MASC', // (not in base English)
                'end' => 's', // (not in base English)
                'ACC' => 'sa', // (not in base English)
                'GEN' => 'sa', // (not in base English)
                'INS' => 'sem', // (not in base English)
                'VOC' => 'sie', // (not in base English)
            ],
            '58' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'z', // (not in base English)
                'ACC' => 'za', // (not in base English)
                'GEN' => 'za', // (not in base English)
                'INS' => 'zem', // (not in base English)
                'VOC' => 'zie', // (not in base English)
            ],
            '59' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'x', // (not in base English)
                'ACC' => 'xa', // (not in base English)
                'GEN' => 'xa', // (not in base English)
                'INS' => 'xem', // (not in base English)
                'VOC' => 'xie', // (not in base English)
            ],
            '60' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'b', // (not in base English)
                'ACC' => 'ba', // (not in base English)
                'GEN' => 'ba', // (not in base English)
                'INS' => 'bem', // (not in base English)
                'VOC' => 'bie', // (not in base English)
            ],
            '61' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'p', // (not in base English)
                'ACC' => 'pa', // (not in base English)
                'GEN' => 'pa', // (not in base English)
                'INS' => 'pem', // (not in base English)
                'VOC' => 'pie', // (not in base English)
            ],
            '62' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'm', // (not in base English)
                'ACC' => 'ma', // (not in base English)
                'GEN' => 'ma', // (not in base English)
                'INS' => 'mem', // (not in base English)
                'VOC' => 'mie', // (not in base English)
            ],
            '63' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'f', // (not in base English)
                'ACC' => 'fa', // (not in base English)
                'GEN' => 'fa', // (not in base English)
                'INS' => 'fem', // (not in base English)
                'VOC' => 'fie', // (not in base English)
            ],
            '64' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'w', // (not in base English)
                'ACC' => 'wa', // (not in base English)
                'GEN' => 'wa', // (not in base English)
                'INS' => 'wem', // (not in base English)
                'VOC' => 'wie', // (not in base English)
            ],
            '65' => [
                'only' => 'MASC', // (not in base English)
                'end' => 'v', // (not in base English)
                'ACC' => 'va', // (not in base English)
                'GEN' => 'va', // (not in base English)
                'INS' => 'vem', // (not in base English)
                'VOC' => 'vie', // (not in base English)
            ],
        ],
        'place' => [
            '1' => [
                'end' => 'y', // (not in base English)
            ],
            '2' => [
                'end' => 'e', // (not in base English)
            ],
            '3' => [
                'end' => 'o', // (not in base English)
            ],
            '4' => [
                'end' => 'u', // (not in base English)
            ],
            '5' => [
                'end' => 'i', // (not in base English)
            ],
            '6' => [
                'end' => 'k', // (not in base English)
                'GEN' => 'ku', // (not in base English)
                'INS' => 'kiem', // (not in base English)
            ],
            '7' => [
                'end' => 'g', // (not in base English)
                'GEN' => 'gu', // (not in base English)
                'INS' => 'giem', // (not in base English)
            ],
            '8' => [
                'end' => 'ia', // (not in base English)
                'ACC' => 'ię', // (not in base English)
                'GEN' => 'ii', // (not in base English)
                'INS' => 'ią', // (not in base English)
            ],
            '9' => [
                'after' => 'bcćdfhjlłmnńpqrsśtvwxzźż', // (not in base English)
                'GEN' => 'u', // (not in base English)
                'INS' => 'em', // (not in base English)
            ],
        ],
        'number' => [
            '0' => [
                'word' => 'zero', // (not in base English)
                'MASC' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
            ],
            '1' => [
                'word' => 'jeden', // (not in base English)
                'MASC' => [
                    'ACC' => 'nego', // (not in base English)
                    'GEN' => 'nego', // (not in base English)
                    'INS' => 'nym', // (not in base English)
                ],
                'FEM' => [
                    'ACC' => 'ą', // (not in base English)
                    'GEN' => 'ej', // (not in base English)
                    'INS' => 'ą', // (not in base English)
                ],
            ],
            '2' => [
                'word' => 'dwa', // (not in base English)
                'MASC' => [
                    'ACC' => 'óch', // (not in base English)
                    'GEN' => 'óch', // (not in base English)
                    'INS' => 'oma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'óch', // (not in base English)
                    'INS' => 'ma', // (not in base English)
                ],
            ],
            '3' => [
                'word' => 'trzy', // (not in base English)
                'MASC' => [
                    'ACC' => 'ech', // (not in base English)
                    'GEN' => 'ech', // (not in base English)
                    'INS' => 'ema', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ech', // (not in base English)
                    'INS' => 'ema', // (not in base English)
                ],
            ],
            '4' => [
                'word' => 'cztery', // (not in base English)
                'MASC' => [
                    'ACC' => 'ech', // (not in base English)
                    'GEN' => 'ech', // (not in base English)
                    'INS' => 'ema', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ech', // (not in base English)
                    'INS' => 'ema', // (not in base English)
                ],
            ],
            '5' => [
                'word' => 'pięć', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciu', // (not in base English)
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
            ],
            '6' => [
                'word' => 'sześć', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciu', // (not in base English)
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
            ],
            '7' => [
                'word' => 'siedem', // (not in base English)
                'MASC' => [
                    'ACC' => 'miu', // (not in base English)
                    'GEN' => 'miu', // (not in base English)
                    'INS' => 'mioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'miu', // (not in base English)
                    'INS' => 'mioma', // (not in base English)
                ],
            ],
            '8' => [
                'word' => 'osiem', // (not in base English)
                'MASC' => [
                    'ACC' => 'śmiu', // (not in base English)
                    'GEN' => 'śmiu', // (not in base English)
                    'INS' => 'śmioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'śmiu', // (not in base English)
                    'INS' => 'śmioma', // (not in base English)
                ],
            ],
            '9' => [
                'word' => 'dziewięć', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciu', // (not in base English)
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
            ],
            '10' => [
                'word' => 'dziesięć', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciu', // (not in base English)
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciu', // (not in base English)
                    'INS' => 'cioma', // (not in base English)
                ],
            ],
            '11' => [
                'word' => 'jedenaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '12' => [
                'word' => 'dwanaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'unastu', // (not in base English)
                    'GEN' => 'unastu', // (not in base English)
                    'INS' => 'unastoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'unastu', // (not in base English)
                    'INS' => 'unastoma', // (not in base English)
                ],
            ],
            '13' => [
                'word' => 'trzynaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '14' => [
                'word' => 'czternaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '15' => [
                'word' => 'piętnaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '16' => [
                'word' => 'szesnaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '17' => [
                'word' => 'siedemnaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '18' => [
                'word' => 'osiemnaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '19' => [
                'word' => 'dziewiętnaście', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '20' => [
                'word' => 'dwadzieścia', // (not in base English)
                'MASC' => [
                    'ACC' => 'udziestu', // (not in base English)
                    'GEN' => 'udziestu', // (not in base English)
                    'INS' => 'udziestoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'udziestu', // (not in base English)
                    'INS' => 'udziestoma', // (not in base English)
                ],
            ],
            '30' => [
                'word' => 'trzydzieści', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '40' => [
                'word' => 'czterdzieści', // (not in base English)
                'MASC' => [
                    'ACC' => 'stu', // (not in base English)
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'stu', // (not in base English)
                    'INS' => 'stoma', // (not in base English)
                ],
            ],
            '50' => [
                'word' => 'pięćdziesiąt', // (not in base English)
                'MASC' => [
                    'ACC' => 'ęciu', // (not in base English)
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
            ],
            '60' => [
                'word' => 'sześćdziesiąt', // (not in base English)
                'MASC' => [
                    'ACC' => 'ęciu', // (not in base English)
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
            ],
            '70' => [
                'word' => 'siedemdziesiąt', // (not in base English)
                'MASC' => [
                    'ACC' => 'ęciu', // (not in base English)
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
            ],
            '80' => [
                'word' => 'osiemdziesiąt', // (not in base English)
                'MASC' => [
                    'ACC' => 'ęciu', // (not in base English)
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
            ],
            '90' => [
                'word' => 'dziewięćdziesiąt', // (not in base English)
                'MASC' => [
                    'ACC' => 'ęciu', // (not in base English)
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ęciu', // (not in base English)
                    'INS' => 'ęcioma', // (not in base English)
                ],
            ],
            '100' => [
                'word' => 'sto', // (not in base English)
                'MASC' => [
                    'ACC' => 'u', // (not in base English)
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'ma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'ma', // (not in base English)
                ],
            ],
            '200' => [
                'word' => 'dwieście', // (not in base English)
                'MASC' => [
                    'ACC' => 'ustu', // (not in base English)
                    'GEN' => 'ustu', // (not in base English)
                    'INS' => 'ustoma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ustu', // (not in base English)
                    'INS' => 'ustoma', // (not in base English)
                ],
            ],
            '300' => [
                'word' => 'trzysta', // (not in base English)
                'MASC' => [
                    'ACC' => 'u', // (not in base English)
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'oma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'oma', // (not in base English)
                ],
            ],
            '400' => [
                'word' => 'czterysta', // (not in base English)
                'MASC' => [
                    'ACC' => 'u', // (not in base English)
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'oma', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'u', // (not in base English)
                    'INS' => 'oma', // (not in base English)
                ],
            ],
            '500' => [
                'word' => 'pięćset', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciuset', // (not in base English)
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
            ],
            '600' => [
                'word' => 'sześćset', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciuset', // (not in base English)
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
            ],
            '700' => [
                'word' => 'siedemset', // (not in base English)
                'MASC' => [
                    'ACC' => 'miuset', // (not in base English)
                    'GEN' => 'miuset', // (not in base English)
                    'INS' => 'miuset', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'miuset', // (not in base English)
                    'INS' => 'miuset', // (not in base English)
                ],
            ],
            '800' => [
                'word' => 'osiemset', // (not in base English)
                'MASC' => [
                    'ACC' => 'śmiuset', // (not in base English)
                    'GEN' => 'śmiuset', // (not in base English)
                    'INS' => 'śmiuset', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'śmiuset', // (not in base English)
                    'INS' => 'śmiuset', // (not in base English)
                ],
            ],
            '900' => [
                'word' => 'dziewięćset', // (not in base English)
                'MASC' => [
                    'ACC' => 'ciuset', // (not in base English)
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
                'FEM' => [
                    'GEN' => 'ciuset', // (not in base English)
                    'INS' => 'ciuset', // (not in base English)
                ],
            ],
            '1000' => [
                'word' => 'tysiąc', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ęcy', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ącami', // (not in base English)
                ],
            ],
            '1000000' => [
                'word' => 'milion', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ów', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ami', // (not in base English)
                ],
            ],
            '1000000000' => [
                'word' => 'miliard', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ów', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ami', // (not in base English)
                ],
            ],
            '1000000000000' => [
                'word' => 'bilion', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ów', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ami', // (not in base English)
                ],
            ],
            '1000000000000000' => [
                'word' => 'biliard', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ów', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ami', // (not in base English)
                ],
            ],
            '1000000000000000000' => [
                'word' => 'trylion', // (not in base English)
                'SG' => [
                    'GEN' => 'a', // (not in base English)
                    'INS' => 'em', // (not in base English)
                ],
                'PAUC' => [
                    'GEN' => 'ów', // (not in base English)
                    'INS' => 'ami', // (not in base English)
                ],
                'PL' => [
                    'INS' => 'ami', // (not in base English)
                ],
            ],
        ],
    ],

    'pl' => [
        'choice' => [
            'bez' => 'Bez tytułu', // (not in base English)
            'pan' => '{Pan.NOM@target}', // (not in base English)
            'ty' => 'Ty', // (not in base English)
        ],
        'title' => [
            'MASC' => [
                'NOM' => 'pan', // (not in base English)
                'ACC' => 'pana', // (not in base English)
                'GEN' => 'pana', // (not in base English)
                'INS' => 'panem', // (not in base English)
                'VOC' => 'panie', // (not in base English)
            ],
            'FEM' => [
                'NOM' => 'pani', // (not in base English)
                'ACC' => 'panią', // (not in base English)
                'GEN' => 'pani', // (not in base English)
                'INS' => 'panią', // (not in base English)
                'VOC' => 'pani', // (not in base English)
            ],
        ],
        'starts' => 'pan pani', // (not in base English)
        'menu' => 'Forma grzecznościowa', // (not in base English)
        'self_label' => 'Moja forma grzecznościowa', // (not in base English)
        'app_label' => 'Forma pronowa', // (not in base English)
        'full' => '{Pan.NOM@you} może ustawić formę grzecznościową dla najwyżej 100 osób', // (not in base English)
    ],

    'prono' => [
        'ty' => [
            'profile.pin_limit' => 'Limit przypiętych wiadomości jest pełny. Chcesz odpiąć najstarszą, aby przypiąć tę wiadomość?', // (not in base English)
            'profile.go_to_message' => 'Przejdź do wiadomości', // (not in base English)
            'profile.add_comment' => 'Dodaj komentarz', // (not in base English)
            'profile.post' => 'Opublikuj', // (not in base English)
            'notifications.wall_post' => '{name} {napisał.V.PST@name} na Twojej tablicy', // (not in base English)
            'notifications.wall_reply' => '{name} {odpowiedział.V.PST@name} Ci na tablicy', // (not in base English)
            'notifications.wall_mention' => '{name} {wspomniał.V.PST@name} o Tobie na tablicy', // (not in base English)
            'friends.add_button' => 'Dodaj {znajomy.N.ACC@target}', // (not in base English)
            'friends.accept' => 'Akceptuj', // (not in base English)
            'friends.decline' => 'Odrzuć', // (not in base English)
            'friends.retract' => 'Wycofaj', // (not in base English)
            'friends.gather_crew' => 'Zbierz załogę', // (not in base English)
            'friends.send_message' => 'Wyślij wiadomość', // (not in base English)
            'friends.ignore' => 'Ignoruj', // (not in base English)
            'theatres.create' => 'Utwórz teatr', // (not in base English)
            'theatres.add' => 'Dodaj słuchacza', // (not in base English)
            'theatres.leave' => 'Opuść teatr', // (not in base English)
            'theatres.broadcast_placeholder' => 'Nadawaj do teatru...', // (not in base English)
            'theatres.send' => 'Nadaj', // (not in base English)
            'theatres.promote' => 'Ustaw jako {mówca.N.ACC@target}', // (not in base English)
            'theatres.demote' => 'Ustaw jako {słuchacz.N.ACC@target}', // (not in base English)
            'generic.cancel' => 'Anuluj', // (not in base English)
            'generic.confirm' => 'Potwierdź', // (not in base English)
            'call.start' => 'Zadzwoń', // (not in base English)
            'call.accept' => 'Odbierz', // (not in base English)
            'call.decline' => 'Odrzuć', // (not in base English)
            'call.mute' => 'Wycisz', // (not in base English)
            'call.unmute' => 'Wyłącz wyciszenie', // (not in base English)
            'call.hang_up' => 'Rozłącz', // (not in base English)
            'call.menu_ptt' => 'Naciśnij, aby mówić', // (not in base English)
            'call.menu_change_source' => 'Zmień źródło', // (not in base English)
            'call.cap_start' => 'Rozpocznij', // (not in base English)
            'chat.like' => 'Polub', // (not in base English)
            'chat.reply' => 'Odpowiedz', // (not in base English)
            'chat.edit' => 'Edytuj', // (not in base English)
            'chat.delete' => 'Usuń', // (not in base English)
            'chat.copy' => 'Kopiuj', // (not in base English)
            'chat.copy_raw' => 'Kopiuj surowy', // (not in base English)
            'chat.remove_like' => 'Usuń polubienie', // (not in base English)
            'chat.remove_likes' => 'Usuń polubienia', // (not in base English)
            'chat.cut' => 'Wytnij', // (not in base English)
            'chat.paste' => 'Wklej', // (not in base English)
            'chat.copy_image' => 'Kopiuj obraz', // (not in base English)
            'chat.copy_frame' => 'Kopiuj klatkę', // (not in base English)
            'chat.copy_link' => 'Kopiuj link', // (not in base English)
            'chat.open' => 'Otwórz', // (not in base English)
            'chat.star' => 'Dodaj do polubionych', // (not in base English)
            'chat.unstar' => 'Usuń z polubionych', // (not in base English)
            'chat.create_group' => 'Utwórz grupę', // (not in base English)
            'chat.add_to_group' => 'Dodaj do grupy', // (not in base English)
            'chat.leave_group' => 'Opuść grupę', // (not in base English)
            'chat.resend' => 'Wyślij ponownie', // (not in base English)
            'search.title' => 'Szukaj', // (not in base English)
            'search.dm_with' => 'Szukaj w wiadomościach z {name}{INS@name}', // (not in base English)
            'search.in' => 'Szukaj w {name}', // (not in base English)
            'search.clear_history' => 'Wyczyść historię wyszukiwania', // (not in base English)
            'profile.block_button' => 'Zablokuj', // (not in base English)
            'profile.unblock_button' => 'Odblokuj', // (not in base English)
            'settings.emoji_convert' => 'Zamieniaj tekst na emoji', // (not in base English)
            'settings.v31np_down' => 'Otwieraj .v31np w dół', // (not in base English)
            'settings.show_blocked' => 'Pokazuj zablokowane wiadomości', // (not in base English)
            'settings.storage_autodelete' => 'Automatycznie usuwaj multimedia z pamięci podręcznej', // (not in base English)
            'settings.storage_chat_days' => 'Usuwaj czaty nieotwierane przez', // (not in base English)
            'settings.close' => 'Zamknij', // (not in base English)
            'settings.change_name' => 'Zmień nazwę', // (not in base English)
            'settings.change_password' => 'Zmień hasło', // (not in base English)
            'settings.confirm_password' => 'Potwierdź hasło', // (not in base English)
            'settings.upload_avatar' => 'Prześlij awatar', // (not in base English)
            'settings.upload_ambiance' => 'Prześlij tło', // (not in base English)
            'settings.logout' => 'Wyloguj', // (not in base English)
            'settings.logout_desc' => 'Zakończ bieżącą sesję', // (not in base English)
            'settings.save' => 'Zapisz', // (not in base English)
            'settings.lock_full' => 'Pokazuj nadawcę i wiadomość', // (not in base English)
            'settings.lock_sender' => 'Pokazuj tylko nadawcę', // (not in base English)
            'settings.lock_none' => 'Nie pokazuj niczego', // (not in base English)
            'settings.dm_server_members' => 'Zezwalaj na wiadomości od członków serwera', // (not in base English)
            'settings.dm_theatre_speakers' => 'Zezwalaj na wiadomości od mówców', // (not in base English)
            'settings.dm_theatre_listeners' => 'Zezwalaj na wiadomości od słuchaczy', // (not in base English)
            'settings.dm_groups' => 'Zezwalaj na wiadomości od grup', // (not in base English)
            'settings.dm_strangers' => 'Zezwalaj na wiadomości prywatne od nieznajomych', // (not in base English)
            'settings.vc_server_members' => 'Zezwalaj na czaty głosowe od członków serwera', // (not in base English)
            'settings.vc_theatre_speakers' => 'Zezwalaj na czaty głosowe od mówców teatru', // (not in base English)
            'settings.vc_theatre_listeners' => 'Zezwalaj na czaty głosowe od słuchaczy teatru', // (not in base English)
            'settings.vc_groups' => 'Zezwalaj na czaty głosowe od grup', // (not in base English)
            'settings.vc_strangers' => 'Zezwalaj na czaty głosowe od nieznajomych', // (not in base English)
            'settings.split_text_prompt' => 'Dziel długie wiadomości', // (not in base English)
            'settings.setting_apperance' => 'Pokaż wszystkie ustawienia na jednej stronie', // (not in base English)
            'settings.junicode_show_prompt' => 'Używaj wersji strony z szeryfami', // (not in base English)
            'settings.maru_marks' => 'Używaj wersji maru', // (not in base English)
            'settings.log_all_out' => 'WYLOGUJ WSZYSTKIE SESJE', // (not in base English)
            'settings.log_out_device' => 'Wyloguj', // (not in base English)
            'settings.delete_account' => 'Usuń konto', // (not in base English)
            'settings.node_carry' => 'Przenoś dla innych', // (not in base English)
            'settings.view_people' => 'Pokaż członków', // (not in base English)
            'mesh.prompt_now' => 'Popraw teraz', // (not in base English)
            'status.set_status' => 'Ustaw status', // (not in base English)
            'notifications.mark_read' => 'Oznacz jako przeczytane', // (not in base English)
            'notifications.clear_all' => 'Wyczyść wszystko', // (not in base English)
            'add_friend.button' => 'Dodaj', // (not in base English)
            'hover_profile.set_status' => 'Ustaw status', // (not in base English)
            'hover_profile.view_profile' => 'Zobacz profil', // (not in base English)
            'hover_profile.open_my_profile' => 'Otwórz swój profil', // (not in base English)
            'action_menu.open_profile' => 'Otwórz profil', // (not in base English)
            'action_menu.search_from' => 'Wyszukaj wiadomości', // (not in base English)
            'action_menu.read_all' => 'Oznacz jako przeczytane', // (not in base English)
            'action_menu.silence' => 'Wycisz', // (not in base English)
            'action_menu.unsilence' => 'Wyłącz wyciszenie', // (not in base English)
            'action_menu.pin' => 'Przypnij', // (not in base English)
            'action_menu.unpin' => 'Odepnij', // (not in base English)
            'action_menu.close' => 'Zamknij', // (not in base English)
            'action_menu.remove_friend' => 'Usuń {znajomy.N.ACC@target}', // (not in base English)
            'action_menu.leave_group' => 'Opuść grupę', // (not in base English)
            'action_menu.remove_from_group' => 'Usuń z grupy', // (not in base English)
            'action_menu.set_owner' => 'Ustaw {właściciel.N.ACC@target}', // (not in base English)
            'emoji.search' => 'SZUKAJ EMOJI...', // (not in base English)
            'gif.search' => 'SZUKAJ GIF-ÓW...', // (not in base English)
            'crop.title' => 'Dostosuj obraz', // (not in base English)
            'crop.apply' => 'Zastosuj', // (not in base English)
            'crop.cancel' => 'Anuluj', // (not in base English)
            'crop.reset' => 'Resetuj', // (not in base English)
            'crop.trim' => 'Przytnij', // (not in base English)
            'viewer.close' => 'Zamknij', // (not in base English)
            'viewer.download' => 'Pobierz', // (not in base English)
            'viewer.open_original' => 'Otwórz oryginał', // (not in base English)
            'image.change' => 'Zmień', // (not in base English)
            'image.view' => 'Zobacz', // (not in base English)
            'image.revert' => 'Przywróć', // (not in base English)
            'welcome.greeting' => 'Witaj, {name}{VOC@name}', // (not in base English)
            'welcome.subtitle' => 'Wybierz rozmowę z paska bocznego lub rozpocznij nową.', // (not in base English)
            'friends.empty_blocked' => 'Nikomu nie zamykasz drzwi.', // (not in base English)
            'friends.error_not_yours' => 'To nie Twoja oczekująca prośba', // (not in base English)
            'dms.empty' => 'Dodaj znajomych, aby rozpocząć rozmowę', // (not in base English)
            'servers.empty' => 'Dołącz lub utwórz serwer', // (not in base English)
            'chat.input_placeholder' => 'Napisz wiadomość...', // (not in base English)
            'chat.listener_notice' => 'Jesteś {słuchacz.N.INS@you}', // (not in base English)
            'chat.untrusten_media' => 'Niezaufane multimedia — kliknij, aby załadować', // (not in base English)
            'chat.untrusten_media_confirm' => 'Na pewno? Spowoduje to załadowanie multimediów bezpośrednio ze źródła, które zobaczy Twój adres IP.', // (not in base English)
            'chat.morethan10items' => 'Nie możesz dołączyć więcej niż 10 plików.', // (not in base English)
            'chat.editing_with_attachment_error' => 'W trakcie edycji nie dodasz załączników', // (not in base English)
            'chat.overlayupload' => 'Upuść, aby dołączyć plik', // (not in base English)
            'chat.reply_far' => 'Za daleko w górę czatu. Kliknij, aby tam przejść.', // (not in base English)
            'chat.download' => 'Kliknij, aby pobrać przesłany plik', // (not in base English)
            'chat.go_to_latest' => 'Kliknij, aby przejść do najnowszej wiadomości', // (not in base English)
            'chat.empty' => 'Brak wiadomości. Napisz coś, aby rozpocząć.', // (not in base English)
            'chat.start_dm' => 'To początek historii Twoich wiadomości prywatnych z {name}{INS@name}.', // (not in base English)
            'chat.start_group' => 'Witaj na początku grupy {name}.', // (not in base English)
            'chat.start_channel' => 'Witaj na początku kanału {name}.', // (not in base English)
            'chat.load_failed' => 'Nie udało się wczytać wiadomości. Kliknij, aby spróbować ponownie.', // (not in base English)
            'chat.send_failed' => 'Nie udało się wysłać wiadomości. Przytrzymaj, aby spróbować ponownie.', // (not in base English)
            'chat.send_refused' => 'Nie udało się dostarczyć wiadomości. Możliwe powody: nie masz z {adresat.N.INS@peer} wspólnego serwera, masz tam wyłączone wiadomości prywatne, {adresat.N.NOM@peer} przyjmuje je tylko od znajomych albo Cię blokuje.', // (not in base English)
            'chat.send_rate_limited' => 'Wysyłasz wiadomości zbyt szybko!', // (not in base English)
            'chat.send_too_long' => 'Skróć wiadomość. Z szacunku dla innych limit to {n} {znak.N@n}.', // (not in base English)
            'search.error' => 'Kurczę, upuściliśmy lupę. Eee… spróbujesz wyszukać jeszcze raz?', // (not in base English)
            'settings.description_placeholder' => 'Napisz coś o sobie…', // (not in base English)
            'settings.your_pin' => 'Twój PIN', // (not in base English)
            'settings.your_pin_warn' => 'Twój PIN jest prywatnym identyfikatorem. Udostępniaj go tylko zaufanym osobom.', // (not in base English)
            'settings.delete_account_confirm' => 'Osierocić to konto? Wymażemy Twoją nazwę, pocztę i zdjęcia i nie da się ich odzyskać. Twoje wiadomości zostaną i będą należeć do {anonimowy.ADJ.GEN@you} sieroty. Na pewno?', // (not in base English)
            'mesh.prompt_text' => 'Sieć pronowa poprawiła wiadomości lub członków, których już {widziałeś.V.PST@you}.', // (not in base English)
            'groups.create' => 'Podaj nazwę grupy', // (not in base English)
            'notifications.friend_request' => '{name} {wysłał.V.PST@name} Ci zaproszenie do znajomych', // (not in base English)
            'notifications.friend_accept' => 'Jesteś teraz {znajomym.N@you} {name}{GEN@name}', // (not in base English)
            'notifications.friend_remove' => '{name} {usun.V.PST@name} Cię ze znajomych', // (not in base English)
            'notifications.mention' => '{name} {wspomniał.V.PST@name} o Tobie', // (not in base English)
            'notifications.server_invite' => '{name} {zaprosił.V.PST@name} Cię do {server}', // (not in base English)
            'add_friend.error_invalid_format' => 'Użyj formatu: nazwa#1234', // (not in base English)
            'add_friend.error_self' => 'Nie możesz dodać {samego.ADJ@you} siebie', // (not in base English)
            'add_friend.error_already_friends' => 'Już jesteście znajomymi', // (not in base English)
            'add_friend.error_other' => 'Hm, nie udało się. Sprawdź, czy wielkość liter, pisownia, spacje i liczby się zgadzają.', // (not in base English)
            'action_menu.set_owner_confirm' => 'Uczynić tę osobę {właściciel.N@target}? Przekażesz swoje prawa {właściciel.N.GEN@you}.', // (not in base English)
            'action_menu.block_confirm' => 'Zablokować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Nie będziecie się już nawzajem widzieć.', // (not in base English)
            'emoji.user' => 'TWOJE EMOJI', // (not in base English)
            'crop.drag_hint' => 'Przeciągnij, aby zmienić położenie · przewiń, aby powiększyć', // (not in base English)
            'pl.full' => 'Możesz ustawić formę grzecznościową dla najwyżej 100 osób', // (not in base English)
        ],
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n = 1',                                 // n = 1
        'PAUC' => 'n % 10 = 2..4 and n % 100 != 12..14', // (not in base English)
        'PL' => '',                                      // 
        'quote' => [
            '1' => '„…”', // ‘…’
            '2' => '«…»',   // “…”
        ],
        'apostrophe' => '’',                           // ’
    ],

    'forms' => [
        'napisał.V.PST.MASC.SG' => 'napisał', // (not in base English)
        'napisał.V.PST.FEM.SG' => 'napisała', // (not in base English)
        'odpowiedział.V.PST.MASC.SG' => 'odpowiedział', // (not in base English)
        'odpowiedział.V.PST.FEM.SG' => 'odpowiedziała', // (not in base English)
        'Pan.NOM.MASC.SG' => 'Pan', // (not in base English)
        'Pan.NOM.FEM.SG' => 'Pani', // (not in base English)
        'Pan.ACC.MASC.SG' => 'Pana', // (not in base English)
        'Pan.ACC.FEM.SG' => 'Panią', // (not in base English)
        'Pan.GEN.MASC.SG' => 'Pana', // (not in base English)
        'Pan.GEN.FEM.SG' => 'Pani', // (not in base English)
        'Pan.DAT.MASC.SG' => 'Panu', // (not in base English)
        'Pan.DAT.FEM.SG' => 'Pani', // (not in base English)
        'Pan.LOC.MASC.SG' => 'Panu', // (not in base English)
        'Pan.LOC.FEM.SG' => 'Pani', // (not in base English)
        'PAN.GEN.MASC.SG' => 'PANA', // (not in base English)
        'PAN.GEN.FEM.SG' => 'PANI', // (not in base English)
        'widział.V.PST.MASC.SG' => 'widział', // (not in base English)
        'widział.V.PST.FEM.SG' => 'widziała', // (not in base English)
        'wiadomość.N.SG' => 'wiadomość', // (not in base English)
        'wiadomość.N.PAUC' => 'wiadomości', // (not in base English)
        'wiadomość.N.PL' => 'wiadomości', // (not in base English)
        'nowy.ADJ.SG' => 'nowa', // (not in base English)
        'nowy.ADJ.PAUC' => 'nowe', // (not in base English)
        'nowy.ADJ.PL' => 'nowych', // (not in base English)
        'plik.N.SG' => 'plik', // (not in base English)
        'plik.N.PAUC' => 'pliki', // (not in base English)
        'plik.N.PL' => 'plików', // (not in base English)
        'miesiąc.N.SG' => 'miesiąc', // (not in base English)
        'miesiąc.N.PAUC' => 'miesiące', // (not in base English)
        'miesiąc.N.PL' => 'miesięcy', // (not in base English)
        'dzień.N.SG' => 'dzień', // (not in base English)
        'dzień.N.PAUC' => 'dni', // (not in base English)
        'dzień.N.PL' => 'dni', // (not in base English)
        'znak.N.SG' => 'znak', // (not in base English)
        'znak.N.PAUC' => 'znaki', // (not in base English)
        'znak.N.PL' => 'znaków', // (not in base English)
        'dodał.V.PST.MASC.SG' => 'dodał', // (not in base English)
        'dodał.V.PST.FEM.SG' => 'dodała', // (not in base English)
        'usun.V.PST.MASC.SG' => 'usunął', // (not in base English)
        'usun.V.PST.FEM.SG' => 'usunęła', // (not in base English)
        'opuścił.V.PST.MASC.SG' => 'opuścił', // (not in base English)
        'opuścił.V.PST.FEM.SG' => 'opuściła', // (not in base English)
        'dołączył.V.PST.MASC.SG' => 'dołączył', // (not in base English)
        'dołączył.V.PST.FEM.SG' => 'dołączyła', // (not in base English)
        'rozpocz.V.PST.MASC.SG' => 'rozpoczął', // (not in base English)
        'rozpocz.V.PST.FEM.SG' => 'rozpoczęła', // (not in base English)
        'nazwał.V.PST.MASC.SG' => 'nazwał', // (not in base English)
        'nazwał.V.PST.FEM.SG' => 'nazwała', // (not in base English)
        'zmienił.V.PST.MASC.SG' => 'zmienił', // (not in base English)
        'zmienił.V.PST.FEM.SG' => 'zmieniła', // (not in base English)
        'utworzył.V.PST.MASC.SG' => 'utworzył', // (not in base English)
        'utworzył.V.PST.FEM.SG' => 'utworzyła', // (not in base English)
        'polubił.V.PST.MASC.SG' => 'polubił', // (not in base English)
        'polubił.V.PST.FEM.SG' => 'polubiła', // (not in base English)
        'właściciel.N.MASC.SG' => 'właścicielem', // (not in base English)
        'właściciel.N.FEM.SG' => 'właścicielką', // (not in base English)
        'powiedział.V.PST.MASC.SG' => 'powiedział', // (not in base English)
        'powiedział.V.PST.FEM.SG' => 'powiedziała', // (not in base English)
        'wysłał.V.PST.MASC.SG' => 'wysłał', // (not in base English)
        'wysłał.V.PST.FEM.SG' => 'wysłała', // (not in base English)
        'wspomniał.V.PST.MASC.SG' => 'wspomniał', // (not in base English)
        'wspomniał.V.PST.FEM.SG' => 'wspomniała', // (not in base English)
        'zaprosił.V.PST.MASC.SG' => 'zaprosił', // (not in base English)
        'zaprosił.V.PST.FEM.SG' => 'zaprosiła', // (not in base English)
        'znajomym.N.MASC.SG' => 'znajomym', // (not in base English)
        'znajomym.N.FEM.SG' => 'znajomą', // (not in base English)
        'użytkownik.N.MASC.SG' => 'użytkownika', // (not in base English)
        'użytkownik.N.FEM.SG' => 'użytkowniczki', // (not in base English)
        'samego.ADJ.MASC.SG' => 'samego', // (not in base English)
        'samego.ADJ.FEM.SG' => 'samej', // (not in base English)
        'słuchacz.N.INS.MASC.SG' => 'SŁUCHACZEM', // (not in base English)
        'słuchacz.N.INS.FEM.SG' => 'SŁUCHACZKĄ', // (not in base English)
        'słuchacz.N.ACC.MASC.SG' => 'SŁUCHACZA', // (not in base English)
        'słuchacz.N.ACC.FEM.SG' => 'SŁUCHACZKĘ', // (not in base English)
        'mówca.N.ACC.MASC.SG' => 'MÓWCĘ', // (not in base English)
        'mówca.N.ACC.FEM.SG' => 'MÓWCZYNIĘ', // (not in base English)
        'adresat.N.NOM.MASC.SG' => 'adresat', // (not in base English)
        'adresat.N.NOM.FEM.SG' => 'adresatka', // (not in base English)
        'adresat.N.INS.MASC.SG' => 'adresatem', // (not in base English)
        'adresat.N.INS.FEM.SG' => 'adresatką', // (not in base English)
        'użytkownik.N.NOM.MASC.SG' => 'Użytkownik', // (not in base English)
        'użytkownik.N.NOM.FEM.SG' => 'Użytkowniczka', // (not in base English)
        'użytkownik.N.ACC.MASC.SG' => 'użytkownika', // (not in base English)
        'użytkownik.N.ACC.FEM.SG' => 'użytkowniczkę', // (not in base English)
        'zajęty.ADJ.MASC.SG' => 'zajęty', // (not in base English)
        'zajęty.ADJ.FEM.SG' => 'zajęta', // (not in base English)
        'ten.DET.ACC.MASC.SG' => 'tego', // (not in base English)
        'ten.DET.ACC.FEM.SG' => 'tę', // (not in base English)
        'anonimowy.ADJ.GEN.MASC.SG' => 'anonimowego', // (not in base English)
        'anonimowy.ADJ.GEN.FEM.SG' => 'anonimowej', // (not in base English)
        'znajomy.N.ACC.MASC.SG' => 'znajomego', // (not in base English)
        'znajomy.N.ACC.FEM.SG' => 'znajomą', // (not in base English)
        'właściciel.N.GEN.MASC.SG' => 'właściciela', // (not in base English)
        'właściciel.N.GEN.FEM.SG' => 'właścicielki', // (not in base English)
        'znajomy.N.NOM.MASC.PL' => 'Znajomi', // (not in base English)
        'znajomy.N.NOM.FEM.PL' => 'Znajome', // (not in base English)
        'znajomy.N.NOM.LOW.MASC.PL' => 'znajomi', // (not in base English)
        'znajomy.N.NOM.LOW.FEM.PL' => 'znajome', // (not in base English)
        'wszyscy.DET.MASC.PL' => 'Wszyscy', // (not in base English)
        'wszyscy.DET.FEM.PL' => 'Wszystkie', // (not in base English)
        'zablokowany.ADJ.MASC.PL' => 'Zablokowani', // (not in base English)
        'zablokowany.ADJ.FEM.PL' => 'Zablokowane', // (not in base English)
        'wspólny.ADJ.MASC.PL' => 'Wspólni', // (not in base English)
        'wspólny.ADJ.FEM.PL' => 'Wspólne', // (not in base English)
        'właściciel.N.ACC.MASC.SG' => 'właściciela', // (not in base English)
        'właściciel.N.ACC.FEM.SG' => 'właścicielkę', // (not in base English)
        'mówca.N.NOM.MASC.SG' => 'Mówca', // (not in base English)
        'mówca.N.NOM.FEM.SG' => 'Mówczyni', // (not in base English)
        'Aktywny.ADJ.MASC.SG' => 'Aktywny', // (not in base English)
        'Aktywny.ADJ.FEM.SG' => 'Aktywna', // (not in base English)
        'widziałeś.V.PST.MASC.SG' => 'widziałeś', // (not in base English)
        'widziałeś.V.PST.FEM.SG' => 'widziałaś', // (not in base English)
    ],

    'di' => [
        'szl' => [
            'app' => [
                'lang' => 'szl',
            ],
            'nav' => [
                'home' => 'Dōmowŏ strōna',
                'dms' => 'Wiadōmości prywatne',
                'settings' => 'Sztalōnki',
                'notifications' => 'Powiadōmiynia',
            ],
            'auth' => [
                'enlist_title' => 'REJESTRACYJŎ',
                'email_placeholder' => 'Poczta elektronicznŏ',
                'password_confirm_placeholder' => 'Proszã potwiyrdzić hasło',
                'name_placeholder' => 'Miano wyświytlane',
                'login_button' => 'Proszã wlyźć',
                'enlist_button' => 'Proszã stworzić kōnto',
                'link_to_enlist' => 'Proszã stworzić kōnto',
                'link_to_login' => 'Mōm już kōnto',
                'error_fill_fields' => 'Proszã wypełnić wszyske pola',
                'error_invalid_credentials' => 'Niypoprawne dane logowanio',
                'error_too_many' => 'Za wiela prōb. Proszã poczekać kilka minut i sprōbować zaś.',
                'error_name_length' => 'Miano musi mieć ôd 2 do 32 znakōw',
                'error_invalid_email' => 'Niypoprawny format adresy e-mail',
                'error_password_length' => 'Hasło musi mieć co nojmynij 8 znakōw',
                'error_password_mismatch' => 'Hasła niy sōm identyczne',
                'error_email_exists' => 'Kōnto z tōm adresōm już je',
                'error_email_banned' => 'Zaszperowali my tã pocztã.',
                'link_to_forgot' => 'Zapōmniołech hasła',
                'download_client' => 'Proszã pobrać klijynta pronowego dlŏ Windows',
                'download_client_android' => 'Proszã pobrać klijynta pronowego dlŏ Androida',
                'open_in_client' => 'Proszã ôdewrzić w klijyncie',
                'forgot_instruction' => 'Proszã podać adresã e-mail. Jeźli je na nia kōnto, poślymy link do zmiany hasła.',
                'forgot_button' => 'Proszã posłać link do resetowanio',
                'forgot_sent' => 'Jeźli na tã adresã je kōnto, link je już w drōdze. Proszã ôboczyć skrzynkã.',
                'forgot_send_fail' => 'Niy podarziło sie teroz posłać listu. Proszã sprōbować niyskorzij.',
                'back_to_login' => 'Nazod do logowanio',
                'reset_button' => 'Proszã spamiyntać i zalogować sie',
                'reset_invalid' => 'Tyn link niy funguje abo już wygasł.',
                'reset_mail_intro' => 'Ftoś poprosiōł ô zresetowanie hasła do tego kōnta pronowego.',
                'reset_mail_cta' => 'Proszã nastawić nowe hasło',
                'reset_mail_ignore' => 'Jeźli ta prośba to pōmyłka, proszã zignorować tã wiadōmość. Proszã niy ôdpisować na tyn list.',
                'identifier_placeholder' => 'Poczta elektronicznŏ abo P.I.-№',
                'error_not_verified' => 'Piersze wejście jeszcze niy nastōmpiło. Proszã ôdewrzić posłany list.',
                'error_account_locked' => 'To kōnto je zaszperowane.',
                'enlist_check_mail' => 'Kōnto je stworzōne. Posłali my list z P.I.-№ i jednorazowym kodym wejścia. Proszã go ôdewrzić, coby wlyźć pierszy raz.',
                'verify_title' => 'PIERSZE WEJŚCIE',
                'verify_instruction' => 'Proszã przepisać z listu P.I.-№ i sztyroliterowy kod.',
                'verify_code_placeholder' => 'Sztyroliterowy kod',
                'verify_button' => 'Proszã wlyźć',
                'verify_invalid_link' => 'Tyn link wejścia je niyważny abo wygasł.',
                'verify_burnt' => 'Zaszperowane.',
                'verify_mail_intro' => 'Witōmy. Ôto klucze do nowego kōnta pronowego.',
                'verify_mail_cta' => 'Proszã wlyźć pierszy raz',
                'verify_mail_warn' => 'Proszã je dokładnie przepisać na strōnie wejścia. Jedyn felerny znak spali kōnto i zaszperuje pocztã. Proszã niy ôdpisować na tyn list.',
            ],
            'welcome' => [
                'greeting' => 'Witōmy, {name}{VOC@name}',
                'subtitle' => 'Proszã ôbrać rozmowã ze bocznego posku abo zacznōńć nowõ.',
            ],
            'friends' => [
                'empty' => 'Niyma znajomych',
                'add_button' => 'Proszã przidać {znajomy.N.ACC@target}',
                'status_pending' => 'Ôczekujōnce',
                'status_declined' => 'Ôdrzucōne',
                'accept' => 'Proszã zaakceptować',
                'decline' => 'Proszã ôdciepnōńć',
                'retract' => 'Proszã cofnōńć',
                'retract_confirm' => 'Cofnōńć to zaproszynie do znajomych? Przestanie ôbowiōnzywać.',
                'incoming' => 'Przichodzōnce zaproszynie do znajomych',
                'outgoing' => 'Wychodzōnce zaproszynie do znajomych',
                'empty_online' => 'We sali panuje cisza.',
                'empty_pending' => 'Kruk Prono niy mŏ czego niyś.',
                'empty_blocked' => '{Pan.NOM@you} nikomu niy zawiyrŏ dźwiyrzi.',
                'gather_crew' => 'Proszã zebrać załogã',
                'error_no_request' => 'Niyma ôczekujōncyj prośby do zaakceptowanio',
                'error_not_yours' => 'To niy je {Pan.GEN@you} ôczekujōncŏ prośba',
                'send_message' => 'Proszã posłać wiadōmość',
                'ignore' => 'Proszã zignorować',
            ],
            'dms' => [
                'title' => 'Wiadōmości prywatne',
                'empty' => 'Proszã przidać znajomych, coby zacznōńć rozmowã',
            ],
            'servers' => [
                'empty' => 'Proszã dołōnczyć do serwera abo go stworzić',
            ],
            'theatres' => [
                'empty' => 'Niyma teatrōw',
                'role_speaker' => 'MŌWCA',
                'role_listener' => 'SUCHACZ',
                'create' => 'Proszã stworzić teatr',
                'name_placeholder' => 'Miano teatru',
                'add' => 'Proszã przidać suchacza',
                'settings' => 'Sztalōnki teatru',
                'leave' => 'Proszã ôpuścić teatr',
                'leave_confirm' => 'Ôpuścić tyn teatr?',
                'rename_prompt' => 'Nowe miano teatru',
                'broadcast_placeholder' => 'Proszã nadować do teatru...',
                'send' => 'Proszã nadać',
                'no_friends_to_add' => 'Niyma znajomych do przidanio',
                'promote' => 'Proszã nastawić jako {mówca.N.ACC@target}',
                'demote' => 'Proszã nastawić jako {słuchacz.N.ACC@target}',
            ],
            'generic' => [
                'cancel' => 'Proszã pociepać',
                'yes' => 'Ja',
                'no' => 'Niy',
                'confirm' => 'Proszã potwiyrdzić',
            ],
            'connection' => [
                'connecting' => 'Łōnczynie…',
                'offline' => 'Połōnczynie ze necym je ôgraniczōne abo niydostympne.',
            ],
            'call' => [
                'start' => 'Proszã zadzwōnić',
                'incoming' => 'Połōnczynie ôd {name}{GEN@name}',
                'accept' => 'Proszã ôdebrać',
                'decline' => 'Proszã ôdciepnōńć',
                'calling' => 'Dzwoniynie…',
                'connecting' => 'Łōnczynie…',
                'failed' => 'Niy podarziło sie połōnczyć (przekaźnik)',
                'in_call' => 'We trakcie połōnczynio',
                'mute' => 'Proszã wyłōnczyć klang',
                'unmute' => 'Proszã załōnczyć klang',
                'hang_up' => 'Proszã sie razłōnczyć',
                'unavailable' => '{użytkownik.N.NOM@peer} je offline',
                'busy' => '{użytkownik.N.NOM@peer} je {zajęty.ADJ@peer}',
                'declined' => 'Połōnczynie ôdrzucōne',
                'ended' => 'Połōnczynie zakōńczōne',
                'mic_denied' => 'Niyma dostympu do mikrofōnu',
                'group_incoming' => 'Połōnczynie grupowe: {group}',
                'quality_good' => 'Połōnczynie: {ms} ms, je dobre',
                'quality_fair' => 'Połōnczynie: {ms} ms, je przeciyntne',
                'quality_poor' => 'Połōnczynie: {ms} ms, je słabe',
                'quality_bad' => 'Połōnczynie: {ms} ms, je złe',
                'menu_microphone' => 'Mikrofōn',
                'menu_noise' => 'Redukcyjŏ szumōw',
                'menu_echo' => 'Kasowanie echa',
                'menu_gain' => 'Automatyczne wzmocniynie',
                'menu_ptt' => 'Proszã nacisnōńć, coby gŏdać',
                'menu_sensitivity' => 'Czułość wchodu',
                'menu_call_code' => 'Kod połōnczynio',
                'menu_camera' => 'Kamera',
                'menu_front' => 'Przōdek',
                'menu_back' => 'Zŏdek',
                'menu_audio' => 'Audio',
                'menu_video' => 'Wideo',
                'menu_stream' => 'Transmisyjŏ',
                'menu_mirror' => 'Szpigel',
                'menu_resolution' => 'Rozdzielczość',
                'menu_fps' => 'FPS',
                'menu_source' => 'Zdrzōdło',
                'menu_change_source' => 'Proszã zmiynić zdrzōdło',
                'menu_voice' => 'Głos',
                'cap_start' => 'Proszã zaczōńć',
            ],
            'activity' => [
                'heading' => '{Aktywny.ADJ@name} teroz',
                'elapsed' => 'minyło',
                'left' => 'ôstało',
                'paused' => 'Spauzowane.',
                'playing' => 'Grŏ w',
                'listening' => 'Suchŏ',
                'watching' => 'Ôglōndŏ',
                'listening_to' => 'Suchŏ',
            ],
            'chat' => [
                'input_placeholder' => 'Proszã napisać wiadōmość...',
                'filelarge' => 'Zbiōr nr {n} je za srogi, niy idzie go posłać.',
                'attachment_load_failed' => 'Niy podarziło sie wczytać załōncznika',
                'previewuploadattachment' => 'Posyłanie {percentage} %',
                'listener_notice' => 'Je {Pan.NOM@you} {słuchacz.N.INS@you}',
                'untrusten_media' => 'Niyzaufane mydia — proszã kliknōńć, coby zaladować',
                'untrusten_media_confirm' => 'Na zicher? To zaladuje mydia prosto ze zdrzōdła, kere ôboczy {Pan.GEN@you} adresã IP.',
                'are_typing' => 'piszōm...',
                'replying_to' => 'Ôdpowiedź do',
                'like' => 'Proszã polubić',
                'paste_too_long_as_file' => 'Ta wiadōmość niy zmieści sie na czacie. Posłać jōm jako zbiōr?',
                'reply' => 'Proszã ôdpowiedzieć',
                'edit' => 'Proszã edytować',
                'delete' => 'Proszã skasować',
                'copy' => 'Proszã skopiować',
                'copy_raw' => 'Proszã skopiować surowy',
                'remove_like' => 'Proszã skasować polubiynie',
                'remove_likes' => 'Proszã skasować polubiynia',
                'cut' => 'Proszã wyciōńć',
                'paste' => 'Proszã wrazić',
                'copy_image' => 'Proszã skopiować ôbroz',
                'copy_frame' => 'Proszã skopiować klatkã',
                'copy_link' => 'Proszã skopiować link',
                'open' => 'Proszã ôdewrzić',
                'star' => 'Proszã przidać do polubiōnych',
                'unstar' => 'Proszã skasować z polubiōnych',
                'morethan10items' => 'Niy może {Pan.NOM@you} przidać wiyncyj jak 10 zbiorōw.',
                'editing_message' => 'Edytowanie wiadōmości',
                'editing_with_attachment_error' => 'We trakcie edycyje niy przidŏ {Pan.NOM@you} załōncznikōw',
                'overlayupload' => 'Proszã upuścić, coby przidać zbiōr',
                'unknown' => 'Niypoznany',
                'said' => 'pedzioł',
                'reply_text' => '{actor} {powiedział.V.PST@actor} ô {time}: {quote}',
                'reply_media' => '{actor} {wysłał.V.PST@actor} {kind} ô {time}',
                'reply_attachment' => '{actor} {wysłał.V.PST@actor} załōncznik ô {time}',
                'reply_unavailable' => 'Ôryginalnŏ wiadōmość niydostympnŏ',
                'reply_far' => 'Za daleko w gōrã czatu. Proszã kliknōńć, coby tam przejś.',
                'media_image' => 'ôbroz',
                'media_video' => 'widyjo',
                'media_file' => 'zbiōr',
                'download' => 'Proszã kliknōńć, coby pobrać przesłany zbiōr',
                'create_group' => 'Proszã stworzić grupã',
                'add_to_group' => 'Proszã przidać do grupy',
                'likes' => 'Polubiynia',
                'liked_attachment' => 'Załōncznik @ {time}',
                'no_likes' => 'Niyma polubiōnych wiadōmości',
                'group_settings' => 'Sztalōnki grupy',
                'leave_group' => 'Proszã ôpuścić grupã',
                'leave_confirm' => 'Ôpuścić tã grupã?',
                'go_to_latest' => 'Proszã kliknōńć, coby przejś do nojnowszyj wiadōmości',
                'empty' => 'Niyma wiadōmości. Proszã coś napisać, coby zacznōńć.',
                'start_dm' => 'To poczōntek historyje {Pan.GEN@you} wiadōmości prywatnych z {name}{INS@name}.',
                'start_group' => 'Witōmy na poczōntku grupy {name}.',
                'start_channel' => 'Witōmy na poczōntku kanału {name}.',
                'load_failed' => 'Niy podarziło sie wczytać wiadōmości. Proszã kliknōńć, coby sprōbować zaś.',
                'send_failed' => 'Niy podarziło sie posłać wiadōmości. Proszã przitrzimać, coby sprōbować zaś.',
                'resend' => 'Proszã posłać zaś',
                'send_refused' => 'Niy podarziło sie dostarczyć wiadōmości. Możne przyczyny: niy mŏ {Pan.NOM@you} z {adresat.N.INS@peer} wspōlnego serwera, mŏ {Pan.NOM@you} tam wyłōnczōne wiadōmości prywatne, {adresat.N.NOM@peer} przijmuje je ino ôd znajomych abo {Pan.ACC@you} szperuje.',
                'send_rate_limited' => 'Posyłŏ {Pan.NOM@you} wiadōmości za gibko!',
                'send_too_long' => 'Proszã skrōcić wiadōmość. Z szacunku dlŏ inkszych limit to {n} {znak.N@n}.',
            ],
            'search' => [
                'title' => 'Proszã poszukać',
                'dm_with' => 'Proszã poszukać we wiadōmościach z {name}{INS@name}',
                'in' => 'Proszã poszukać w {name}',
                'filter_from' => 'ôd',
                'filter_mentions' => 'wspominŏ',
                'filter_has' => 'zawiyrŏ',
                'answer_user' => 'używocz',
                'answer_has' => 'link, wrażynie abo zbiōr',
                'has_embed' => 'wrażynie',
                'has_file' => 'zbiōr',
                'has_video' => 'widyjo',
                'has_image' => 'ôbroz',
                'has_sound' => 'dźwiynk',
                'header_options' => 'Ôpcyje wyszukiwanio',
                'header_from' => 'Ôd używocza',
                'header_mentions' => 'Wspominŏ używocza',
                'header_has' => 'Wiadōmość zawiyrŏ',
                'header_history' => 'Historyjŏ',
                'clear_history' => 'Proszã wypucować historyjõ szukanio',
                'no_results' => 'Szukali my wszyndzie. Niystety, niyma żŏdnych wynikōw.',
                'error' => 'Kurczã, upuścili my lupã. Eee… sprōbuje {Pan.NOM@you} poszukać jeszcze raz?',
            ],
            'profile' => [
                'pin_limit' => 'Limit przipiyntych wiadōmości je połny. Chce {Pan.NOM@you} ôdpiōńć nojstarszõ, coby przipiōńć tã wiadōmość?',
                'joined' => 'Data dołōnczynia:',
                'friends_since' => 'Znajomość ôd:',
                'go_to_message' => 'Proszã przejść do wiadōmości',
                'add_comment' => 'Proszã przidać kōmyntŏrz',
                'post' => 'Proszã ôpublikować',
                'details' => 'Detajle profilu',
                'message_button' => 'Wiadōmość',
                'block_button' => 'Proszã zaszperować',
                'unblock_button' => 'Proszã ôdszperować',
                'block_confirm' => 'Zaszperować tego używocza?',
                'shared_servers' => 'Wspōlne serwery',
                'shared_theatres' => 'Wspōlne teatry',
                'no_shared_friends' => 'Niyma wspōlnych znajomych',
                'no_shared_servers' => 'Niyma wspōlnych serwerōw',
                'no_shared_theatres' => 'Niyma wspōlnych teatrōw',
            ],
            'settings' => [
                'wall_posts' => 'Wpisy na mojij tablicy',
                'wall_replies' => 'Ôdpowiedzi do mie na tablicach',
                'wall_permissions' => 'Piszōncy na mojij tablicy',
                'title' => 'Sztalōnki',
                'account_section' => 'Kōnto',
                'session_section' => 'Sesyjŏ',
                'images_section' => 'Ôbrazy',
                'description' => 'Ôpis',
                'description_placeholder' => 'Proszã napisać coś ô sobie…',
                'description_preview' => 'Podglōnd',
                'preview_friend' => 'Wykŏz znajomych',
                'preview_chat' => 'Wiadōmość czatu',
                'language' => 'Gŏdka',
                'seperator' => 'Separatōr',
                'dm' => 'Tryb ćmawy',
                'appearance' => 'Wyglōnd',
                'theme_dark' => 'Ćmawy',
                'theme_custom' => 'Włosny',
                'fonts_reading' => 'Fōnty i czytanie',
                'font_size' => 'Srogość fōntu',
                'message_spacing' => 'Ôdstympy miyndzy wiadōmościami',
                'line_height' => 'Wyżka linie',
                'letter_spacing' => 'Ôdstympy miyndzy literami',
                'emoji_convert' => 'Proszã zamiyniać tekst na emoji',
                'v31np_down' => 'Proszã ôtwiyrać .v31np na dōł',
                'show_blocked' => 'Proszã pokazować zaszperowane wiadōmości',
                'storage' => 'Pamiyńć',
                'storage_device' => 'Prono zajmuje {p} tego urzōndzynia',
                'storage_photos' => 'Zdjyncia',
                'storage_files' => 'Zbiory',
                'storage_pfps' => 'Zdjyncia profilowe',
                'storage_mesh' => 'Przenoszōne w necu mesh',
                'storage_messages' => 'Wiadōmości',
                'storage_other' => 'Inksze',
                'storage_autodelete' => 'Proszã autōmatycznie kasować mydia z podryncznyj pamiynci',
                'storage_cap' => 'Maksymalnŏ srogość podryncznyj pamiynci',
                'storage_on_device' => 'Na tym urzōndzyniu',
                'storage_chat_days' => 'Proszã kasować czaty niyôtwiyrane przez',
                'storage_chat_msgs' => 'Wielość wiadōmości trzimanych w czacie',
                'storage_gif_history' => 'Historyjŏ GIF-ōw',
                'storage_gif_searches' => 'Zachowywane szukania GIF-ōw',
                'storage_emoji_days' => 'Zakres ôstatnich emoji',
                'storage_embeds' => 'Podglōndy linkōw',
                'storage_avatars' => 'Zdjyncia profilowe inkszych',
                'storage_my_pfps' => 'Moje stare zdjyncia profilowe',
                'storage_media' => 'Mydia',
                'storage_size' => 'Srogość',
                'step_day' => '1 dziyń',
                'step_week' => '1 tydziyń',
                'step_month' => '1 miesiōnc',
                'step_all' => 'Wszysko',
                'step_last' => 'Ôstatnie {n}',
                'overlay_position' => 'Pozycyjŏ nakładki',
                'rich_presence' => 'Przizwolić na rozbudowanõ ôbecność?',
                'close' => 'Proszã zawrzić',
                'your_pin_warn' => '{Pan.GEN@you} PIN je prywatnym idyntyfikatorym. Proszã udostympniać go ino zaufanym ôsobōm.',
                'display_name' => 'Miano wyświytlane',
                'change_name' => 'Proszã zmiynić miano',
                'localsettings' => 'Sztalōnki regionalne',
                'change_password' => 'Proszã zmiynić hasło',
                'confirm_password' => 'Proszã potwiyrdzić hasło',
                'ambiance' => 'Ôbroz zadku',
                'upload_avatar' => 'Proszã przesłać awatar',
                'upload_ambiance' => 'Proszã przesłać zadek',
                'logout' => 'Proszã sie wylogować',
                'logout_desc' => 'Proszã skōńczyć aktualnõ sesyjõ',
                'save' => 'Proszã spamiyntać',
                'saved' => 'Spamiyntowane',
                'error_name_taken' => 'Miano je już zajynte',
                'error_wrong_password' => 'Niypoprawne hasło',
                'error_file_too_large' => 'Zbiōr je za srogi (maks. 500 KB)',
                'error_invalid_file' => 'Niypoprawny typ zbioru',
                'notifications' => 'Powiadōmiynia',
                'global_mute' => 'Globalne wyciszynie',
                'notification_types' => 'Typy powiadōmiyń',
                'friend_requests' => 'Zaproszynia do znajomych',
                'muting_settings' => 'Sztalōnki wyciszanio',
                'friend_mute' => 'Wyciszynie powiadōmiyń ô zaproszyniach do znajomych',
                'friend_change_mute' => 'Wyciszynie powiadōmiyń ô zmianach miyndzy znajomymi',
                'message_mute' => 'Wyciszynie powiadōmiyń ô wiadōmościach',
                'call_mute' => 'Wyciszynie powiadōmiyń ô połōnczyniach',
                'friend_changes' => 'Znajomy zaakceptowany abo skasowany',
                'direct_messages' => 'Wiadōmości prywatne',
                'mention_mute_prompt' => 'Wyciszynie powiadōmiyń ô wzmiankach',
                'lock_preview' => 'Podglōnd na ekranie zamka',
                'lock_full' => 'Proszã pokazować nadawcã i wiadōmość',
                'lock_sender' => 'Proszã pokazować ino nadawcã',
                'lock_none' => 'Proszã nic niy pokazować',
                'account_settings' => 'SZTALŌNKI KŌNTA',
                'current_email' => 'Aktualnŏ adresa e-mail',
                'friend_request_filtering' => 'Filtrowanie zaproszyń',
                'filter_fof' => 'Ino znajomi znajomych',
                'dm_permissions' => 'Uprawniynia wiadōmości prywatnych',
                'dm_server_members' => 'Proszã przizwolać na wiadōmości ôd członkōw serwera',
                'dm_theatre_speakers' => 'Proszã przizwolać na wiadōmości ôd mōwcōw',
                'dm_theatre_listeners' => 'Proszã przizwolać na wiadōmości ôd suchaczy',
                'dm_groups' => 'Proszã przizwolać na wiadōmości ôd grup',
                'dm_strangers' => 'Proszã przizwolać na wiadōmości prywatne ôd niyznajomych',
                'can_be_callen_by' => 'Uprawniynia czatu głosowego',
                'vc_server_members' => 'Proszã przizwolać na czaty głosowe ôd członkōw serwera',
                'vc_theatre_speakers' => 'Proszã przizwolać na czaty głosowe ôd mōwcōw teatru',
                'vc_theatre_listeners' => 'Proszã przizwolać na czaty głosowe ôd suchaczy teatru',
                'vc_groups' => 'Proszã przizwolać na czaty głosowe ôd grup',
                'vc_strangers' => 'Proszã przizwolać na czaty głosowe ôd niyznajomych',
                'chat_settings' => 'Sztalōnki czatu',
                'split_text_prompt' => 'Proszã dzielić dugie wiadōmości',
                'setting_apperance' => 'Proszã pokozać wszyske sztalōnki na jednyj strōnie',
                'junicode_show_prompt' => 'Proszã używać wersyje strōny ze szeryfami',
                'maru_marks' => 'Proszã używać wersyje maru',
                'off_set' => 'Przesuniyncie czasu',
                'session_management' => 'Zarzōndzanie sesyjami',
                'log_all_out' => 'PROSZÃ WYLOGOWAĆ WSZYSKE SESYJE',
                'devices_section' => 'Urzōndzynia',
                'this_device' => 'To urzōndzynie',
                'log_out_device' => 'Proszã sie wylogować',
                'devices_empty' => 'Niyma aktywnych urzōndzyń',
                'view_people' => 'Proszã pokozać członkōw',
                'delete_account' => 'Proszã skasować kōnto',
                'node_section' => 'Knōtel',
                'node_carry' => 'Proszã przenosić dlŏ inkszych',
                'node_cap' => 'Miyjsce na przenoszōne pakiety',
                'node_links' => 'Łōncza',
                'node_lan' => 'Tyn sōm nec',
                'node_order' => 'Kolyjność posyłanio',
                'node_order_api1' => 'Nojprzōd API1',
                'node_order_mesh' => 'Nojprzōd ôd knōtla do knōtla',
                'delete_account_confirm' => 'Ôsierocić to kōnto? Wymażymy {Pan.GEN@you} miano, pocztã i zdjyncia i niy idzie ich ôdzyskać. {Pan.GEN@you} wiadōmości ôstanōm i bydōm należeć do {anonimowy.ADJ.GEN@you} sieroty. Na zicher?',
            ],
            'mesh' => [
                'prompt_text' => 'Nec pronowy poprawiōł wiadōmości abo członkōw, kerych {Pan.NOM@you} już {widział.V.PST@you}.',
                'prompt_now' => 'Proszã poprawić teroz',
                'prompt_later' => 'Niyskorzij',
            ],
            'groups' => [
                'empty' => 'Niyma grup',
                'create' => 'Proszã podać miano grupy',
            ],
            'status' => [
                'away' => 'Zarŏz wrŏcōm',
                'dnd' => 'Niy przeszkadzać',
                'set_status' => 'Proszã nastawić sztatus',
            ],
            'notifications' => [
                'wall_mention' => '{name} {wspomniał.V.PST@name} ô {Pan.LOC@you} na tablicy',
                'title' => 'Powiadōmiynia',
                'empty' => 'Niyma powiadōmiyń',
                'friend_request' => '{name} {wysłał.V.PST@name} {Pan.DAT@you} zaproszynie do znajomych',
                'friend_accept' => 'Je {Pan.NOM@you} teroz {znajomym.N@you} {name}{GEN@name}',
                'mention' => '{name} {wspomniał.V.PST@name} ô {Pan.LOC@you}',
                'mark_read' => 'Proszã ôcechować jako przeczytane',
                'clear_all' => 'Proszã wypucować wszysko',
                'as_of' => 'Na dziyń {date}',
                'channel_messages' => 'Wiadōmości',
                'channel_calls' => 'Połōnczynia',
                'channel_service' => 'Połōnczynie w tle',
                'service_text' => 'Ôdbiyranie powiadōmiyń',
            ],
            'add_friend' => [
                'placeholder' => 'miano#1234',
                'button' => 'Proszã przidać',
                'success' => 'Posłano zaproszynie do znajomych',
                'error_not_found' => 'Niy znaleziōno używocza',
                'error_invalid_format' => 'Proszã użyć formatu: miano#1234',
                'error_self' => 'Niy może {Pan.NOM@you} przidać {samego.ADJ@you} siebie',
                'error_already_friends' => 'Sōm już Państwo znajomymi',
                'error_blocked' => 'Zaszperowane',
                'error_system' => 'Niy idzie przidać systymu do znajomych',
                'error_other' => 'Hm, niy podarziło sie. Proszã ôboczyć, czy wielkość liter, pisownia, ôdstympy i liczby sie zgadzajōm.',
            ],
            'hover_profile' => [
                'settings' => 'Sztalōnki',
                'set_status' => 'Proszã nastawić sztatus',
                'view_profile' => 'Proszã ôboczyć profil',
                'open_my_profile' => 'Proszã ôdewrzić swōj profil',
            ],
            'recent' => [
                'title' => 'Ôstatnie rozmowy',
                'empty' => 'Niyma rozmōw',
            ],
            'action_menu' => [
                'open_profile' => 'Proszã ôdewrzić profil',
                'search_from' => 'Proszã poszukać wiadōmości',
                'read_all' => 'Proszã ôcechować jako przeczytane',
                'silence' => 'Proszã wyciszyć',
                'unsilence' => 'Proszã wyłōnczyć wyciszynie',
                'pin' => 'Proszã przipiōńć',
                'unpin' => 'Proszã ôdepnōńć',
                'close' => 'Proszã zawrzić',
                'remove_friend' => 'Proszã skasować {znajomy.N.ACC@target}',
                'leave_group' => 'Proszã ôpuścić grupã',
                'remove_from_group' => 'Proszã skasować z grupy',
                'set_owner' => 'Proszã nastawić {właściciel.N.ACC@target}',
                'set_owner_confirm' => 'Zrobić tã ôsobã {właściciel.N@target}? Przekŏże {Pan.NOM@you} swoje prawa {właściciel.N.GEN@you}.',
                'remove_from_group_confirm' => 'Skasować tã ôsobã z grupy?',
                'block_confirm' => 'Zaszperować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Niy bydōm sie już Państwo nawzajem widzieć.',
            ],
            'system' => [
                'member_leave' => '{actor} {opuścił.V.PST@actor} grupã',
                'call' => '{actor} {rozpocz.V.PST@actor} połōnczynie, kere trwało {duration}',
                'call_missed' => 'Niyôdebrane połōnczynie ôd {actor}{GEN@actor}',
                'group_rename' => '{actor} {nazwał.V.PST@actor} grupã « {name} »',
                'group_icon' => '{actor} {zmienił.V.PST@actor} ikōnã grupy',
                'group_create' => '{actor} {utworzył.V.PST@actor} grupã',
                'owner_change' => '{target} je teroz {właściciel.N@target}',
                'friend' => '{actor} i {target} sōm teroz znajomymi',
            ],
            'emoji' => [
                'search' => 'PROSZÃ POSZUKAĆ EMOJI...',
                'not_found' => 'NIY ZNALEZIŌNO EMOJI',
                'recents' => 'ÔSTATNIE EMOJI',
                'smileys' => 'BUŹKI I EMOCYJE',
                'animals' => 'ZWIERZYNTA I NATURA',
                'food' => 'JEDZYNIE I NAPOJE',
                'travel' => 'PODRŌŻE I MIYJSCA',
                'custom' => 'WŁOSNE',
            ],
            'gif' => [
                'tab_history' => 'HISTORYJŎ',
                'tab_liked' => 'POLUBIŌNE',
                'search' => 'PROSZÃ POSZUKAĆ GIF-Y...',
                'loading' => 'Ladowanie...',
                'error' => 'Niy idzie zaladować GIF-ōw',
                'empty' => 'Sam jeszcze nic niyma',
                'powered_by' => 'Ôbsugowane przez KLIPY',
            ],
            'crop' => [
                'title' => 'Proszã napasować ôbroz',
                'apply' => 'Proszã zastosować',
                'cancel' => 'Proszã pociepać',
                'reset' => 'Proszã wynulować',
                'zoom' => 'Zwiynkszynie',
                'trim' => 'Proszã przitnōńć',
                'processing' => 'Robota…',
                'drag_hint' => 'Proszã przeciōngnōńć, coby zmiynić pozycyjõ · przewinōńć, coby zwiynkszyć',
            ],
            'viewer' => [
                'close' => 'Proszã zawrzić',
                'download' => 'Proszã pobrać',
                'open_original' => 'Proszã ôdewrzić ôryginał',
            ],
            'image' => [
                'change' => 'Proszã zmiynić',
                'view' => 'Proszã ôboczyć',
                'revert' => 'Proszã prziwrōcić',
            ],
            'errors' => [
                'unauthorized' => 'Niyma autoryzacyje',
                'invalid_pin' => 'Felerny PIN',
                'user_not_found' => 'Niy znaleziōno używocza',
                'talk_not_found' => 'Niy znaleziōno rozmowy',
                'invalid_talk' => 'Felernŏ rozmowa',
                'access_denied' => 'Ôdmowa dostympu',
            ],
            'names' => [
                'decline' => [
                    '1' => [
                        'ACC' => 'skõ',
                        'GEN' => 'skij',
                        'INS' => 'skōm',
                    ],
                    '2' => [
                        'ACC' => 'ckõ',
                        'GEN' => 'ckij',
                        'INS' => 'ckōm',
                    ],
                    '3' => [
                        'ACC' => 'dzkõ',
                        'GEN' => 'dzkij',
                        'INS' => 'dzkōm',
                    ],
                    '4' => [
                        'ACC' => 'iã',
                        'INS' => 'iōm',
                    ],
                    '5' => [
                        'ACC' => 'iã',
                        'INS' => 'iōm',
                    ],
                    '6' => [
                        'ACC' => 'jã',
                        'INS' => 'jōm',
                    ],
                    '7' => [
                        'ACC' => 'jã',
                        'INS' => 'jōm',
                    ],
                    '8' => [
                        'ACC' => 'lã',
                        'INS' => 'lōm',
                    ],
                    '9' => [
                        'ACC' => 'kã',
                        'INS' => 'kōm',
                    ],
                    '10' => [
                        'ACC' => 'gã',
                        'INS' => 'gōm',
                    ],
                    '11' => [
                        'ACC' => 'ã',
                        'INS' => 'ōm',
                    ],
                    '12' => [
                        'ACC' => 'ã',
                        'INS' => 'ōm',
                    ],
                    '14' => [
                        'INS' => 'yym',
                    ],
                    '22' => [
                        'INS' => 'e-ym',
                    ],
                    '23' => [
                        'ACC' => 'szkã',
                        'INS' => 'szkōm',
                    ],
                    '24' => [
                        'ACC' => 'czkã',
                        'INS' => 'czkōm',
                    ],
                    '25' => [
                        'ACC' => 'śkã',
                        'INS' => 'śkōm',
                    ],
                    '26' => [
                        'ACC' => 'żkã',
                        'INS' => 'żkōm',
                    ],
                    '27' => [
                        'INS' => 'kiym',
                    ],
                    '28' => [
                        'INS' => 'giym',
                    ],
                    '29' => [
                        'INS' => 'ym',
                    ],
                    '30' => [
                        'INS' => 'dziym',
                    ],
                    '31' => [
                        'INS' => 'niym',
                    ],
                    '32' => [
                        'INS' => 'ciym',
                    ],
                    '33' => [
                        'INS' => 'siym',
                    ],
                    '34' => [
                        'INS' => 'ziym',
                    ],
                    '35' => [
                        'INS' => 'chym',
                    ],
                    '36' => [
                        'INS' => 'czym',
                    ],
                    '37' => [
                        'INS' => 'szym',
                    ],
                    '38' => [
                        'INS' => 'rzym',
                    ],
                    '39' => [
                        'INS' => 'dżym',
                    ],
                    '40' => [
                        'INS' => 'dzym',
                    ],
                    '41' => [
                        'INS' => 'stym',
                    ],
                    '42' => [
                        'INS' => 'zdym',
                    ],
                    '43' => [
                        'INS' => 'słym',
                    ],
                    '44' => [
                        'INS' => 'kiym',
                    ],
                    '45' => [
                        'INS' => 'giym',
                    ],
                    '46' => [
                        'INS' => 'żym',
                    ],
                    '47' => [
                        'INS' => 'hym',
                    ],
                    '48' => [
                        'INS' => 'cym',
                    ],
                    '49' => [
                        'INS' => 'lym',
                    ],
                    '50' => [
                        'INS' => 'jym',
                    ],
                    '51' => [
                        'INS' => 'qym',
                    ],
                    '52' => [
                        'INS' => 'tym',
                    ],
                    '53' => [
                        'INS' => 'dym',
                    ],
                    '54' => [
                        'INS' => 'rym',
                    ],
                    '55' => [
                        'INS' => 'łym',
                    ],
                    '56' => [
                        'INS' => 'nym',
                    ],
                    '57' => [
                        'INS' => 'sym',
                    ],
                    '58' => [
                        'INS' => 'zym',
                    ],
                    '59' => [
                        'INS' => 'xym',
                    ],
                    '60' => [
                        'INS' => 'bym',
                    ],
                    '61' => [
                        'INS' => 'pym',
                    ],
                    '62' => [
                        'INS' => 'mym',
                    ],
                    '63' => [
                        'INS' => 'fym',
                    ],
                    '64' => [
                        'INS' => 'wym',
                    ],
                    '65' => [
                        'INS' => 'vym',
                    ],
                ],
                'place' => [
                    '6' => [
                        'INS' => 'kiym',
                    ],
                    '7' => [
                        'INS' => 'giym',
                    ],
                    '8' => [
                        'ACC' => 'iã',
                        'INS' => 'iōm',
                    ],
                    '9' => [
                        'INS' => 'ym',
                    ],
                ],
                'number' => [
                    '1' => [
                        'FEM' => [
                            'ACC' => 'õ',
                            'GEN' => 'yj',
                            'INS' => 'ōm',
                        ],
                    ],
                    '2' => [
                        'MASC' => [
                            'ACC' => 'ōch',
                            'GEN' => 'ōch',
                        ],
                        'FEM' => [
                            'GEN' => 'ōch',
                        ],
                    ],
                    '50' => [
                        'MASC' => [
                            'ACC' => 'yńciu',
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                        'FEM' => [
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                    ],
                    '60' => [
                        'MASC' => [
                            'ACC' => 'yńciu',
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                        'FEM' => [
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                    ],
                    '70' => [
                        'MASC' => [
                            'ACC' => 'yńciu',
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                        'FEM' => [
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                    ],
                    '80' => [
                        'MASC' => [
                            'ACC' => 'yńciu',
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                        'FEM' => [
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                    ],
                    '90' => [
                        'MASC' => [
                            'ACC' => 'yńciu',
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                        'FEM' => [
                            'GEN' => 'yńciu',
                            'INS' => 'yńcioma',
                        ],
                    ],
                    '1000000' => [
                        'PAUC' => [
                            'GEN' => 'ōw',
                        ],
                    ],
                    '1000000000' => [
                        'PAUC' => [
                            'GEN' => 'ōw',
                        ],
                    ],
                    '1000000000000' => [
                        'PAUC' => [
                            'GEN' => 'ōw',
                        ],
                    ],
                    '1000000000000000' => [
                        'PAUC' => [
                            'GEN' => 'ōw',
                        ],
                    ],
                    '1000000000000000000' => [
                        'PAUC' => [
                            'GEN' => 'ōw',
                        ],
                    ],
                ],
            ],
            'pl' => [
                'title' => [
                    'MASC' => [
                        'NOM' => 'pōn',
                        'INS' => 'panym',
                    ],
                    'FEM' => [
                        'ACC' => 'paniõ',
                        'INS' => 'paniōm',
                    ],
                ],
                'starts' => 'pōn pan pani',
                'menu' => 'Forma grzecznościowŏ',
                'self_label' => 'Moja forma grzecznościowŏ',
                'app_label' => 'Forma pronowŏ',
                'full' => '{Pan.NOM@you} może nastawić formã grzecznościowõ dlŏ nojwyżyj 100 ôsōb',
            ],
            'prono' => [
                'ty' => [
                    'profile.pin_limit' => 'Limit przipiyntych wiadōmości je połny. Chcesz ôdpiōńć nojstarszõ, coby przipiōńć tã wiadōmość?',
                    'profile.go_to_message' => 'Przejdź do wiadōmości',
                    'profile.add_comment' => 'Przidej kōmyntŏrz',
                    'profile.post' => 'Ôpublikuj',
                    'notifications.wall_post' => '{name} {napisał.V.PST@name} na Twojij tablicy',
                    'notifications.wall_mention' => '{name} {wspomniał.V.PST@name} ô Tobie na tablicy',
                    'friends.add_button' => 'Przidej {znajomy.N.ACC@target}',
                    'friends.decline' => 'Ôdciep',
                    'friends.retract' => 'Cofnij',
                    'friends.gather_crew' => 'Zbier załogã',
                    'friends.send_message' => 'Poślij wiadōmość',
                    'theatres.create' => 'Stwōrz teatr',
                    'theatres.add' => 'Przidej suchacza',
                    'theatres.leave' => 'Ôpuść teatr',
                    'theatres.broadcast_placeholder' => 'Nadowej do teatru...',
                    'theatres.send' => 'Nadej',
                    'theatres.promote' => 'Nasztaluj jako {mówca.N.ACC@target}',
                    'theatres.demote' => 'Nasztaluj jako {słuchacz.N.ACC@target}',
                    'generic.cancel' => 'Pociep',
                    'generic.confirm' => 'Potwiyrdź',
                    'call.start' => 'Zadzwōń',
                    'call.accept' => 'Ôdbier',
                    'call.decline' => 'Ôdciep',
                    'call.unmute' => 'Wyłōncz wyciszynie',
                    'call.hang_up' => 'Rozłōncz',
                    'call.menu_ptt' => 'Naciśnij, coby gŏdać',
                    'call.menu_change_source' => 'Zmiyń zdrzōdło',
                    'call.cap_start' => 'Zacznij',
                    'chat.reply' => 'Ôdpowiydz',
                    'chat.delete' => 'Skasuj',
                    'chat.remove_like' => 'Skasuj polubiynie',
                    'chat.remove_likes' => 'Skasuj polubiynia',
                    'chat.paste' => 'Wraź',
                    'chat.copy_image' => 'Kopiuj ôbroz',
                    'chat.copy_frame' => 'Kopiuj klatkã',
                    'chat.open' => 'Ôdewrzij',
                    'chat.star' => 'Przidej do polubiōnych',
                    'chat.unstar' => 'Skasuj z polubiōnych',
                    'chat.create_group' => 'Stwōrz grupã',
                    'chat.add_to_group' => 'Przidej do grupy',
                    'chat.leave_group' => 'Ôpuść grupã',
                    'chat.resend' => 'Poślij zaś',
                    'search.title' => 'Szukej',
                    'search.dm_with' => 'Szukej we wiadōmościach z {name}{INS@name}',
                    'search.in' => 'Szukej w {name}',
                    'search.clear_history' => 'Wypucuj historyjõ szukanio',
                    'profile.block_button' => 'Zaszperuj',
                    'profile.unblock_button' => 'Ôdszperuj',
                    'settings.emoji_convert' => 'Zamiyniej tekst na emoji',
                    'settings.v31np_down' => 'Ôtwiyrej .v31np na dōł',
                    'settings.show_blocked' => 'Pokazuj zaszperowane wiadōmości',
                    'settings.storage_autodelete' => 'Autōmatycznie kasuj mydia z podryncznyj pamiynci',
                    'settings.storage_chat_days' => 'Kasuj czaty niyôtwiyrane przez',
                    'settings.close' => 'Zawrzij',
                    'settings.change_name' => 'Zmiyń miano',
                    'settings.change_password' => 'Zmiyń hasło',
                    'settings.confirm_password' => 'Potwiyrdź hasło',
                    'settings.upload_ambiance' => 'Prześlij zadek',
                    'settings.logout_desc' => 'Skōńcz aktualnõ sesyjõ',
                    'settings.save' => 'Spamiyntej',
                    'settings.lock_full' => 'Pokazuj nadawcã i wiadōmość',
                    'settings.lock_sender' => 'Pokazuj ino nadawcã',
                    'settings.lock_none' => 'Nic niy pokazuj',
                    'settings.dm_server_members' => 'Przizwolej na wiadōmości ôd członkōw serwera',
                    'settings.dm_theatre_speakers' => 'Przizwolej na wiadōmości ôd mōwcōw',
                    'settings.dm_theatre_listeners' => 'Przizwolej na wiadōmości ôd suchaczy',
                    'settings.dm_groups' => 'Przizwolej na wiadōmości ôd grup',
                    'settings.dm_strangers' => 'Przizwolej na wiadōmości prywatne ôd niyznajomych',
                    'settings.vc_server_members' => 'Przizwolej na czaty głosowe ôd członkōw serwera',
                    'settings.vc_theatre_speakers' => 'Przizwolej na czaty głosowe ôd mōwcōw teatru',
                    'settings.vc_theatre_listeners' => 'Przizwolej na czaty głosowe ôd suchaczy teatru',
                    'settings.vc_groups' => 'Przizwolej na czaty głosowe ôd grup',
                    'settings.vc_strangers' => 'Przizwolej na czaty głosowe ôd niyznajomych',
                    'settings.split_text_prompt' => 'Dziel dugie wiadōmości',
                    'settings.setting_apperance' => 'Pokoż wszyske sztalōnki na jednyj strōnie',
                    'settings.junicode_show_prompt' => 'Używej wersyje strōny ze szeryfami',
                    'settings.maru_marks' => 'Używej wersyje maru',
                    'settings.log_all_out' => 'WYLOGUJ WSZYSKE SESYJE',
                    'settings.delete_account' => 'Skasuj kōnto',
                    'settings.node_carry' => 'Przenoś dlŏ inkszych',
                    'settings.view_people' => 'Pokoż członkōw',
                    'mesh.prompt_now' => 'Popraw teroz',
                    'status.set_status' => 'Nasztaluj sztatus',
                    'notifications.mark_read' => 'Ôznacz jako przeczytane',
                    'notifications.clear_all' => 'Wypucuj wszysko',
                    'add_friend.button' => 'Przidej',
                    'hover_profile.set_status' => 'Nasztaluj sztatus',
                    'hover_profile.view_profile' => 'Ôbocz profil',
                    'hover_profile.open_my_profile' => 'Ôdewrzij swōj profil',
                    'action_menu.open_profile' => 'Ôdewrzij profil',
                    'action_menu.search_from' => 'Poszukej wiadōmości',
                    'action_menu.read_all' => 'Ôznacz jako przeczytane',
                    'action_menu.unsilence' => 'Wyłōncz wyciszynie',
                    'action_menu.pin' => 'Przipnij',
                    'action_menu.unpin' => 'Ôdepnij',
                    'action_menu.close' => 'Zawrzij',
                    'action_menu.remove_friend' => 'Skasuj {znajomy.N.ACC@target}',
                    'action_menu.leave_group' => 'Ôpuść grupã',
                    'action_menu.remove_from_group' => 'Skasuj z grupy',
                    'action_menu.set_owner' => 'Nasztaluj {właściciel.N.ACC@target}',
                    'emoji.search' => 'SZUKEJ EMOJI...',
                    'gif.search' => 'SZUKEJ GIF-ŌW...',
                    'crop.title' => 'Napasuj ôbroz',
                    'crop.cancel' => 'Pociep',
                    'crop.reset' => 'Wynuluj',
                    'crop.trim' => 'Przitnij',
                    'viewer.close' => 'Zawrzij',
                    'viewer.download' => 'Pobier',
                    'viewer.open_original' => 'Ôdewrzij ôryginał',
                    'image.change' => 'Zmiyń',
                    'image.view' => 'Ôbocz',
                    'image.revert' => 'Prziwrōć',
                    'welcome.greeting' => 'Witej, {name}{VOC@name}',
                    'welcome.subtitle' => 'Ôbier rozmowã ze bocznego posku abo zacznij nowõ.',
                    'friends.empty_blocked' => 'Nikomu niy zawiyrŏsz dźwiyrzi.',
                    'friends.error_not_yours' => 'To niy je Twoja ôczekujōncŏ prośba',
                    'dms.empty' => 'Przidej znajomych, coby zacznōńć rozmowã',
                    'servers.empty' => 'Dołōncz abo stwōrz serwer',
                    'chat.input_placeholder' => 'Napisz wiadōmość...',
                    'chat.listener_notice' => 'Jeżeś {słuchacz.N.INS@you}',
                    'chat.untrusten_media' => 'Niyzaufane mydia — kliknij, coby zaladować',
                    'chat.untrusten_media_confirm' => 'Na zicher? To zaladuje mydia prosto ze zdrzōdła, kere ôboczy Twoja adresa IP.',
                    'chat.morethan10items' => 'Niy możesz przidać wiyncyj jak 10 zbiorōw.',
                    'chat.editing_with_attachment_error' => 'We trakcie edycyje niy przidŏsz załōncznikōw',
                    'chat.overlayupload' => 'Puść, coby przidać zbiōr',
                    'chat.reply_far' => 'Za daleko w gōrã czatu. Kliknij, coby tam przejś.',
                    'chat.download' => 'Kliknij, coby pobrać przesłany zbiōr',
                    'chat.go_to_latest' => 'Kliknij, coby przejś do nojnowszyj wiadōmości',
                    'chat.empty' => 'Niyma wiadōmości. Napisz coś, coby zacznōńć.',
                    'chat.start_dm' => 'To poczōntek historyje Twoich wiadōmości prywatnych z {name}{INS@name}.',
                    'chat.start_group' => 'Witej na poczōntku grupy {name}.',
                    'chat.start_channel' => 'Witej na poczōntku kanału {name}.',
                    'chat.load_failed' => 'Niy podarziło sie wczytać wiadōmości. Kliknij, coby sprōbować zaś.',
                    'chat.send_failed' => 'Niy podarziło sie posłać wiadōmości. Przitrzimej, coby sprōbować zaś.',
                    'chat.send_refused' => 'Niy podarziło sie dostarczyć wiadōmości. Możne przyczyny: niy mŏsz z {adresat.N.INS@peer} wspōlnego serwera, mŏsz tam wyłōnczōne wiadōmości prywatne, {adresat.N.NOM@peer} przijmuje je ino ôd znajomych abo Cie szperuje.',
                    'chat.send_rate_limited' => 'Posyłŏsz wiadōmości za gibko!',
                    'chat.send_too_long' => 'Skrōć wiadōmość. Z szacunku dlŏ inkszych limit to {n} {znak.N@n}.',
                    'search.error' => 'Kurczã, upuścili my lupã. Eee… sprōbujesz poszukać jeszcze raz?',
                    'settings.description_placeholder' => 'Napisz coś ô sobie…',
                    'settings.your_pin' => 'Twōj PIN',
                    'settings.your_pin_warn' => 'Twōj PIN je prywatnym idyntyfikatorym. Udostympniej go ino zaufanym ôsobōm.',
                    'settings.delete_account_confirm' => 'Ôsierocić to kōnto? Wymażymy Twoje miano, pocztã i zdjyncia i niy idzie ich ôdzyskać. Twoje wiadōmości ôstanōm i bydōm należeć do {anonimowy.ADJ.GEN@you} sieroty. Na zicher?',
                    'mesh.prompt_text' => 'Nec pronowy poprawiōł wiadōmości abo członkōw, kerych już {widziałeś.V.PST@you}.',
                    'groups.create' => 'Podej miano grupy',
                    'notifications.friend_request' => '{name} {wysłał.V.PST@name} Ci zaproszynie do znajomych',
                    'notifications.friend_accept' => 'Jeżeś teroz {znajomym.N@you} {name}{GEN@name}',
                    'notifications.friend_remove' => '{name} {usun.V.PST@name} Cie ze znajomych',
                    'notifications.mention' => '{name} {wspomniał.V.PST@name} ô Tobie',
                    'notifications.server_invite' => '{name} {zaprosił.V.PST@name} Cie do {server}',
                    'add_friend.error_invalid_format' => 'Użyj formatu: miano#1234',
                    'add_friend.error_self' => 'Niy możesz przidać {samego.ADJ@you} siebie',
                    'add_friend.error_already_friends' => 'Już jeżeście znajomymi',
                    'add_friend.error_other' => 'Hm, niy podarziło sie. Ôbocz, czy wielkość liter, pisownia, ôdstympy i liczby sie zgadzajōm.',
                    'action_menu.set_owner_confirm' => 'Zrobić tã ôsobã {właściciel.N@target}? Przekŏżesz swoje prawa {właściciel.N.GEN@you}.',
                    'action_menu.block_confirm' => 'Zaszperować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Niy bydziecie sie już nawzajem widzieć.',
                    'crop.drag_hint' => 'Przeciōngnij, coby zmiynić pozycyjõ · przewiń, coby zwiynkszyć',
                    'pl.full' => 'Możesz nastawić formã grzecznościowõ dlŏ nojwyżyj 100 ôsōb',
                ],
            ],
            'forms' => [
                'napisał.V.PST.MASC.SG' => 'napisoł',
                'odpowiedział.V.PST.MASC.SG' => 'ôdpowiedzioł',
                'odpowiedział.V.PST.FEM.SG' => 'ôdpowiedziała',
                'Pan.NOM.MASC.SG' => 'Pōn',
                'Pan.ACC.FEM.SG' => 'Paniõ',
                'widział.V.PST.MASC.SG' => 'widzioł',
                'wiadomość.N.SG' => 'wiadōmość',
                'wiadomość.N.PAUC' => 'wiadōmości',
                'wiadomość.N.PL' => 'wiadōmości',
                'nowy.ADJ.SG' => 'nowŏ',
                'plik.N.SG' => 'zbiōr',
                'plik.N.PAUC' => 'zbiory',
                'plik.N.PL' => 'zbiorōw',
                'miesiąc.N.SG' => 'miesiōnc',
                'miesiąc.N.PAUC' => 'miesiōnce',
                'miesiąc.N.PL' => 'miesiyncy',
                'dzień.N.SG' => 'dziyń',
                'znak.N.PL' => 'znakōw',
                'dodał.V.PST.MASC.SG' => 'przidoł',
                'dodał.V.PST.FEM.SG' => 'przidała',
                'usun.V.PST.MASC.SG' => 'skasowoł',
                'usun.V.PST.FEM.SG' => 'skasowała',
                'opuścił.V.PST.MASC.SG' => 'ôpuściōł',
                'opuścił.V.PST.FEM.SG' => 'ôpuściyła',
                'dołączył.V.PST.MASC.SG' => 'dołōnczōł',
                'dołączył.V.PST.FEM.SG' => 'dołōnczyła',
                'rozpocz.V.PST.MASC.SG' => 'rozpoczōn',
                'rozpocz.V.PST.FEM.SG' => 'rozpoczyła',
                'nazwał.V.PST.MASC.SG' => 'nazwoł',
                'zmienił.V.PST.MASC.SG' => 'zmiyniōł',
                'zmienił.V.PST.FEM.SG' => 'zmiyniyła',
                'utworzył.V.PST.MASC.SG' => 'stworziōł',
                'utworzył.V.PST.FEM.SG' => 'stworziyła',
                'polubił.V.PST.MASC.SG' => 'polubiōł',
                'polubił.V.PST.FEM.SG' => 'polubiyła',
                'właściciel.N.MASC.SG' => 'posiedzicielym',
                'właściciel.N.FEM.SG' => 'posiedzicielkōm',
                'powiedział.V.PST.MASC.SG' => 'pedzioł',
                'powiedział.V.PST.FEM.SG' => 'pedziała',
                'wysłał.V.PST.MASC.SG' => 'posłoł',
                'wysłał.V.PST.FEM.SG' => 'posłała',
                'wspomniał.V.PST.MASC.SG' => 'wspōmnioł',
                'wspomniał.V.PST.FEM.SG' => 'wspōmniała',
                'zaprosił.V.PST.MASC.SG' => 'zaprosiōł',
                'zaprosił.V.PST.FEM.SG' => 'zaprosiyła',
                'znajomym.N.FEM.SG' => 'znajomōm',
                'użytkownik.N.MASC.SG' => 'używocza',
                'użytkownik.N.FEM.SG' => 'używaczki',
                'samego.ADJ.FEM.SG' => 'samyj',
                'słuchacz.N.INS.MASC.SG' => 'SUCHACZYM',
                'słuchacz.N.INS.FEM.SG' => 'SUCHACZKŌM',
                'słuchacz.N.ACC.MASC.SG' => 'SUCHACZA',
                'słuchacz.N.ACC.FEM.SG' => 'SUCHACZKÃ',
                'mówca.N.ACC.MASC.SG' => 'MŌWCÃ',
                'mówca.N.ACC.FEM.SG' => 'MŌWCZYNIÃ',
                'adresat.N.INS.MASC.SG' => 'adresatym',
                'adresat.N.INS.FEM.SG' => 'adresatkōm',
                'użytkownik.N.NOM.MASC.SG' => 'Używocz',
                'użytkownik.N.NOM.FEM.SG' => 'Używaczka',
                'użytkownik.N.ACC.MASC.SG' => 'używocza',
                'użytkownik.N.ACC.FEM.SG' => 'używaczkã',
                'zajęty.ADJ.MASC.SG' => 'zajynty',
                'zajęty.ADJ.FEM.SG' => 'zajyntŏ',
                'ten.DET.ACC.FEM.SG' => 'tã',
                'anonimowy.ADJ.GEN.FEM.SG' => 'anonimowyj',
                'znajomy.N.ACC.FEM.SG' => 'znajomõ',
                'właściciel.N.GEN.MASC.SG' => 'posiedziciela',
                'właściciel.N.GEN.FEM.SG' => 'posiedzicielki',
                'wszyscy.DET.FEM.PL' => 'Wszyske',
                'zablokowany.ADJ.MASC.PL' => 'Zaszperowani',
                'zablokowany.ADJ.FEM.PL' => 'Zaszperowane',
                'wspólny.ADJ.MASC.PL' => 'Wspōlni',
                'wspólny.ADJ.FEM.PL' => 'Wspōlne',
                'właściciel.N.ACC.MASC.SG' => 'posiedziciela',
                'właściciel.N.ACC.FEM.SG' => 'posiedzicielkã',
                'mówca.N.NOM.MASC.SG' => 'Mōwca',
                'mówca.N.NOM.FEM.SG' => 'Mōwczyni',
                'Aktywny.ADJ.FEM.SG' => 'Aktywnŏ',
                'widziałeś.V.PST.MASC.SG' => 'widziołeś',
            ],
        ],
        'csb' => [
            'app' => [
                'lang' => 'csb',
            ],
            'nav' => [
                'home' => 'Domôcô starna',
                'dms' => 'Wiadła priwatné',
                'groups' => 'Grëpë',
                'servers' => 'Serwerë',
                'theatres' => 'Teatrë',
                'settings' => 'Nastawë',
                'notifications' => 'Pòwiadomienia',
            ],
            'auth' => [
                'login_title' => 'LOGÒWANIÉ',
                'enlist_title' => 'REGISTRACJÔ',
                'email_placeholder' => 'Pòczta elektronicznô',
                'password_placeholder' => 'Parola',
                'password_confirm_placeholder' => 'Proszã pòcwierdzëc parolã',
                'name_placeholder' => 'Wëskrzëniwóné miono',
                'login_button' => 'Proszã weńc',
                'enlist_button' => 'Proszã stwòrzëc kònto',
                'link_to_enlist' => 'Proszã stwòrzëc kònto',
                'link_to_login' => 'Móm ju kònto',
                'error_fill_fields' => 'Proszã wëfùlowac wszëtczé pòla',
                'error_invalid_credentials' => 'Lëché dane logòwaniô',
                'error_too_many' => 'Za wiele prób. Proszã pòżdac pôrã minut i spróbòwac jesz rôz.',
                'error_name_length' => 'Miono mùszi miec òd 2 do 32 znaków',
                'error_invalid_email' => 'Lëchi fòrmat adresë e-mail',
                'error_password_length' => 'Parola mùszi miec co nômni 8 znaków',
                'error_password_mismatch' => 'Parolë nie są równé',
                'error_email_exists' => 'Kònto z tim adresã ju je',
                'error_email_banned' => 'Zablokòwelë më tã pòcztã.',
                'link_to_forgot' => 'Zabéł jem parolã',
                'download_client' => 'Proszã pòbrac pronowégò klienta dlô Windowsa',
                'download_client_android' => 'Proszã pòbrac pronowégò klienta dlô Androida',
                'open_in_client' => 'Proszã òtemknąc w klience',
                'forgot_title' => 'RESETOWANIÉ',
                'forgot_instruction' => 'Proszã pòdac adres e-mail. Jeżlë je na niegò kònto, wëslemë lënk do zmianë parolë.',
                'forgot_button' => 'Proszã wësłac lënk do resetowaniô',
                'forgot_sent' => 'Jeżlë na ten adres je kònto, lënk ju je w drodze. Proszã sprôwdzëc skrzinkã.',
                'forgot_send_fail' => 'Nie darziło sã terô wësłac lëstu. Proszã spróbòwac pózni.',
                'back_to_login' => 'Nazôd do logòwaniô',
                'reset_title' => 'NOWÔ PAROLA',
                'reset_button' => 'Proszã zapisac i zalogòwac sã',
                'reset_invalid' => 'Ten lënk nie dzejô abò ju wëgasł.',
                'reset_mail_subject' => 'Prono — resetowanié parolë',
                'reset_mail_intro' => 'Chtos pòprosył ò zresetowanié parolë do tegò pronowégò kònta.',
                'reset_mail_cta' => 'Proszã nastawic nową parolã',
                'reset_mail_ignore' => 'Jeżlë ta prosba to fela, proszã zignorowac to wiadło. Proszã nie òdpòwiadac na ten lëst.',
                'identifier_placeholder' => 'Pòczta elektronicznô abò P.I.-№',
                'error_not_verified' => 'Pierszé weńdzenié jesz nie bëło. Proszã òtemknąc wësłóny lëst.',
                'error_account_locked' => 'To kònto je zablokòwóné.',
                'enlist_check_mail' => 'Kònto je stwòrzoné. Wësłelë më lëst z P.I.-№ i jednorazowim kòdã weńdzeniô. Proszã gò òtemknąc, żebë weńc pierszi rôz.',
                'verify_title' => 'PIERSZÉ WEŃDZENIÉ',
                'verify_instruction' => 'Proszã przepisac z lëstu P.I.-№ i sztërëlëterowi kòd.',
                'verify_code_placeholder' => 'Sztërëlëterowi kòd',
                'verify_button' => 'Proszã weńc',
                'verify_invalid_link' => 'Ten lënk weńdzeniô je nieważny abò wëgasł.',
                'verify_burnt' => 'Zablokòwóné.',
                'verify_mail_subject' => 'Prono — P.I.-№ i kòd weńdzeniô',
                'verify_mail_intro' => 'Witôjce. Tu są klucze do nowégò pronowégò kònta.',
                'verify_mail_code_label' => 'Jednorazowi kòd weńdzeniô',
                'verify_mail_cta' => 'Proszã weńc pierszi rôz',
                'verify_mail_warn' => 'Proszã je dokładno przepisac na starnie weńdzeniô. Jeden lëchi znak spôli kònto i zablokùje pòcztã. Proszã nie òdpòwiadac na ten lëst.',
            ],
            'welcome' => [
                'greeting' => 'Witôjce, {name}{VOC@name}',
                'subtitle' => 'Proszã wëbrac rozmòwã z bòczny lëstwë abò zacząc nową.',
            ],
            'friends' => [
                'empty' => 'Ni ma znajemnëch',
                'add_button' => 'Proszã dodac {znajomy.N.ACC@target}',
                'status_pending' => 'Żdającé',
                'status_declined' => 'Òdrzuconé',
                'request_pending' => 'Prosba w toku',
                'accept' => 'Proszã przëjąc',
                'decline' => 'Proszã òdrzucëc',
                'retract' => 'Proszã copnąc',
                'retract_confirm' => 'Copnąc to zaproszenié do znajemnëch? Przestanie òbòwiązywac.',
                'incoming' => 'Przëchòdzącé zaproszenié do znajemnëch',
                'outgoing' => 'Wëchòdzącé zaproszenié do znajemnëch',
                'empty_all' => 'Drakkar brëkùje załogi.',
                'empty_online' => 'W zalë je cëszô.',
                'empty_pending' => 'Krëk Prono ni mô czegò niesc.',
                'empty_blocked' => 'Wë nikòmù nie zamikôce dwiérzi.',
                'gather_crew' => 'Proszã zebrac załogã',
                'error_no_request' => 'Ni ma żdający prosbë do przëjãcô',
                'error_not_yours' => 'To nie je Waju żdającô prosba',
                'send_message' => 'Proszã wësłac wiadło',
                'ignore' => 'Proszã zignorowac',
            ],
            'dms' => [
                'title' => 'Wiadła priwatné',
                'empty' => 'Proszã dodac znajemnëch, żebë zacząc rozmòwã',
            ],
            'servers' => [
                'title' => 'Serwerë',
                'count' => 'Serwerë ({count})',
                'empty' => 'Proszã dołączëc do serwera abò gò stwòrzëc',
            ],
            'theatres' => [
                'title' => 'Teatrë',
                'count' => 'Teatrë ({count})',
                'empty' => 'Ni ma teatrów',
                'role_listener' => 'SŁËCHACZ',
                'create' => 'Proszã stwòrzëc teater',
                'name_placeholder' => 'Miono teatru',
                'add' => 'Proszã dodac słëchacza',
                'settings' => 'Nastawë teatru',
                'leave' => 'Proszã òpùscëc teater',
                'leave_confirm' => 'Òpùscëc ten teater?',
                'rename_prompt' => 'Nowé miono teatru',
                'broadcast_placeholder' => 'Proszã nadawac do teatru...',
                'send' => 'Proszã nadac',
                'no_friends_to_add' => 'Ni ma znajemnëch do dodaniô',
                'promote' => 'Proszã nastawic jakno {mówca.N.ACC@target}',
                'demote' => 'Proszã nastawic jakno {słuchacz.N.ACC@target}',
            ],
            'generic' => [
                'cancel' => 'Proszã òprzestac',
                'yes' => 'Jo',
                'no' => 'Nié',
                'confirm' => 'Proszã pòcwierdzëc',
            ],
            'connection' => [
                'connecting' => 'Sparłãczanié…',
                'offline' => 'Sparłãczenié z sécą je ògrańczoné abò nieprzistãpné.',
            ],
            'call' => [
                'start' => 'Proszã zadzwònic',
                'incoming' => 'Sparłãczenié òd {name}{GEN@name}',
                'accept' => 'Proszã òdebrac',
                'decline' => 'Proszã òdrzucëc',
                'calling' => 'Zwònienié…',
                'connecting' => 'Sparłãczanié…',
                'failed' => 'Nie darziło sã sparłãczëc (przekôznik)',
                'in_call' => 'W czasu sparłãczeniô',
                'mute' => 'Proszã wëcëszëc',
                'unmute' => 'Proszã zgłosnic',
                'hang_up' => 'Proszã sã rozłączëc',
                'unavailable' => '{użytkownik.N.NOM@peer} je offline',
                'busy' => '{użytkownik.N.NOM@peer} je {zajęty.ADJ@peer}',
                'declined' => 'Sparłãczenié òdrzuconé',
                'ended' => 'Sparłãczenié zakùńczoné',
                'mic_denied' => 'Ni ma przistãpù do mikrofònu',
                'ringing' => 'Zwòni',
                'group_incoming' => 'Grëpowé sparłãczenié: {group}',
                'quality_good' => 'Sparłãczenié: {ms} ms, je dobré',
                'quality_fair' => 'Sparłãczenié: {ms} ms, je strzédné',
                'quality_poor' => 'Sparłãczenié: {ms} ms, je słabé',
                'quality_bad' => 'Sparłãczenié: {ms} ms, je lëché',
                'menu_microphone' => 'Mikrofòn',
                'menu_speaker' => 'Głosnik',
                'menu_noise' => 'Redukcjô szumù',
                'menu_echo' => 'Rëmanié echa',
                'menu_gain' => 'Aùtomatné wzmòcnienié',
                'menu_ptt' => 'Proszã naciskac, żebë gadac',
                'menu_sensitivity' => 'Czëłosc weńdzeniô',
                'menu_call_code' => 'Kòd sparłãczeniô',
                'menu_camera' => 'Kamera',
                'menu_front' => 'Przódk',
                'menu_back' => 'Tëł',
                'menu_audio' => 'Audio',
                'menu_video' => 'Wideo',
                'menu_stream' => 'Transmisjô',
                'menu_mirror' => 'Zdrzadło',
                'menu_resolution' => 'Rozdzelnosc',
                'menu_fps' => 'FPS',
                'menu_source' => 'Zdrój',
                'menu_change_source' => 'Proszã zmienic zdrój',
                'menu_voice' => 'Głos',
                'cap_screens' => 'Ekranë',
                'cap_programs' => 'Programë',
                'cap_start' => 'Proszã zaczãc',
            ],
            'activity' => [
                'heading' => '{Aktywny.ADJ@name} terô',
                'elapsed' => 'minãło',
                'left' => 'òstało',
                'paused' => 'Zascygniãto.',
                'playing' => 'Grô w',
                'streaming' => 'Transmitëje',
                'listening' => 'Słëchô',
                'watching' => 'Òbzérô',
                'competing' => 'Rëwalizëje',
                'listening_to' => 'Słëchô',
                'competing_in' => 'Rëwalizëje w',
            ],
            'chat' => [
                'input_placeholder' => 'Proszã napisac wiadło...',
                'filelarge' => 'Lopk nr {n} je za wiôldżi, nie jidze gò wësłac.',
                'attachment_load_failed' => 'Nie darziło sã wczëtac załącznika',
                'previewuploadattachment' => 'Sélanié {percentage} %',
                'listener_notice' => 'Wë jesce {słuchacz.N.INS@you}',
                'edited' => '(editowóné)',
                'untrusten_media' => 'Niezaùfóné media — proszã klëknąc, żebë zaladowac',
                'untrusten_media_confirm' => 'Gwës? To zaladëje media prosto z zdrzódła, chtërné ùzdrzi Waju adres IP.',
                'replying_to' => 'Òdpòwiédz do',
                'like' => 'Proszã pòlubic',
                'paste_too_long_as_file' => 'To wiadło sã nie zmieszczi w czace. Wësłac je jakno lopk?',
                'reply' => 'Proszã òdpòwiedzec',
                'edit' => 'Proszã editowac',
                'delete' => 'Proszã rëmnąc',
                'copy' => 'Proszã skòpérowac',
                'copy_raw' => 'Proszã skòpérowac sëri tekst',
                'remove_like' => 'Proszã rëmnąc pòlubienié',
                'remove_likes' => 'Proszã rëmnąc pòlubienia',
                'cut' => 'Proszã wëtnąc',
                'paste' => 'Proszã wlepic',
                'copy_image' => 'Proszã skòpérowac òbrôzk',
                'copy_frame' => 'Proszã skòpérowac klatkã',
                'copy_link' => 'Proszã skòpérowac lënk',
                'open' => 'Proszã òtemknąc',
                'star' => 'Proszã dodac do pòlubionëch',
                'unstar' => 'Proszã rëmnąc z pòlubionëch',
                'copied' => 'Skòpérowóné',
                'morethan10items' => 'Wë nie mòżece dodac wicy jak 10 lopków.',
                'editing_message' => 'Editowanié wiadła',
                'editing_with_attachment_error' => 'Przë editowanim Wë nie dodôce załączników',
                'overlayupload' => 'Proszã pùscëc, żebë dodac lopk',
                'unknown' => 'Nieznóny',
                'said' => 'rzekł',
                'reply_text' => '{actor} {powiedział.V.PST@actor} ò {time}: {quote}',
                'reply_media' => '{actor} {wysłał.V.PST@actor} {kind} ò {time}',
                'reply_attachment' => '{actor} {wysłał.V.PST@actor} załącznik ò {time}',
                'reply_unavailable' => 'Òriginalné wiadło nie je przistãpné',
                'reply_far' => 'Za daleko w górã czatu. Proszã klëknąc, żebë tam przeńc.',
                'media_image' => 'òbrôzk',
                'media_video' => 'wideò',
                'media_file' => 'lopk',
                'download' => 'Proszã klëknąc, żebë pòbrac przesłóny lopk',
                'create_group' => 'Proszã stwòrzëc grëpã',
                'add_to_group' => 'Proszã dodac do grëpë',
                'likes' => 'Pòlubienia',
                'no_likes' => 'Ni ma pòlubionëch wiadłów',
                'group_settings' => 'Nastawë grëpë',
                'leave_group' => 'Proszã òpùscëc grëpã',
                'leave_confirm' => 'Òpùscëc tã grëpã?',
                'go_to_latest' => 'Proszã klëknąc, żebë przeńc do nôgnowszégò wiadła',
                'empty' => 'Ni ma wiadłów. Proszã cos napisac, żebë zacząc.',
                'start_dm' => 'To je zôczątk historii Waju priwatnëch wiadłów z {name}{INS@name}.',
                'start_group' => 'Witôjce na zôczątkù grëpë {name}.',
                'start_channel' => 'Witôjce na zôczątkù kanału {name}.',
                'load_failed' => 'Nie darziło sã wczëtac wiadłów. Proszã klëknąc, żebë spróbòwac jesz rôz.',
                'send_failed' => 'Nie darziło sã wësłac wiadła. Proszã przëtrzëmac, żebë spróbòwac jesz rôz.',
                'resend' => 'Proszã wësłac jesz rôz',
                'send_refused' => 'Nie darziło sã doniesc wiadła. Mòżlëwé przëczënë: Wë nie môce z {adresat.N.INS@peer} wspólnégò serwera, Wë môce tam wëłączoné priwatné wiadła, {adresat.N.NOM@peer} przëjimô je blós òd znajemnëch abò Was blokùje.',
                'send_rate_limited' => 'Wë sélôce wiadła za chùtkò!',
                'send_too_long' => 'Proszã skrócëc wiadło. Z szacënkù dlô jinëch limit to {n} {znak.N@n}.',
            ],
            'search' => [
                'title' => 'Proszã szëkac',
                'dm_with' => 'Proszã szëkac w wiadłach z {name}{INS@name}',
                'in' => 'Proszã szëkac w {name}',
                'filter_from' => 'òd',
                'filter_mentions' => 'wspòminô',
                'filter_has' => 'mô w se',
                'answer_user' => 'brëkòwnik',
                'answer_has' => 'lënk, òsadzenié abò lopk',
                'has_link' => 'lënk',
                'has_embed' => 'òsadzenié',
                'has_file' => 'lopk',
                'has_video' => 'wideò',
                'has_image' => 'òbrôzk',
                'has_sound' => 'zwãk',
                'header_options' => 'Òptacje szëkbë',
                'header_from' => 'Òd brëkòwnika',
                'header_mentions' => 'Wspòminô brëkòwnika',
                'header_has' => 'Wiadło mô w se',
                'header_history' => 'Historiô',
                'clear_history' => 'Proszã wëczëszczëc historiã szëkbë',
                'no_results' => 'Szëkelë më wszãdze. Na nieszczãscé ni ma żódnëch wëników.',
                'error' => 'Jo, wëpùscëlë më lëpã. Eee… Wë spróbùjece szëkac jesz rôz?',
            ],
            'profile' => [
                'pin_limit' => 'To je ju limit przëpiãtëch wiadłów. Chcece òdpiąc nôstarszé, żebë przëpiąc to wiadło?',
                'joined' => 'Datum dołączeniô:',
                'friends_since' => 'Znajomòsc òd:',
                'go_to_message' => 'Proszã przeńc do wiadła',
                'add_comment' => 'Proszã dodac kòmentôrz',
                'post' => 'Proszã òpùblikòwac',
                'details' => 'Detale profilu',
                'message_button' => 'Wiadło',
                'block_button' => 'Proszã zablokòwac',
                'unblock_button' => 'Proszã òdblokòwac',
                'block_confirm' => 'Zablokòwac tegò brëkòwnika?',
                'shared_servers' => 'Wspólné serwerë',
                'shared_theatres' => 'Wspólné teatrë',
                'no_shared_friends' => 'Ni ma wspólnëch znajemnëch',
                'no_shared_servers' => 'Ni ma wspólnëch serwerów',
                'no_shared_theatres' => 'Ni ma wspólnëch teatrów',
            ],
            'settings' => [
                'wall_posts' => 'Wpisë na mòji tôflë',
                'wall_replies' => 'Òdpòwiedzë do mie na tôflach',
                'wall_mentions' => 'Wspòmnienia na tôflach',
                'wall_permissions' => 'Piszący na mòji tôflë',
                'wall_fof' => 'Znajemni znajemnëch',
                'wall_all' => 'Wszëtcë',
                'title' => 'Nastawë',
                'account_section' => 'Kònto',
                'session_section' => 'Sesjô',
                'images_section' => 'Òbrôzczi',
                'description' => 'Òpisënk',
                'description_placeholder' => 'Proszã napisac cos ò se…',
                'description_preview' => 'Pòdzérk',
                'preview_friend' => 'Lësta znajemnëch',
                'preview_chat' => 'Wiadło w czace',
                'language' => 'Jãzëk',
                'lang_auto' => 'Aùtomatno',
                'sex' => 'Płéc',
                'dm' => 'Cemny trib',
                'appearance' => 'Wëzdrzatk',
                'theme_dark' => 'Cemny',
                'theme_custom' => 'Swój',
                'fonts_reading' => 'Fòntë i czëtanié',
                'font_size' => 'Miara fòntu',
                'message_spacing' => 'Òdstãpë midzë wiadłama',
                'line_height' => 'Wiżô wiersza',
                'letter_spacing' => 'Òdstãpë midzë lëterama',
                'emoji_convert' => 'Proszã zamieniwac tekst na emoji',
                'v31np_down' => 'Proszã òtmëkac .v31np w dół',
                'show_blocked' => 'Proszã pòkazywac zablokòwóné wiadła',
                'storage' => 'Pamiãc',
                'storage_device' => 'Prono zajimô {p} tegò ùrządzeniô',
                'storage_videos' => 'Filmë',
                'storage_photos' => 'Òdjimczi',
                'storage_files' => 'Lopczi',
                'storage_packs' => 'Pakczi',
                'storage_pfps' => 'Profilowé òdjimczi',
                'storage_gifs' => 'GIF-ë i emoji',
                'storage_mesh' => 'Przenoszoné w sécë mesh',
                'storage_messages' => 'Wiadła',
                'storage_other' => 'Jiné',
                'storage_autodelete' => 'Proszã aùtomatno rëmac media z pòdrãczny pamiãcë',
                'storage_direct' => 'Priwatné',
                'storage_groups' => 'Grëpë',
                'storage_servers' => 'Serwerë',
                'storage_cap' => 'Nôwikszô miara pòdrãczny pamiãcë',
                'storage_on_device' => 'Na tim ùrządzenim',
                'storage_chat_days' => 'Proszã rëmac czatë nieòtmëkóné przez',
                'storage_chat_msgs' => 'Wielëna wiadłów trzimónëch w czace',
                'storage_gif_history' => 'Historiô GIF-ów',
                'storage_gif_searches' => 'Trzimóné szëkbë GIF-ów',
                'storage_emoji_days' => 'Zakres slédnëch emoji',
                'storage_embeds' => 'Pòdzérczi lënków',
                'storage_avatars' => 'Profilowé òdjimczi jinëch',
                'storage_my_pfps' => 'Mòje stôré profilowé òdjimczi',
                'storage_chats' => 'Czatë',
                'storage_media' => 'Media',
                'storage_size' => 'Miara',
                'storage_date' => 'Datum',
                'step_day' => '1 dzéń',
                'step_week' => '1 tidzéń',
                'step_month' => '1 miesąc',
                'step_never' => 'Nigdë',
                'step_all' => 'Wszëtkò',
                'step_last' => 'Slédné {n}',
                'overlay_position' => 'Pòłożenié nakładczi',
                'rich_presence' => 'Zezwòlëc na rozbùdowóną òbecnosc?',
                'close' => 'Proszã zamknąc',
                'your_pin' => 'Waju PIN',
                'your_pin_warn' => 'Waju PIN je priwatnym identifikatorã. Proszã gò ùprzistãpniac blós zaùfónym lëdzóm.',
                'display_name' => 'Wëskrzëniwóné miono',
                'change_name' => 'Proszã zmienic miono',
                'localsettings' => 'Regionalné nastawë',
                'change_password' => 'Proszã zmienic parolã',
                'current_password' => 'Aktualnô parola',
                'new_password' => 'Nowô parola',
                'confirm_password' => 'Proszã pòcwierdzëc parolã',
                'ambiance' => 'Òbrôzk spòdlégò',
                'upload_avatar' => 'Proszã przesłac awatar',
                'upload_ambiance' => 'Proszã przesłac spòdlé',
                'logout' => 'Proszã sã wëlogòwac',
                'logout_desc' => 'Proszã zakùńczëc terôzną sesjã',
                'save' => 'Proszã zapisac',
                'saved' => 'Zapisóné',
                'error_name_taken' => 'To miono je ju zajãté',
                'error_wrong_password' => 'Lëchô parola',
                'error_file_too_large' => 'Lopk je za wiôldżi (maks. 500 KB)',
                'error_invalid_file' => 'Lëchi ôrt lopka',
                'notifications' => 'Pòwiadomienia',
                'global_mute' => 'Globalné wëcëszenié',
                'notification_types' => 'Ôrtë pòwiadomieniów',
                'friend_requests' => 'Zaproszenia do znajemnëch',
                'muting_settings' => 'Nastawë wëcëszaniô',
                'friend_mute' => 'Wëcëszenié pòwiadomieniów ò zaproszeniach do znajemnëch',
                'friend_change_mute' => 'Wëcëszenié pòwiadomieniów ò zmianach midzë znajemnëma',
                'message_mute' => 'Wëcëszenié pòwiadomieniów ò wiadłach',
                'call_mute' => 'Wëcëszenié pòwiadomieniów ò sparłãczeniach',
                'friend_changes' => 'Znajemny przëjãti abò rëmniãti',
                'direct_messages' => 'Wiadła priwatné',
                'server_mentions' => 'Wspòmnienia',
                'mention_mute_prompt' => 'Wëcëszenié pòwiadomieniów ò wspòmnieniach',
                'lock_preview' => 'Pòdzérk na zablokòwónym ekranie',
                'lock_full' => 'Proszã pòkazywac sélôcza i wiadło',
                'lock_sender' => 'Proszã pòkazywac blós sélôcza',
                'lock_none' => 'Proszã nic nie pòkazywac',
                'account_settings' => 'NASTAWË KÒNTA',
                'friend_request_filtering' => 'Filtrowanié zaproszeniów',
                'filter_everyone' => 'Wszëtcë',
                'filter_fof' => 'Blós znajemni znajemnëch',
                'dm_permissions' => 'Prawa priwatnëch wiadłów',
                'dm_server_members' => 'Proszã zezwòlëc na wiadła òd człónków serwera',
                'dm_theatre_speakers' => 'Proszã zezwòlëc na wiadła òd mówców',
                'dm_theatre_listeners' => 'Proszã zezwòlëc na wiadła òd słëchaczów',
                'dm_groups' => 'Proszã zezwòlëc na wiadła òd grëpów',
                'dm_strangers' => 'Proszã zezwòlëc na priwatné wiadła òd nieznajemnëch',
                'can_be_callen_by' => 'Prawa głosowégò czatu',
                'vc_server_members' => 'Proszã zezwòlëc na głosowé czatë òd człónków serwera',
                'vc_theatre_speakers' => 'Proszã zezwòlëc na głosowé czatë òd mówców teatru',
                'vc_theatre_listeners' => 'Proszã zezwòlëc na głosowé czatë òd słëchaczów teatru',
                'vc_groups' => 'Proszã zezwòlëc na głosowé czatë òd grëpów',
                'vc_strangers' => 'Proszã zezwòlëc na głosowé czatë òd nieznajemnëch',
                'chat_settings' => 'Nastawë czatu',
                'split_text_prompt' => 'Proszã dzelëc dłudżé wiadła',
                'setting_apperance' => 'Proszã pòkazac wszëtczé nastawë na jedny starnie',
                'junicode_show_prompt' => 'Proszã brëkòwac wersji starnë z szerifama',
                'maru_marks' => 'Proszã brëkòwac wersji maru',
                'off_set' => 'Przesënienié czasu',
                'day_time_saving' => 'Latowi czas',
                'session_management' => 'Sprôwianié sesjama',
                'log_all_out' => 'PROSZÃ WËLOGÒWAC WSZËTCZÉ SESJE',
                'devices_section' => 'Ùrządzenia',
                'this_device' => 'To ùrządzenié',
                'log_out_device' => 'Proszã sã wëlogòwac',
                'devices_empty' => 'Ni ma aktiwnëch ùrządzeniów',
                'view_people' => 'Proszã pòkazac człónków',
                'delete_account' => 'Proszã rëmnąc kònto',
                'node_section' => 'Wãzeł',
                'node_carry' => 'Proszã przenosëc dlô jinëch',
                'node_cap' => 'Môl na przenoszoné pakietë',
                'node_links' => 'Sparłãczenia',
                'node_lan' => 'Ta sama séc',
                'node_order' => 'Pòrządk sélaniô',
                'node_order_api1' => 'Nôprzód API1',
                'node_order_mesh' => 'Nôprzód òd wãzła do wãzła',
                'delete_account_confirm' => 'Òsérocëc to kònto? Wëmażemë Waju miono, pòcztã i òdjimczi i nie bãdze jich mòżna òdzwëskac. Waju wiadła òstóną i bãdą słëchac do {anonimowy.ADJ.GEN@you} sérotë. Gwës?',
            ],
            'mesh' => [
                'prompt_text' => 'Pronowô séc pòprawiła wiadła abò człónków, chtërnëch Wë ju widzelë.',
                'prompt_now' => 'Proszã pòprawic terô',
                'prompt_later' => 'Pózni',
            ],
            'groups' => [
                'title' => 'Grëpë',
                'count' => 'Grëpë ({count})',
                'empty' => 'Ni ma grëpów',
                'group_of' => 'Grëpa: {names}',
                'create' => 'Proszã pòdac miono grëpë',
            ],
            'status' => [
                'away' => 'Zarô wrócã',
                'dnd' => 'Nie przeszkôdzac',
                'set_status' => 'Proszã nastawic stón',
            ],
            'notifications' => [
                'wall_post' => '{name} {napisał.V.PST@name} na Waju tôflë',
                'wall_reply' => '{name} {odpowiedział.V.PST@name} Wóm na tôflë',
                'wall_mention' => '{name} {wspomniał.V.PST@name} ò Was na tôflë',
                'title' => 'Pòwiadomienia',
                'empty' => 'Ni ma pòwiadomieniów',
                'friend_request' => '{name} {wysłał.V.PST@name} Wóm zaproszenié do znajemnëch',
                'friend_accept' => 'Wë jesce terô {znajomym.N@you} {name}{GEN@name}',
                'friend_remove' => '{name} {usun.V.PST@name} Was ze znajemnëch',
                'mention' => '{name} {wspomniał.V.PST@name} ò Was',
                'server_invite' => '{name} {zaprosił.V.PST@name} Was do {server}',
                'mark_read' => 'Proszã nacéchòwac jakno przeczëtóné',
                'clear_all' => 'Proszã wëczëszczëc wszëtkò',
                'as_of' => 'Na dzéń {date}',
                'channel_messages' => 'Wiadła',
                'channel_calls' => 'Sparłãczenia',
                'channel_service' => 'Sparłãczenié w spòdlim',
                'service_text' => 'Dostôwanié pòwiadomieniów',
            ],
            'add_friend' => [
                'placeholder' => 'miono#1234',
                'button' => 'Proszã dodac',
                'success' => 'Wësłóné zaproszenié do znajemnëch',
                'error_not_found' => 'Nie nalazło sã brëkòwnika',
                'error_invalid_format' => 'Proszã brëkòwac fòrmatu: miono#1234',
                'error_self' => 'Wë nie mòżece dodac {samego.ADJ@you} se',
                'error_already_friends' => 'Wë jesce ju znajemnyma',
                'error_pending' => 'Prosba w toku',
                'error_blocked' => 'Zablokòwóné',
                'error_system' => 'Nie jidze dodac systemù do znajemnëch',
                'error_other' => 'Hm, nie darziło sã. Proszã sprôwdzëc, czë wiôlgòsc lëterów, pisënk, òdstãpë i lëczbë sã zgôdzają.',
            ],
            'hover_profile' => [
                'settings' => 'Nastawë',
                'set_status' => 'Proszã nastawic stón',
                'view_profile' => 'Proszã ùzdrzec profil',
                'open_my_profile' => 'Proszã òtemknąc swój profil',
            ],
            'recent' => [
                'title' => 'Slédné rozmòwë',
                'empty' => 'Ni ma rozmòwów',
            ],
            'people' => [
                'title' => 'Lëdze i serwerë',
            ],
            'action_menu' => [
                'open_profile' => 'Proszã òtemknąc profil',
                'search_from' => 'Proszã szëkac wiadłów',
                'read_all' => 'Proszã nacéchòwac jakno przeczëtóné',
                'silence' => 'Proszã wëcëszëc',
                'unsilence' => 'Proszã zgłosnic',
                'pin' => 'Proszã przëpiąc',
                'unpin' => 'Proszã òdpiąc',
                'close' => 'Proszã zamknąc',
                'remove_friend' => 'Proszã rëmnąc {znajomy.N.ACC@target}',
                'leave_group' => 'Proszã òpùscëc grëpã',
                'remove_from_group' => 'Proszã rëmnąc z grëpë',
                'set_owner' => 'Proszã nastawic {właściciel.N.ACC@target}',
                'set_owner_confirm' => 'Zrobic tã òsobã {właściciel.N@target}? Wë przekôżece swòje prawa {właściciel.N.GEN@you}.',
                'remove_from_group_confirm' => 'Rëmnąc tã òsobã z grëpë?',
                'block_confirm' => 'Zablokòwac {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Wë sã ju nie bãdzece widzec nawzôjem.',
            ],
            'system' => [
                'member_leave' => '{actor} {opuścił.V.PST@actor} grëpã',
                'call' => '{actor} {rozpocz.V.PST@actor} sparłãczenié, chtërné trwało {duration}',
                'call_missed' => 'Nieòdebróné sparłãczenié òd {actor}{GEN@actor}',
                'group_rename' => '{actor} {nazwał.V.PST@actor} grëpã « {name} »',
                'group_icon' => '{actor} {zmienił.V.PST@actor} ikònã grëpë',
                'group_create' => '{actor} {utworzył.V.PST@actor} grëpã',
                'owner_change' => '{target} je terô {właściciel.N@target}',
                'friend' => '{actor} i {target} są terô znajemnyma',
            ],
            'emoji' => [
                'search' => 'PROSZÃ SZËKAC EMOJI...',
                'not_found' => 'NIE NALAZŁO SÃ EMOJI',
                'recents' => 'SLÉDNÉ EMOJI',
                'smileys' => 'BÙZCZI I CZËCÉ',
                'people' => 'LËDZE I CAŁO',
                'animals' => 'ZWIÉRZÃTA I NATURA',
                'food' => 'JADŁO I NAPITCZI',
                'activities' => 'AKTIWNOSCË',
                'travel' => 'JAZDË I MÔLE',
                'objects' => 'RZECZË',
                'symbols' => 'CÉCHË',
                'flags' => 'FANË',
                'custom' => 'SWÒJÉ',
                'user' => 'WAJU EMOJI',
                'tabs_gifs' => 'GIF-Ë',
            ],
            'gif' => [
                'tab_history' => 'HISTORIÔ',
                'tab_liked' => 'PÒLUBIONÉ',
                'tab_tenor' => 'GIF-Ë',
                'search' => 'PROSZÃ SZËKAC GIF-ÓW...',
                'loading' => 'Ladowanié...',
                'error' => 'Nie jidze zaladowac GIF-ów',
                'empty' => 'Tu jesz nick ni ma',
                'powered_by' => 'Òbsłëgiwóné przez KLIPY',
            ],
            'crop' => [
                'title' => 'Proszã dopasowac òbrôzk',
                'apply' => 'Proszã zastosowac',
                'cancel' => 'Proszã òprzestac',
                'reset' => 'Proszã doprowadzëc nazôd',
                'zoom' => 'Zwikszenié',
                'trim' => 'Proszã przëcąc',
                'processing' => 'Przetwôrzanié…',
                'drag_hint' => 'Proszã przecygnąc, żebë zmienic pòłożenié · przewinąc, żebë zwikszëc',
            ],
            'viewer' => [
                'close' => 'Proszã zamknąc',
                'download' => 'Proszã pòbrac',
                'open_original' => 'Proszã òtemknąc òriginal',
            ],
            'image' => [
                'change' => 'Proszã zmienic',
                'view' => 'Proszã ùzdrzec',
                'revert' => 'Proszã doprowadzëc nazôd',
                'uploading' => 'Przesélanié…',
            ],
            'errors' => [
                'unauthorized' => 'Ni ma aùtorizacji',
                'invalid_pin' => 'Lëchi PIN',
                'user_not_found' => 'Nie nalazło sã brëkòwnika',
                'talk_not_found' => 'Nie nalazło sã rozmòwë',
                'invalid_talk' => 'Lëchô rozmòwa',
                'access_denied' => 'Òdmòwa przistãpù',
            ],
            'names' => [
                'decline' => [
                    '1' => [
                        'GEN' => 'ski',
                    ],
                    '2' => [
                        'GEN' => 'cki',
                    ],
                    '3' => [
                        'GEN' => 'dzki',
                    ],
                    '4' => [
                        'ACC' => 'iã',
                    ],
                    '5' => [
                        'ACC' => 'iã',
                    ],
                    '6' => [
                        'ACC' => 'jã',
                    ],
                    '7' => [
                        'ACC' => 'jã',
                    ],
                    '8' => [
                        'ACC' => 'lã',
                    ],
                    '9' => [
                        'ACC' => 'kã',
                    ],
                    '10' => [
                        'ACC' => 'gã',
                    ],
                    '11' => [
                        'ACC' => 'ã',
                    ],
                    '12' => [
                        'ACC' => 'ã',
                        'GEN' => 'ë',
                    ],
                    '13' => [
                        'ACC' => 'égò',
                        'GEN' => 'égò',
                    ],
                    '14' => [
                        'INS' => 'yã',
                    ],
                    '15' => [
                        'ACC' => 'rzégò',
                        'GEN' => 'rzégò',
                        'INS' => 'rzim',
                    ],
                    '16' => [
                        'ACC' => 'czégò',
                        'GEN' => 'czégò',
                        'INS' => 'czim',
                    ],
                    '17' => [
                        'ACC' => 'szégò',
                        'GEN' => 'szégò',
                        'INS' => 'szim',
                    ],
                    '18' => [
                        'ACC' => 'dzégò',
                        'GEN' => 'dzégò',
                        'INS' => 'dzim',
                    ],
                    '19' => [
                        'ACC' => 'żégò',
                        'GEN' => 'żégò',
                        'INS' => 'żim',
                    ],
                    '20' => [
                        'ACC' => 'cégò',
                        'GEN' => 'cégò',
                        'INS' => 'cim',
                    ],
                    '21' => [
                        'ACC' => 'y-égò',
                        'GEN' => 'y-égò',
                        'INS' => 'im',
                    ],
                    '22' => [
                        'INS' => 'e-ã',
                    ],
                    '23' => [
                        'ACC' => 'szkã',
                    ],
                    '24' => [
                        'ACC' => 'czkã',
                    ],
                    '25' => [
                        'ACC' => 'śkã',
                    ],
                    '26' => [
                        'ACC' => 'żkã',
                    ],
                    '27' => [
                        'INS' => 'kã',
                    ],
                    '28' => [
                        'INS' => 'gã',
                    ],
                    '29' => [
                        'INS' => 'ã',
                    ],
                    '30' => [
                        'INS' => 'dziã',
                    ],
                    '31' => [
                        'INS' => 'niã',
                    ],
                    '32' => [
                        'INS' => 'ciã',
                    ],
                    '33' => [
                        'INS' => 'siã',
                    ],
                    '34' => [
                        'INS' => 'ziã',
                    ],
                    '35' => [
                        'INS' => 'chã',
                    ],
                    '36' => [
                        'INS' => 'czã',
                    ],
                    '37' => [
                        'INS' => 'szã',
                    ],
                    '38' => [
                        'INS' => 'rzã',
                    ],
                    '39' => [
                        'INS' => 'dżã',
                    ],
                    '40' => [
                        'INS' => 'dzã',
                    ],
                    '41' => [
                        'INS' => 'stã',
                    ],
                    '42' => [
                        'INS' => 'zdã',
                    ],
                    '43' => [
                        'INS' => 'słã',
                    ],
                    '44' => [
                        'INS' => 'kã',
                    ],
                    '45' => [
                        'INS' => 'gã',
                    ],
                    '46' => [
                        'INS' => 'żã',
                    ],
                    '47' => [
                        'INS' => 'hã',
                    ],
                    '48' => [
                        'INS' => 'cã',
                    ],
                    '49' => [
                        'INS' => 'lã',
                    ],
                    '50' => [
                        'INS' => 'jã',
                    ],
                    '51' => [
                        'INS' => 'qã',
                    ],
                    '52' => [
                        'INS' => 'tã',
                    ],
                    '53' => [
                        'INS' => 'dã',
                    ],
                    '54' => [
                        'INS' => 'rã',
                    ],
                    '55' => [
                        'INS' => 'łã',
                    ],
                    '56' => [
                        'INS' => 'nã',
                    ],
                    '57' => [
                        'INS' => 'sã',
                    ],
                    '58' => [
                        'INS' => 'zã',
                    ],
                    '59' => [
                        'INS' => 'xã',
                    ],
                    '60' => [
                        'INS' => 'bã',
                    ],
                    '61' => [
                        'INS' => 'pã',
                    ],
                    '62' => [
                        'INS' => 'mã',
                    ],
                    '63' => [
                        'INS' => 'fã',
                    ],
                    '64' => [
                        'INS' => 'wã',
                    ],
                    '65' => [
                        'INS' => 'vã',
                    ],
                ],
                'place' => [
                    '6' => [
                        'GEN' => 'kù',
                        'INS' => 'kã',
                    ],
                    '7' => [
                        'GEN' => 'gù',
                        'INS' => 'gã',
                    ],
                    '8' => [
                        'ACC' => 'iã',
                    ],
                    '9' => [
                        'GEN' => 'ù',
                        'INS' => 'ã',
                    ],
                ],
            ],
            'prono' => [
                'ty' => [
                    'profile.pin_limit' => 'To je ju limit przëpiãtëch wiadłów. Chcesz òdpiąc nôstarszé, żebë przëpiąc to wiadło?',
                    'profile.go_to_message' => 'Przeńdzë do wiadła',
                    'profile.add_comment' => 'Dodôj kòmentôrz',
                    'profile.post' => 'Òpùblikùjë',
                    'notifications.wall_post' => '{name} {napisał.V.PST@name} na Twòji tôflë',
                    'notifications.wall_reply' => '{name} {odpowiedział.V.PST@name} Cë na tôflë',
                    'notifications.wall_mention' => '{name} {wspomniał.V.PST@name} ò Tobie na tôflë',
                    'friends.add_button' => 'Dodôj {znajomy.N.ACC@target}',
                    'friends.accept' => 'Przëjimi',
                    'friends.decline' => 'Òdrzucë',
                    'friends.retract' => 'Copni',
                    'friends.gather_crew' => 'Zbierzë załogã',
                    'friends.send_message' => 'Wëslë wiadło',
                    'friends.ignore' => 'Ignorëjë',
                    'theatres.create' => 'Stwòrzë teater',
                    'theatres.add' => 'Dodôj słëchacza',
                    'theatres.leave' => 'Òpùscë teater',
                    'theatres.broadcast_placeholder' => 'Nadôwôj do teatru...',
                    'theatres.send' => 'Nadôj',
                    'theatres.promote' => 'Nastawi jakno {mówca.N.ACC@target}',
                    'theatres.demote' => 'Nastawi jakno {słuchacz.N.ACC@target}',
                    'generic.cancel' => 'Òprzestóń',
                    'generic.confirm' => 'Pòcwierdzë',
                    'call.start' => 'Zadzwòni',
                    'call.accept' => 'Òdbierzë',
                    'call.decline' => 'Òdrzucë',
                    'call.mute' => 'Wëcëszë',
                    'call.unmute' => 'Zgłosni',
                    'call.hang_up' => 'Rozłączë',
                    'call.menu_ptt' => 'Naciskôj, żebë gadac',
                    'call.menu_change_source' => 'Zmieni zdrój',
                    'call.cap_start' => 'Zaczni',
                    'chat.like' => 'Pòlubi',
                    'chat.reply' => 'Òdpòwiédz',
                    'chat.edit' => 'Edituj',
                    'chat.delete' => 'Rëmôj',
                    'chat.copy' => 'Kòpérëjë',
                    'chat.copy_raw' => 'Kòpérëjë sëri tekst',
                    'chat.remove_like' => 'Rëmôj pòlubienié',
                    'chat.remove_likes' => 'Rëmôj pòlubienia',
                    'chat.cut' => 'Wëtni',
                    'chat.paste' => 'Wlepi',
                    'chat.copy_image' => 'Kòpérëjë òbrôzk',
                    'chat.copy_frame' => 'Kòpérëjë klatkã',
                    'chat.copy_link' => 'Kòpérëjë lënk',
                    'chat.open' => 'Òtemkni',
                    'chat.star' => 'Dodôj do pòlubionëch',
                    'chat.unstar' => 'Rëmôj z pòlubionëch',
                    'chat.create_group' => 'Stwòrzë grëpã',
                    'chat.add_to_group' => 'Dodôj do grëpë',
                    'chat.leave_group' => 'Òpùscë grëpã',
                    'chat.resend' => 'Wëslë jesz rôz',
                    'search.title' => 'Szëkôj',
                    'search.dm_with' => 'Szëkôj w wiadłach z {name}{INS@name}',
                    'search.in' => 'Szëkôj w {name}',
                    'search.clear_history' => 'Wëczëszczë historiã szëkbë',
                    'profile.block_button' => 'Zablokùjë',
                    'profile.unblock_button' => 'Òdblokùjë',
                    'settings.emoji_convert' => 'Zamieniwôj tekst na emoji',
                    'settings.v31np_down' => 'Òtmëkôj .v31np w dół',
                    'settings.show_blocked' => 'Pòkazujë zablokòwóné wiadła',
                    'settings.storage_autodelete' => 'Aùtomatno rëmôj media z pòdrãczny pamiãcë',
                    'settings.storage_chat_days' => 'Rëmôj czatë nieòtmëkóné przez',
                    'settings.close' => 'Zamkni',
                    'settings.change_name' => 'Zmieni miono',
                    'settings.change_password' => 'Zmieni parolã',
                    'settings.confirm_password' => 'Pòcwierdzë parolã',
                    'settings.upload_avatar' => 'Przeslë awatar',
                    'settings.upload_ambiance' => 'Przeslë spòdlé',
                    'settings.logout' => 'Wëlogùjë sã',
                    'settings.logout_desc' => 'Zakùńczë terôzną sesjã',
                    'settings.save' => 'Zapiszë',
                    'settings.lock_full' => 'Pòkazujë sélôcza i wiadło',
                    'settings.lock_sender' => 'Pòkazujë blós sélôcza',
                    'settings.lock_none' => 'Nic nie pòkazujë',
                    'settings.dm_server_members' => 'Zezwôlôj na wiadła òd człónków serwera',
                    'settings.dm_theatre_speakers' => 'Zezwôlôj na wiadła òd mówców',
                    'settings.dm_theatre_listeners' => 'Zezwôlôj na wiadła òd słëchaczów',
                    'settings.dm_groups' => 'Zezwôlôj na wiadła òd grëpów',
                    'settings.dm_strangers' => 'Zezwôlôj na priwatné wiadła òd nieznajemnëch',
                    'settings.vc_server_members' => 'Zezwôlôj na głosowé czatë òd człónków serwera',
                    'settings.vc_theatre_speakers' => 'Zezwôlôj na głosowé czatë òd mówców teatru',
                    'settings.vc_theatre_listeners' => 'Zezwôlôj na głosowé czatë òd słëchaczów teatru',
                    'settings.vc_groups' => 'Zezwôlôj na głosowé czatë òd grëpów',
                    'settings.vc_strangers' => 'Zezwôlôj na głosowé czatë òd nieznajemnëch',
                    'settings.split_text_prompt' => 'Dzelë dłudżé wiadła',
                    'settings.setting_apperance' => 'Pòkażë wszëtczé nastawë na jedny starnie',
                    'settings.junicode_show_prompt' => 'Brëkùjë wersji starnë z szerifama',
                    'settings.maru_marks' => 'Brëkùjë wersji maru',
                    'settings.log_all_out' => 'WËLOGÙJË WSZËTCZÉ SESJE',
                    'settings.log_out_device' => 'Wëlogùjë sã',
                    'settings.delete_account' => 'Rëmôj kònto',
                    'settings.node_carry' => 'Przenoszë dlô jinëch',
                    'settings.view_people' => 'Pòkażë człónków',
                    'mesh.prompt_now' => 'Pòprawi terô',
                    'status.set_status' => 'Nastawi stón',
                    'notifications.mark_read' => 'Nacéchùjë jakno przeczëtóné',
                    'notifications.clear_all' => 'Wëczëszczë wszëtkò',
                    'add_friend.button' => 'Dodôj',
                    'hover_profile.set_status' => 'Nastawi stón',
                    'hover_profile.view_profile' => 'Ùzdrzë profil',
                    'hover_profile.open_my_profile' => 'Òtemkni swój profil',
                    'action_menu.open_profile' => 'Òtemkni profil',
                    'action_menu.search_from' => 'Szëkôj wiadłów',
                    'action_menu.read_all' => 'Nacéchùjë jakno przeczëtóné',
                    'action_menu.silence' => 'Wëcëszë',
                    'action_menu.unsilence' => 'Zgłosni',
                    'action_menu.pin' => 'Przëpni',
                    'action_menu.unpin' => 'Òdepni',
                    'action_menu.close' => 'Zamkni',
                    'action_menu.remove_friend' => 'Rëmôj {znajomy.N.ACC@target}',
                    'action_menu.leave_group' => 'Òpùscë grëpã',
                    'action_menu.remove_from_group' => 'Rëmôj z grëpë',
                    'action_menu.set_owner' => 'Nastawi {właściciel.N.ACC@target}',
                    'emoji.search' => 'SZËKÔJ EMOJI...',
                    'gif.search' => 'SZËKÔJ GIF-ÓW...',
                    'crop.title' => 'Dopasëjë òbrôzk',
                    'crop.apply' => 'Zastosëjë',
                    'crop.cancel' => 'Òprzestóń',
                    'crop.reset' => 'Doprowadzë nazôd',
                    'crop.trim' => 'Przëtni',
                    'viewer.close' => 'Zamkni',
                    'viewer.download' => 'Pòbierzë',
                    'viewer.open_original' => 'Òtemkni òriginal',
                    'image.change' => 'Zmieni',
                    'image.view' => 'Ùzdrzë',
                    'image.revert' => 'Doprowadzë nazôd',
                    'welcome.greeting' => 'Witôj, {name}{VOC@name}',
                    'welcome.subtitle' => 'Wëbierzë rozmòwã z bòczny lëstwë abò zacznij nową.',
                    'friends.empty_blocked' => 'Nikòmù nie zamikôsz dwiérzi.',
                    'friends.error_not_yours' => 'To nie je Twòja żdającô prosba',
                    'dms.empty' => 'Dodôj znajemnëch, żebë zacząc rozmòwã',
                    'servers.empty' => 'Dołączë do serwera abò gò stwòrzë',
                    'chat.input_placeholder' => 'Napiszë wiadło...',
                    'chat.listener_notice' => 'Të jes {słuchacz.N.INS@you}',
                    'chat.untrusten_media' => 'Niezaùfóné media — klëkni, żebë zaladowac',
                    'chat.untrusten_media_confirm' => 'Gwës? To zaladëje media prosto z zdrzódła, chtërné ùzdrzi Twój adres IP.',
                    'chat.morethan10items' => 'Nie mòżesz dodac wicy jak 10 lopków.',
                    'chat.editing_with_attachment_error' => 'Przë editowanim nie dodôsz załączników',
                    'chat.overlayupload' => 'Pùscë, żebë dodac lopk',
                    'chat.reply_far' => 'Za daleko w górã czatu. Klëkni, żebë tam przeńc.',
                    'chat.download' => 'Klëkni, żebë pòbrac przesłóny lopk',
                    'chat.go_to_latest' => 'Klëkni, żebë przeńc do nôgnowszégò wiadła',
                    'chat.empty' => 'Ni ma wiadłów. Napiszë cos, żebë zacząc.',
                    'chat.start_dm' => 'To je zôczątk historii Twòjich priwatnëch wiadłów z {name}{INS@name}.',
                    'chat.start_group' => 'Witôj na zôczątkù grëpë {name}.',
                    'chat.start_channel' => 'Witôj na zôczątkù kanału {name}.',
                    'chat.load_failed' => 'Nie darziło sã wczëtac wiadłów. Klëkni, żebë spróbòwac jesz rôz.',
                    'chat.send_failed' => 'Nie darziło sã wësłac wiadła. Przëtrzimôj, żebë spróbòwac jesz rôz.',
                    'chat.send_refused' => 'Nie darziło sã doniesc wiadła. Mòżlëwé przëczënë: ni môsz z {adresat.N.INS@peer} wspólnégò serwera, môsz tam wëłączoné priwatné wiadła, {adresat.N.NOM@peer} przëjimô je blós òd znajemnëch abò Ce blokùje.',
                    'chat.send_rate_limited' => 'Sélôsz wiadła za chùtkò!',
                    'chat.send_too_long' => 'Skrócë wiadło. Z szacënkù dlô jinëch limit to {n} {znak.N@n}.',
                    'search.error' => 'Jo, wëpùscëlë më lëpã. Eee… spróbùjesz szëkac jesz rôz?',
                    'settings.description_placeholder' => 'Napiszë cos ò se…',
                    'settings.your_pin_warn' => 'Twój PIN je priwatnym identifikatorã. Ùprzistãpniôj gò blós zaùfónym lëdzóm.',
                    'settings.delete_account_confirm' => 'Òsérocëc to kònto? Wëmażemë Twòje miono, pòcztã i òdjimczi i nie bãdze jich mòżna òdzwëskac. Twòje wiadła òstóną i bãdą słëchac do {anonimowy.ADJ.GEN@you} sérotë. Gwës?',
                    'mesh.prompt_text' => 'Pronowô séc pòprawiła wiadła abò człónków, chtërnëch ju {widziałeś.V.PST@you}.',
                    'groups.create' => 'Pòdôj miono grëpë',
                    'notifications.friend_request' => '{name} {wysłał.V.PST@name} Cë zaproszenié do znajemnëch',
                    'notifications.friend_accept' => 'Të jes terô {znajomym.N@you} {name}{GEN@name}',
                    'notifications.friend_remove' => '{name} {usun.V.PST@name} Ce ze znajemnëch',
                    'notifications.mention' => '{name} {wspomniał.V.PST@name} ò Tobie',
                    'notifications.server_invite' => '{name} {zaprosił.V.PST@name} Ce do {server}',
                    'add_friend.error_invalid_format' => 'Brëkùjë fòrmatu: miono#1234',
                    'add_friend.error_self' => 'Nie mòżesz dodac {samego.ADJ@you} se',
                    'add_friend.error_already_friends' => 'Wa ju jesta znajemnyma',
                    'add_friend.error_other' => 'Hm, nie darziło sã. Sprôwdzë, czë wiôlgòsc lëterów, pisënk, òdstãpë i lëczbë sã zgôdzają.',
                    'action_menu.set_owner_confirm' => 'Zrobic tã òsobã {właściciel.N@target}? Przekôżesz swòje prawa {właściciel.N.GEN@you}.',
                    'action_menu.block_confirm' => 'Zablokòwac {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Wa sã ju nie bãdzeta widzec nawzôjem.',
                    'emoji.user' => 'TWÒJÉ EMOJI',
                    'crop.drag_hint' => 'Przecygni, żebë zmienic pòłożenié · przewiń, żebë zwikszëc',
                ],
            ],
            'forms' => [
                'napisał.V.PST.MASC.SG' => 'napisôł',
                'odpowiedział.V.PST.MASC.SG' => 'òdpòwiedzôł',
                'odpowiedział.V.PST.FEM.SG' => 'òdpòwiedzała',
                'widział.V.PST.MASC.SG' => 'widzôł',
                'widział.V.PST.FEM.SG' => 'widzała',
                'wiadomość.N.SG' => 'wiadło',
                'wiadomość.N.PAUC' => 'wiadła',
                'wiadomość.N.PL' => 'wiadłów',
                'nowy.ADJ.SG' => 'nowé',
                'nowy.ADJ.PAUC' => 'nowé',
                'nowy.ADJ.PL' => 'nowëch',
                'plik.N.SG' => 'lopk',
                'plik.N.PAUC' => 'lopczi',
                'plik.N.PL' => 'lopków',
                'miesiąc.N.SG' => 'miesąc',
                'miesiąc.N.PAUC' => 'miesące',
                'miesiąc.N.PL' => 'miesãcy',
                'dzień.N.SG' => 'dzéń',
                'znak.N.PAUC' => 'znaczi',
                'dodał.V.PST.MASC.SG' => 'dodôł',
                'usun.V.PST.MASC.SG' => 'rëmnął',
                'usun.V.PST.FEM.SG' => 'rëmnãła',
                'opuścił.V.PST.MASC.SG' => 'òpùscył',
                'opuścił.V.PST.FEM.SG' => 'òpùscëła',
                'dołączył.V.PST.MASC.SG' => 'dołączëł',
                'dołączył.V.PST.FEM.SG' => 'dołączëła',
                'rozpocz.V.PST.MASC.SG' => 'zaczął',
                'rozpocz.V.PST.FEM.SG' => 'zaczãła',
                'nazwał.V.PST.MASC.SG' => 'nazwôł',
                'utworzył.V.PST.MASC.SG' => 'stwòrzył',
                'utworzył.V.PST.FEM.SG' => 'stwòrzëła',
                'polubił.V.PST.MASC.SG' => 'pòlubił',
                'polubił.V.PST.FEM.SG' => 'pòlubiła',
                'właściciel.N.MASC.SG' => 'miéwcą',
                'właściciel.N.FEM.SG' => 'miéwczëną',
                'powiedział.V.PST.MASC.SG' => 'rzekł',
                'powiedział.V.PST.FEM.SG' => 'rzekła',
                'wysłał.V.PST.MASC.SG' => 'wësłôł',
                'wysłał.V.PST.FEM.SG' => 'wësłała',
                'wspomniał.V.PST.MASC.SG' => 'wspòmniôł',
                'wspomniał.V.PST.FEM.SG' => 'wspòmniała',
                'zaprosił.V.PST.MASC.SG' => 'zaprosył',
                'zaprosił.V.PST.FEM.SG' => 'zaprosëła',
                'znajomym.N.MASC.SG' => 'znajemnym',
                'znajomym.N.FEM.SG' => 'znajemną',
                'użytkownik.N.MASC.SG' => 'brëkòwnika',
                'użytkownik.N.FEM.SG' => 'brëkòwniczczi',
                'samego.ADJ.MASC.SG' => 'samégò',
                'samego.ADJ.FEM.SG' => 'sami',
                'słuchacz.N.INS.MASC.SG' => 'SŁËCHACZÃ',
                'słuchacz.N.INS.FEM.SG' => 'SŁËCHACZKĄ',
                'słuchacz.N.ACC.MASC.SG' => 'SŁËCHACZA',
                'słuchacz.N.ACC.FEM.SG' => 'SŁËCHACZKÃ',
                'mówca.N.ACC.MASC.SG' => 'MÓWCÃ',
                'mówca.N.ACC.FEM.SG' => 'MÓWCZËNIÃ',
                'adresat.N.INS.MASC.SG' => 'adresatã',
                'użytkownik.N.NOM.MASC.SG' => 'Brëkòwnik',
                'użytkownik.N.NOM.FEM.SG' => 'Brëkòwniczka',
                'użytkownik.N.ACC.MASC.SG' => 'brëkòwnika',
                'użytkownik.N.ACC.FEM.SG' => 'brëkòwniczkã',
                'zajęty.ADJ.MASC.SG' => 'zajãti',
                'zajęty.ADJ.FEM.SG' => 'zajãtô',
                'ten.DET.ACC.MASC.SG' => 'tegò',
                'ten.DET.ACC.FEM.SG' => 'tã',
                'anonimowy.ADJ.GEN.MASC.SG' => 'anonimowégò',
                'anonimowy.ADJ.GEN.FEM.SG' => 'anonimowi',
                'znajomy.N.ACC.MASC.SG' => 'znajemnégò',
                'znajomy.N.ACC.FEM.SG' => 'znajemną',
                'właściciel.N.GEN.MASC.SG' => 'miéwcë',
                'właściciel.N.GEN.FEM.SG' => 'miéwczëni',
                'znajomy.N.NOM.MASC.PL' => 'Znajemni',
                'znajomy.N.NOM.FEM.PL' => 'Znajemné',
                'znajomy.N.NOM.LOW.MASC.PL' => 'znajemni',
                'znajomy.N.NOM.LOW.FEM.PL' => 'znajemné',
                'wszyscy.DET.MASC.PL' => 'Wszëtcë',
                'wszyscy.DET.FEM.PL' => 'Wszëtczé',
                'zablokowany.ADJ.MASC.PL' => 'Zablokòwóni',
                'zablokowany.ADJ.FEM.PL' => 'Zablokòwóné',
                'wspólny.ADJ.FEM.PL' => 'Wspólné',
                'właściciel.N.ACC.MASC.SG' => 'miéwcã',
                'właściciel.N.ACC.FEM.SG' => 'miéwczënã',
                'mówca.N.NOM.FEM.SG' => 'Mówczëni',
                'Aktywny.ADJ.MASC.SG' => 'Aktiwny',
                'Aktywny.ADJ.FEM.SG' => 'Aktiwnô',
                'widziałeś.V.PST.MASC.SG' => 'widzôłes',
                'widziałeś.V.PST.FEM.SG' => 'widzałas',
            ],
            'csb' => [
                'choice' => [
                    'we' => 'Wë',
                    'ty' => 'Të',
                ],
                'app_label' => 'Fòrma pronowô',
            ],
        ],
    ],
];
