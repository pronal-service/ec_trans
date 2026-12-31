<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'hu',    // en-GB
    ],

    'nav' => [
        'home' => 'Kezdőlap',               // Home
        'dms' => 'Privát üzenetek',        // Direct Messages
        'groups' => 'Csoportok',             // Groups
        'servers' => 'Szerverek',            // Servers
        'theatres' => 'Színházak',         // Theatres
        'settings' => 'Beállítások',      // Settings
        'notifications' => 'Értesítések', // Notifications
    ],

    'auth' => [
        'login_title' => 'BEJELENTKEZÉS',                       // LOG-IN
        'enlist_title' => 'REGISZTRÁCIÓ',                      // EN-LIST
        'email_placeholder' => 'E-mail-cím',                    // Electronic Mail
        'password_placeholder' => 'Jelszó',                     // Password
        'password_confirm_placeholder' => 'Jelszó megerősítése', // Confirm Password
        'name_placeholder' => 'Megjelenített név',             // Display Name
        'login_button' => 'Belépés',                           // Enter
        'enlist_button' => 'Fiók létrehozása',                // Create Account
        'link_to_enlist' => 'Fiók létrehozása',               // Create account
        'link_to_login' => 'Már van fiókom',                   // Already have account
        'error_fill_fields' => 'Töltsd ki az összes mezőt',   // Fill all fields
        'error_invalid_credentials' => 'Érvénytelen belépési adatok', // Invalid credentials
        'error_too_many' => 'Túl sok próbálkozás. Várj néhány percet, és próbáld újra.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'A névnek 2–32 karakter hosszúnak kell lennie', // Name must be 2-32 characters
        'error_invalid_email' => 'Érvénytelen e-mail-formátum', // Invalid email format
        'error_password_length' => 'A jelszónak legalább 8 karakter hosszúnak kell lennie', // Password must be at least 8 characters
        'error_password_mismatch' => 'A jelszavak nem egyeznek', // Passwords do not match
        'error_email_exists' => 'Ez az e-mail-cím már regisztrálva van', // Email already registered
        'error_email_banned' => 'Ez az e-mail-cím tiltva van.', // This mail is banned.
        'link_to_forgot' => 'Elfelejtettem a jelszavam',         // I forgot my password
        'download_client' => 'A pronói kliens letöltése Windowsra', // Download pronal client for Windows
        'download_client_android' => 'A pronói kliens letöltése Androidra', // Download pronal client for Android
        'open_in_client' => 'Megnyitás a kliensben',            // Open in client
        'forgot_title' => 'VISSZAÁLLÍTÁS',                    // RE-SET
        'forgot_instruction' => 'Add meg az e-mail-címed. Ha regisztrálva van, egy visszaállító hivatkozás indul el hozzá.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Visszaállító hivatkozás küldése', // Send resetting link
        'forgot_sent' => 'Ha az az e-mail-cím regisztrálva van, a visszaállító hivatkozás úton van. Nézd meg a postaládád.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'A levél most nem tudott elindulni. Próbáld újra később.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Vissza a bejelentkezéshez',         // Back to log-in
        'reset_title' => 'ÚJ JELSZÓ',                          // NEW PASS-WORD
        'reset_button' => 'Mentés és bejelentkezés',          // Save & Log-in
        'reset_invalid' => 'Ez a visszaállító hivatkozás érvénytelen vagy lejárt.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — jelszó-visszaállítás', // Prono — pass-word reset
        'reset_mail_intro' => 'Valaki kérte ennek a pronói fióknak a jelszó-visszaállítását.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Új jelszó beállítása',         // Set a new pass-word
        'reset_mail_ignore' => 'Ha nem te voltál, ne törődj vele. Ne válaszolj erre a levélre.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'E-mail-cím vagy P.I.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Még nem léptél be először. Nyisd meg a neked küldött levelet.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Ez a fiók zárolva van.',    // This account is locked.
        'enlist_check_mail' => 'A fiók elkészült. Egy levél indult hozzád, benne a P.I.-№-ddel és egy egyszer használatos belépési kóddal. Nyisd meg, hogy először belépj.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'ELSŐ BELÉPÉS',                     // FIRST ENTRY
        'verify_instruction' => 'Pontosan add meg a P.I.-№-det és a levélben szereplő négybetűs kódot.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-№',                  // P.I.-№
        'verify_code_placeholder' => 'Négybetűs kód',         // Four-letter code
        'verify_button' => 'Belépés',                          // Enter
        'verify_invalid_link' => 'Ez a belépési hivatkozás érvénytelen vagy lejárt.', // This entry link is void or has expired.
        'verify_burnt' => 'Kitiltva.',                           // Banned.
        'verify_mail_subject' => 'Prono — a P.I.-№-d és a belépési kódod', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Üdv! Itt vannak az új pronói fiókod kulcsai.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'A P.I.-№-d',               // Your P.I.-№
        'verify_mail_code_label' => 'Az egyszer használatos belépési kódod', // Your one-time entry code
        'verify_mail_cta' => 'Első belépés',                  // Enter for the first time
        'verify_mail_warn' => 'Mindkettőt pontosan add meg a belépési oldalon. Egyetlen rossz vonás elégeti a fiókot, és zárolja az e-mail-címet. Ne válaszolj erre a levélre.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Üdv, {name}!',                           // Welcome, {name}
        'subtitle' => 'Válassz egy beszélgetést az oldalsávból, vagy kezdj egy újat.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => 'Barátok',                                   // Friends
        'count' => 'Barátok ({count})',                         // Friends ({count})
        'empty' => 'Még nincsenek barátok',                    // No friends yet
        'add_button' => 'Barát hozzáadása',                   // Add Friend
        'status_friends' => 'Barátok',                          // Friends
        'status_pending' => 'Függőben',                        // Pending
        'status_declined' => 'Elutasítva',                      // Declined
        'status_blocked' => 'Letiltva',                          // Blocked
        'request_pending' => 'A kérés függőben',             // Request Pending
        'accept' => 'Elfogadás',                                // Accept
        'decline' => 'Elutasítás',                             // Decline
        'retract' => 'Visszavonás',                             // Retract
        'retract_confirm' => 'Visszavonod ezt a barátkérést? Vissza lesz vonva.', // Retract this friend request? It will be withdrawn.
        'all' => 'Összes',                                      // All
        'incoming' => 'Bejövő barátkérés',                  // Incoming Friend Request
        'outgoing' => 'Kimenő barátkérés',                   // Outgoing Friend Request
        'empty_all' => 'A hosszúhajónak legénység kell.',    // A longship needs a crew.
        'empty_online' => 'Csend honol a csarnokban.',           // All is quiet in the hall.
        'empty_pending' => 'Pronónak, a hollónak nincs mit vinnie.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Az ajtód senki előtt sincs elreteszelve.', // Your door is barred to no one.
        'gather_crew' => 'Legénység toborzása',               // Gather a crew
        'error_no_request' => 'Nincs függőben lévő kérés, amelyet elfogadhatnál', // No pending request for you to accept
        'error_not_yours' => 'Ez nem a te függőben lévő kérésed', // Not your pending request
        'send_message' => 'Üzenet küldése',                   // Send Message
        'ignore' => 'Mellőzés',                                // Ignore
    ],

    'dms' => [
        'title' => 'Privát üzenetek',                          // Direct Messages
        'empty' => 'Adj hozzá barátokat az üzenetváltáshoz', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Szerverek',                                  // Servers
        'count' => 'Szerverek ({count})',                        // Servers ({count})
        'empty' => 'Csatlakozz egy szerverhez, vagy hozz létre egyet', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Színházak',                                // Theatres
        'count' => 'Színházak ({count})',                      // Theatres ({count})
        'empty' => 'Nincsenek színházak',                      // No theatres
        'role_speaker' => 'SZÓNOK',                             // SPEAKER
        'role_listener' => 'HALLGATÓ',                          // LISTENER
        'create' => 'Színház létrehozása',                   // Create Theatre
        'name_placeholder' => 'A színház neve',                // Theatre name
        'add' => 'Hallgató hozzáadása',                       // Add listener
        'settings' => 'Színház beállításai',                // Theatre settings
        'leave' => 'Kilépés a színházból',                  // Leave theatre
        'leave_confirm' => 'Kilépsz ebből a színházból?',   // Leave this theatre?
        'rename_prompt' => 'A színház új neve',               // New theatre name
        'broadcast_placeholder' => 'Közvetítés a színházba…', // Broadcast to the theatre...
        'send' => 'Adás',                                       // Transmit
        'no_friends_to_add' => 'Nincs hozzáadható barát',     // No friends to add
        'promote' => 'SZÓNOKKÁ tétel',                        // Make SPEAKER
        'demote' => 'HALLGATÓVÁ tétel',                       // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Mégse',          // Cancel
        'yes' => 'Igen',               // Yes
        'no' => 'Nem',                 // No
        'confirm' => 'Megerősítés', // Confirm
    ],

    'connection' => [
        'connecting' => 'Csatlakozás…', // Connecting...
        'offline' => 'A hálózati kapcsolat korlátozott vagy nem elérhető.',    // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Hívás',                                    // Call
        'incoming' => 'Hívás tőle: {name}',                   // Call from {name}
        'accept' => 'Felvétel',                                 // Accept
        'decline' => 'Elutasítás',                             // Decline
        'calling' => 'Hívás…',                               // Calling…
        'connecting' => 'Csatlakozás…',                       // Connecting…
        'failed' => 'Nem sikerült csatlakozni (továbbítás)', // Could not connect (relay)
        'in_call' => 'Hívásban',                               // In call
        'mute' => 'Némítás',                                  // Mute
        'unmute' => 'Némítás feloldása',                     // Unmute
        'hang_up' => 'Letevés',                                 // Hang up
        'unavailable' => 'A felhasználó offline',              // User is offline
        'busy' => 'A felhasználó foglalt',                     // User is busy
        'declined' => 'A hívás elutasítva',                   // Call declined
        'ended' => 'A hívás véget ért',                      // Call ended
        'mic_denied' => 'A mikrofonhoz való hozzáférés megtagadva', // Microphone access denied
        'ringing' => 'Csörög',                                 // Ringing
        'call_starter' => 'HI',                                  // CS
        'group_incoming' => 'Csoportos hívás itt: {group}',    // Group call in {group}
        'quality_good' => 'A kapcsolat {ms} ms, ez jó',         // Connection is {ms} ms, it's good
        'quality_fair' => 'A kapcsolat {ms} ms, ez közepes',    // Connection is {ms} ms, it's fair
        'quality_poor' => 'A kapcsolat {ms} ms, ez gyenge',      // Connection is {ms} ms, it's poor
        'quality_bad' => 'A kapcsolat {ms} ms, ez rossz',        // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon',                         // Microphone
        'menu_speaker' => 'Hangszóró',                         // Speaker
        'menu_noise' => 'Zajszűrés',                           // Noise suppression
        'menu_echo' => 'Visszhangszűrés',                      // Echo cancellation
        'menu_gain' => 'Automatikus erősítés',                // Auto gain
        'menu_ptt' => 'Nyomd meg a beszédhez',                  // Push to talk
        'menu_sensitivity' => 'Bemeneti érzékenység',         // Input sensitivity
        'menu_call_code' => 'Hívás kódja',                    // Call code
        'menu_camera' => 'Kamera',                                     // Camera
        'menu_front' => 'Elülső',                                      // Front
        'menu_back' => 'Hátsó',                                       // Back
        'menu_audio' => 'Hang',                                      // Audio
        'menu_video' => 'Videó',                                      // Video
        'menu_stream' => 'Stream',                                     // Stream
        'menu_mirror' => 'Tükrözés',                                     // Mirror
        'menu_resolution' => 'Felbontás',                                 // Resolution
        'menu_fps' => 'FPS',                                        // FPS
        'menu_source' => 'Forrás',                                     // Source
        'menu_change_source' => 'Forrás módosítása',                              // Change source
        'menu_voice' => 'Beszédhang',                                      // Voice
        'cap_screens' => 'Képernyők',                          // Screens
        'cap_programs' => 'Programok',                           // Programs
        'cap_start' => 'Indítás',                                       // Start
    ],

    'activity' => [
        'heading' => 'Most aktív',    // Now active
        'elapsed' => 'eltelt',         // elapsed
        'left' => 'maradt',            // left
        'paused' => 'Szüneteltetve.', // Paused.
        'playing' => 'Játszik',       // Playing
        'streaming' => 'Streamel',     // Streaming
        'listening' => 'Hallgat',      // Listening
        'watching' => 'Néz',          // Watching
        'competing' => 'Versenyez',    // Competing
        'listening_to' => 'Hallgat',   // Listening to
        'competing_in' => 'Versenyez', // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Írj egy üzenetet…',          // Type a message...
        'filelarge' => 'A fájl (sorszáma: {n}) túl nagy, nem tölthető fel.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Nem sikerült betölteni a mellékletet', // Attachment could not be loaded
        'previewuploadattachment' => 'Feltöltés {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Te HALLGATÓ vagy',                // You are a LISTENER
        'edited' => '(szerkesztve)',                             // (edited)
        'untrusten_media' => 'Nem megbízható média — kattints a betöltéshez', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Biztos vagy benne? Ez közvetlenül a forrásából tölti be a médiát, és a forrás látni fogja az IP-címedet.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'ír…',                                 // is typing...
        'are_typing' => 'írnak…',                             // are typing...
        'replying_to' => 'Válasz neki:',                        // Replying to
        'like' => 'Kedvelés',                                   // Like
        'paste_too_long_as_file' => 'Ez az üzenet túl hosszú a csevegéshez. Fájlként küldöd el helyette?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Válasz',                                    // Reply
        'edit' => 'Szerkesztés',                                // Edit
        'delete' => 'Törlés',                                  // Delete
        'copy' => 'Másolás',                                   // Copy
        'copy_raw' => 'Nyers másolása',                        // Copy raw
        'remove_like' => 'Kedvelés eltávolítása',            // Remove like
        'remove_likes' => 'Kedvelések eltávolítása',         // Remove likes
        'cut' => 'Kivágás',                                    // Cut
        'paste' => 'Beillesztés',                               // Paste
        'copy_image' => 'Kép másolása',                       // Copy image
        'copy_frame' => 'Képkocka másolása',                  // Copy frame
        'copy_link' => 'Hivatkozás másolása',                 // Copy link
        'open' => 'Megnyitás',                                  // Open
        'star' => 'Hozzáadás a kedveltekhez',                  // Add to liked
        'unstar' => 'Eltávolítás a kedveltekből',            // Remove from liked
        'copied' => 'Másolva',                                  // Copied
        'morethan10items' => 'Legfeljebb 10 fájlt ágyazhatsz be!', // You can not embed more than 10 files !
        'editing_message' => 'Üzenet szerkesztése',            // Editing Message
        'editing_with_attachment_error' => 'Szerkesztés közben nem adhatók hozzá mellékletek', // Attachments cannot be added while editing
        'overlayupload' => 'Hagyd abba a húzást a fájl beágyazásához', // Stop dragging to embed the file
        'unknown' => 'Ismeretlen',                               // Unknown
        'said' => 'azt mondta',                                  // said
        'reply_text' => '{actor} {time} időpontban ezt mondta: {quote}',
        'reply_empty' => '{actor} ezt mondta: {quote}',
        'reply_preview' => '{author}: {quote}',
        'reply_media' => '{actor} által {time} időpontban küldött {kind}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor} által {time} időpontban küldött melléklet', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Az eredeti üzenet nem érhető el', // Original message unavailable
        'reply_far' => 'Túl messze van a csevegésben. Kattints, hogy odamenj.', // Too far up the chat. Click to go there.
        'media_image' => 'kép',                                 // image
        'media_video' => 'videó',                               // video
        'media_audio' => 'hang',                                 // audio
        'media_file' => 'fájl',                                 // file
        'download' => 'Kattints a feltöltött fájl letöltéséhez', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} fájl @ {size} KB',                // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Csoport létrehozása',               // Create Group
        'add_to_group' => 'Hozzáadás csoporthoz',              // Add to Group
        'likes' => 'Kedvelések',                                // Likes
        'new_message_scroll_klick' => '{n} új üzenet',         // {n} new {message.N@n}
        'liked_attachment' => 'Melléklet @ {time}',             // Attachment @ {time}
        'no_likes' => 'Nincsenek kedvelt üzenetek',             // No liked messages
        'group_settings' => 'Csoport beállításai',            // Group Settings
        'leave_group' => 'Kilépés a csoportból',              // Leave Group
        'leave_confirm' => 'Kilépsz ebből a csoportból?',     // Leave this group?
        'go_to_latest' => 'Kattints a legutóbbi csevegéshez való visszatéréshez', // Click to go back to Latest chat
        'empty' => 'Még nincsenek üzenetek. Mondj valamit a kezdéshez.', // No messages yet. Say something to get started.
        'start_dm' => 'Itt kezdődik a közted és {name} közötti privát üzenetek előzménye.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Üdvözlünk! Itt kezdődik a következő csoport: {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Üdvözlünk! Itt kezdődik a következő csatorna: {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Nem sikerült betölteni az üzeneteket. Kattints az újrapróbáláshoz.', // Could not load messages. Click to retry.
        'send_failed' => 'Nem sikerült elküldeni az üzenetet. Tartsd lenyomva az újrapróbáláshoz.', // Failed to send message. Hold to retry.
        'resend' => 'Üzenet újraküldése',                    // Resend message
        'send_refused' => 'Az üzenetedet nem sikerült kézbesíteni, mert nincs közös szervered a címzettel, vagy a közös szervereden letiltottad a privát üzeneteket, a címzett csak barátoktól fogad privát üzeneteket, vagy a címzett letiltott téged.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Túl gyorsan küldöd az üzeneteket!', // You're sending messages too quickly!
        'send_too_long' => 'Kérjük, rövidítsd le az üzenetedet. A korlátot {n} karakterben határoztuk meg, hogy tekintettel legyünk másokra.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Keresés',                                   // Search
        'dm_with' => 'Keresés a privát üzenetekben vele: {name}', // Search DM with {name}
        'in' => 'Keresés itt: {name}',                          // Search in {name}
        'filter_from' => 'feladó',                              // from
        'filter_mentions' => 'említi',                          // mentions
        'filter_has' => 'tartalmaz',                             // has
        'answer_user' => 'felhasználó',                        // user
        'answer_has' => 'hivatkozás, beágyazás vagy fájl',   // link, embed or file
        'has_link' => 'hivatkozás',                             // link
        'has_embed' => 'beágyazás',                            // embed
        'has_file' => 'fájl',                                   // file
        'has_video' => 'videó',                                 // video
        'has_image' => 'kép',                                   // image
        'has_sound' => 'hang',                                   // sound
        'header_options' => 'Keresési beállítások',          // Search Options
        'header_from' => 'Feladó felhasználó',                // From User
        'header_mentions' => 'Megemlített felhasználó',       // Mentions User
        'header_has' => 'Az üzenet tartalmaz',                  // Message Contains
        'header_history' => 'Előzmények',                      // History
        'clear_history' => 'Keresési előzmények törlése',   // Clear Search History
        'no_results' => 'Tűvé tettünk mindent. Sajnos nem került elő egyetlen találat sem.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'A fenébe, elejtettük a nagyítót. Öö… megpróbálnád újra a keresést?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Profil részletei',                        // Profile details
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
        'message_button' => 'Üzenet',                           // Message
        'block_button' => 'Letiltás',                           // Block
        'unblock_button' => 'Tiltás feloldása',                // Unblock
        'block_confirm' => 'Letiltod ezt a felhasználót?',     // Block this user?
        'shared_friends' => 'Közös barátok',                  // Shared Friends
        'shared_servers' => 'Közös szerverek',                 // Shared Servers
        'shared_theatres' => 'Közös színházak',              // Shared Theatres
        'no_shared_friends' => 'Nincsenek közös barátok',     // No shared friends
        'no_shared_servers' => 'Nincsenek közös szerverek',    // No shared servers
        'no_shared_theatres' => 'Nincsenek közös színházak', // No shared theatres
        'pin_limit' => 'Elérted a rögzített üzenetek korlátját. Eltávolítod a legrégebbit, hogy ezt az üzenetet rögzíthesd?',                                       // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => 'Csatlakozott:',                                          // Joined:
        'friends_since' => 'Barátok mióta:',                                   // Friends since:
        'go_to_message' => 'Ugrás az üzenethez',                                   // Go to message
        'add_comment' => 'Hozzászólás írása',                                     // Add comment
        'post' => 'Közzététel',                                            // Post
    ],

    'settings' => [
        'title' => 'Beállítások',                             // Settings
        'account_section' => 'Fiók és biztonság',             // Account & Security
        'session_section' => 'Munkamenet',                       // Session
        'images_section' => 'Képek',                            // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Leírás',                             // Description
        'description_placeholder' => 'Írj valamit magadról…', // Write something about yourself…
        'description_preview' => 'Előnézet',                   // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Barátlista',                       // Friend list
        'preview_speaker' => 'Színházi szónok',               // Theatre speaker
        'preview_chat' => 'Csevegőüzenet',                     // Chat message
        'language' => 'Nyelv',                                   // Language
        'dialect' => 'Nyelvjárás',                                         // Dialect
        'lang_auto' => 'Automatikus',                            // Automatic
        'seperator' => 'Elválasztó',                           // Separator
        'sex' => 'Nem',                                          // Sex
        'sex_female' => 'N',                                     // M
        'sex_male' => 'F',                                       // K
        'dm' => 'Sötét mód',                                  // Dark Mode
        'appearance' => 'Megjelenés',                           // Appearance
        'theme' => 'Téma',                                      // Theme
        'theme_light' => 'Világos',                             // Light
        'theme_dark' => 'Sötét',                               // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Egyéni',                             // Custom
        'fonts_reading' => 'Betűtípusok és olvasás',         // Fonts & reading
        'font_size' => 'Betűméret',                            // Font size
        'message_spacing' => 'Üzenetek közötti térköz',     // Message spacing
        'line_height' => 'Sormagasság',                         // Line height
        'letter_spacing' => 'Betűköz',                         // Letter spacing
        'chat_group' => 'Csevegés',                             // Chat
        'emoji_convert' => 'Szöveg átalakítása emodzsivá',  // Convert text to emoji
        'v31np_down' => '.v31np megnyitása lefelé',            // Open .v31np downwards
        'show_blocked' => 'Letiltott üzenetek megjelenítése', // Show blocked messages
        'storage' => 'Tárhely',                                 // Storage
        'storage_device' => 'A Prono ennyit foglal el ezen az eszközön: {p}', // Prono uses {p} of this device
        'storage_videos' => 'Videók',                           // Videos
        'storage_photos' => 'Fényképek',                       // Photos
        'storage_files' => 'Fájlok',                            // Files
        'storage_packs' => 'Csomagok',                           // Packs
        'storage_pfps' => 'Profilképek',                        // Profile photos
        'storage_gifs' => 'GIF-ek és emodzsik',                 // GIFs & emojis
        'storage_mesh' => 'Mesh-szállítmány',                 // Mesh carry
        'storage_messages' => 'Üzenetek',                       // Messages
        'storage_other' => 'Egyéb',                             // Other
        'storage_autodelete' => 'Gyorsítótárazott média automatikus törlése', // Auto-delete cached media
        'storage_direct' => 'Privát',                           // Direct
        'storage_groups' => 'Csoportok',                         // Groups
        'storage_servers' => 'Szerverek',                        // Servers
        'storage_cap' => 'Gyorsítótár maximális mérete',    // Maximum cache size
        'storage_on_device' => 'Ezen az eszközön',             // On this device
        'storage_chat_days' => 'Meg nem nyitott csevegések elvetése ennyi idő után', // Drop chats unopened for
        'storage_chat_msgs' => 'Csevegésenként megtartott üzenetek', // Messages kept per chat
        'storage_gif_history' => 'GIF-előzmények',             // GIF history
        'storage_gif_searches' => 'Megtartott GIF-keresések',   // GIF searches kept
        'storage_emoji_days' => 'Legutóbbi emodzsik időtartama', // Recent emojis span
        'storage_embeds' => 'Hivatkozás-előnézetek',          // Link previews
        'storage_avatars' => 'Mások profilképei',              // Profile photos of others
        'storage_my_pfps' => 'Régi profilképeim',              // My old profile photos
        'storage_chats' => 'Csevegések',                        // Chats
        'storage_media' => 'Média',                             // Media
        'storage_audio' => 'Hang',                               // Audio
        'storage_size' => 'Méret',                              // Size
        'storage_date' => 'Dátum',                              // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 nap',                                   // 1 day
        'step_week' => '1 hét',                                 // 1 week
        'step_month' => '1 hónap',                              // 1 month
        'step_months' => '{n} hónap',                           // {n} {month.N@n}
        'step_days' => '{n} nap',                                // {n} {day.N@n}
        'step_year' => '1 év',                                  // 1 year
        'step_never' => 'Soha',                                  // Never
        'step_all' => 'Összes',                                 // All
        'step_last' => 'Utolsó {n}',                            // Last {n}
        'overlay_position' => 'Átfedés helyzete',              // Overlay position
        'pangram_1' => 'Egy hűtlen vejét fülöncsípő, dühös mexikói úr Wesselényinél mázol Quitóban.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Jó foxim és don Quijote húszwattos lámpánál ülve egy pár bűvös cipőt készít.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Pál fogyó IQ-jú kun exvő, ím dühös a WC bűzért.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Bűzös WC-lé (fogyó IQ-jú exvőpár munka) dühít.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Új, „Exvőd = fél pár” című show közügy Quitóban.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Jámbor célú, öv ügyű ex qwan ki dós főz, puhít.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Zsófi nyáron a hűvös folyóparton ül és xilofonozik, míg jókedvű öccse, a leendő úszó, edzés után Quimby-dzsesszt fütyül egy WC mögött.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Györgyi néni nyolc zsömlét, bodzaszörpöt és Quito térképét viszi lyukas hátizsákjában a tűző napon, míg Alex úr kutyástul, a dzsipkocsiban ülve jó wifit keres az erdőn.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Xavér, a bűvész, Quitóban egy lyukas dzsunka fedélzetén edzi kutyáját, míg Wanda csónakon hoz neki üdítőt, zöldpaprikát és zsíroskenyeret az úszóknak.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'A bölcs ősz Quentin xilofonon játszik, míg hűséges húga ezüst whiskyspoharat visz hintón Győrbe délben.', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Engedélyezed a részletes jelenlétet?', // Allow rich presence?
        'close' => 'Bezárás',                                  // Close
        'your_pin' => 'A PIN-ed',                                // Your PIN
        'frni_label' => 'FRNÍ',                                      // FRNÍ
        'public_pin_label' => 'PIN',                                // PIN
        'private_pin_label' => 'PPIN',                               // PPIN
        'your_pin_warn' => 'A PIN-ed személyes azonosító. Csak megbízható forrásokkal oszd meg.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Megjelenített név',                 // Display Name
        'change_name' => 'Név módosítása',                   // Change Name
        'localsettings' => 'Területi beállítások',           // Locale
        'change_password' => 'Jelszó módosítása',            // Change Password
        'current_password' => 'Jelenlegi jelszó',               // Current Password
        'new_password' => 'Új jelszó',                         // New Password
        'confirm_password' => 'Jelszó megerősítése',         // Confirm Password
        'avatar' => 'Profilkép',                                // Avatar
        'ambiance' => 'Hangulatkép',                            // Ambiance Image
        'upload_avatar' => 'Profilkép feltöltése',            // Upload Avatar
        'upload_ambiance' => 'Hangulatkép feltöltése',        // Upload Ambiance
        'max_size' => 'Legfeljebb 500 KB',                       // Max 500 KB
        'logout' => 'Kijelentkezés',                            // Logout
        'logout_desc' => 'A jelenlegi munkamenet befejezése',   // End your current session
        'save' => 'Mentés',                                     // Save
        'saved' => 'Mentve',                                     // Saved
        'error_name_taken' => 'A név már foglalt',             // Name already taken
        'error_wrong_password' => 'Hibás jelszó',              // Wrong password
        'error_file_too_large' => 'A fájl túl nagy (legfeljebb 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Érvénytelen fájltípus',     // Invalid file type
        'notifications' => 'Értesítések',                     // Notifications
        'global_mute' => 'Általános némítás',               // Global Mute
        'notification_types' => 'Értesítéstípusok',          // Notification Types
        'friend_requests' => 'Barátkérések',                  // Friend Requests
        'muting_settings' => 'Némítási beállítások',       // Muting Settings
        'friend_mute' => 'Barátkérés-értesítések némítása', // Friend request notification mute
        'friend_change_mute' => 'Baráti változások értesítéseinek némítása', // Friend change notification mute
        'message_mute' => 'Üzenetértesítések némítása',   // Message notification mute
        'call_mute' => 'Hívásértesítések némítása',      // Call notification mute
        'friend_changes' => 'Barát elfogadva vagy eltávolítva', // Friend accepted or removed
        'wall_posts' => 'Bejegyzések a falamon',                                      // Posts on my wall
        'wall_replies' => 'Válaszok nekem falakon',                                    // Replies to me on walls
        'wall_mentions' => 'Említések falakon',                                   // Mentions on walls
        'direct_messages' => 'Privát üzenetek',                // Direct Messages
        'server_mentions' => 'Említések',                      // Mentions
        'mention_mute_prompt' => 'Említésértesítések némítása', // Mention notification mute
        'lock_preview' => 'Előnézet a zárképernyőn',        // Lock screen preview
        'lock_full' => 'Feladó és üzenet megjelenítése',    // Show sender and message
        'lock_sender' => 'Csak a feladó megjelenítése',       // Show sender only
        'lock_none' => 'Ne jelenjen meg semmi',                  // Show nothing
        'account_settings' => 'FIÓKBEÁLLÍTÁSOK',             // ACCOUNT SETTINGS
        'current_email' => 'Jelenlegi e-mail-cím',              // Current Electronic Mail
        'friend_request_filtering' => 'Barátkérések szűrése', // Friend Request Filtering
        'filter_everyone' => 'Mindenki',                         // Everyone
        'filter_fof' => 'Csak barátok barátai',                // Only friends of friends
        'dm_permissions' => 'Privát üzenetek engedélyei',     // Direct Message Permissions
        'dm_server_members' => 'Privát üzenetek engedélyezése szervertagoktól', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Privát üzenetek engedélyezése színházi szónokoktól', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Privát üzenetek engedélyezése színházi hallgatóktól', // Allow DMs from Theatre listeners
        'dm_groups' => 'Privát üzenetek engedélyezése csoportoktól', // Allow DMs from groups
        'dm_strangers' => 'Privát üzenetek engedélyezése idegenektől', // Allow DMs from strangers
        'can_be_callen_by' => 'Hangcsevegés engedélyei',       // Voice Chat Permissions
        'vc_server_members' => 'Hangcsevegés engedélyezése szervertagoktól', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Hangcsevegés engedélyezése színházi szónokoktól', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Hangcsevegés engedélyezése színházi hallgatóktól', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Hangcsevegés engedélyezése csoportoktól', // Allow Voice Chats from groups
        'vc_strangers' => 'Hangcsevegés engedélyezése idegenektől', // Allow Voice Chats from strangers
        'wall_permissions' => 'A falamra írhatnak',                                // Writers of My Wall
        'wall_friends' => 'Barátok',                                    // Friends
        'wall_fof' => 'Barátok barátai',                                        // Friends of friends
        'wall_all' => 'Mindenki',                                        // Everyone
        'chat_settings' => 'Csevegés beállításai',           // Chat Settings
        'split_text_prompt' => 'Hosszú üzenetek felosztása',  // Split long messages
        'setting_apperance' => 'Az összes beállítás megjelenítése egy oldalon', // Show all settings on one page
        'junicode_show_prompt' => 'A weboldal talpas változatának használata', // Use the serif version of the website
        'maru_marks' => 'A maru (karika) változatok használata', // Use the maru versions
        'off_set' => 'Időeltolódás',                          // Time offset
        'day_time_saving' => 'Nyári időszámítás',           // Daylight saving time
        'session_management' => 'Munkamenetek kezelése',        // Session Management
        'log_all_out' => 'KIJELENTKEZÉS MINDENHONNAN [ MINDEN MUNKAMENET BEFEJEZÉSE ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Eszközök',                       // Devices
        'this_device' => 'Ez az eszköz',                        // This device
        'log_out_device' => 'Kijelentkezés',                    // Log out
        'devices_empty' => 'Nincsenek aktív eszközök',        // No active devices
        'view_people' => 'Tagok megjelenítése',                // Show members
        'delete_account' => 'Fiók törlése',                   // Delete account
        'node_section' => 'Csomópont',                          // Node
        'node_carry' => 'Szállítás másoknak',                // Carry for others
        'node_cap' => 'Tárhely a szállított csomagoknak',     // Storage for carried packets
        'node_links' => 'Kapcsolatok',                           // Links
        'node_lan' => 'Azonos hálózat',                        // Same network
        'node_radio' => 'Bluetooth és Wi-Fi Direct',            // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Küldési sorrend',                     // Send order
        'node_order_api1' => 'Először API1',                   // API1 first
        'node_order_mesh' => 'Először csomóponttól csomópontig', // Node to node first
        'delete_account_confirm' => 'Árvává teszed ezt a fiókot? A neved, az e-mail-címed és a képeid törlődnek, és nem állíthatók vissza. Az üzeneteid megmaradnak, egy névtelen árvának tulajdonítva. Biztos vagy benne?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'A pronói hálózat kijavított olyan üzeneteket vagy tagokat, amelyeket már láttál.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Javítás most',                        // Correct now
        'prompt_later' => 'Később',                            // Later
    ],

    'groups' => [
        'title' => 'Csoportok',                  // Groups
        'count' => 'Csoportok ({count})',        // Groups ({count})
        'empty' => 'Még nincsenek csoportok',   // No groups yet
        'group_of' => 'Csoport tagjai: {names}', // Group of : {names}
        'create' => 'Add meg a csoport nevét',  // Enter a name for the group
    ],

    'status' => [
        'online' => 'Online',                     // Online
        'away' => 'Távol',                       // Away
        'dnd' => 'Ne zavarj',                     // Do Not Disturb
        'offline' => 'Offline',                   // Offline
        'set_status' => 'Állapot beállítása', // Set Status
    ],

    'notifications' => [
        'title' => 'Értesítések',                             // Notifications
        'empty' => 'Nincsenek értesítések',                   // No notifications
        'friend_request' => '{name} barátkérést küldött neked', // {name} sent you a friend request
        'friend_accept' => 'Mostantól barátok vagytok vele: {name}', // You are now friends with {name}
        'friend_remove' => '{name} eltávolított a barátai közül', // {name} removed you as a friend
        'mention' => '{name} megemlített',                      // {name} mentioned you
        'wall_post' => '{name} írt a faladra',                                       // {name} wrote on your wall
        'wall_reply' => '{name} válaszolt neked egy falon',                                      // {name} replied to you on a wall
        'wall_mention' => '{name} megemlített egy falon',                                    // {name} mentioned you on a wall
        'server_invite' => '{name} meghívott ide: {server}',    // {name} invited you to {server}
        'mark_read' => 'Megjelölés olvasottként',             // Mark as read
        'clear_all' => 'Összes törlése',                      // Clear all
        'as_of' => '{date} szerint',                             // As of {date}
        'channel_messages' => 'Üzenetek',                       // Messages
        'channel_calls' => 'Hívások',                          // Calls
        'channel_service' => 'Háttérkapcsolat',                // Background connection
        'service_text' => 'Értesítések fogadása',            // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'username#1234',                        // username#1234
        'button' => 'Hozzáadás',                               // Add
        'success' => 'Barátkérés elküldve',                  // Friend request sent
        'error_not_found' => 'A felhasználó nem található',  // User not found
        'error_invalid_format' => 'Használd ezt a formátumot: username#1234', // Use format: username#1234
        'error_self' => 'Magadat nem adhatod hozzá',            // Cannot add yourself
        'error_already_friends' => 'Már barátok vagytok',      // Already friends
        'error_pending' => 'A kérés függőben',               // Request pending
        'error_blocked' => 'Letiltva',                           // Blocked
        'error_system' => 'A rendszert nem jelölheted be barátnak', // Cannot friend system
        'error_other' => 'Hm, ez nem jött össze. Ellenőrizd még egyszer, hogy a kis- és nagybetűk, a helyesírás, a szóközök és a számok helyesek-e.', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Beállítások',                   // Settings
        'set_status' => 'Állapot beállítása',         // Set Status
        'view_profile' => 'Profil megtekintése',         // View Profile
        'open_my_profile' => 'Saját profil megnyitása', // Open my profile
    ],

    'recent' => [
        'title' => 'Legutóbbi beszélgetések',     // Recent Conversations
        'empty' => 'Még nincsenek beszélgetések', // No conversations yet
    ],

    'people' => [
        'title' => 'Emberek és szerverek', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Profil megnyitása',                  // Open profile
        'search_from' => 'Üzenetek keresése',                  // Search messages
        'read_all' => 'Összes olvasottnak jelölése',          // Read all
        'silence' => 'Némítás',                               // Silence
        'unsilence' => 'Némítás feloldása',                  // Unsilence
        'pin' => 'Rögzítés',                                  // Pin
        'unpin' => 'Rögzítés feloldása',                     // Unpin
        'close' => 'Bezárás',                                  // Close
        'remove_friend' => 'Barát eltávolítása',             // Remove Friend
        'leave_group' => 'Kilépés a csoportból',              // Leave group
        'remove_from_group' => 'Eltávolítás a csoportból',   // Remove from group
        'set_owner' => 'Tulajdonossá tétel',                   // Make owner
        'set_owner_confirm' => 'Tulajdonossá teszed ezt a személyt? Átadod a tulajdonosi jogaidat.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Eltávolítod ezt a személyt a csoportból?', // Remove this person from the group?
        'block_confirm' => 'Letiltod ezt a felhasználót? Többé nem fogjátok látni egymást.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} hozzáadta: {target}',          // {actor} added {target}
        'member_remove' => '{actor} eltávolította: {target}',  // {actor} removed {target}
        'member_leave' => '{actor} kilépett',                   // {actor} left
        'member_join' => '{actor} csatlakozott',                 // {actor} joined
        'call' => '{actor} hívást indított, amely {duration} ideig tartott', // {actor} started a call that lasted {duration}
        'call_missed' => 'Nem fogadtál hívást tőle: {actor}', // You missed a call from {actor}
        'group_rename' => '{actor} elnevezte a csoportot: „{name}”', // {actor} named the group « {name} »
        'group_icon' => '{actor} megváltoztatta a csoport ikonját', // {actor} changed the group icon
        'group_create' => '{actor} létrehozta a csoportot',     // {actor} created the group
        'owner_change' => '{target} lett az új tulajdonos',     // {target} is now the owner
        'friend' => '{actor} és {target} mostantól barátok',  // {actor} and {target} are now friends
        'like' => '{actor} {n} üzenetet kedvelt',               // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'EMODZSIK KERESÉSE…',      // SEARCH EMOJIS...
        'not_found' => 'NEM TALÁLHATÓ EMODZSI', // NO EMOJIS FOUND
        'recents' => 'LEGUTÓBBI EMODZSIK',       // RECENT EMOJIS
        'smileys' => 'SMILEYK ÉS ÉRZELMEK',     // SMILEYS AND EMOTION
        'people' => 'EMBEREK ÉS TEST',           // PEOPLE AND BODY
        'animals' => 'ÁLLATOK ÉS TERMÉSZET',   // ANIMALS AND NATURE
        'food' => 'ÉTEL ÉS ITAL',               // FOOD AND DRINK
        'activities' => 'TEVÉKENYSÉGEK',        // ACTIVITIES
        'travel' => 'UTAZÁS ÉS HELYEK',         // TRAVEL & PLACES
        'objects' => 'TÁRGYAK',                  // OBJECTS
        'symbols' => 'SZIMBÓLUMOK',              // SYMBOLS
        'flags' => 'ZÁSZLÓK',                   // FLAGS
        'custom' => 'EGYÉNI',                    // CUSTOM
        'user' => 'AZ EMODZSIID',                 // YOUR EMOJIS
        'tabs_emojis' => 'EMODZSIK',              // EMOJIS
        'tabs_gifs' => 'GIF-EK',                  // GIFS
    ],

    'gif' => [
        'tab_history' => 'ELŐZMÉNYEK',                  // HISTORY
        'tab_liked' => 'KEDVELT',                         // LIKED
        'tab_tenor' => 'GIF-EK',                          // GIFS
        'search' => 'GIF-EK KERESÉSE…',                // SEARCH GIFS...
        'loading' => 'Betöltés…',                     // Loading...
        'error' => 'Nem sikerült betölteni a GIF-eket', // Could not load GIFs
        'empty' => 'Még nincs itt semmi',                // Nothing here yet
        'powered_by' => 'A KLIPY szolgáltatása',        // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Kép igazítása',                           // Adjust image
        'apply' => 'Alkalmaz',                                   // Apply
        'cancel' => 'Mégse',                                    // Cancel
        'reset' => 'Alaphelyzetbe állítás',                   // Reset
        'zoom' => 'Nagyítás',                                  // Zoom
        'trim' => 'Vágás',                                     // Trim
        'processing' => 'Feldolgozás…',                       // Processing…
        'drag_hint' => 'Húzd az áthelyezéshez · görgess a nagyításhoz', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Bezárás',                   // Close
        'download' => 'Letöltés',               // Download
        'open_original' => 'Eredeti megnyitása', // Open original
    ],

    'image' => [
        'change' => 'Módosítás',      // Change
        'view' => 'Megtekintés',        // View
        'revert' => 'Visszaállítás',  // Revert
        'uploading' => 'Feltöltés…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Nincs jogosultság',                // Unauthorised
        'invalid_pin' => 'Érvénytelen PIN',                  // Invalid PIN
        'user_not_found' => 'A felhasználó nem található', // User not found
        'talk_not_found' => 'A beszélgetés nem található', // Talk not found
        'invalid_talk' => 'Érvénytelen beszélgetés',       // Invalid talk
        'access_denied' => 'A hozzáférés megtagadva',       // Access denied
    ],

    'rules' => [
        'quote' => [
            '1' => '„…”', // ‘…’
            '2' => '»…«',   // “…”
        ],
        'apostrophe' => '’', // ’
    ],
];
