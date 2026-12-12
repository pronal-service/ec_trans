<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'de',
    ],

    'nav' => [
        'home' => 'Start',                       // Home
        'dms' => 'Direktnachrichten',            // Direct Messages
        'groups' => 'Gruppen',                   // Groups
        'servers' => 'Server',                   // Servers
        'theatres' => 'Theater',                 // Theatres
        'settings' => 'Einstellungen',           // Settings
        'notifications' => 'Benachrichtigungen', // Notifications
    ],

    'auth' => [
        'login_title' => 'ANMELDEN',                             // LOG-IN
        'enlist_title' => 'REGISTRIEREN',                        // EN-LIST
        'email_placeholder' => 'E-Mail',                         // Electronic Mail
        'password_placeholder' => 'Passwort',                    // Password
        'password_confirm_placeholder' => 'Passwort bestätigen', // Confirm Password
        'name_placeholder' => 'Anzeigename',                     // Display Name
        'login_button' => 'Eintreten',                           // Enter
        'enlist_button' => 'Konto erstellen',                    // Create Account
        'link_to_enlist' => 'Konto erstellen',                   // Create account
        'link_to_login' => 'Bereits ein Konto vorhanden',        // Already have account
        'error_fill_fields' => 'Bitte alle Felder ausfüllen',   // Fill all fields
        'error_invalid_credentials' => 'Ungültige Zugangsdaten', // Invalid credentials
        'error_too_many' => 'Zu viele Versuche. Bitte warten Sie einige Minuten und versuchen Sie es erneut.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Der Name muss 2-32 Zeichen lang sein', // Name must be 2-32 characters
        'error_invalid_email' => 'Ungültiges E-Mail-Format',    // Invalid email format
        'error_password_length' => 'Das Passwort muss mindestens 8 Zeichen lang sein', // Password must be at least 8 characters
        'error_password_mismatch' => 'Die Passwörter stimmen nicht überein', // Passwords do not match
        'error_email_exists' => 'E-Mail bereits registriert',    // Email already registered
        'error_email_banned' => 'Diese E-Mail ist gesperrt.',    // This mail is banned.
        'link_to_forgot' => 'Ich habe mein Passwort vergessen',  // I forgot my password
        'download_client' => 'Pronoclient für Windows herunterladen', // Download pronal client for Windows
        'download_client_android' => 'Pronalen Client für Android herunterladen', // Download pronal client for Android
        'open_in_client' => 'Im Client öffnen',                 // Open in client
        'forgot_title' => 'ZURÜCKSETZEN',                       // RE-SET
        'forgot_instruction' => 'Geben Sie Ihre E-Mail an. Wenn sie registriert ist, wird ein Link zum Zurücksetzen an sie versendet.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Link zum Zurücksetzen senden',      // Send resetting link
        'forgot_sent' => 'Wenn diese E-Mail registriert ist, ist ein Link zum Zurücksetzen unterwegs. Sehen Sie in Ihrem Posteingang nach.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Die Nachricht konnte gerade nicht versendet werden. Versuchen Sie es später erneut.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Zurück zur Anmeldung',              // Back to log-in
        'reset_title' => 'NEUES PASSWORT',                       // NEW PASS-WORD
        'reset_button' => 'Speichern & anmelden',                // Save & Log-in
        'reset_invalid' => 'Dieser Link zum Zurücksetzen ist ungültig oder abgelaufen.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — Passwort zurücksetzen', // Prono — pass-word reset
        'reset_mail_intro' => 'Jemand hat das Zurücksetzen des Passworts für dieses Pronokonto angefordert.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Neues Passwort festlegen',          // Set a new pass-word
        'reset_mail_ignore' => 'Wenn Sie das nicht waren, ignorieren Sie diese Nachricht. Antworten Sie nicht auf diese Nachricht.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'E-Mail oder P.I.-Nr.',      // Electronic Mail or P.I.-№
        'error_not_verified' => 'Sie haben sich noch nicht zum ersten Mal angemeldet. Öffnen Sie die Nachricht, die wir Ihnen gesendet haben.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Dieses Konto ist gesperrt.',  // This account is locked.
        'enlist_check_mail' => 'Konto erstellt. Eine Nachricht mit Ihrer P.I.-Nr. und einem einmaligen Zugangscode ist unterwegs. Öffnen Sie sie, um sich zum ersten Mal anzumelden.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'ERSTE ANMELDUNG',                     // FIRST ENTRY
        'verify_instruction' => 'Geben Sie Ihre P.I.-Nr. und den vierstelligen Code aus der Nachricht ein.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-Nr.',                  // P.I.-№
        'verify_code_placeholder' => 'Vierstelliger Code',       // Four-letter code
        'verify_button' => 'Eintreten',                          // Enter
        'verify_invalid_link' => 'Dieser Anmeldelink ist ungültig oder abgelaufen.', // This entry link is void or has expired.
        'verify_burnt' => 'Gesperrt.',                           // Banned.
        'verify_mail_subject' => 'Prono — Ihre P.I.-Nr. und Ihr Zugangscode', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Willkommen. Hier sind die Schlüssel zu Ihrem neuen Pronokonto.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'Ihre P.I.-Nr.',              // Your P.I.-№
        'verify_mail_code_label' => 'Ihr einmaliger Zugangscode', // Your one-time entry code
        'verify_mail_cta' => 'Zum ersten Mal anmelden',          // Enter for the first time
        'verify_mail_warn' => 'Geben Sie beide auf der Anmeldeseite genau wieder. Ein falscher Anschlag zerstört das Konto und sperrt die E-Mail. Antworten Sie nicht auf diese Nachricht.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Willkommen, {name}',                      // Welcome, {name}
        'subtitle' => 'Wählen Sie ein Gespräch in der Seitenleiste aus oder beginnen Sie ein neues.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => '{Freund.N.NOM@friends}',                     // Friends
        'count' => '{Freund.N.NOM@friends} ({count})',           // Friends ({count})
        'empty' => 'Noch keine Freunde',                         // No friends yet
        'add_button' => '{Freund.N.ACC@target} hinzufügen',     // Add Friend
        'status_friends' => '{Freund.N.NOM@pair}',            // Friends
        'status_pending' => 'Ausstehend',                        // Pending
        'status_declined' => 'Abgelehnt',                        // Declined
        'status_blocked' => 'Blockiert',                         // Blocked
        'request_pending' => 'Anfrage ausstehend',               // Request Pending
        'accept' => 'Annehmen',                                  // Accept
        'decline' => 'Ablehnen',                                 // Decline
        'retract' => 'Zurückziehen',                            // Retract
        'retract_confirm' => 'Diese Freundschaftsanfrage zurückziehen? Sie wird widerrufen.', // Retract this friend request? It will be withdrawn.
        'all' => 'Alle',                                         // All
        'incoming' => 'Eingehende Freundschaftsanfrage',         // Incoming Friend Request
        'outgoing' => 'Ausgehende Freundschaftsanfrage',         // Outgoing Friend Request
        'empty_all' => 'Ein Langschiff braucht eine Mannschaft.', // A longship needs a crew.
        'empty_online' => 'In der Halle ist alles still.',       // All is quiet in the hall.
        'empty_pending' => 'Der Rabe Prono hat nichts zu überbringen.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Ihre Tür ist niemandem verschlossen.', // Your door is barred to no one.
        'gather_crew' => 'Eine Mannschaft versammeln',           // Gather a crew
        'error_no_request' => 'Keine ausstehende Anfrage, die Sie annehmen können', // No pending request for you to accept
        'error_not_yours' => 'Nicht Ihre ausstehende Anfrage',   // Not your pending request
        'send_message' => 'Nachricht senden',                    // Send Message
        'ignore' => 'Ignorieren',                                // Ignore
    ],

    'dms' => [
        'title' => 'Direktnachrichten',                         // Direct Messages
        'empty' => 'Fügen Sie Freunde hinzu, um zu schreiben', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Server',                                     // Servers
        'count' => 'Server ({count})',                           // Servers ({count})
        'empty' => 'Treten Sie einem Server bei oder erstellen Sie einen', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Theater',                                    // Theatres
        'count' => 'Theater ({count})',                          // Theatres ({count})
        'empty' => 'Keine Theater',                              // No theatres
        'role_speaker' => 'SPRECHER',                            // SPEAKER
        'role_listener' => 'ZUHÖRER',                           // LISTENER
        'create' => 'Theater erstellen',                         // Create Theatre
        'name_placeholder' => 'Theatername',                     // Theatre name
        'add' => 'Zuhörer hinzufügen',                         // Add listener
        'settings' => 'Theatereinstellungen',                    // Theatre settings
        'leave' => 'Theater verlassen',                          // Leave theatre
        'leave_confirm' => 'Dieses Theater verlassen?',          // Leave this theatre?
        'rename_prompt' => 'Neuer Theatername',                  // New theatre name
        'broadcast_placeholder' => 'An das Theater senden...',   // Broadcast to the theatre...
        'send' => 'Übertragen',                                 // Transmit
        'no_friends_to_add' => 'Keine {Freund.N.ACC@friends} zum Hinzufügen', // No friends to add
        'promote' => '{zu.ADP.DEF@target} {SPRECHER.N.DAT@target} machen', // Make SPEAKER
        'demote' => '{zu.ADP.DEF@target} {ZUHÖRER.N.DAT@target} machen', // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Abbrechen',    // Cancel
        'yes' => 'Ja',              // Yes
        'no' => 'Nein',             // No
        'confirm' => 'Bestätigen', // Confirm
    ],

    'call' => [
        'start' => 'Anrufen',                                    // Call
        'incoming' => 'Anruf von {name}',                        // Call from {name}
        'accept' => 'Annehmen',                                  // Accept
        'decline' => 'Ablehnen',                                 // Decline
        'calling' => 'Wird angerufen…',                        // Calling…
        'connecting' => 'Verbindung wird hergestellt…',        // Connecting…
        'failed' => 'Verbindung fehlgeschlagen (Relay)',         // Could not connect (relay)
        'in_call' => 'Im Gespräch',                             // In call
        'mute' => 'Stummschalten',                               // Mute
        'unmute' => 'Stummschaltung aufheben',                   // Unmute
        'hang_up' => 'Auflegen',                                 // Hang up
        'unavailable' => '{Benutzer.N.NOM@peer} ist offline',    // User is offline
        'busy' => '{Benutzer.N.NOM@peer} ist beschäftigt',      // User is busy
        'declined' => 'Anruf abgelehnt',                         // Call declined
        'ended' => 'Anruf beendet',                              // Call ended
        'mic_denied' => 'Mikrofonzugriff verweigert',            // Microphone access denied
        'ringing' => 'Klingelt',                                 // Ringing
        'call_starter' => 'AS',                                  // CS
        'group_incoming' => 'Gruppenanruf in {group}',           // Group call in {group}
        'quality_good' => 'Die Verbindung liegt bei {ms} ms, sie ist gut', // Connection is {ms} ms, it's good
        'quality_fair' => 'Die Verbindung liegt bei {ms} ms, sie ist mittelmäßig', // Connection is {ms} ms, it's fair
        'quality_poor' => 'Die Verbindung liegt bei {ms} ms, sie ist schwach', // Connection is {ms} ms, it's poor
        'quality_bad' => 'Die Verbindung liegt bei {ms} ms, sie ist schlecht', // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon',                         // Microphone
        'menu_speaker' => 'Lautsprecher',                        // Speaker
        'menu_noise' => 'Rauschunterdrückung',                  // Noise suppression
        'menu_echo' => 'Echounterdrückung',                     // Echo cancellation
        'menu_gain' => 'Automatische Verstärkung',              // Auto gain
        'menu_ptt' => 'Zum Sprechen drücken',                   // Push to talk
        'menu_sensitivity' => 'Eingangsempfindlichkeit',         // Input sensitivity
        'menu_call_code' => 'Anrufcode',                         // Call code
        'cap_screens' => 'Bildschirme',                          // Screens
        'cap_programs' => 'Programme',                           // Programs
    ],

    'activity' => [
        'heading' => 'Jetzt aktiv', // Now active
        'elapsed' => 'vergangen',   // elapsed
        'left' => 'übrig',         // left
        'paused' => 'Pausiert.',    // Paused.
        'playing' => 'Spielt',      // Playing
        'streaming' => 'Streamt',   // Streaming
        'listening' => 'Hört',     // Listening
        'watching' => 'Schaut',     // Watching
        'competing' => 'Tritt an',  // Competing
        'listening_to' => 'Hört',
        'competing_in' => 'Tritt an in',
    ],

    'chat' => [
        'input_placeholder' => 'Nachricht schreiben...',         // Type a message...
        'filelarge' => 'Datei Nr. {n} ist zu groß und kann nicht hochgeladen werden.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Anhang konnte nicht geladen werden', // Attachment could not be loaded
        'previewuploadattachment' => 'Wird hochgeladen {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Sie sind {ZUHÖRER.N.NOM@you}',    // You are a LISTENER
        'edited' => '(bearbeitet)',                              // (edited)
        'untrusten_media' => 'Nicht vertrauenswürdige Medien — zum Laden klicken', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Sind Sie sicher? Dadurch werden die Medien direkt von der Quelle geladen, die Ihre IP-Adresse sehen wird.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'schreibt...',                            // is typing...
        'are_typing' => 'schreiben...',                          // are typing...
        'replying_to' => 'Antwort an',                           // Replying to
        'like' => 'Gefällt mir',                                // Like
        'paste_too_long_as_file' => 'Diese Nachricht ist zu lang für den Chat. Möchten Sie sie stattdessen als Datei senden?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Antworten',                                  // Reply
        'edit' => 'Bearbeiten',                                  // Edit
        'delete' => 'Löschen',                                  // Delete
        'copy' => 'Kopieren',                                    // Copy
        'copy_raw' => 'Rohtext kopieren',                        // Copy raw
        'remove_like' => '„Gefällt mir“-Angabe entfernen',  // Remove like
        'remove_likes' => '„Gefällt mir“-Angaben entfernen', // Remove likes
        'cut' => 'Ausschneiden',                                 // Cut
        'paste' => 'Einfügen',                                  // Paste
        'copy_image' => 'Bild kopieren',                         // Copy image
        'copy_frame' => 'Einzelbild kopieren',
        'copy_link' => 'Link kopieren',
        'open' => 'Öffnen',
        'star' => 'Zu „Gefällt mir“ hinzufügen',
        'unstar' => 'Aus „Gefällt mir“ entfernen',
        'copied' => 'Kopiert',                                   // Copied
        'morethan10items' => 'Sie können nicht mehr als 10 Dateien einbetten!', // You can not embed more than 10 files !
        'editing_message' => 'Nachricht bearbeiten',             // Editing Message
        'editing_with_attachment_error' => 'Beim Bearbeiten können keine Anhänge hinzugefügt werden', // Attachments cannot be added while editing
        'overlayupload' => 'Lassen Sie los, um die Datei einzubetten', // Stop dragging to embed the file
        'unknown' => 'Unbekannt',                                // Unknown
        'said' => 'sagte',                                       // said
        'reply_said' => '{actor} sagte :',                       // {actor} said :
        'reply_media' => '{kind} von {actor} gesendet um {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => 'Anhang von {actor} gesendet um {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Originalnachricht nicht verfügbar', // Original message unavailable
        'reply_far' => 'Zu weit oben im Chat. Klicken Sie, um dorthin zu gelangen.', // Too far up the chat. Click to go there.
        'media_image' => 'Bild',                                 // image
        'media_video' => 'Video',                                // video
        'media_audio' => 'Audio',                                // audio
        'media_file' => 'Datei',                                 // file
        'download' => 'Klicken Sie, um die hochgeladene Datei herunterzuladen', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {Datei.N@n} @ {size} KB',          // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Gruppe erstellen',                    // Create Group
        'add_to_group' => 'Zur Gruppe hinzufügen',              // Add to Group
        'likes' => 'Gefällt-mir-Angaben',                       // Likes
        'new_message_scroll_klick' => '{n} neue {Nachricht.N@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Anhang @ {time}',                 // Attachment @ {time}
        'no_likes' => 'Keine mit „Gefällt mir“ markierten Nachrichten', // No liked messages
        'group_settings' => 'Gruppeneinstellungen',              // Group Settings
        'leave_group' => 'Gruppe verlassen',                     // Leave Group
        'leave_confirm' => 'Diese Gruppe verlassen?',            // Leave this group?
        'go_to_latest' => 'Klicken, um zum neuesten Chat zurückzukehren', // Click to go back to Latest chat
        'empty' => 'Noch keine Nachrichten. Schreiben Sie etwas, um zu beginnen.', // No messages yet. Say something to get started.
        'start_dm' => 'Dies ist der Anfang Ihres Direktnachrichtenverlaufs mit {name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Willkommen am Anfang der Gruppe {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Willkommen am Anfang des Kanals {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Nachrichten konnten nicht geladen werden. Klicken Sie, um es erneut zu versuchen.', // Could not load messages. Click to retry.
        'send_failed' => 'Nachricht konnte nicht gesendet werden. Halten Sie gedrückt, um es erneut zu versuchen.', // Failed to send message. Hold to retry.
        'resend' => 'Nachricht erneut senden',                   // Resend message
        'send_refused' => 'Ihre Nachricht konnte nicht zugestellt werden, weil Sie keinen Server mit {der.DET.DAT@peer} {Empfänger.N@peer} teilen oder Direktnachrichten auf Ihrem gemeinsamen Server deaktiviert haben, {der.DET.NOM@peer} {Empfänger.N@peer} Direktnachrichten nur von Freunden annimmt oder Sie {von.ADP.DEF@peer} {Empfänger.N@peer} blockiert wurden.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Sie senden Nachrichten zu schnell!', // You're sending messages too quickly!
        'send_too_long' => 'Bitte kürzen Sie Ihre Nachricht. Aus Rücksicht auf andere haben wir die Grenze auf {n} {Zeichen.N@n} festgelegt.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Suchen',                                     // Search
        'dm_with' => 'Direktnachrichten mit {name} durchsuchen', // Search DM with {name}
        'in' => 'In {name} suchen',                              // Search in {name}
        'filter_from' => 'von',                                  // from
        'filter_mentions' => 'erwähnt',                         // mentions
        'filter_has' => 'enthält',                              // has
        'answer_user' => 'Benutzer',                             // user
        'answer_has' => 'Link, Einbettung oder Datei',           // link, embed or file
        'has_link' => 'Link',                                    // link
        'has_embed' => 'Einbettung',                             // embed
        'has_file' => 'Datei',                                   // file
        'has_video' => 'Video',                                  // video
        'has_image' => 'Bild',                                   // image
        'has_sound' => 'Ton',                                    // sound
        'header_options' => 'Suchoptionen',                      // Search Options
        'header_from' => 'Von Benutzer',                         // From User
        'header_mentions' => 'Erwähnt Benutzer',                // Mentions User
        'header_has' => 'Nachricht enthält',                    // Message Contains
        'header_history' => 'Verlauf',                           // History
        'clear_history' => 'Suchverlauf löschen',               // Clear Search History
        'no_results' => 'Wir haben weit und breit gesucht. Leider wurden keine Ergebnisse gefunden.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Mist, uns ist die Lupe heruntergefallen. Äh… können Sie noch einmal suchen?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Profildetails',                           // Profile details
        'pin_label' => 'PIN: {pin}',                            // PIN: {pin}
        'message_button' => 'Nachricht',                        // Message
        'block_button' => 'Blockieren',                         // Block
        'unblock_button' => 'Blockierung aufheben',             // Unblock
        'block_confirm' => 'Diesen Benutzer blockieren?',       // Block this user?
        'shared_friends' => 'Gemeinsame {Freund.N.NOM@shared}', // Shared Friends
        'shared_servers' => 'Gemeinsame Server',                // Shared Servers
        'shared_theatres' => 'Gemeinsame Theater',              // Shared Theatres
        'no_shared_friends' => 'Keine gemeinsamen Freunde',     // No shared friends
        'no_shared_servers' => 'Keine gemeinsamen Server',      // No shared servers
        'no_shared_theatres' => 'Keine gemeinsamen Theater',    // No shared theatres
    ],

    'settings' => [
        'title' => 'Einstellungen',                              // Settings
        'account_section' => 'Konto & Sicherheit',               // Account & Security
        'session_section' => 'Sitzung',                          // Session
        'images_section' => 'Bilder',                            // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Beschreibung',                         // Description
        'description_placeholder' => 'Schreiben Sie etwas über sich…', // Write something about yourself…
        'description_preview' => 'Vorschau',                     // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Freundesliste',                     // Friend list
        'preview_speaker' => '{Theatersprecher.N@you}',          // Theatre speaker
        'preview_chat' => 'Chatnachricht',                       // Chat message
        'language' => 'Sprache',                                 // Language
        'lang_auto' => 'Automatisch',                            // Automatic
        'seperator' => 'Trennzahl',
        'sex' => 'Geschlecht',
        'sex_female' => 'W',
        'sex_male' => 'M',
        'dm' => 'Dunkelmodus',                                   // Dark Mode
        'appearance' => 'Darstellung',                           // Appearance
        'theme' => 'Design',                                     // Theme
        'theme_light' => 'Hell',                                 // Light
        'theme_dark' => 'Dunkel',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Benutzerdefiniert',                   // Custom
        'fonts_reading' => 'Schriftarten & Lesen',               // Fonts & reading
        'font_size' => 'Schriftgröße',                         // Font size
        'message_spacing' => 'Nachrichtenabstand',               // Message spacing
        'line_height' => 'Zeilenhöhe',                          // Line height
        'letter_spacing' => 'Buchstabenabstand',                 // Letter spacing
        'chat_group' => 'Chat',                                  // Chat
        'emoji_convert' => 'Text in Emojis umwandeln',           // Convert text to emoji
        'v31np_down' => '.v31np nach unten öffnen',             // Open .v31np downwards
        'show_blocked' => 'Blockierte Nachrichten anzeigen',     // Show blocked messages
        'storage' => 'Speicher',                                 // Storage
        'storage_device' => 'Der Prono belegt {p} dieses Geräts',   // Prono uses {p} of this device
        'storage_videos' => 'Videos',                            // Videos
        'storage_photos' => 'Fotos',                             // Photos
        'storage_files' => 'Dateien',                            // Files
        'storage_packs' => 'Pakete',                             // Packs
        'storage_pfps' => 'Profilfotos',                         // Profile photos
        'storage_gifs' => 'GIFs & Emojis',                       // GIFs & emojis
        'storage_mesh' => 'Mesh-Weitergabe',                     // Mesh carry
        'storage_messages' => 'Nachrichten',                     // Messages
        'storage_other' => 'Sonstiges',                          // Other
        'storage_autodelete' => 'Zwischengespeicherte Medien automatisch löschen', // Auto-delete cached media
        'storage_direct' => 'Direkt',                            // Direct
        'storage_groups' => 'Gruppen',                           // Groups
        'storage_servers' => 'Server',                           // Servers
        'storage_cap' => 'Maximale Cachegröße',                // Maximum cache size
        'storage_on_device' => 'Auf diesem Gerät',              // On this device
        'storage_chat_days' => 'Frist zum Entfernen ungeöffneter Chats', // Drop chats unopened for
        'storage_chat_msgs' => 'Behaltene Nachrichten pro Chat', // Messages kept per chat
        'storage_gif_history' => 'GIF-Verlauf',                  // GIF history
        'storage_gif_searches' => 'Behaltene GIF-Suchen',        // GIF searches kept
        'storage_emoji_days' => 'Zeitraum für zuletzt verwendete Emojis', // Recent emojis span
        'storage_embeds' => 'Linkvorschauen',                    // Link previews
        'storage_avatars' => 'Profilfotos anderer',              // Profile photos of others
        'storage_my_pfps' => 'Meine alten Profilfotos',          // My old profile photos
        'storage_chats' => 'Chats',                              // Chats
        'storage_media' => 'Medien',                             // Media
        'storage_audio' => 'Audio',                              // Audio
        'storage_size' => 'Größe',                             // Size
        'storage_date' => 'Datum',                               // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 Tag',                                   // 1 day
        'step_week' => '1 Woche',                                // 1 week
        'step_month' => '1 Monat',                               // 1 month
        'step_months' => '{n} {Monat.N@n}',                      // {n} {month.N@n}
        'step_days' => '{n} {Tag.N@n}',                          // {n} {day.N@n}
        'step_year' => '1 Jahr',                                 // 1 year
        'step_never' => 'Nie',                                   // Never
        'step_all' => 'Alle',                                    // All
        'step_last' => '{letzt.ADJ@n} {n}',                      // Last {n}
        'overlay_position' => 'Position des Overlays',           // Overlay position
        'pangram_1' => 'Victor jagt zwölf Boxkämpfer quer über den großen Sylter Deich.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Falsches Üben von Xylophonmusik quält jeden größeren Zwerg.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Zwölf laxe Typen qualmen verdächtig süße Objekte.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Typisch fiese Kater würden Vögel bloß zum Jux quälen.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Jörg bäckt quasi zwei Haxenfüße vom Wildpony.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Vatis Schoßhund jagt zwölf Boxkämpfer quer über Sylt.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Schweißgequält vom öden Text zürnt Typograf Jakob.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Polyfon zwitschernd aßen Mäxchens Vögel Rüben, Joghurt und Quark.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Vom Ödipuskomplex maßlos gequält, übt Wilfried zyklisches Jodeln.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Die heiße Zypernsonne quälte Max und Victoria ja böse auf dem Weg bis zur Küste.', // Mr. Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Rich Presence erlauben?',            // Allow rich presence?
        'close' => 'Schließen',                                 // Close
        'your_pin' => 'Ihr PIN',                                 // Your PIN
        'your_pin_warn' => 'Ihr PIN ist eine private Kennung. Teilen Sie ihn nur mit vertrauenswürdigen Quellen.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Anzeigename',                         // Display Name
        'change_name' => 'Namen ändern',                        // Change Name
        'localsettings' => 'Gebietsschema',                      // Locale
        'change_password' => 'Passwort ändern',                 // Change Password
        'current_password' => 'Aktuelles Passwort',              // Current Password
        'new_password' => 'Neues Passwort',                      // New Password
        'confirm_password' => 'Passwort bestätigen',            // Confirm Password
        'avatar' => 'Avatar',                                    // Avatar
        'ambiance' => 'Hintergrundbild',                         // Ambiance Image
        'upload_avatar' => 'Avatar hochladen',                   // Upload Avatar
        'upload_ambiance' => 'Hintergrundbild hochladen',        // Upload Ambiance
        'max_size' => 'Max. 500 KB',                             // Max 500 KB
        'logout' => 'Abmelden',                                  // Logout
        'logout_desc' => 'Ihre aktuelle Sitzung beenden',        // End your current session
        'save' => 'Speichern',                                   // Save
        'saved' => 'Gespeichert',                                // Saved
        'error_name_taken' => 'Name bereits vergeben',           // Name already taken
        'error_wrong_password' => 'Falsches Passwort',           // Wrong password
        'error_file_too_large' => 'Datei zu groß (max. 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Ungültiger Dateityp',          // Invalid file type
        'notifications' => 'Benachrichtigungen',                 // Notifications
        'global_mute' => 'Alles stummschalten',                  // Global Mute
        'notification_types' => 'Benachrichtigungsarten',        // Notification Types
        'friend_requests' => 'Freundschaftsanfragen',            // Friend Requests
        'muting_settings' => 'Stummschaltung',                   // Muting Settings
        'friend_mute' => 'Benachrichtigungen über Freundschaftsanfragen stummschalten', // Friend request notification mute
        'friend_change_mute' => 'Benachrichtigungen über Freundschaftsänderungen stummschalten', // Friend change notification mute
        'message_mute' => 'Nachrichtenbenachrichtigungen stummschalten', // Message notification mute
        'call_mute' => 'Anrufbenachrichtigungen stummschalten',  // Call notification mute
        'friend_changes' => 'Freund angenommen oder entfernt',   // Friend accepted or removed
        'direct_messages' => 'Direktnachrichten',                // Direct Messages
        'server_mentions' => 'Erwähnungen',                     // Mentions
        'mention_mute_prompt' => 'Erwähnungsbenachrichtigungen stummschalten', // Mention notification mute
        'lock_preview' => 'Vorschau auf dem Sperrbildschirm',    // Lock screen preview
        'lock_full' => 'Absender und Nachricht anzeigen',        // Show sender and message
        'lock_sender' => 'Nur Absender anzeigen',                // Show sender only
        'lock_none' => 'Nichts anzeigen',                        // Show nothing
        'account_settings' => 'KONTOEINSTELLUNGEN',              // ACCOUNT SETTINGS
        'current_email' => 'Aktuelle E-Mail',                    // Current Electronic Mail
        'friend_request_filtering' => 'Filterung von Freundschaftsanfragen', // Friend Request Filtering
        'filter_everyone' => 'Alle',                             // Everyone
        'filter_fof' => 'Nur Freunde von {Freund.N.DAT@friends}', // Only friends of friends
        'dm_permissions' => 'Berechtigungen für Direktnachrichten', // Direct Message Permissions
        'dm_server_members' => 'DMs von Servermitgliedern erlauben', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'DMs von Theatersprechern erlauben', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'DMs von Theaterzuhörern erlauben', // Allow DMs from Theatre listeners
        'dm_groups' => 'DMs von Gruppen erlauben',               // Allow DMs from groups
        'dm_strangers' => 'Direktnachrichten von Fremden zulassen', // Allow DMs from strangers
        'can_be_callen_by' => 'Berechtigungen für Sprachchats', // Voice Chat Permissions
        'vc_server_members' => 'Sprachchats von Servermitgliedern zulassen', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Sprachchats von Theater-Sprechern zulassen', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Sprachchats von Theater-Zuhörern zulassen', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Sprachchats von Gruppen zulassen',       // Allow Voice Chats from groups
        'vc_strangers' => 'Sprachchats von Fremden zulassen',    // Allow Voice Chats from strangers
        'chat_settings' => 'Chat-Einstellungen',                 // Chat Settings
        'split_text_prompt' => 'Lange Nachrichten aufteilen',    // Split long messages
        'setting_apperance' => 'Alle Einstellungen auf einer Seite anzeigen', // Show all settings on one page
        'junicode_show_prompt' => 'Serifenversion der Website verwenden', // Use the serif version of the website
        'maru_marks' => 'Die Maru-Versionen verwenden',          // Use the maru versions
        'off_set' => 'Zeitversatz',                              // Time offset
        'day_time_saving' => 'Sommerzeit',                       // Daylight saving time
        'session_management' => 'Sitzungsverwaltung',            // Session Management
        'log_all_out' => 'ALLE ABMELDEN [ ALLE SITZUNGEN BEENDEN ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Geräte',                          // Devices
        'this_device' => 'Dieses Gerät',                        // This device
        'log_out_device' => 'Abmelden',                          // Log out
        'devices_empty' => 'Keine aktiven Geräte',              // No active devices
        'view_people' => 'Mitglieder anzeigen',                  // Show members
        'delete_account' => 'Konto löschen',                    // Delete account
        'node_section' => 'Knoten',                              // Node
        'node_carry' => 'Für andere weitertragen',              // Carry for others
        'node_cap' => 'Speicher für weitergetragene Pakete',    // Storage for carried packets
        'node_links' => 'Verbindungen',                          // Links
        'node_lan' => 'Gleiches Netzwerk',                       // Same network
        'node_radio' => 'Bluetooth und Wi-Fi Direct',            // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Sendereihenfolge',                      // Send order
        'node_order_api1' => 'API1 zuerst',                      // API1 first
        'node_order_mesh' => 'Zuerst von Knoten zu Knoten',      // Node to node first
        'delete_account_confirm' => 'Dieses Konto verwaisen lassen? Ihr Name, Ihre E-Mail und Ihre Bilder werden gelöscht und können nicht wiederhergestellt werden. Ihre Nachrichten bleiben erhalten, {ein.DET.DAT@you} anonymen {Waise.N.DAT@you} zugeordnet. Sind Sie sicher?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Das pronale Netzwerk hat Nachrichten oder Mitglieder korrigiert, die Sie bereits gesehen haben.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Jetzt korrigieren',                     // Correct now
        'prompt_later' => 'Später',                             // Later
    ],

    'groups' => [
        'title' => 'Gruppen',                                    // Groups
        'count' => 'Gruppen ({count})',                          // Groups ({count})
        'empty' => 'Noch keine Gruppen',                         // No groups yet
        'group_of' => 'Gruppe von: {names}',                     // Group of : {names}
        'create' => 'Geben Sie einen Namen für die Gruppe ein', // Enter a name for the group
    ],

    'status' => [
        'online' => 'Online',               // Online
        'away' => 'Abwesend',               // Away
        'dnd' => 'Nicht stören',           // Do Not Disturb
        'offline' => 'Offline',             // Offline
        'set_status' => 'Status festlegen', // Set Status
    ],

    'notifications' => [
        'title' => 'Benachrichtigungen',                         // Notifications
        'empty' => 'Keine Benachrichtigungen',                   // No notifications
        'friend_request' => '{name} hat Ihnen eine Freundschaftsanfrage gesendet', // {name} sent you a friend request
        'friend_accept' => 'Sie sind jetzt mit {name} befreundet', // You are now friends with {name}
        'friend_remove' => '{name} hat Sie als {Freund.N.ACC@you} entfernt', // {name} removed you as a friend
        'mention' => '{name} hat Sie erwähnt',                  // {name} mentioned you
        'server_invite' => '{name} hat Sie zu {server} eingeladen', // {name} invited you to {server}
        'mark_read' => 'Als gelesen markieren',                  // Mark as read
        'clear_all' => 'Alle löschen',                          // Clear all
        'as_of' => 'Stand {date}',                               // As of {date}
        'channel_messages' => 'Nachrichten',                     // Messages
        'channel_calls' => 'Anrufe',                             // Calls
        'channel_service' => 'Hintergrundverbindung',            // Background connection
        'service_text' => 'Empfang von Benachrichtigungen',      // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'benutzername#1234',                    // username#1234
        'button' => 'Hinzufügen',                               // Add
        'success' => 'Freundschaftsanfrage gesendet',            // Friend request sent
        'error_not_found' => 'Benutzer nicht gefunden',          // User not found
        'error_invalid_format' => 'Format verwenden: benutzername#1234', // Use format: username#1234
        'error_self' => 'Sie können sich nicht selbst hinzufügen', // Cannot add yourself
        'error_already_friends' => 'Bereits befreundet',         // Already friends
        'error_pending' => 'Anfrage ausstehend',                 // Request pending
        'error_blocked' => 'Blockiert',                          // Blocked
        'error_system' => 'Sie können das System nicht als Freund hinzufügen', // Cannot friend system
        'error_other' => 'Hm, das hat nicht geklappt. Prüfen Sie noch einmal, ob Groß- und Kleinschreibung, Rechtschreibung, alle Leerzeichen und Zahlen stimmen.', // Hm, didn't work. Double check that the capitalization, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Einstellungen',       // Settings
        'set_status' => 'Status festlegen',  // Set Status
        'view_profile' => 'Profil anzeigen', // View Profile
        'open_my_profile' => 'Mein Profil öffnen',
    ],

    'recent' => [
        'title' => 'Letzte Gespräche',     // Recent Conversations
        'empty' => 'Noch keine Gespräche', // No conversations yet
    ],

    'people' => [
        'title' => 'Personen & Server', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Profil öffnen',                      // Open profile
        'search_from' => 'Nachrichten durchsuchen',
        'read_all' => 'Alle lesen',                              // Read all
        'silence' => 'Stummschalten',                            // Silence
        'unsilence' => 'Stummschaltung aufheben',                // Unsilence
        'pin' => 'Anheften',                                     // Pin
        'unpin' => 'Lösen',                                     // Unpin
        'close' => 'Schließen',                                 // Close
        'remove_friend' => '{Freund.N.ACC@target} entfernen',    // Remove Friend
        'leave_group' => 'Gruppe verlassen',                     // Leave group
        'remove_from_group' => 'Aus Gruppe entfernen',           // Remove from group
        'set_owner' => '{zu.ADP.DEF@target} {Eigentümer.N.DAT@target} machen', // Make owner
        'set_owner_confirm' => 'Diese Person {zu.ADP.DEF.LOW@target} {Eigentümer.N.DAT@target} machen? Sie geben Ihre Eigentümerrechte ab.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Diese Person aus der Gruppe entfernen?', // Remove this person from the group?
        'block_confirm' => '{dieser.DET.ACC@target} {Benutzer.N.ACC@target} blockieren? Sie sehen sich gegenseitig nicht mehr.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} hat {target} hinzugefügt',     // {actor} added {target}
        'member_remove' => '{actor} hat {target} entfernt',      // {actor} removed {target}
        'member_leave' => '{actor} hat die Gruppe verlassen',    // {actor} left
        'member_join' => '{actor} ist beigetreten',              // {actor} joined
        'call' => '{actor} hat einen Anruf gestartet, der {duration} dauerte', // {actor} started a call that lasted {duration}
        'call_missed' => 'Sie haben einen Anruf von {actor} verpasst', // You missed a call from {actor}
        'group_rename' => '{actor} hat die Gruppe « {name} » genannt', // {actor} named the group « {name} »
        'group_icon' => '{actor} hat das Gruppensymbol geändert', // {actor} changed the group icon
        'group_create' => '{actor} hat die Gruppe erstellt',     // {actor} created the group
        'owner_change' => '{target} ist jetzt {der.DET.NOM@target} {Eigentümer.N.NOM@target}', // {target} is now the owner
        'friend' => '{actor} und {target} sind jetzt befreundet', // {actor} and {target} are now friends
        'like' => '{actor} hat {n} {Nachricht.N@n} mit „Gefällt mir“ markiert', // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'EMOJIS SUCHEN...',           // SEARCH EMOJIS...
        'not_found' => 'KEINE EMOJIS GEFUNDEN',   // NO EMOJIS FOUND
        'recents' => 'ZULETZT VERWENDETE EMOJIS', // RECENT EMOJIS
        'smileys' => 'SMILEYS UND EMOTIONEN',     // SMILEYS AND EMOTION
        'people' => 'MENSCHEN UND KÖRPER',       // PEOPLE AND BODY
        'animals' => 'TIERE UND NATUR',           // ANIMALS AND NATURE
        'food' => 'ESSEN UND TRINKEN',            // FOOD AND DRINK
        'activities' => 'AKTIVITÄTEN',           // ACTIVITIES
        'travel' => 'REISEN & ORTE',              // TRAVEL & PLACES
        'objects' => 'OBJEKTE',                   // OBJECTS
        'symbols' => 'SYMBOLE',                   // SYMBOLS
        'flags' => 'FLAGGEN',                     // FLAGS
        'custom' => 'BENUTZERDEFINIERT',          // CUSTOM
        'user' => 'IHRE EMOJIS',                  // YOUR EMOJIS
        'tabs_emojis' => 'EMOJIS',                // EMOJIS
        'tabs_gifs' => 'GIFS',                    // GIFS
    ],

    'gif' => [
        'tab_history' => 'VERLAUF',                     // HISTORY
        'tab_liked' => 'GEFÄLLT MIR',                  // LIKED
        'tab_tenor' => 'GIFS',                          // GIFS
        'search' => 'GIFS SUCHEN...',                   // SEARCH GIFS...
        'loading' => 'Wird geladen...',                 // Loading...
        'error' => 'GIFs konnten nicht geladen werden', // Could not load GIFs
        'empty' => 'Hier ist noch nichts',              // Nothing here yet
        'powered_by' => 'Bereitgestellt von KLIPY',     // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Bild anpassen',                              // Adjust image
        'apply' => 'Anwenden',                                   // Apply
        'cancel' => 'Abbrechen',                                 // Cancel
        'reset' => 'Zurücksetzen',                              // Reset
        'zoom' => 'Zoom',                                        // Zoom
        'trim' => 'Zuschneiden',                                 // Trim
        'processing' => 'Wird verarbeitet…',                   // Processing…
        'drag_hint' => 'Ziehen zum Verschieben · Scrollen zum Zoomen', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Schließen',               // Close
        'download' => 'Herunterladen',         // Download
        'open_original' => 'Original öffnen', // Open original
    ],

    'image' => [
        'change' => 'Ändern',                // Change
        'view' => 'Ansehen',                  // View
        'revert' => 'Zurücksetzen',          // Revert
        'uploading' => 'Wird hochgeladen…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Nicht autorisiert',          // Unauthorized
        'invalid_pin' => 'Ungültiger PIN',             // Invalid PIN
        'user_not_found' => 'Benutzer nicht gefunden',  // User not found
        'talk_not_found' => 'Gespräch nicht gefunden', // Talk not found
        'invalid_talk' => 'Ungültiges Gespräch',      // Invalid talk
        'access_denied' => 'Zugriff verweigert',        // Access denied
    ],

    'de' => [
        'choice' => [
            'foermlich' => 'Förmlich',
            'locker' => 'Locker',
        ],
        'app_label' => 'Anredeform',
    ],

    'prono' => [
        'locker' => [
            'welcome.subtitle' => 'Wähle ein Gespräch in der Seitenleiste aus oder beginne ein neues.',
            'friends.empty_blocked' => 'Deine Tür ist niemandem verschlossen.',
            'friends.error_no_request' => 'Keine ausstehende Anfrage, die du annehmen kannst',
            'friends.error_not_yours' => 'Nicht deine ausstehende Anfrage',
            'dms.empty' => 'Füge Freunde hinzu, um zu schreiben',
            'servers.empty' => 'Tritt einem Server bei oder erstelle einen',
            'chat.listener_notice' => 'Du bist {ZUHÖRER.N.NOM@you}',
            'chat.untrusten_media_confirm' => 'Bist du sicher? Dadurch werden die Medien direkt von der Quelle geladen, die deine IP-Adresse sehen wird.',
            'chat.paste_too_long_as_file' => 'Diese Nachricht ist zu lang für den Chat. Möchtest du sie stattdessen als Datei senden?',
            'chat.morethan10items' => 'Du kannst nicht mehr als 10 Dateien einbetten!',
            'chat.overlayupload' => 'Lass los, um die Datei einzubetten',
            'chat.reply_far' => 'Zu weit oben im Chat. Klicke, um dorthin zu gelangen.',
            'chat.download' => 'Klicke, um die hochgeladene Datei herunterzuladen',
            'chat.empty' => 'Noch keine Nachrichten. Schreibe etwas, um zu beginnen.',
            'chat.start_dm' => 'Dies ist der Anfang deines Direktnachrichtenverlaufs mit {name}.',
            'chat.load_failed' => 'Nachrichten konnten nicht geladen werden. Klicke, um es erneut zu versuchen.',
            'chat.send_failed' => 'Nachricht konnte nicht gesendet werden. Halte gedrückt, um es erneut zu versuchen.',
            'chat.send_refused' => 'Deine Nachricht konnte nicht zugestellt werden, weil du keinen Server mit {der.DET.DAT@peer} {Empfänger.N@peer} teilst oder Direktnachrichten auf deinem gemeinsamen Server deaktiviert hast, {der.DET.NOM@peer} {Empfänger.N@peer} Direktnachrichten nur von Freunden annimmt oder du {von.ADP.DEF@peer} {Empfänger.N@peer} blockiert wurdest.',
            'chat.send_rate_limited' => 'Du sendest Nachrichten zu schnell!',
            'chat.send_too_long' => 'Bitte kürze deine Nachricht. Aus Rücksicht auf andere haben wir die Grenze auf {n} {Zeichen.N@n} festgelegt.',
            'search.error' => 'Mist, uns ist die Lupe heruntergefallen. Äh… kannst du noch einmal suchen?',
            'settings.description_placeholder' => 'Schreibe etwas über dich…',
            'settings.your_pin' => 'Dein PIN',
            'settings.your_pin_warn' => 'Dein PIN ist eine private Kennung. Teile ihn nur mit vertrauenswürdigen Quellen.',
            'settings.logout_desc' => 'Deine aktuelle Sitzung beenden',
            'settings.delete_account_confirm' => 'Dieses Konto verwaisen lassen? Dein Name, deine E-Mail und deine Bilder werden gelöscht und können nicht wiederhergestellt werden. Deine Nachrichten bleiben erhalten, {ein.DET.DAT@you} anonymen {Waise.N.DAT@you} zugeordnet. Bist du sicher?',
            'mesh.prompt_text' => 'Das pronale Netzwerk hat Nachrichten oder Mitglieder korrigiert, die du bereits gesehen hast.',
            'groups.create' => 'Gib einen Namen für die Gruppe ein',
            'notifications.friend_request' => '{name} hat dir eine Freundschaftsanfrage gesendet',
            'notifications.friend_accept' => 'Du bist jetzt mit {name} befreundet',
            'notifications.friend_remove' => '{name} hat dich als {Freund.N.ACC@you} entfernt',
            'notifications.mention' => '{name} hat dich erwähnt',
            'notifications.server_invite' => '{name} hat dich zu {server} eingeladen',
            'add_friend.error_self' => 'Du kannst dich nicht selbst hinzufügen',
            'add_friend.error_system' => 'Du kannst das System nicht als Freund hinzufügen',
            'add_friend.error_other' => 'Hm, das hat nicht geklappt. Prüfe noch einmal, ob Groß- und Kleinschreibung, Rechtschreibung, alle Leerzeichen und Zahlen stimmen.',
            'action_menu.set_owner_confirm' => 'Diese Person {zu.ADP.DEF.LOW@target} {Eigentümer.N.DAT@target} machen? Du gibst deine Eigentümerrechte ab.',
            'action_menu.block_confirm' => '{dieser.DET.ACC@target} {Benutzer.N.ACC@target} blockieren? Ihr seht euch gegenseitig nicht mehr.',
            'system.call_missed' => 'Du hast einen Anruf von {actor} verpasst',
            'emoji.user' => 'DEINE EMOJIS',
        ],
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n = 1',    // n = 1
        'PL' => '',         // 
        'quote' => [
            '1' => '„…“',
            '2' => '‚…‘',
        ],
        'apostrophe' => '’',
    ],

    'forms' => [
        'Datei.N.SG' => 'Datei', // (not in base English)
        'Datei.N.PL' => 'Dateien', // (not in base English)
        'Zeichen.N.SG' => 'Zeichen', // (not in base English)
        'Zeichen.N.PL' => 'Zeichen', // (not in base English)
        'Nachricht.N.SG' => 'Nachricht', // (not in base English)
        'Nachricht.N.PL' => 'Nachrichten', // (not in base English)
        'Monat.N.SG' => 'Monat', // (not in base English)
        'Monat.N.PL' => 'Monate', // (not in base English)
        'Tag.N.SG' => 'Tag', // (not in base English)
        'Tag.N.PL' => 'Tage', // (not in base English)
        'letzt.ADJ.SG' => 'Letztes', // (not in base English)
        'letzt.ADJ.PL' => 'Letzte', // (not in base English)
        'Freund.N.ACC.MASC.SG' => 'Freund', // (not in base English)
        'Freund.N.ACC.FEM.SG' => 'Freundin', // (not in base English)
        'zu.ADP.DEF.MASC.SG' => 'Zum', // (not in base English)
        'zu.ADP.DEF.FEM.SG' => 'Zur', // (not in base English)
        'zu.ADP.DEF.LOW.MASC.SG' => 'zum', // (not in base English)
        'zu.ADP.DEF.LOW.FEM.SG' => 'zur', // (not in base English)
        'SPRECHER.N.DAT.MASC.SG' => 'SPRECHER', // (not in base English)
        'SPRECHER.N.DAT.FEM.SG' => 'SPRECHERIN', // (not in base English)
        'ZUHÖRER.N.DAT.MASC.SG' => 'ZUHÖRER', // (not in base English)
        'ZUHÖRER.N.DAT.FEM.SG' => 'ZUHÖRERIN', // (not in base English)
        'ZUHÖRER.N.NOM.MASC.SG' => 'ZUHÖRER', // (not in base English)
        'ZUHÖRER.N.NOM.FEM.SG' => 'ZUHÖRERIN', // (not in base English)
        'Benutzer.N.NOM.MASC.SG' => 'Benutzer', // (not in base English)
        'Benutzer.N.NOM.FEM.SG' => 'Benutzerin', // (not in base English)
        'Benutzer.N.ACC.MASC.SG' => 'Benutzer', // (not in base English)
        'Benutzer.N.ACC.FEM.SG' => 'Benutzerin', // (not in base English)
        'dieser.DET.ACC.MASC.SG' => 'Diesen', // (not in base English)
        'dieser.DET.ACC.FEM.SG' => 'Diese', // (not in base English)
        'Empfänger.N.MASC.SG' => 'Empfänger', // (not in base English)
        'Empfänger.N.FEM.SG' => 'Empfängerin', // (not in base English)
        'der.DET.DAT.MASC.SG' => 'dem', // (not in base English)
        'der.DET.DAT.FEM.SG' => 'der', // (not in base English)
        'der.DET.NOM.MASC.SG' => 'der', // (not in base English)
        'der.DET.NOM.FEM.SG' => 'die', // (not in base English)
        'von.ADP.DEF.MASC.SG' => 'vom', // (not in base English)
        'von.ADP.DEF.FEM.SG' => 'von der', // (not in base English)
        'ein.DET.DAT.MASC.SG' => 'einem', // (not in base English)
        'ein.DET.DAT.FEM.SG' => 'einer', // (not in base English)
        'Waise.N.DAT.MASC.SG' => 'Waisen', // (not in base English)
        'Waise.N.DAT.FEM.SG' => 'Waise', // (not in base English)
        'Eigentümer.N.DAT.MASC.SG' => 'Eigentümer', // (not in base English)
        'Eigentümer.N.DAT.FEM.SG' => 'Eigentümerin', // (not in base English)
        'Eigentümer.N.NOM.MASC.SG' => 'Eigentümer', // (not in base English)
        'Eigentümer.N.NOM.FEM.SG' => 'Eigentümerin', // (not in base English)
        'Freund.N.NOM.MASC.PL' => 'Freunde', // (not in base English)
        'Freund.N.NOM.FEM.PL' => 'Freundinnen', // (not in base English)
        'Freund.N.ACC.MASC.PL' => 'Freunde', // (not in base English)
        'Freund.N.ACC.FEM.PL' => 'Freundinnen', // (not in base English)
        'Freund.N.DAT.MASC.PL' => 'Freunden', // (not in base English)
        'Freund.N.DAT.FEM.PL' => 'Freundinnen', // (not in base English)
        'Theatersprecher.N.MASC.SG' => 'Theatersprecher', // (not in base English)
        'Theatersprecher.N.FEM.SG' => 'Theatersprecherin', // (not in base English)
    ],
];
