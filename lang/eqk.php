<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'eq',
    ],

    'nav' => [
        'home' => 'Mínațș',                      // Home
        'dms' => 'E alùz níh naíkríbas',        // Direct Messages
        'groups' => 'Mírmíțas',                  // Groups
        'servers' => 'Dùrínașas',                // Servers
        'theatres' => 'Tiíatùras',                // Theatres
        'settings' => 'Bímíțífas',              // Settings
        'notifications' => 'Nočțùmafísmíțas', // Notifications
    ],

    'auth' => [
        'login_title' => 'EGÍHMÍȚ',                           // LOG-IN
        'enlist_title' => 'KRÍBESMÍȚ',                        // EN-LIST
        'email_placeholder' => 'E.‑kríbnga',                  // Electronic Mail
        'password_placeholder' => 'Číkík',                    // Password
        'password_confirm_placeholder' => 'Bíič uq’číkík', // Confirm Password
        'name_placeholder' => 'NÍ',                             // Display Name
        'login_button' => 'Egíh',                               // Enter
        'enlist_button' => 'Ípmùk íün̈ ak̈aünt',          // Create Account
        'link_to_enlist' => 'Ípmùk íün̈ ak̈aünt',         // Create account
        'link_to_login' => 'Íün̈ ak̈aünt e rík síùík.', // Already have account
        'error_fill_fields' => 'Șùr alùz hírșas',           // Fill all fields
        'error_invalid_credentials' => 'Níh íümílksen alsùfrímas', // Invalid credentials
        'error_too_many' => 'E mílks țitanga. Gùtíteh fùeč íüín íùsamíin̈äs fùżù țitaunamíț.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Íülíntù nadn̈í brí íne 2‑32 kífčík̈äs', // Name must be 2-32 characters
        'error_invalid_email' => 'Níh íümílksa E.‑kríbnga fílsùndí', // Invalid email format
        'error_password_length' => 'Uù’číkík orahan̈í nadn̈í brí 8 kífčík̈äs', // Password must be at least 8 characters
        'error_password_mismatch' => 'Číkíkas aín níh',     // Passwords do not match
        'error_email_exists' => 'E.‑kríbnga an gùkríbeín', // Email already registered
        'error_email_banned' => 'Hírù E.‑kríbnga gùmùínänín', // This mail is banned.
        'link_to_forgot' => 'Pșíelalaíní Bzuù číkík',    // I forgot my password
        'download_client' => 'Baíbúoč uk klaínt Prona úír Windows', // Download pronal client for Windows
        'download_client_android' => 'Baíbúoč uk klaínt Prona úír Android', // Download pronal client for Android
        'open_in_client' => 'Tučasa e klaínt',                 // Open in client
        'forgot_title' => 'PȘPÍRTÍMÍȚ',                     // RE-SET
        'forgot_instruction' => 'Kríb Buztn E.‑kríbnga — aușn̈ín țùra e an kríbenga ùínaț íün̈ línk úír pșpírtímíț brí kùm̈ín țùre.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Síünù uk línk Pșpírtímíța', // Send resetting link
        'forgot_sent' => 'Aușn̈ín țùra E.‑kríbnga e an kríbenga ùínaț íün̈ línk brí kùm̈ín , ič e Buztn Alșíș̈.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Uk kríbnga kùnt brí síünùnga níh , țita e alíùsa.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Kùm̈ínun̈a uù egíhmíț',      // Back to log-in
        'reset_title' => 'SÍNTÙ ČÍKÍK',                     // NEW PASS-WORD
        'reset_button' => 'Baíbíz & egíh',                    // Save & Log-in
        'reset_invalid' => 'Hírù Pșpírtímíțù línk síùík níh ka rík kípabíz níh.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — pșpírtímíț uùtí číkík', // Prono — pass-word reset
        'reset_mail_intro' => 'Úslíùba íilelaíní úír pșpírtí uq’číkík úír Hírùm Pronùm ak̈aünt.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Bímíțíf íün̈ Síntín číkík', // Set a new pass-word
        'reset_mail_ignore' => 'Aușn̈ín hír bríní Taùík níh ùínaț bísùgín’iía Hírù kríbnga níh.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'E.‑kríbnga ka P.I.‑№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Taùík gùegíhín úír uk țita 1-n níh — tučasa uq kríbnga ús bríní síünùnga Tae.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Hírù ak̈aünt gùúlfíngaín', // This account is locked.
        'enlist_check_mail' => 'Ak̈aünt bríní ípmùknga. Íün̈ kríbnga gíhíaríù , ús sníú Buztn : ⸄ P.I.‑№ & íün̈ Egíhmíțù kod ⸅ úír íün̈ 1‑ù‑țitín Egíhín kod. Tučasa țùra úír egíh úír uk țita 1‑n.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => '1‑N EGÍHMÍȚ',                    // FIRST ENTRY
        'verify_instruction' => 'Rare Buztn : ⸄ P.I.‑№ & uk kod 4‑kífčík̈a ⸅ uùtí kríbnga.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.‑№',                // P.I.-№
        'verify_code_placeholder' => '4‑kífčík̈ù kod',    // Four-letter code
        'verify_button' => 'Egíh',                              // Enter
        'verify_invalid_link' => 'Hírù Egíhmíțù línk síùík níh ka rík kípabíz níh', // This entry link is void or has expired.
        'verify_burnt' => 'Gùmùínän̈gaín',                // Banned.
        'verify_mail_subject' => 'Prono — Buztn : ⸄ P.I.‑№ & Egíhmíțù kod ⸅.', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Gùtíteh. Hír uk alsùfrímas úír Buztn Síntù Pronù ak̈aünt.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'Buztn P.I.‑№',           // Your P.I.-№
        'verify_mail_code_label' => 'Buztn 1‑ù‑țítù kod úír egíhmíț', // Your one-time entry code
        'verify_mail_cta' => 'Egíh úír uk țita 1‑n',       // Enter for the first time
        'verify_mail_warn' => 'Tačínt kríb ínín une’ștíf uùtí egíhmíț — íün̈ țita , ús níh íümílksa , mùínäníù uk ak̈aünt u‑míra úlfí uk E.‑kríbnga. Sùgínun̈a Hírù kríbnga níh.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Gùtíteh {name}',                        // Welcome, {name}
        'subtitle' => 'Bunenma íün̈ iídsùgín baùspr uk enamt ka pștí íün̈.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'P.I.‑№ : {pin}',                   // PIN: {pin}
    ],

    'friends' => [
        'title' => 'Dùrínäs',                                // Friends
        'count' => 'Dùrínäs ({count})',                      // Friends ({count})
        'empty' => 'Níe dùrínäs fùțùz',                   // No friends yet
        'add_button' => 'Mílksfas șís dùrínäs',           // Add Friend
        'status_friends' => 'Dùrínäs',                       // Friends
        'status_pending' => 'E fùečmíț',                     // Pending
        'status_declined' => 'Gùfùúbúngaín',                // Declined
        'status_blocked' => 'Gùmùínän̈gaín',              // Blocked
        'request_pending' => 'Fșínoč e fùečmíț',          // Request Pending
        'accept' => 'Íü',                                      // Accept
        'decline' => 'Brí dùrína níh',                       // Decline
        'retract' => 'Síș̈íun̈a',                           // Retract
        'retract_confirm' => 'Síș̈íun̈a Hírù fșínoč úír dùrínamíț ? Uk fșínoč brí síș̈íun̈anga.', // Retract this friend request? It will be withdrawn.
        'all' => 'Alùz',                                        // All
        'incoming' => 'Kùm̈íníù fșínoč úír dùrínamíț', // Incoming Friend Request
        'outgoing' => 'Angíhíù fșínoč úír dùrínamíț', // Outgoing Friend Request
        'empty_all' => 'Íün̈en longșip nadn̈í íün̈ dùra.', // A longship needs a crew.
        'empty_online' => 'Níe koían e une’bùunstrmíin̈a.', // All is quiet in the hall.
        'empty_pending' => 'Nočțùm̈an prono gbrù nùa úír sníúmíț.', // Prono the raven has nothing to carry.
        'empty_blocked' => '{Brí.PRO.POSS.2@you} kalaí gùúlfíngaín úír nínúù.', // Your door is barred to no one.
        'gather_crew' => 'Naímíțíf íün̈ dùra',           // Gather a crew
        'error_no_request' => 'Níe fșínoč e fùečmíț ús kùtn íü', // No pending request for you to accept
        'error_not_yours' => 'Hír {Brí.PRO.POSS.2@you} fșínoč e fùečmíț níh', // Not your pending request
        'send_message' => 'Síünù naíkríb',                  // Send Message
        'ignore' => 'Sùgínun̈a níh',                         // Ignore
    ],

    'dms' => [
        'title' => 'EAN̈',                                      // Direct Messages
        'empty' => 'Mílksfas șís dùrínäs úír pștí uk naíkríbmíț', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Dùrínașas',                               // Servers
        'count' => 'Dùrínașas ({count})',                     // Servers ({count})
        'empty' => 'Mír uù’dùrínaș ka ípmùk íün̈ dùrínaș', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Tiíatùras',                                // Theatres
        'count' => 'Tiíatùras ({count})',                      // Theatres ({count})
        'empty' => 'Níe tiíatùras',                           // No theatres
        'role_speaker' => 'SÙGÍNMAN',                          // SPEAKER
        'role_listener' => 'OČÍMAN',                           // LISTENER
        'create' => 'Ípmùk íün̈ tiíatùr',                // Create Theatre
        'name_placeholder' => 'Íülíntù uùtí tiíatùr',    // Theatre name
        'add' => 'Mílksfas íün̈/e očíman',                // Add listener
        'settings' => 'Bímíțífas uùtí tiíatùr',          // Theatre settings
        'leave' => 'Gíhan uùtí’tiíatùr',                  // Leave theatre
        'leave_confirm' => 'Gíhan uùtí tiíatùr Híra ?',  // Leave this theatre?
        'rename_prompt' => 'Síntù Tiíatùrù íülíntù',   // New theatre name
        'broadcast_placeholder' => 'Sùgíníar e une tiíatùr ...', // Broadcast to the theatre...
        'send' => 'Alsíünù',                                 // Transmit
        'no_friends_to_add' => 'Níe dùrínäs úír mílksfas', // No friends to add
        'promote' => 'Ípmùk SÙGÍNMAN',                       // Make SPEAKER
        'demote' => 'Ípmùk OČÍMAN',                          // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Bítí',  // Cancel
        'yes' => 'Íü',      // Yes
        'no' => 'Ne',          // No
        'confirm' => 'Bíič', // Confirm
    ],

    'connection' => [
        'connecting' => 'Serețú...',                           // Connecting...
        'offline' => 'Alserețú bígrían̈ga ka kípabíz níh.', // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Čípgín',                                  // Call
        'incoming' => 'Čípgín uùtí {name}',                 // Call from {name}
        'accept' => 'Íüs',                                    // Accept
        'decline' => 'Fùúbú',                                 // Decline
        'calling' => 'Čípgíníù…',                         // Calling…
        'connecting' => 'Serețú…',                           // Connecting…
        'failed' => 'Kùnt serețú níh ( alsíünù )',     // Could not connect (relay)
        'in_call' => 'Uù’čípgín',                          // In call
        'mute' => 'Enra',                                        // Mute
        'unmute' => 'Enraùn̈a',                                // Unmute
        'hang_up' => 'Gíhan uùtí’čípgín',                // Hang up
        'unavailable' => 'Kípaman aldarbízmení',              // User is offline
        'busy' => 'Kípaman rùmíaríù',                       // User is busy
        'declined' => 'Čípgín gùfùúbúngaín',             // Call declined
        'ended' => 'Čípgín gùbífùngaín',                  // Call ended
        'mic_denied' => 'Egíh uù’mikrofon̈ gùíüfasín níh', // Microphone access denied
        'ringing' => 'Giḯaríù',                              // Ringing
        'call_starter' => 'PČ',                                 // CS
        'group_incoming' => 'Mírmíțù čípgín e {group}',   // Group call in {group}
        'quality_good' => 'Uk serețú {ms} ms , țùra asgațș', // Connection is {ms} ms, it's good
        'quality_fair' => 'Uk serețú {ms} ms , țùra dírmhan̈í', // Connection is {ms} ms, it's fair
        'quality_poor' => 'Uk serețú {ms} ms , țùra maí', // Connection is {ms} ms, it's poor
        'quality_bad' => 'Uk serețú {ms} ms , țùra maímaí', // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon̈',                       // Microphone
        'menu_speaker' => 'Koíanmíțífíili',                 // Speaker
        'menu_noise' => 'Enrafasmíț uùtí ko',                // Noise suppression
        'menu_echo' => 'Enramíț uùtí eko',                   // Echo cancellation
        'menu_gain' => 'Físínt geíin',                        // Auto gain
        'menu_ptt' => 'Brčo úír sùgín',                     // Push to talk
        'menu_sensitivity' => 'Leúùl̈ úír sùgínfasmíț', // Input sensitivity
        'menu_call_code' => 'Čípgínù kod',                   // Call code
        'cap_screens' => 'Ekränas',                             // Screens
        'cap_programs' => 'Maíțúčmíțas',                   // Programs
    ],

    'activity' => [
        'heading' => 'E une’rùmän rík',  // Now active
        'elapsed' => 'úír e plígna',        // elapsed
        'left' => 'gùgíhùn̈aín',          // left
        'paused' => 'Bítíní.',              // Paused.
        'playing' => 'Plígníù',             // Playing
        'streaming' => 'Síünùmíțíù',   // Streaming
        'listening' => 'Očií̈aríù',       // Listening
        'watching' => 'Ičíaríù',           // Watching
        'competing' => 'Sníúmíčíù',      // Competing
        'listening_to' => 'Očií̈aríù e',  // Listening to
        'competing_in' => 'Sníúmíčíù e', // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Kríb íün̈ naíkríb...',    // Type a message...
        'filelarge' => 'Alkarí № {n} Mílks‑íëstara — naíbúoč țùra kùnt níh.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Alagon̈ga baíbúoč kùnt níh', // Attachment could not be loaded
        'previewuploadattachment' => 'Naíbúoín {percentage} %', // Up-loading {percentage} %
        'listener_notice' => '{Brí.PRO.2@you} OČÍMAN',       // You are a LISTENER
        'edited' => '( albríní )',                           // (edited)
        'untrusten_media' => 'Nżúù kírín̈ga níh — brčo híre , úír ičíar', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Krčaùítn ? Hír brí baíbúoč uk nżúù naírazínt baùspr uq’tùg , ús brí ič {Brí.PRO.POSS.2@you} IP adres̈.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'kríbíaríù...',                       // is typing...
        'are_typing' => 'kríbíarín...',                       // are typing...
        'replying_to' => 'Sùgínun̈aíù uù',                 // Replying to
        'like' => 'Ríüaka',                                   // Like
        'paste_too_long_as_file' => 'Hírù naíkríb Mílks‑tak úír uk čet , iilíanùítn úír síünù țùra ečír líùba íün̈ alkarí ?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Sùgínun̈a',                               // Reply
        'edit' => 'Albrí',                                      // Edit
        'delete' => 'Naù',                                      // Delete
        'copy' => 'Kopií̈',                                    // Copy
        'copy_raw' => 'Rare níe fílsùndífa',                 // Copy raw
        'remove_like' => 'Naù uk ríüaka',                     // Remove like
        'remove_likes' => 'Naù șís ríüakäs',               // Remove likes
        'cut' => 'Noí',                                         // Cut
        'paste' => 'Maíagon',                                   // Paste
        'copy_image' => 'Kopií̈ uq’nżúù',                 // Copy image
        'copy_frame' => 'Kopií̈ Ríkù ‘čík̈a',
        'copy_link' => 'Kopií̈ uq’línk',
        'open' => 'Tučasa',
        'star' => 'Uù ríüakaș',
        'unstar' => 'Naù uùtí ríüakaș',
        'copied' => 'Gùkopií̈ngaín',                         // Copied
        'morethan10items' => 'Kùtn baíraznga mílks iík 10‑em alkarías níh !', // You can not embed more than 10 files !
        'editing_message' => 'Albrí uq’naíkríb',            // Editing Message
        'editing_with_attachment_error' => 'Alagon̈gas brí mílksfasnga kùnt níh kesí albrímíț', // Attachments cannot be added while editing
        'overlayupload' => 'Bítí uk fețumíț úír baíraznga uk alkarí', // Stop dragging to embed the file
        'unknown' => 'Gùnočțùmngaín níh',                  // Unknown
        'said' => 'gùsùgínín',                               // said
        'reply_said' => '{actor} gùsùgínín :',             // {actor} said :
        'reply_media' => '{kind} gùsíünùngaín čí {actor} e {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => 'Alagon̈ga gùsíünùngaín čí {actor} e {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Uk naíkríb Pștímíșta rík kípabíz níh', // Original message unavailable
        'reply_far' => 'Mílks‑čípùí e uștara une’čet. Brčo híre , úír gíh țùre.', // Too far up the chat. Click to go there.
        'media_image' => 'nżúù',                              // image
        'media_video' => 'úidío',                              // video
        'media_audio' => 'koían',                               // audio
        'media_file' => 'alkarí',                               // file
        'download' => 'Brčo híre , úír baíbúoč uk alkarí ús bríní naíbúočnga', // Click to Down-load the Up-loaded file
        'v31np_count' => '{alkarí.N@n} @ {size} KB',            // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Ípmùk íün̈ mírmíț',          // Create Group
        'add_to_group' => 'Mílksfas uù’mírmíț',           // Add to Group
        'likes' => 'Ríüakùns naíkríbas',                   // Likes
        'new_message_scroll_klick' => '{naíkríb.ADJ@n}',       // {n} new {message.N@n}
        'liked_attachment' => 'Alagon̈ga @ {time}',             // Attachment @ {time}
        'no_likes' => 'Níe Ríüakem naíkríbas',             // No liked messages
        'group_settings' => 'Bímíțífas uùtí mírmíț',    // Group Settings
        'leave_group' => 'Gíhan uùtí’mírmíț',            // Leave Group
        'leave_confirm' => 'Gíhan uùtí mírmíț Híra ?',  // Leave this group?
        'go_to_latest' => 'Brčo híre , úír kùm̈ínun̈a uù’naíkríb Síntmílksa', // Click to go back to Latest chat
        'empty' => 'Níe naíkríbas. Sùgín nùalíùba úír pștí.', // No messages yet. Say something to get started.
        'start_dm' => 'Hír uk pștímíț uùtí atrí EAN̈a {Brí.PRO.POSS.2@you} iíd {name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Gùtíteh uù’pștímíț uùtí mírmíț {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Gùtíteh uù’pștímíț uùtí čenl̈ {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Naíkríbas mín̈gafas kùnt níh. Brčo híre , úír țitaun̈a.', // Could not load messages. Click to retry.
        'send_failed' => 'Síünù uk naíkríb kùnt níh. Bíz úír țitaun̈a.', // Failed to send message. Hold to retry.
        'resend' => 'Síünùun̈a uq’naíkríb',              // Resend message
        'send_refused' => '{Brí.PRO.POSS.2@you} naíkríb kùnt brí síünùnga níh úiílù {Brí.PRO.2@you} żomíin̈aùítn íün̈ dùrínaș iíd {un.ART@peer} alșíș̈man níh , ka gùmùínänín EAN̈ e Kíùrù dùrínaș , ka {uk.ART@peer} alșíș̈man alșíș̈íù żaúsaíünínt EAN̈ baùspr ekta dùrínäs , ka {uk.ART@peer} alșíș̈man gùmùínänín {Brí.PRO.2@you}.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => '{Brí.PRO.2@you} síünù̈ítn șís naíkríbas Mílks‑úrnínt !', // You're sending messages too quickly!
        'send_too_long' => 'Gùtíteh daífas {Brí.PRO.POSS.2@you} naíkríb. Nùsík‑Eaík gùbímíțífín uk bígrían e {kífčík̈a.N@n} úír naíič șís raúzùas Antùra.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Pșič',                                     // Search
        'dm_with' => 'Pșič e EAN̈ iíd {name}',               // Search DM with {name}
        'in' => 'Pșič e {name}',                               // Search in {name}
        'filter_from' => 'baùspr',                              // from
        'filter_mentions' => 'úrmíțas',                       // mentions
        'filter_has' => 'gbrù',                                 // has
        'answer_user' => 'kípaman',                             // user
        'answer_has' => 'línk , baíraznga , ka alkarí',   // link, embed or file
        'has_link' => 'línk',                                   // link
        'has_embed' => 'baíraznga',                             // embed
        'has_file' => 'alkarí',                                 // file
        'has_video' => 'úidío',                                // video
        'has_image' => 'nżúù',                                // image
        'has_sound' => 'koían',                                 // sound
        'header_options' => 'Bunenmíțas uùtí pșičmíț',   // Search Options
        'header_from' => 'Baùspr uùtí’kípaman',            // From User
        'header_mentions' => 'Úrmíț uùtí’kípaman',       // Mentions User
        'header_has' => 'Naíkríb gbrù',                       // Message Contains
        'header_history' => 'Atrí',                             // History
        'clear_history' => 'Naù uq’atrí uùtí pșičmíț', // Clear Search History
        'no_results' => 'Nùsík‑Eaík gùpșičín čípùí & íëstara. Núțbùna ; țùra gùmaíaílanuín úuinme-líùba níh.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Oí ! Nùsík‑Eaík gùfísín uq’maítù̈ramíënsíman. Ë… kùtn țitaun̈a uq’pșičmíț ?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Brnítangas uùtí profil̈',              // Profile details
        'pin_label' => 'P.I.‑№ : {pin}',                   // PIN: {pin}
        'message_button' => 'Síünù naíkríb',               // Message
        'block_button' => 'Mùínän',                          // Block
        'unblock_button' => 'Mùínänùn̈a',                  // Unblock
        'block_confirm' => 'Mùínän {Hírù.DET@target} kípaman ?', // Block this user?
        'shared_friends' => 'Kíùrùns dùrínäs',            // Shared Friends
        'shared_servers' => 'Kíùrùns dùrínașas',           // Shared Servers
        'shared_theatres' => 'Kíùrùns tiíatùras',           // Shared Theatres
        'no_shared_friends' => 'Níe Kíùrem dùrínäs',      // No shared friends
        'no_shared_servers' => 'Níe Kíùrem dùrínașas',     // No shared servers
        'no_shared_theatres' => 'Níe Kíùrem tiíatùras',     // No shared theatres
        'pin_limit' => '{Brí.PRO.2@you} rík gùkùm̈ínín uù’bígrían ekta fírnafíngas. Íilíanùítn úír naù uq’fírnafínga Síümílksa , úír fírnafí Hírù naíkríb ?',
        'joined' => 'Teíman ùzan :',
        'friends_since' => 'Dùrínäs ùzan :',
        'go_to_message' => 'Gíh uù’naíkríb',
        'add_comment' => 'Mílksfas íün̈ kom̈ent',
        'post' => 'Maífomat',
    ],

    'settings' => [
        'title' => 'Bímíțífas',                              // Settings
        'account_section' => 'Ak̈aünt & fùțbíz',           // Account & Security
        'session_section' => 'Seș̈ùn̈',                      // Session
        'images_section' => 'Nżúùas',                         // Images
        'profile_section' => 'Profil̈',                         // Profile
        'description' => 'Brnítanga',                           // Description
        'description_placeholder' => 'Kríb nùalíùba fùnș {Brí.PRO.2@you}…', // Write something about yourself…
        'description_preview' => 'Fùțičmíț',                // Preview
        'preview_profile' => 'Profil̈',                         // Profile
        'preview_friend' => 'Maímíțíf ekta dùrínäs',      // Friend list
        'preview_speaker' => 'Sùgínman e une tiíatùr',       // Theatre speaker
        'preview_chat' => 'Četù naíkríb',                    // Chat message
        'language' => 'Ukkíf',                                  // Language
        'dialect' => 'Țùrù ukkíf',
        'lang_auto' => 'Físínt',                               // Automatic
        'seperator' => 'Bímírman',
        'sex' => 'Uk ka ek',
        'sex_female' => 'U',
        'sex_male' => 'E',
        'dm' => 'Úpes‑mod',                                   // Dark Mode
        'appearance' => 'Úanínt ičnga',                       // Appearance
        'theme' => 'Ičnga',                                     // Theme
        'theme_light' => 'Físk',                                // Light
        'theme_dark' => 'Úpes',                                 // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Gùpșgrían̈gaín',                 // Custom
        'fonts_reading' => 'Fontas & baíičmíț',              // Fonts & reading
        'font_size' => 'Șùrmíț uùtí font',                 // Font size
        'message_spacing' => 'Ùzun̈a íne ekta’naíkríbas', // Message spacing
        'line_height' => 'Żaúsanímù uùtí raze',            // Line height
        'letter_spacing' => 'Ùzun̈a íne ekta’kífčík̈äs', // Letter spacing
        'chat_group' => 'Čet',                                  // Chat
        'emoji_convert' => 'Katr uq’naíkríb uù’emożi',   // Convert text to emoji
        'v31np_down' => 'Tučasa uq’.v31np uù kafui',         // Open .v31np downwards
        'show_blocked' => 'Ič șís naíkríbas gùmùínän̈gaín', // Show blocked messages
        'storage' => 'Baíbízș',                               // Storage
        'storage_device' => 'Prono kípaíù {p} uùtí míțífíili Híra', // Prono uses {p} of this device
        'storage_videos' => 'Úidíoas',                         // Videos
        'storage_photos' => 'Nżúùas',                         // Photos
        'storage_files' => 'Alkarías',                          // Files
        'storage_packs' => 'Pekas',                              // Packs
        'storage_pfps' => 'Nżúùčík̈äs',                   // Profile photos
        'storage_gifs' => 'GIFas & emożias',                    // GIFs & emojis
        'storage_mesh' => 'Sníúmíț uùtí híranmíț',      // Mesh carry
        'storage_messages' => 'Naíkríbas',                     // Messages
        'storage_other' => 'Antùrùns brímíțas',             // Other
        'storage_autodelete' => 'Físínt naù șís nżúùas gùbaíbízngaín', // Auto-delete cached media
        'storage_direct' => 'EAN̈',                             // Direct
        'storage_groups' => 'Mírmíțas',                       // Groups
        'storage_servers' => 'Dùrínașas',                     // Servers
        'storage_cap' => 'Mílksmílksa șùrmíț uùtí baíbízș', // Maximum cache size
        'storage_on_device' => 'E Hírù míțífíili',         // On this device
        'storage_chat_days' => 'Naù șís četas gùtučasangaín níh úír', // Drop chats unopened for
        'storage_chat_msgs' => 'Naíkríbas gùbaíbízngaín úír íün̈en čet', // Messages kept per chat
        'storage_gif_history' => 'Atrí ekta GIFas',             // GIF history
        'storage_gif_searches' => 'Pșičmíțas ekta GIFas gùbaíbízngaín', // GIF searches kept
        'storage_emoji_days' => 'Ùz ekta emożias Sínta',      // Recent emojis span
        'storage_embeds' => 'Fùțičmíțas ekta línkas',      // Link previews
        'storage_avatars' => 'Nżúùčík̈äs ekta raúzùas Antùra', // Profile photos of others
        'storage_my_pfps' => '{Brí.PRO.POSS.1@you} Síüùns nżúùčík̈äs', // My old profile photos
        'storage_chats' => 'Četas',                             // Chats
        'storage_media' => 'Nżúùas',                          // Media
        'storage_audio' => 'Koían',                             // Audio
        'storage_size' => 'Șùrmíț',                          // Size
        'storage_date' => 'Maíùsa',                            // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1‑ù gíf',                             // 1 day
        'step_week' => '1‑ù nangíf',                         // 1 week
        'step_month' => '{gùż.N@n}',                           // 1 month
        'step_months' => '{gùż.N@n}',                          // {n} {month.N@n}
        'step_days' => '{gíf.N@n}',                             // {n} {day.N@n}
        'step_year' => '1‑ù íürín',                        // 1 year
        'step_never' => 'Fùfčțeżíük',                      // Never
        'step_all' => 'Alùz',                                   // All
        'step_last' => '{Síntù.SUP@n}',                        // Last {n}
        'overlay_position' => 'Čír uùtí brzčmíț',         // Overlay position
        'pangram_1' => 'Uk ițip Fżoùa Mílksù Dùača ríżùg úílțfasíù uq bùunstr e Bzuù hírș.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Pșgíhman Țuzínt fżoùfasíù șís úras Dùača uùtí bisíklet.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Uk omnstkalț pșùz ríżùg úír uk úfdet uùtí či e une’bí níh.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Uk Żi‑Alúfdet Pșnočțùm̈anas egíhbíz níh e une’tuk uùtí sír.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Uk dalù Țitabíza iín uq’ożfùečman Úpesa e une’egíhș uùtí kur.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Uk pșdírman uùtí číhlet gíhíù e kafui uùtí oż ús noíù uq’fùțbíz.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Uk iídgíhman uùtí skotș kípaíù uq’brùln uùtí čeț e enamt uùtí úżíf une’uzș.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Uk ko Așíbrùlna uùtí ițip fmùdíù uq’mčesgúz une’hírș uùtí żù.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Tùżug uk míúțfa uùtí prodakșín bríní ičbíz e une’ase uùtí algíhe.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Uk búoče uùtí siíu fùțùz gíhíù e uù’angíhș níe dożaż uùtí alkptùrm.', // Mr. Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Kírínùítn Mílksfasnga rùmän ?', // Allow rich presence?
        'close' => 'Úlfí',                                     // Close
        'your_pin' => '{Brí.PRO.POSS.2@you} P.I.‑№',         // Your PIN
        'frni_label' => 'FRNÍ',
        'public_pin_label' => 'EMNÍ',
        'private_pin_label' => 'FMNÍ',
        'your_pin_warn' => '{Brí.PRO.POSS.2@you} P.I.‑№ fùțalùz. Żomíin̈a țùra żaúsaíünínt iíd raúzùas , ús {Brí.PRO.2@you} maígotí.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'NÍ',                                 // Display Name
        'change_name' => 'Albrí uq’íülíntù',             // Change Name
        'localsettings' => 'Ukkíf & čír',                   // Locale
        'change_password' => 'Albrí uq’číkík',             // Change Password
        'current_password' => 'Ríkù číkík',                 // Current Password
        'new_password' => 'Síntù číkík',                    // New Password
        'confirm_password' => 'Bíič uq’číkík',            // Confirm Password
        'avatar' => 'Nżúùčík̈a',                           // Avatar
        'ambiance' => 'Ambiíansù nżúù',                     // Ambiance Image
        'upload_avatar' => 'Naíbúoč uk nżúùčík̈a',      // Upload Avatar
        'upload_ambiance' => 'Naíbúoč íün̈ Ambiíanín nżúù', // Upload Ambiance
        'max_size' => 'Mílksmílksa 500 KB',                    // Max 500 KB
        'logout' => 'Angíh',                                    // Logout
        'logout_desc' => 'Bífù {Brí.PRO.POSS.2@you} Ríkù seș̈ùn̈', // End your current session
        'save' => 'Baíbíz',                                    // Save
        'saved' => 'Gùbaíbízngaín',                          // Saved
        'error_name_taken' => 'Íülíntù e kípaș',          // Name already taken
        'error_wrong_password' => 'Níh Íümílksa číkík',   // Wrong password
        'error_file_too_large' => 'Alkarí Mílks‑íëstara ( mílksmílksa 500 KB )', // File too large (max 500 KB)
        'error_invalid_file' => 'Níh kírín̈ga Alkarù‑asífù', // Invalid file type
        'notifications' => 'Nočțùmafísmíțas',              // Notifications
        'global_mute' => 'Alùz enramíț',                      // Global Mute
        'notification_types' => 'Asífùas ekta nočțùmafísmíțas', // Notification Types
        'friend_requests' => 'Fșínočas úír dùrínamíț',  // Friend Requests
        'muting_settings' => 'Bímíțífas uùtí enramíț',   // Muting Settings
        'friend_mute' => 'Enramíț ekta nočțùmafísmíțas fùnș fșínočas úír dùrínamíț', // Friend request notification mute
        'friend_change_mute' => 'Enramíț ekta nočțùmafísmíțas fùnș albrías úír dùrínäs', // Friend change notification mute
        'message_mute' => 'Enramíț ekta nočțùmafísmíțas fùnș naíkríbas', // Message notification mute
        'call_mute' => 'Enramíț ekta nočțùmafísmíțas fùnș čípgínas', // Call notification mute
        'friend_changes' => 'Dùrína bríní íünga ka naùnga', // Friend accepted or removed
        'wall_posts' => 'Kríbngäs uù ase {Brí.PRO.POSS.1@you}',
        'wall_replies' => 'Sùgínun̈äs {Brí.PRO.DAT.1@you} íün̈em’aseas',
        'wall_mentions' => 'Úrmíțas íün̈em’aseas',
        'direct_messages' => 'EAN̈',                            // Direct Messages
        'server_mentions' => 'Úrmíțas',                       // Mentions
        'mention_mute_prompt' => 'Enramíț ekta nočțùmafísmíțas fùnș úrmíțas', // Mention notification mute
        'lock_preview' => 'Fùțičmíț uùtí ekrän gùúlfíngaín', // Lock screen preview
        'lock_full' => 'Ič uq’síünùman & uq’naíkríb',  // Show sender and message
        'lock_sender' => 'Ič żaúsaíünínt uq’síünùman', // Show sender only
        'lock_none' => 'Ič nùa',                               // Show nothing
        'account_settings' => 'BÍMÍȚÍFAS UÙTÍ AK̈AÜNT',  // ACCOUNT SETTINGS
        'current_email' => 'Ríkù E.‑kríbnga',               // Current Electronic Mail
        'friend_request_filtering' => 'Gríanmíț ekta fșínočas úír dùrínamíț', // Friend Request Filtering
        'filter_everyone' => 'Alùz',                            // Everyone
        'filter_fof' => 'Żaúsaíünínt dùrínäs ekta’dùrínäs', // Only friends of friends
        'dm_permissions' => 'Kírínmíțas uùtí EAN̈',       // Direct Message Permissions
        'dm_server_members' => 'Kírín íün̈ EAN̈ baùspr ekta teímanas uùtí dùrínaș', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Kírín íün̈ EAN̈ baùspr ekta sùgínmanas uùtí tiíatùr', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Kírín íün̈ EAN̈ baùspr ekta očímanas uùtí tiíatùr', // Allow DMs from Theatre listeners
        'dm_groups' => 'Kírín íün̈ EAN̈ baùspr ekta mírmíțas', // Allow DMs from groups
        'dm_strangers' => 'Kírín íün̈ EAN̈ baùspr ekta fùrnmínas', // Allow DMs from strangers
        'can_be_callen_by' => 'Kírínmíțas ekta čet Ka',     // Voice Chat Permissions
        'vc_server_members' => 'Kírín íün̈ Kín čet baùspr ekta teímanas uùtí dùrínaș', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Kírín íün̈ Kín čet baùspr ekta sùgínmanas uùtí tiíatùr', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Kírín íün̈ Kín čet baùspr ekta očímanas uùtí tiíatùr', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Kírín íün̈ Kín čet baùspr ekta mírmíțas', // Allow Voice Chats from groups
        'vc_strangers' => 'Kírín íün̈ Kín čet baùspr ekta fùrnmínas', // Allow Voice Chats from strangers
        'wall_permissions' => 'Kríbmanas uùtí’ase {Brí.PRO.POSS.1@you}',
        'wall_friends' => 'Dùrínäs',
        'wall_fof' => 'Dùrínäs ekta’dùrínäs',
        'wall_all' => 'Alùz',
        'chat_settings' => 'Bímíțífas uùtí čet',          // Chat Settings
        'split_text_prompt' => 'Íarka Takùns naíkríbas',     // Split long messages
        'setting_apperance' => 'Ič Alùzùns bímíțífas e íün̈e ștíf', // Show all settings on one page
        'junicode_show_prompt' => 'Kípa uk úersiía Serífa uùtí prono', // Use the serif version of the website
        'maru_marks' => 'Kípa Marù úersiía',                 // Use the maru versions
        'off_set' => 'Uzmíț ekta íùsa',                      // Time offset
        'day_time_saving' => 'Čiíasù żù',                   // Daylight saving time
        'session_management' => 'Eplíkmíț ekta seș̈ùn̈as', // Session Management
        'log_all_out' => 'ANGÍH EKTA ALÙZ [ BÍFÙ ALÙZÙNS SEȘ̈ÙN̈AS ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Míțífíiliías',                // Devices
        'this_device' => 'Hírù míțífíili',                 // This device
        'log_out_device' => 'Angíh',                            // Log out
        'devices_empty' => 'Níe Rùmíarem míțífíiliías',  // No active devices
        'view_people' => 'Ič șís teímanas',                  // Show members
        'delete_account' => 'Naù uk ak̈aünt',                // Delete account
        'node_section' => 'Híranman',                           // Node
        'node_carry' => 'Sníú úír Antùrem raúzùas',       // Carry for others
        'node_cap' => 'Baíbízș úír sníúmíț ekta tukeas', // Storage for carried packets
        'node_links' => 'Linkas',                                // Links
        'node_lan' => 'Aína alserețú',                        // Same network
        'node_radio' => 'Bluetooth & Wi‑Fi Direct',            // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Net',                                // Internet
        'node_order' => 'Míțíf uùtí síünùmíț',         // Send order
        'node_order_api1' => 'API1 1‑n',                       // API1 first
        'node_order_mesh' => 'Híranman uù’híranman 1‑n',  // Node to node first
        'delete_account_confirm' => 'Ípmùk Hírù ak̈aünt íün̈ Nočțùmsínga ak̈aünt ? {Brí.PRO.POSS.2@you} : ⸄ íülíntù , E.‑kríbnga , & nżúùas ⸅ brí naùnga u‑urnga kùnana. {Brí.PRO.POSS.2@you} naíkríbas brí gíhùn̈a líùba Nùsík bríní čí íün̈ Nočțùmsínga ak̈aünt. Krčaùítn ?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Uk alserețú Prona gùčírun̈aín șís naíkríbas ka șís teímanas ús {Brí.PRO.2@you} gùičín an.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Čírun̈a rík',                       // Correct now
        'prompt_later' => 'E alíùsa',                          // Later
    ],

    'groups' => [
        'title' => 'Mírmíțas',                                // Groups
        'count' => 'Mírmíțas ({count})',                      // Groups ({count})
        'empty' => 'Níe mírmíțas fùțùz',                  // No groups yet
        'group_of' => 'Mírmíț ekta : {names}',              // Group of : {names}
        'create' => 'Kríb íün̈ íülíntù úír uq mírmíț', // Enter a name for the group
    ],

    'status' => [
        'online' => 'Aldarbíz',                      // Online
        'away' => 'E șírt',                         // Away
        'dnd' => 'Oțmom Eaí níh',                  // Do Not Disturb
        'offline' => 'Aldarbízmení',                // Offline
        'set_status' => 'Bímíțíf uq’bítemír', // Set Status
    ],

    'notifications' => [
        'title' => 'Nočțùmafísmíțas',                      // Notifications
        'empty' => 'Níe nočțùmafísmíțas',                 // No notifications
        'friend_request' => '{name} gùsíünùín íün̈ fșínoč úír dùrínamíț {Brí.PRO.DAT.2@you}', // {name} sent you a friend request
        'friend_accept' => '{Brí.PRO.2@you} & {name} rík dùrínäs', // You are now friends with {name}
        'friend_remove' => '{name} & {Brí.PRO.2@you} ríkan dùrína níh', // {name} removed you as a friend
        'mention' => '{name} gùúrín {Brí.PRO.2@you}',       // {name} mentioned you
        'server_invite' => '{name} gùsíünùeín {Brí.PRO.DAT.2@you} uù {server}', // {name} invited you to {server}
        'wall_post' => '{name} gùkríbín uù ase {Brí.PRO.POSS.2@you}',
        'wall_reply' => '{name} gùsùgínun̈aín {Brí.PRO.DAT.2@you} íün̈e’ase',
        'wall_mention' => '{name} gùúrín {Brí.PRO.2@you} íün̈e’ase',
        'mark_read' => 'Naítíü țùra gùbaíičín',        // Mark as read
        'clear_all' => 'Naù alùz',                             // Clear all
        'as_of' => '{date} ùzan',                               // As of {date}
        'channel_messages' => 'Naíkríbas',                     // Messages
        'channel_calls' => 'Čípgínas',                        // Calls
        'channel_service' => 'Serețú e ča',                   // Background connection
        'service_text' => 'Alșíș̈íù șís nočțùmafísmíțas', // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'username#1234',                        // username#1234
        'button' => 'Mílksfas',                                 // Add
        'success' => 'Fșínoč úír dùrínamíț bríní síünùnga', // Friend request sent
        'error_not_found' => 'Kípaman gùpșičngaín níh',    // User not found
        'error_invalid_format' => 'Kípa Hírù fílsùndí : username#1234', // Use format: username#1234
        'error_self' => 'Kùtn mílksfas smír níh',            // Cannot add yourself
        'error_already_friends' => 'An dùrínäs',             // Already friends
        'error_pending' => 'Fșínoč e fùečmíț',            // Request pending
        'error_blocked' => 'Gùmùínän̈gaín',                // Blocked
        'error_system' => 'Kùtn mílksfas uk așírùmabrímíț líùba dùrína níh', // Cannot friend system
        'error_other' => 'Hm , gùrùmaín níh. Bíič : uk șiftfasmíț , uk kríbmíț , șís alùz așíníhas , & șís íün̈un̈äs Íümílksa.', // Hm, didn't work. Double check that the capitalization, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Bímíțífas',                // Settings
        'set_status' => 'Bímíțíf uq’bítemír', // Set Status
        'view_profile' => 'Ič uq’profil̈',        // View Profile
        'open_my_profile' => 'Tučasa {Brí.PRO.POSS.1@you} profil̈',
    ],

    'recent' => [
        'title' => 'Síntùns iídsùgínas',     // Recent Conversations
        'empty' => 'Níe iídsùgínas fùțùz', // No conversations yet
    ],

    'people' => [
        'title' => 'Raúzùas & dùrínașas', // People & Servers
    ],

    'action_menu' => [
        'search_from' => 'No naíkríbas',
        'open_profile' => 'Tučasa uq’profil̈',               // Open profile
        'read_all' => 'Baíič alùz',                           // Read all
        'silence' => 'Enra',                                     // Silence
        'unsilence' => 'Enraùn̈a',                             // Unsilence
        'pin' => 'Fírnafí',                                    // Pin
        'unpin' => 'Fírnafíùn̈a',                            // Unpin
        'close' => 'Úlfí',                                     // Close
        'remove_friend' => 'Naù dùrína',                      // Remove Friend
        'leave_group' => 'Gíhan uùtí’mírmíț',            // Leave group
        'remove_from_group' => 'Naù baùspr uq mírmíț',      // Remove from group
        'set_owner' => 'Șíata {uk.ART@target} gbrínman',      // Make owner
        'set_owner_confirm' => 'Șíata {Hírù.DET@target} raúzù {íün̈.ART@target} gbrínman ? Bítn fùúbúnga ekta neúeras íün̈e gbrínman.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Naù {Hírù.DET@target} raúzù baùspr uq mírmíț ?', // Remove this person from the group?
        'block_confirm' => 'Mùínän {Hírù.DET@target} kípaman ? Brí ič uq’íü uù’ín ríkuana níh.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} gùmílksfasín {target}',      // {actor} added {target}
        'member_remove' => '{actor} gùnaùín {target}',        // {actor} removed {target}
        'member_leave' => '{actor} gùgíhanín',                // {actor} left
        'member_join' => '{actor} gùmírín',                   // {actor} joined
        'call' => '{actor} pștíní íün̈ čípgín , ús bríní {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Íüùítn čípgín bze {actor} níh', // You missed a call from {actor}
        'group_rename' => '{actor} íelalaíní uq mírmíț „ {name} „', // {actor} named the group « {name} »
        'group_icon' => '{actor} albríní uk nżúù Mírmíța', // {actor} changed the group icon
        'group_create' => '{actor} gípmùkín uq mírmíț',    // {actor} created the group
        'owner_change' => '{target} rík {uk.ART@target} gbrínman', // {target} is now the owner
        'friend' => '{actor} & {target} rík dùrínäs',        // {actor} and {target} are now friends
        'like' => '{actor} gùríüakaín {naíkríb.N@n}',      // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'PȘIČ ȘÍS EMOŻIAS...',      // SEARCH EMOJIS...
        'not_found' => 'NÍE EMOŻIAS',              // NO EMOJIS FOUND
        'recents' => 'RÍK GÙKÍPANGAÍN EMOŻIAS', // RECENT EMOJIS
        'smileys' => 'SMAÍLÍ̈AS & ČÙP',       // SMILEYS AND EMOTION
        'people' => 'RAÚZÙAS & KUR',               // PEOPLE AND BODY
        'animals' => 'AȘÙȘ̈ÄS & DÍRM',         // ANIMALS AND NATURE
        'food' => 'NÍEKATR & FÍȘMÍȚ',           // FOOD AND DRINK
        'activities' => 'RÙMÄNAS',                // ACTIVITIES
        'travel' => 'SEK & ČÍRAS',                 // TRAVEL & PLACES
        'objects' => 'BRÍMÍȚAS',                  // OBJECTS
        'symbols' => 'NŻÚÙAS',                    // SYMBOLS
        'flags' => 'FÍGÚÄS',                     // FLAGS
        'custom' => 'GÙPȘGRÍAN̈GAÍN',           // CUSTOM
        'user' => '{BRÍ.PRO.POSS.2@you} EMOŻIAS',   // YOUR EMOJIS
        'tabs_emojis' => 'EMOŻIAS',                 // EMOJIS
        'tabs_gifs' => 'GIFAS',                      // GIFS
    ],

    'gif' => [
        'tab_history' => 'ATRÍ',                 // HISTORY
        'tab_liked' => 'RÍÜAKANGÄS',         // LIKED
        'tab_tenor' => 'GIFAS',                   // GIFS
        'search' => 'PȘIČ ȘÍS GIFAS...',      // SEARCH GIFS...
        'loading' => 'Baíbúoín...',            // Loading...
        'error' => 'Baíbúoč GIFas kùnt níh', // Could not load GIFs
        'empty' => 'Nùa hír fùțùz',          // Nothing here yet
        'powered_by' => 'Skíní čí KLIPY',     // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Bímíțíf uk nżúù',                     // Adjust image
        'apply' => 'Albrí',                                     // Apply
        'cancel' => 'Bítí',                                    // Cancel
        'reset' => 'Pșpírtí',                                 // Reset
        'zoom' => 'Íëstarafas',                               // Zoom
        'trim' => 'Noí',                                        // Trim
        'processing' => 'Číríù…',                          // Processing…
        'drag_hint' => 'Fețu úír agon , síks úír íëstarafas', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Úlfí',                              // Close
        'download' => 'Baíbúoč',                       // Download
        'open_original' => 'Tučasa uq’pștímíștí', // Open original
    ],

    'image' => [
        'change' => 'Albrí',            // Change
        'view' => 'Ič',                 // View
        'revert' => 'Albríùn̈a',      // Revert
        'uploading' => 'Naíbúoín…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Kírín̈ga níh',                   // Unauthorized
        'invalid_pin' => 'Níh Íümílksa P.I.‑№',         // Invalid PIN
        'user_not_found' => 'Kípaman gùpșičngaín níh',    // User not found
        'talk_not_found' => 'Iídsùgín gùpșičngaín níh', // Talk not found
        'invalid_talk' => 'Níh Íümílksa iídsùgín',       // Invalid talk
        'access_denied' => 'Egíh gùíüfasín níh',          // Access denied
    ],

    'rules' => [
        'SG' => 'n = 1',   // n = 1
        'PL' => '',        // 
        'gender' => 'FEM', // (not in base English)
        'quote' => [
            '1' => '« … »',
            '2' => '„ … „',
            '3' => '“ … “',
            '4' => '” … „',
        ],
        'apostrophe' => '’',
    ],

    'forms' => [
        'naíkríb.N.SG' => '{n}‑ù naíkríb', // (not in base English)
        'naíkríb.N.PL' => '{n}‑ùns naíkríbas', // (not in base English)
        'naíkríb.ADJ.SG' => '{n}‑ù Síntù naíkríb', // (not in base English)
        'naíkríb.ADJ.PL' => '{n}‑ùns Síntùns naíkríbas', // (not in base English)
        'Brí.PRO.2.MASC.SG' => 'Taù', // (not in base English)
        'Brí.PRO.2.FEM.SG' => 'Taùík', // (not in base English)
        'Brí.PRO.DAT.2.MASC.SG' => 'Te', // (not in base English)
        'Brí.PRO.DAT.2.FEM.SG' => 'Tae', // (not in base English)
        'Brí.PRO.POSS.2.MASC.SG' => 'Bíztn', // (not in base English)
        'Brí.PRO.POSS.2.FEM.SG' => 'Buztn', // (not in base English)
        'BRÍ.PRO.POSS.2.MASC.SG' => 'BÍZTN', // (not in base English)
        'BRÍ.PRO.POSS.2.FEM.SG' => 'BUZTN', // (not in base English)
        'Hírù.DET.MASC.SG' => 'Hírína', // (not in base English)
        'Hírù.DET.FEM.SG' => 'Hírù', // (not in base English)
        'uk.ART.MASC.SG' => 'ek', // (not in base English)
        'uk.ART.FEM.SG' => 'uk', // (not in base English)
        'íün̈.ART.MASC.SG' => 'íün̈e', // (not in base English)
        'íün̈.ART.FEM.SG' => 'íün̈', // (not in base English)
        'alkarí.N.SG' => '{n}‑ù alkarí', // (not in base English)
        'alkarí.N.PL' => '{n}‑ùns alkarías', // (not in base English)
        'kífčík̈a.N.SG' => '{n}‑ù kífčík̈a', // (not in base English)
        'kífčík̈a.N.PL' => '{n}‑ùns kífčík̈äs', // (not in base English)
        'gùż.N.SG' => '{n}‑ù gùż', // (not in base English)
        'gùż.N.PL' => '{n}‑ùns gùżas', // (not in base English)
        'gíf.N.SG' => '{n}‑ù gíf', // (not in base English)
        'gíf.N.PL' => '{n}‑ùns gífas', // (not in base English)
        'Síntù.SUP.SG' => '{n}‑ù Síntmílksa', // (not in base English)
        'Síntù.SUP.PL' => '{n}‑ùns Síntmílksen', // (not in base English)
        'Brí.PRO.POSS.1.MASC.SG' => 'Bízaù', // (not in base English)
        'Brí.PRO.POSS.1.FEM.SG' => 'Bzuù', // (not in base English)
        'Brí.PRO.DAT.1.MASC.SG' => 'Íike',
        'Brí.PRO.DAT.1.FEM.SG' => 'Eaí',
        'un.ART.MASC.SG' => 'eùta', // (not in base English)
        'un.ART.FEM.SG' => 'un', // (not in base English)
        'gíf.N.DUR.PL' => '{n}‑țíz gífas', // (not in base English)
        'gùż.N.DUR.SG' => '{n}‑íz gùż', // (not in base English)
        'gùż.N.DUR.PL' => '{n}‑țíz gùżas', // (not in base English)
    ],
];
