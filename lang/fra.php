<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'fr',    // en-GB
    ],

    'nav' => [
        'home' => 'Accueil',                // Home
        'dms' => 'Messages directs',        // Direct Messages
        'groups' => 'Groupes',              // Groups
        'servers' => 'Serveurs',            // Servers
        'theatres' => 'Théâtres',         // Theatres
        'settings' => 'Paramètres',        // Settings
        'notifications' => 'Notifications', // Notifications
    ],

    'auth' => [
        'login_title' => 'CONNEXION',                            // LOG-IN
        'enlist_title' => 'INSCRIPTION',                         // EN-LIST
        'email_placeholder' => 'Adresse électronique',          // Electronic Mail
        'password_placeholder' => 'Mot de passe',                // Password
        'password_confirm_placeholder' => 'Confirmer le mot de passe', // Confirm Password
        'name_placeholder' => 'Nom affiché',                    // Display Name
        'login_button' => 'Entrer',                              // Enter
        'enlist_button' => 'Créer un compte',                   // Create Account
        'link_to_enlist' => 'Créer un compte',                  // Create account
        'link_to_login' => 'Déjà un compte',                   // Already have account
        'error_fill_fields' => 'Remplissez tous les champs',     // Fill all fields
        'error_invalid_credentials' => 'Identifiants invalides', // Invalid credentials
        'error_too_many' => 'Trop de tentatives. Veuillez patienter quelques minutes et réessayer.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Le nom doit contenir entre 2 et 32 caractères', // Name must be 2-32 characters
        'error_invalid_email' => 'Format d’adresse électronique invalide', // Invalid email format
        'error_password_length' => 'Le mot de passe doit contenir au moins 8 caractères', // Password must be at least 8 characters
        'error_password_mismatch' => 'Les mots de passe ne correspondent pas', // Passwords do not match
        'error_email_exists' => 'Adresse électronique déjà enregistrée', // Email already registered
        'error_email_banned' => 'Cette adresse électronique est bannie.', // This mail is banned.
        'link_to_forgot' => 'J’ai oublié mon mot de passe',   // I forgot my password
        'download_client' => 'Télécharger le client pronal pour Windows', // Download pronal client for Windows
        'download_client_android' => 'Télécharger le client pronal pour Android', // Download pronal client for Android
        'open_in_client' => 'Ouvrir dans le client',             // Open in client
        'forgot_title' => 'RÉINITIALISATION',                   // RE-SET
        'forgot_instruction' => 'Indiquez votre adresse électronique. Si elle est inscrite, un lien de réinitialisation lui sera envoyé.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Envoyer le lien de réinitialisation', // Send resetting link
        'forgot_sent' => 'Si cette adresse électronique est inscrite, un lien de réinitialisation est en chemin. Consultez votre boîte de réception.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'La lettre n’a pas pu partir pour l’instant. Réessayez plus tard.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Retour à la connexion',             // Back to log-in
        'reset_title' => 'NOUVEAU MOT DE PASSE',                 // NEW PASS-WORD
        'reset_button' => 'Enregistrer et se connecter',         // Save & Log-in
        'reset_invalid' => 'Ce lien de réinitialisation est nul ou a expiré.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — réinitialisation du mot de passe', // Prono — pass-word reset
        'reset_mail_intro' => 'Quelqu’un a demandé à réinitialiser le mot de passe de ce compte pronal.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Définir un nouveau mot de passe',  // Set a new pass-word
        'reset_mail_ignore' => 'Si ce n’était pas vous, n’y prêtez pas attention. Ne répondez pas à cette lettre.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Adresse électronique ou N°-I.P.', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Vous n’êtes pas encore entré la première fois. Ouvrez la lettre que nous vous avons envoyée.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Ce compte est verrouillé.',  // This account is locked.
        'enlist_check_mail' => 'Compte créé. Une lettre contenant votre N°-I.P. et un code d’entrée à usage unique est en chemin. Ouvrez-la pour entrer la première fois.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'PREMIÈRE ENTRÉE',                   // FIRST ENTRY
        'verify_instruction' => 'Reproduisez votre N°-I.P. et le code à quatre lettres figurant dans la lettre.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'N°-I.P.',                  // P.I.-№
        'verify_code_placeholder' => 'Code à quatre lettres',   // Four-letter code
        'verify_button' => 'Entrer',                             // Enter
        'verify_invalid_link' => 'Ce lien d’entrée est nul ou a expiré.', // This entry link is void or has expired.
        'verify_burnt' => 'Banni.',                              // Banned.
        'verify_mail_subject' => 'Prono — votre N°-I.P. et votre code d’entrée', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Bienvenue. Voici les clés de votre nouveau compte pronal.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'Votre N°-I.P.',             // Your P.I.-№
        'verify_mail_code_label' => 'Votre code d’entrée à usage unique', // Your one-time entry code
        'verify_mail_cta' => 'Entrer pour la première fois',    // Enter for the first time
        'verify_mail_warn' => 'Reproduisez les deux exactement sur la page d’entrée. Une seule erreur brûle le compte et verrouille l’adresse électronique. Ne répondez pas à cette lettre.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Ce compte est verrouillé.',  // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Bienvenue, {name}',                       // Welcome, {name}
        'subtitle' => 'Sélectionnez une conversation dans la barre latérale ou commencez-en une nouvelle.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN : {pin}',                           // PIN: {pin}
    ],

    'friends' => [
        'title' => '{ami.N.TTL@friends}',                        // Friends
        'count' => '{ami.N.TTL@friends} ({count})',              // Friends ({count})
        'empty' => 'Aucun ami pour le moment',                   // No friends yet
        'add_button' => 'Ajouter {un_ami.N@target}',             // Add Friend
        'status_friends' => '{ami.N.TTL@pair}',                  // Friends
        'status_pending' => 'En attente',                        // Pending
        'status_declined' => 'Demande refusée',                 // Declined
        'status_blocked' => '{bloqué.ADJ@blocked}',             // Blocked
        'request_pending' => 'Demande en attente',               // Request Pending
        'accept' => 'Accepter',                                  // Accept
        'decline' => 'Refuser',                                  // Decline
        'retract' => 'Retirer',                                  // Retract
        'retract_confirm' => 'Retirer cette demande d’ami ? Elle sera annulée.', // Retract this friend request? It will be withdrawn.
        'all' => '{tous.DET@friends}',                           // All
        'incoming' => 'Demande d’ami entrante',                // Incoming Friend Request
        'outgoing' => 'Demande d’ami sortante',                // Outgoing Friend Request
        'empty_all' => 'Un drakkar a besoin d’un équipage.',  // A longship needs a crew.
        'empty_online' => 'Tout est calme dans la grande salle.', // All is quiet in the hall.
        'empty_pending' => 'Le corbeau Prono n’a rien à porter.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Vous ne fermez votre porte à personne.', // Your door is barred to no one.
        'gather_crew' => 'Rassembler un équipage',              // Gather a crew
        'error_no_request' => 'Aucune demande en attente que vous puissiez accepter', // No pending request for you to accept
        'error_not_yours' => 'Ce n’est pas votre demande en attente', // Not your pending request
        'send_message' => 'Envoyer un message',                  // Send Message
        'ignore' => 'Ignorer',                                   // Ignore
    ],

    'dms' => [
        'title' => 'Messages directs',                           // Direct Messages
        'empty' => 'Ajoutez des amis pour commencer à discuter', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Serveurs',                       // Servers
        'count' => 'Serveurs ({count})',             // Servers ({count})
        'empty' => 'Rejoignez ou créez un serveur', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Théâtres',                                 // Theatres
        'count' => 'Théâtres ({count})',                       // Theatres ({count})
        'empty' => 'Aucun théâtre',                            // No theatres
        'role_speaker' => 'INTERVENANT',                         // SPEAKER
        'role_listener' => 'AUDITEUR',                           // LISTENER
        'create' => 'Créer un théâtre',                       // Create Theatre
        'name_placeholder' => 'Nom du théâtre',                // Theatre name
        'add' => 'Ajouter un auditeur',                          // Add listener
        'settings' => 'Paramètres du théâtre',                // Theatre settings
        'leave' => 'Quitter le théâtre',                       // Leave theatre
        'leave_confirm' => 'Quitter ce théâtre ?',           // Leave this theatre?
        'rename_prompt' => 'Nouveau nom du théâtre',           // New theatre name
        'broadcast_placeholder' => 'Diffuser au théâtre…',   // Broadcast to the theatre...
        'send' => 'Transmettre',                                 // Transmit
        'no_friends_to_add' => '{aucun_ami.N@friends} à ajouter', // No friends to add
        'promote' => 'Nommer {intervenant.N.MAJ@target}',        // Make SPEAKER
        'demote' => 'Nommer {auditeur.N.MAJ@target}',            // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Annuler',    // Cancel
        'yes' => 'Oui',           // Yes
        'no' => 'Non',            // No
        'confirm' => 'Confirmer', // Confirm
    ],

    'connection' => [
        'connecting' => 'Connexion…',                          // Connecting...
        'offline' => 'Connexion réseau limitée ou indisponible.', // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Appeler',                                    // Call
        'incoming' => 'Appel de {name}',                         // Call from {name}
        'accept' => 'Accepter',                                  // Accept
        'decline' => 'Refuser',                                  // Decline
        'calling' => 'Appel en cours…',                        // Calling…
        'connecting' => 'Connexion…',                          // Connecting…
        'failed' => 'Connexion impossible (relais)',             // Could not connect (relay)
        'in_call' => 'En communication',                         // In call
        'mute' => 'Couper le micro',                             // Mute
        'unmute' => 'Activer le micro',                          // Unmute
        'hang_up' => 'Raccrocher',                               // Hang up
        'unavailable' => '{le_utilisateur.N@peer} est hors ligne', // User is offline
        'busy' => '{le_utilisateur.N@peer} est {occupé.ADJ@peer}', // User is busy
        'declined' => 'Appel refusé',                           // Call declined
        'ended' => 'Appel terminé',                             // Call ended
        'mic_denied' => 'Accès au microphone refusé',          // Microphone access denied
        'ringing' => 'Sonnerie',                                 // Ringing
        'call_starter' => 'AA',                                  // CS
        'group_incoming' => 'Appel de groupe dans {group}',      // Group call in {group}
        'quality_good' => 'La connexion est à {ms} ms, elle est bonne', // Connection is {ms} ms, it's good
        'quality_fair' => 'La connexion est à {ms} ms, elle est correcte', // Connection is {ms} ms, it's fair
        'quality_poor' => 'La connexion est à {ms} ms, elle est médiocre', // Connection is {ms} ms, it's poor
        'quality_bad' => 'La connexion est à {ms} ms, elle est mauvaise', // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Microphone',                       // Microphone
        'menu_speaker' => 'Haut-parleur',                        // Speaker
        'menu_noise' => 'Suppression du bruit',                  // Noise suppression
        'menu_echo' => 'Annulation de l’écho',                // Echo cancellation
        'menu_gain' => 'Gain automatique',                       // Auto gain
        'menu_ptt' => 'Appuyer pour parler',                     // Push to talk
        'menu_sensitivity' => 'Sensibilité d’entrée',        // Input sensitivity
        'menu_call_code' => 'Code d’appel',                    // Call code
        'menu_camera' => 'Caméra',                              // Camera
        'menu_front' => 'Avant',                                 // Front
        'menu_back' => 'Arrière',                               // Back
        'menu_audio' => 'Audio',                                 // Audio
        'menu_video' => 'Vidéo',                                // Video
        'menu_stream' => 'Diffusion',                            // Stream
        'menu_mirror' => 'Miroir',                               // Mirror
        'menu_resolution' => 'Résolution',                      // Resolution
        'menu_fps' => 'IPS',                                     // FPS
        'menu_source' => 'Source',                               // Source
        'menu_change_source' => 'Changer de source',             // Change source
        'menu_voice' => 'Voix',                                  // Voice
        'cap_screens' => 'Écrans',                              // Screens
        'cap_programs' => 'Programmes',                          // Programs
        'cap_start' => 'Démarrer',                              // Start
    ],

    'activity' => [
        'heading' => '{Actif.ADJ@name} en ce moment', // Now active
        'elapsed' => 'écoulé',                      // elapsed
        'left' => 'restant',                          // left
        'paused' => 'En pause.',                      // Paused.
        'playing' => 'Joue à',                       // Playing
        'streaming' => 'Diffuse',                     // Streaming
        'listening' => 'Écoute',                     // Listening
        'watching' => 'Regarde',                      // Watching
        'competing' => 'Concourt',                    // Competing
        'listening_to' => 'Écoute',                  // Listening to
        'competing_in' => 'Concourt dans',            // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Écrire un message…',          // Type a message...
        'filelarge' => 'Le fichier n° {n} est trop volumineux et ne peut pas être envoyé.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Impossible de charger la pièce jointe', // Attachment could not be loaded
        'previewuploadattachment' => 'Téléversement {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Vous êtes {auditeur.N.MAJ@you}',  // You are a LISTENER
        'edited' => '(modifié)',                                // (edited)
        'untrusten_media' => 'Média non fiable — cliquer pour charger', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Êtes-vous {sûr.ADJ@you} ? Cela charge le média directement depuis sa source, qui verra votre adresse IP.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'écrit…',                              // is typing...
        'are_typing' => 'écrivent…',                          // are typing...
        'replying_to' => 'Réponse à',                          // Replying to
        'like' => 'Aimer',                                       // Like
        'paste_too_long_as_file' => 'Ce message est trop long pour le chat. Voulez-vous l’envoyer comme fichier ?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Répondre',                                  // Reply
        'edit' => 'Modifier',                                    // Edit
        'delete' => 'Supprimer',                                 // Delete
        'copy' => 'Copier',                                      // Copy
        'copy_raw' => 'Copier le texte brut',                    // Copy raw
        'remove_like' => 'Retirer la mention j’aime',          // Remove like
        'remove_likes' => 'Retirer les mentions j’aime',       // Remove likes
        'cut' => 'Couper',                                       // Cut
        'paste' => 'Coller',                                     // Paste
        'copy_image' => 'Copier l’image',                      // Copy image
        'copy_frame' => 'Copier la capture',                     // Copy frame
        'copy_link' => 'Copier le lien',                         // Copy link
        'open' => 'Ouvrir',                                      // Open
        'star' => 'Ajouter aux aimés',                          // Add to liked
        'unstar' => 'Retirer des aimés',                        // Remove from liked
        'copied' => 'Copié',                                    // Copied
        'morethan10items' => 'Vous ne pouvez pas joindre plus de 10 fichiers.', // You can not embed more than 10 files !
        'editing_message' => 'Modification du message',          // Editing Message
        'editing_with_attachment_error' => 'Impossible d’ajouter des pièces jointes pendant la modification', // Attachments cannot be added while editing
        'overlayupload' => 'Relâchez pour intégrer le fichier', // Stop dragging to embed the file
        'unknown' => 'Inconnu',                                  // Unknown
        'said' => 'a dit',                                       // said
        'reply_text' => '{actor} a dit à {time} : {quote}',
        'reply_empty' => '{actor} a dit : {quote}',
        'reply_preview' => '{author} : {quote}',
        'reply_media' => '{actor} a envoyé un fichier {kind} à {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => 'Pièce jointe envoyée par {actor} à {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Message d’origine indisponible', // Original message unavailable
        'reply_far' => 'Trop haut dans le chat. Cliquez pour y aller.', // Too far up the chat. Click to go there.
        'media_image' => 'image',                                // image
        'media_video' => 'vidéo',                               // video
        'media_audio' => 'audio',                                // audio
        'media_file' => 'fichier',                               // file
        'download' => 'Cliquer pour télécharger le fichier envoyé', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {fichier.N@n} @ {size} Ko',       // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} Ko',                   // {name} @ {size} KB
        'create_group' => 'Créer un groupe',                    // Create Group
        'add_to_group' => 'Ajouter au groupe',                   // Add to Group
        'likes' => 'Mentions j’aime',                          // Likes
        'new_message_scroll_klick' => '{n} {nouveau_message.N@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Pièce jointe @ {time}',          // Attachment @ {time}
        'no_likes' => 'Aucun message aimé',                     // No liked messages
        'group_settings' => 'Paramètres du groupe',             // Group Settings
        'leave_group' => 'Quitter le groupe',                    // Leave Group
        'leave_confirm' => 'Quitter ce groupe ?',              // Leave this group?
        'go_to_latest' => 'Cliquer pour revenir au dernier message', // Click to go back to Latest chat
        'empty' => 'Aucun message pour le moment. Dites quelque chose pour commencer.', // No messages yet. Say something to get started.
        'start_dm' => 'Voici le début de l’historique de vos messages directs avec {name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Bienvenue au début du groupe {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Bienvenue au début du salon {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Impossible de charger les messages. Cliquez pour réessayer.', // Could not load messages. Click to retry.
        'send_failed' => 'Échec de l’envoi du message. Maintenez pour réessayer.', // Failed to send message. Hold to retry.
        'resend' => 'Renvoyer le message',                       // Resend message
        'send_refused' => 'Votre message n’a pas pu être distribué parce que vous ne partagez aucun serveur avec {le_destinataire.N@peer} ou que vous avez désactivé les messages directs sur votre serveur commun, que {le_destinataire.N@peer} n’accepte que les messages directs de ses amis, ou que {le_destinataire.N@peer} vous a {bloqué.V.PTCP.PST@you}.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Vous envoyez des messages trop vite !', // You're sending messages too quickly!
        'send_too_long' => 'Veuillez raccourcir votre message. Nous avons fixé la limite à {n} {caractère.N@n} par courtoisie envers les autres.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Rechercher',                                 // Search
        'dm_with' => 'Rechercher dans les messages directs avec {name}', // Search DM with {name}
        'in' => 'Rechercher dans {name}',                        // Search in {name}
        'filter_from' => 'de',                                   // from
        'filter_mentions' => 'mentionne',                        // mentions
        'filter_has' => 'contient',                              // has
        'answer_user' => 'utilisateur',                          // user
        'answer_has' => 'lien, intégration ou fichier',         // link, embed or file
        'has_link' => 'lien',                                    // link
        'has_embed' => 'intégration',                           // embed
        'has_file' => 'fichier',                                 // file
        'has_video' => 'vidéo',                                 // video
        'has_image' => 'image',                                  // image
        'has_sound' => 'son',                                    // sound
        'header_options' => 'Options de recherche',              // Search Options
        'header_from' => 'De l’utilisateur',                   // From User
        'header_mentions' => 'Mentionne l’utilisateur',        // Mentions User
        'header_has' => 'Le message contient',                   // Message Contains
        'header_history' => 'Historique',                        // History
        'clear_history' => 'Effacer l’historique de recherche', // Clear Search History
        'no_results' => 'Nous avons cherché de fond en comble. Malheureusement, nous n’avons trouvé aucun résultat.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Zut, nous avons fait tomber la loupe. Euh… pouvez-vous relancer la recherche ?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Détails du profil',                       // Profile details
        'pin_label' => 'PIN : {pin}',                           // PIN: {pin}
        'message_button' => 'Message',                           // Message
        'block_button' => 'Bloquer',                             // Block
        'unblock_button' => 'Débloquer',                        // Unblock
        'block_confirm' => 'Bloquer cet utilisateur ?',        // Block this user?
        'shared_friends' => '{ami.N.TTL@shared} en commun',      // Shared Friends
        'shared_servers' => 'Serveurs en commun',                // Shared Servers
        'shared_theatres' => 'Théâtres en commun',             // Shared Theatres
        'no_shared_friends' => 'Aucun ami en commun',            // No shared friends
        'no_shared_servers' => 'Aucun serveur en commun',        // No shared servers
        'no_shared_theatres' => 'Aucun théâtre en commun',     // No shared theatres
        'pin_limit' => 'Vous avez atteint la limite d’épingles. Voulez-vous retirer l’épingle la plus ancienne pour épingler ce message ?', // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => 'Membre depuis :',                          // Joined:
        'friends_since' => '{ami.N.TTL@pair} depuis :',         // Friends since:
        'go_to_message' => 'Aller au message',                   // Go to message
        'add_comment' => 'Ajouter un commentaire',               // Add comment
        'post' => 'Publier',                                     // Post
    ],

    'settings' => [
        'title' => 'Paramètres',                                // Settings
        'account_section' => 'Compte et sécurité',             // Account & Security
        'session_section' => 'Session',                          // Session
        'images_section' => 'Images',                            // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Description',                          // Description
        'description_placeholder' => 'Écrivez quelque chose à votre sujet…', // Write something about yourself…
        'description_preview' => 'Aperçu',                      // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Liste d’{ami.N@friends}',         // Friend list
        'preview_speaker' => '{intervenant.N@you} de théâtre', // Theatre speaker
        'preview_chat' => 'Message de chat',                     // Chat message
        'language' => 'Langue',                                  // Language
        'dialect' => 'Dialecte',                                 // Dialect
        'lang_auto' => 'Automatique',                            // Automatic
        'seperator' => 'Séparateur',                            // Separator
        'sex' => 'Sexe',                                         // Sex
        'sex_female' => 'F',                                     // M
        'sex_male' => 'M',                                       // K
        'dm' => 'Mode sombre',                                   // Dark Mode
        'appearance' => 'Apparence',                             // Appearance
        'theme' => 'Thème',                                     // Theme
        'theme_light' => 'Clair',                                // Light
        'theme_dark' => 'Sombre',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Personnalisé',                       // Custom
        'fonts_reading' => 'Polices et lecture',                 // Fonts & reading
        'font_size' => 'Taille de la police',                    // Font size
        'message_spacing' => 'Espacement des messages',          // Message spacing
        'line_height' => 'Interligne',                           // Line height
        'letter_spacing' => 'Espacement des lettres',            // Letter spacing
        'chat_group' => 'Chat',                                  // Chat
        'emoji_convert' => 'Convertir le texte en émojis',      // Convert text to emoji
        'v31np_down' => 'Ouvrir les .v31np vers le bas',         // Open .v31np downwards
        'show_blocked' => 'Afficher les messages bloqués',      // Show blocked messages
        'storage' => 'Stockage',                                 // Storage
        'storage_device' => 'Le prono utilise {p} de cet appareil', // Prono uses {p} of this device
        'storage_videos' => 'Vidéos',                           // Videos
        'storage_photos' => 'Photos',                            // Photos
        'storage_files' => 'Fichiers',                           // Files
        'storage_packs' => 'Packs',                              // Packs
        'storage_pfps' => 'Photos de profil',                    // Profile photos
        'storage_gifs' => 'GIF et émojis',                      // GIFs & emojis
        'storage_mesh' => 'Transport maillé',                   // Mesh carry
        'storage_messages' => 'Messages',                        // Messages
        'storage_other' => 'Autres',                             // Other
        'storage_autodelete' => 'Supprimer automatiquement les médias en cache', // Auto-delete cached media
        'storage_direct' => 'Directs',                           // Direct
        'storage_groups' => 'Groupes',                           // Groups
        'storage_servers' => 'Serveurs',                         // Servers
        'storage_cap' => 'Taille maximale du cache',             // Maximum cache size
        'storage_on_device' => 'Sur cet appareil',               // On this device
        'storage_chat_days' => 'Supprimer les chats non ouverts depuis', // Drop chats unopened for
        'storage_chat_msgs' => 'Messages conservés par chat',   // Messages kept per chat
        'storage_gif_history' => 'Historique des GIF',           // GIF history
        'storage_gif_searches' => 'Recherches de GIF conservées', // GIF searches kept
        'storage_emoji_days' => 'Période des émojis récents', // Recent emojis span
        'storage_embeds' => 'Aperçus des liens',                // Link previews
        'storage_avatars' => 'Photos de profil des autres',      // Profile photos of others
        'storage_my_pfps' => 'Mes anciennes photos de profil',   // My old profile photos
        'storage_chats' => 'Chats',                              // Chats
        'storage_media' => 'Médias',                            // Media
        'storage_audio' => 'Audio',                              // Audio
        'storage_size' => 'Taille',                              // Size
        'storage_date' => 'Date',                                // Date
        'storage_large' => '> 5 Mo',                           // > 5 MB
        'step_day' => '1 jour',                                  // 1 day
        'step_week' => '1 semaine',                              // 1 week
        'step_month' => '1 mois',                                // 1 month
        'step_months' => '{n} {mois.N@n}',                       // {n} {month.N@n}
        'step_days' => '{n} {jour.N@n}',                         // {n} {day.N@n}
        'step_year' => '1 an',                                   // 1 year
        'step_never' => 'Jamais',                                // Never
        'step_all' => 'Tout',                                    // All
        'step_last' => '{dernière.ADJ@n}',                      // Last {n}
        'overlay_position' => 'Position de la superposition',    // Overlay position
        'pangram_1' => 'Portez ce vieux whisky au juge blond qui fume.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Voix ambiguë d’un cœur qui au zéphyr préfère les jattes de kiwis.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Buvez de ce whisky que le patron juge fameux.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Monsieur Jack, vous dactylographiez bien mieux que votre ami Wolf.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Le vif zéphyr jubile sur les kumquats du clown gracieux.', // The five boxing wizards jump quickly.
        'pangram_6' => 'Bâchez la queue du wagon-taxi avec les pyjamas du fakir.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Voyez le brick géant que j’examine près du wharf.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Mon pauvre zébu ankylosé choque deux fois ton wagon jaune.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Whisky vert : jugez cinq fox d’aplomb.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Juge, flambez l’exquis patchwork d’Yvon.', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Autoriser la présence enrichie ?', // Allow rich presence?
        'close' => 'Fermer',                                     // Close
        'your_pin' => 'Votre PIN',                               // Your PIN
        'frni_label' => 'FRNÍ',                                 // FRNÍ
        'public_pin_label' => 'PIN',                             // PIN
        'private_pin_label' => 'PPIN',                           // PPIN
        'your_pin_warn' => 'Votre PIN est un identifiant privé. Partagez-le uniquement avec des personnes de confiance.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Nom affiché',                        // Display Name
        'change_name' => 'Changer le nom',                       // Change Name
        'localsettings' => 'Paramètres régionaux',             // Locale
        'change_password' => 'Changer le mot de passe',          // Change Password
        'current_password' => 'Mot de passe actuel',             // Current Password
        'new_password' => 'Nouveau mot de passe',                // New Password
        'confirm_password' => 'Confirmer le mot de passe',       // Confirm Password
        'avatar' => 'Avatar',                                    // Avatar
        'ambiance' => 'Image d’ambiance',                      // Ambiance Image
        'upload_avatar' => 'Téléverser un avatar',             // Upload Avatar
        'upload_ambiance' => 'Téléverser une ambiance',        // Upload Ambiance
        'max_size' => 'Max. 500 Ko',                            // Max 500 KB
        'logout' => 'Déconnexion',                              // Logout
        'logout_desc' => 'Mettre fin à la session en cours',    // End your current session
        'save' => 'Enregistrer',                                 // Save
        'saved' => 'Enregistré',                                // Saved
        'error_name_taken' => 'Nom déjà utilisé',             // Name already taken
        'error_wrong_password' => 'Mot de passe incorrect',      // Wrong password
        'error_file_too_large' => 'Fichier trop volumineux (max 500 Ko)', // File too large (max 500 KB)
        'error_invalid_file' => 'Type de fichier invalide',      // Invalid file type
        'notifications' => 'Notifications',                      // Notifications
        'global_mute' => 'Sourdine générale',                  // Global Mute
        'notification_types' => 'Types de notifications',        // Notification Types
        'friend_requests' => 'Demandes d’ami',                 // Friend Requests
        'muting_settings' => 'Paramètres de sourdine',          // Muting Settings
        'friend_mute' => 'Sourdine des notifications de demandes d’ami', // Friend request notification mute
        'friend_change_mute' => 'Sourdine des notifications de changements d’amis', // Friend change notification mute
        'message_mute' => 'Sourdine des notifications de messages', // Message notification mute
        'call_mute' => 'Sourdine des notifications d’appels',  // Call notification mute
        'friend_changes' => 'Ami accepté ou supprimé',         // Friend accepted or removed
        'wall_posts' => 'Publications sur mon mur',              // Posts on my wall
        'wall_replies' => 'Réponses qui me sont adressées sur les murs', // Replies to me on walls
        'wall_mentions' => 'Mentions sur les murs',              // Mentions on walls
        'direct_messages' => 'Messages directs',                 // Direct Messages
        'server_mentions' => 'Mentions',                         // Mentions
        'mention_mute_prompt' => 'Sourdine des notifications de mentions', // Mention notification mute
        'lock_preview' => 'Aperçu sur l’écran de verrouillage', // Lock screen preview
        'lock_full' => 'Afficher l’expéditeur et le message', // Show sender and message
        'lock_sender' => 'Afficher uniquement l’expéditeur',  // Show sender only
        'lock_none' => 'Ne rien afficher',                       // Show nothing
        'account_settings' => 'PARAMÈTRES DU COMPTE',           // ACCOUNT SETTINGS
        'current_email' => 'Adresse électronique actuelle',     // Current Electronic Mail
        'friend_request_filtering' => 'Filtrage des demandes d’ami', // Friend Request Filtering
        'filter_everyone' => 'Tout le monde',                    // Everyone
        'filter_fof' => 'Uniquement les amis d’{ami.N@friends}', // Only friends of friends
        'dm_permissions' => 'Autorisations des messages directs', // Direct Message Permissions
        'dm_server_members' => 'Autoriser les messages directs des membres du serveur', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Autoriser les messages directs des intervenants du théâtre', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Autoriser les messages directs des auditeurs du théâtre', // Allow DMs from Theatre listeners
        'dm_groups' => 'Autoriser les messages directs des groupes', // Allow DMs from groups
        'dm_strangers' => 'Autoriser les messages directs d’inconnus', // Allow DMs from strangers
        'can_be_callen_by' => 'Autorisations de chat vocal',     // Voice Chat Permissions
        'vc_server_members' => 'Autoriser les chats vocaux des membres du serveur', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Autoriser les chats vocaux des intervenants du théâtre', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Autoriser les chats vocaux des auditeurs du théâtre', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Autoriser les chats vocaux des groupes', // Allow Voice Chats from groups
        'vc_strangers' => 'Autoriser les chats vocaux d’inconnus', // Allow Voice Chats from strangers
        'wall_permissions' => 'Autorisations d’écriture sur mon mur', // Writers of My Wall
        'wall_friends' => '{ami.N.TTL@friends}',                 // Friends
        'wall_fof' => 'Amis d’{ami.N@friends}',                // Friends of friends
        'wall_all' => 'Tout le monde',                           // Everyone
        'chat_settings' => 'Paramètres du chat',                // Chat Settings
        'split_text_prompt' => 'Diviser les longs messages',     // Split long messages
        'setting_apperance' => 'Afficher tous les paramètres sur une seule page', // Show all settings on one page
        'junicode_show_prompt' => 'Utiliser la version à empattements du site', // Use the serif version of the website
        'maru_marks' => 'Utiliser les versions maru',            // Use the maru versions
        'off_set' => 'Décalage horaire',                        // Time offset
        'day_time_saving' => 'Heure d’été',                  // Daylight saving time
        'session_management' => 'Gestion des sessions',          // Session Management
        'log_all_out' => 'DÉCONNECTER TOUTES LES SESSIONS',     // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Appareils',                        // Devices
        'this_device' => 'Cet appareil',                         // This device
        'log_out_device' => 'Déconnecter',                      // Log out
        'devices_empty' => 'Aucun appareil actif',               // No active devices
        'view_people' => 'Afficher les membres',                 // Show members
        'delete_account' => 'Supprimer le compte',               // Delete account
        'node_section' => 'Nœud',                               // Node
        'node_carry' => 'Transporter pour les autres',           // Carry for others
        'node_cap' => 'Stockage pour les paquets transportés',  // Storage for carried packets
        'node_links' => 'Liaisons',                              // Links
        'node_lan' => 'Même réseau',                           // Same network
        'node_radio' => 'Bluetooth et Wi-Fi Direct',             // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Ordre d’envoi',                       // Send order
        'node_order_api1' => 'API1 d’abord',                   // API1 first
        'node_order_mesh' => 'De nœud à nœud d’abord',      // Node to node first
        'delete_account_confirm' => 'Rendre ce compte orphelin ? Votre nom, votre adresse électronique et vos images sont effacés et ne peuvent pas être récupérés. Vos messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Êtes-vous {sûr.ADJ@you} ?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Le réseau pronal a corrigé des messages ou des membres que vous avez déjà vus.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Corriger maintenant',                   // Correct now
        'prompt_later' => 'Plus tard',                           // Later
    ],

    'groups' => [
        'title' => 'Groupes',                          // Groups
        'count' => 'Groupes ({count})',                // Groups ({count})
        'empty' => 'Aucun groupe pour le moment',      // No groups yet
        'group_of' => 'Groupe de : {names}',          // Group of : {names}
        'create' => 'Saisissez un nom pour le groupe', // Enter a name for the group
    ],

    'status' => [
        'online' => 'En ligne',               // Online
        'away' => '{Absent.ADJ@name}',        // Away
        'dnd' => 'Ne pas déranger',          // Do Not Disturb
        'offline' => 'Hors ligne',            // Offline
        'set_status' => 'Définir le statut', // Set Status
    ],

    'notifications' => [
        'title' => 'Notifications',                              // Notifications
        'empty' => 'Aucune notification',                        // No notifications
        'friend_request' => '{name} vous a envoyé une demande d’ami', // {name} sent you a friend request
        'friend_accept' => 'Vous êtes maintenant {ami.N@you} avec {name}', // You are now friends with {name}
        'friend_remove' => '{name} vous a {retiré.V.PTCP.PST@you} de ses amis', // {name} removed you as a friend
        'mention' => '{name} vous a {mentionné.V.PTCP.PST@you}', // {name} mentioned you
        'wall_post' => '{name} a écrit sur votre mur',          // {name} wrote on your wall
        'wall_reply' => '{name} vous a répondu sur un mur',     // {name} replied to you on a wall
        'wall_mention' => '{name} vous a {mentionné.V.PTCP.PST@you} sur un mur', // {name} mentioned you on a wall
        'server_invite' => '{name} vous a {invité.V.PTCP.PST@you} sur {server}', // {name} invited you to {server}
        'mark_read' => 'Marquer comme lu',                       // Mark as read
        'clear_all' => 'Tout effacer',                           // Clear all
        'as_of' => 'En date du {date}',                          // As of {date}
        'channel_messages' => 'Messages',                        // Messages
        'channel_calls' => 'Appels',                             // Calls
        'channel_service' => 'Connexion en arrière-plan',       // Background connection
        'service_text' => 'Réception des notifications',        // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'nomutilisateur#1234',                  // username#1234
        'button' => 'Ajouter',                                   // Add
        'success' => 'Demande d’ami envoyée',                 // Friend request sent
        'error_not_found' => 'Utilisateur introuvable',          // User not found
        'error_invalid_format' => 'Utilisez le format : nomutilisateur#1234', // Use format: username#1234
        'error_self' => 'Impossible de vous ajouter vous-même', // Cannot add yourself
        'error_already_friends' => 'Déjà {ami.N.LOW@pair}',    // Already friends
        'error_pending' => 'Demande en attente',                 // Request pending
        'error_blocked' => 'Bloqué',                            // Blocked
        'error_system' => 'Impossible d’ajouter le système en ami', // Cannot friend system
        'error_other' => 'Hum, ça n’a pas fonctionné. Vérifiez bien que les majuscules, l’orthographe, les espaces et les chiffres sont corrects.', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Paramètres',              // Settings
        'set_status' => 'Définir le statut',     // Set Status
        'view_profile' => 'Voir le profil',       // View Profile
        'open_my_profile' => 'Ouvrir mon profil', // Open my profile
    ],

    'recent' => [
        'title' => 'Conversations récentes',            // Recent Conversations
        'empty' => 'Aucune conversation pour le moment', // No conversations yet
    ],

    'people' => [
        'title' => 'Personnes et serveurs', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Ouvrir le profil',                    // Open profile
        'search_from' => 'Rechercher des messages',              // Search messages
        'read_all' => 'Tout marquer comme lu',                   // Read all
        'silence' => 'Mettre en sourdine',                       // Silence
        'unsilence' => 'Réactiver le son',                      // Unsilence
        'pin' => 'Épingler',                                    // Pin
        'unpin' => 'Désépingler',                              // Unpin
        'close' => 'Fermer',                                     // Close
        'remove_friend' => 'Supprimer {le_ami.N@target}',        // Remove Friend
        'leave_group' => 'Quitter le groupe',                    // Leave group
        'remove_from_group' => 'Retirer du groupe',              // Remove from group
        'set_owner' => 'Nommer propriétaire',                   // Make owner
        'set_owner_confirm' => 'Nommer cette personne propriétaire ? Vous lui céderez vos droits de propriétaire.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Retirer cette personne du groupe ?', // Remove this person from the group?
        'block_confirm' => 'Bloquer {ce_utilisateur.N@target} ? Vous ne vous verrez plus {l_un_l_autre.PRON@pair}.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} a ajouté {target}',            // {actor} added {target}
        'member_remove' => '{actor} a retiré {target}',         // {actor} removed {target}
        'member_leave' => '{actor} a quitté le groupe',         // {actor} left
        'member_join' => '{actor} a rejoint le groupe',          // {actor} joined
        'call' => '{actor} a lancé un appel qui a duré {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Vous avez manqué un appel de {actor}', // You missed a call from {actor}
        'group_rename' => '{actor} a nommé le groupe « {name} »', // {actor} named the group « {name} »
        'group_icon' => '{actor} a changé l’icône du groupe', // {actor} changed the group icon
        'group_create' => '{actor} a créé le groupe',          // {actor} created the group
        'owner_change' => '{target} est désormais {le_propriétaire.N@target}', // {target} is now the owner
        'friend' => '{actor} et {target} sont désormais {ami.N.LOW@pair}', // {actor} and {target} are now friends
        'like' => '{actor} a aimé {n} {message.N@n}',           // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'RECHERCHER DES ÉMOJIS…', // SEARCH EMOJIS...
        'not_found' => 'AUCUN ÉMOJI TROUVÉ',   // NO EMOJIS FOUND
        'recents' => 'ÉMOJIS RÉCENTS',         // RECENT EMOJIS
        'smileys' => 'FRIMOUSSES ET ÉMOTION',   // SMILEYS AND EMOTION
        'people' => 'PERSONNES ET CORPS',        // PEOPLE AND BODY
        'animals' => 'ANIMAUX ET NATURE',        // ANIMALS AND NATURE
        'food' => 'NOURRITURE ET BOISSON',       // FOOD AND DRINK
        'activities' => 'ACTIVITÉS',            // ACTIVITIES
        'travel' => 'VOYAGE ET LIEUX',           // TRAVEL & PLACES
        'objects' => 'OBJETS',                   // OBJECTS
        'symbols' => 'SYMBOLES',                 // SYMBOLS
        'flags' => 'DRAPEAUX',                   // FLAGS
        'custom' => 'PERSONNALISÉS',            // CUSTOM
        'user' => 'VOS ÉMOJIS',                 // YOUR EMOJIS
        'tabs_emojis' => 'ÉMOJIS',              // EMOJIS
        'tabs_gifs' => 'GIF',                    // GIFS
    ],

    'gif' => [
        'tab_history' => 'HISTORIQUE',              // HISTORY
        'tab_liked' => 'AIMÉS',                    // LIKED
        'tab_tenor' => 'GIF',                       // GIFS
        'search' => 'RECHERCHER DES GIF…',        // SEARCH GIFS...
        'loading' => 'Chargement…',               // Loading...
        'error' => 'Impossible de charger les GIF', // Could not load GIFs
        'empty' => 'Rien ici pour le moment',       // Nothing here yet
        'powered_by' => 'Propulsé par KLIPY',      // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Ajuster l’image',                          // Adjust image
        'apply' => 'Appliquer',                                  // Apply
        'cancel' => 'Annuler',                                   // Cancel
        'reset' => 'Réinitialiser',                             // Reset
        'zoom' => 'Zoom',                                        // Zoom
        'trim' => 'Rogner',                                      // Trim
        'processing' => 'Traitement…',                         // Processing…
        'drag_hint' => 'Glisser pour repositionner · molette pour zoomer', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Fermer',                      // Close
        'download' => 'Télécharger',            // Download
        'open_original' => 'Ouvrir l’original', // Open original
    ],

    'image' => [
        'change' => 'Changer',               // Change
        'view' => 'Voir',                    // View
        'revert' => 'Rétablir',             // Revert
        'uploading' => 'Téléversement…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Non autorisé',              // Unauthorised
        'invalid_pin' => 'PIN invalide',                // Invalid PIN
        'user_not_found' => 'Utilisateur introuvable',  // User not found
        'talk_not_found' => 'Conversation introuvable', // Talk not found
        'invalid_talk' => 'Conversation invalide',      // Invalid talk
        'access_denied' => 'Accès refusé',            // Access denied
    ],

    'fr' => [
        'choice' => [
            'standard' => 'Standard', // (not in base English)
            'amical' => 'Amical', // (not in base English)
        ],
        'app_label' => 'Style d’adresse', // (not in base English)
    ],

    'prono' => [
        'amical' => [
            'welcome.subtitle' => 'Sélectionne une conversation dans la barre latérale ou commences-en une nouvelle.', // (not in base English)
            'friends.empty_blocked' => 'Tu ne fermes ta porte à personne.', // (not in base English)
            'friends.error_no_request' => 'Aucune demande en attente que tu puisses accepter', // (not in base English)
            'friends.error_not_yours' => 'Ce n’est pas ta demande en attente', // (not in base English)
            'dms.empty' => 'Ajoute des amis pour commencer à discuter', // (not in base English)
            'servers.empty' => 'Rejoins ou crée un serveur', // (not in base English)
            'chat.listener_notice' => 'Tu es {auditeur.N.MAJ@you}', // (not in base English)
            'chat.untrusten_media_confirm' => 'Es-tu {sûr.ADJ@you} ? Cela charge le média directement depuis sa source, qui verra ton adresse IP.', // (not in base English)
            'chat.paste_too_long_as_file' => 'Ce message est trop long pour le chat. Veux-tu l’envoyer comme fichier ?', // (not in base English)
            'chat.morethan10items' => 'Tu ne peux pas joindre plus de 10 fichiers.', // (not in base English)
            'chat.overlayupload' => 'Relâche pour intégrer le fichier', // (not in base English)
            'chat.reply_far' => 'Trop haut dans le chat. Clique pour y aller.', // (not in base English)
            'chat.start_dm' => 'Voici le début de l’historique de tes messages directs avec {name}.', // (not in base English)
            'chat.empty' => 'Aucun message pour le moment. Dis quelque chose pour commencer.', // (not in base English)
            'chat.load_failed' => 'Impossible de charger les messages. Clique pour réessayer.', // (not in base English)
            'chat.send_failed' => 'Échec de l’envoi du message. Maintiens pour réessayer.', // (not in base English)
            'chat.send_refused' => 'Ton message n’a pas pu être distribué parce que tu ne partages aucun serveur avec {le_destinataire.N@peer} ou que tu as désactivé les messages directs sur ton serveur commun, que {le_destinataire.N@peer} n’accepte que les messages directs de ses amis, ou que {le_destinataire.N@peer} t’a {bloqué.V.PTCP.PST@you}.', // (not in base English)
            'chat.send_rate_limited' => 'Tu envoies des messages trop vite !', // (not in base English)
            'chat.send_too_long' => 'Raccourcis ton message, s’il te plaît. Nous avons fixé la limite à {n} {caractère.N@n} par courtoisie envers les autres.', // (not in base English)
            'search.error' => 'Zut, nous avons fait tomber la loupe. Euh… peux-tu relancer la recherche ?', // (not in base English)
            'profile.pin_limit' => 'Tu as atteint la limite d’épingles. Veux-tu retirer l’épingle la plus ancienne pour épingler ce message ?', // (not in base English)
            'settings.description_placeholder' => 'Écris quelque chose à ton sujet…', // (not in base English)
            'settings.your_pin' => 'Ton PIN', // (not in base English)
            'settings.your_pin_warn' => 'Ton PIN est un identifiant privé. Partage-le uniquement avec des personnes de confiance.', // (not in base English)
            'settings.delete_account_confirm' => 'Rendre ce compte orphelin ? Ton nom, ton adresse électronique et tes images sont effacés et ne peuvent pas être récupérés. Tes messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Es-tu {sûr.ADJ@you} ?', // (not in base English)
            'mesh.prompt_text' => 'Le réseau pronal a corrigé des messages ou des membres que tu as déjà vus.', // (not in base English)
            'groups.create' => 'Saisis un nom pour le groupe', // (not in base English)
            'notifications.friend_request' => '{name} t’a envoyé une demande d’ami', // (not in base English)
            'notifications.friend_accept' => 'Tu es maintenant {ami.N@you} avec {name}', // (not in base English)
            'notifications.friend_remove' => '{name} t’a {retiré.V.PTCP.PST@you} de ses amis', // (not in base English)
            'notifications.mention' => '{name} t’a {mentionné.V.PTCP.PST@you}', // (not in base English)
            'notifications.wall_post' => '{name} a écrit sur ton mur', // (not in base English)
            'notifications.wall_reply' => '{name} t’a répondu sur un mur', // (not in base English)
            'notifications.wall_mention' => '{name} t’a {mentionné.V.PTCP.PST@you} sur un mur', // (not in base English)
            'notifications.server_invite' => '{name} t’a {invité.V.PTCP.PST@you} sur {server}', // (not in base English)
            'add_friend.error_invalid_format' => 'Utilise le format : nomutilisateur#1234', // (not in base English)
            'add_friend.error_self' => 'Impossible de t’ajouter toi-même', // (not in base English)
            'add_friend.error_other' => 'Hum, ça n’a pas fonctionné. Vérifie bien que les majuscules, l’orthographe, les espaces et les chiffres sont corrects.', // (not in base English)
            'action_menu.set_owner_confirm' => 'Nommer cette personne propriétaire ? Tu lui céderas tes droits de propriétaire.', // (not in base English)
            'system.call_missed' => 'Tu as manqué un appel de {actor}', // (not in base English)
            'emoji.user' => 'TES ÉMOJIS', // (not in base English)
        ],
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n = 0..1',          // n = 1
        'MANY' => 'n % 1000000 = 0', // (not in base English)
        'PL' => '',                  // 
        'quote' => [
            '1' => '« … »', // ‘…’
            '2' => '“…”',     // “…”
            '3' => '‘…’', // (not in base English)
        ],
        'apostrophe' => '’',       // ’
    ],

    'forms' => [
        'caractère.N.SG' => 'caractère', // (not in base English)
        'caractère.N.MANY' => 'de caractères', // (not in base English)
        'caractère.N.PL' => 'caractères', // (not in base English)
        'fichier.N.SG' => 'fichier', // (not in base English)
        'fichier.N.MANY' => 'de fichiers', // (not in base English)
        'fichier.N.PL' => 'fichiers', // (not in base English)
        'message.N.SG' => 'message',                             // message
        'message.N.MANY' => 'de messages', // (not in base English)
        'message.N.PL' => 'messages',                            // messages
        'nouveau_message.N.SG' => 'nouveau message', // (not in base English)
        'nouveau_message.N.MANY' => 'de nouveaux messages', // (not in base English)
        'nouveau_message.N.PL' => 'nouveaux messages', // (not in base English)
        'mois.N.SG' => 'mois', // (not in base English)
        'mois.N.MANY' => 'de mois', // (not in base English)
        'mois.N.PL' => 'mois', // (not in base English)
        'jour.N.SG' => 'jour', // (not in base English)
        'jour.N.MANY' => 'de jours', // (not in base English)
        'jour.N.PL' => 'jours', // (not in base English)
        'dernière.ADJ.SG' => 'La dernière', // (not in base English)
        'dernière.ADJ.MANY' => 'Les {n} dernières', // (not in base English)
        'dernière.ADJ.PL' => 'Les {n} dernières', // (not in base English)
        'un_ami.N.MASC.SG' => 'un ami', // (not in base English)
        'un_ami.N.FEM.SG' => 'une amie', // (not in base English)
        'le_ami.N.MASC.SG' => 'l’ami', // (not in base English)
        'le_ami.N.FEM.SG' => 'l’amie', // (not in base English)
        'ami.N.MASC.SG' => 'ami', // (not in base English)
        'ami.N.FEM.SG' => 'amie', // (not in base English)
        'intervenant.N.MASC.SG' => 'Intervenant', // (not in base English)
        'intervenant.N.FEM.SG' => 'Intervenante', // (not in base English)
        'intervenant.N.MAJ.MASC.SG' => 'INTERVENANT', // (not in base English)
        'intervenant.N.MAJ.FEM.SG' => 'INTERVENANTE', // (not in base English)
        'auditeur.N.MAJ.MASC.SG' => 'AUDITEUR', // (not in base English)
        'auditeur.N.MAJ.FEM.SG' => 'AUDITRICE', // (not in base English)
        'le_utilisateur.N.MASC.SG' => 'L’utilisateur', // (not in base English)
        'le_utilisateur.N.FEM.SG' => 'L’utilisatrice', // (not in base English)
        'ce_utilisateur.N.MASC.SG' => 'cet utilisateur', // (not in base English)
        'ce_utilisateur.N.FEM.SG' => 'cette utilisatrice', // (not in base English)
        'occupé.ADJ.MASC.SG' => 'occupé', // (not in base English)
        'occupé.ADJ.FEM.SG' => 'occupée', // (not in base English)
        'sûr.ADJ.MASC.SG' => 'sûr', // (not in base English)
        'sûr.ADJ.FEM.SG' => 'sûre', // (not in base English)
        'le_destinataire.N.MASC.SG' => 'le destinataire', // (not in base English)
        'le_destinataire.N.FEM.SG' => 'la destinataire', // (not in base English)
        'bloqué.V.PTCP.PST.MASC.SG' => 'bloqué', // (not in base English)
        'bloqué.V.PTCP.PST.FEM.SG' => 'bloquée', // (not in base English)
        'retiré.V.PTCP.PST.MASC.SG' => 'retiré', // (not in base English)
        'retiré.V.PTCP.PST.FEM.SG' => 'retirée', // (not in base English)
        'mentionné.V.PTCP.PST.MASC.SG' => 'mentionné', // (not in base English)
        'mentionné.V.PTCP.PST.FEM.SG' => 'mentionnée', // (not in base English)
        'invité.V.PTCP.PST.MASC.SG' => 'invité', // (not in base English)
        'invité.V.PTCP.PST.FEM.SG' => 'invitée', // (not in base English)
        'le_propriétaire.N.MASC.SG' => 'le propriétaire', // (not in base English)
        'le_propriétaire.N.FEM.SG' => 'la propriétaire', // (not in base English)
        'un_orphelin_anonyme.N.MASC.SG' => 'un orphelin anonyme', // (not in base English)
        'un_orphelin_anonyme.N.FEM.SG' => 'une orpheline anonyme', // (not in base English)
        'tous.DET.MASC.PL' => 'Tous', // (not in base English)
        'tous.DET.FEM.PL' => 'Toutes', // (not in base English)
        'ami.N.TTL.MASC.PL' => 'Amis', // (not in base English)
        'ami.N.TTL.FEM.PL' => 'Amies', // (not in base English)
        'aucun_ami.N.MASC.PL' => 'Aucun ami', // (not in base English)
        'aucun_ami.N.FEM.PL' => 'Aucune amie', // (not in base English)
        'bloqué.ADJ.MASC.PL' => 'Bloqué', // (not in base English)
        'bloqué.ADJ.FEM.PL' => 'Bloquée', // (not in base English)
        'ami.N.MASC.PL' => 'amis', // (not in base English)
        'ami.N.FEM.PL' => 'amies', // (not in base English)
        'Actif.ADJ.MASC.SG' => 'Actif', // (not in base English)
        'Actif.ADJ.FEM.SG' => 'Active', // (not in base English)
        'Absent.ADJ.MASC.SG' => 'Absent', // (not in base English)
        'Absent.ADJ.FEM.SG' => 'Absente', // (not in base English)
        'ami.N.LOW.MASC.PL' => 'amis', // (not in base English)
        'ami.N.LOW.FEM.PL' => 'amies', // (not in base English)
        'l_un_l_autre.PRON.MASC.PL' => 'l’un l’autre', // (not in base English)
        'l_un_l_autre.PRON.FEM.PL' => 'l’une l’autre', // (not in base English)
    ],

    'di' => [
        'can' => [
            'app' => [
                'lang' => 'fr-CA',
            ],
            'welcome' => [
                'pin_label' => 'NIP : {pin}',
            ],
            'friends' => [
                'retract_confirm' => 'Retirer cette demande d’ami? Elle sera annulée.',
            ],
            'theatres' => [
                'leave_confirm' => 'Quitter ce théâtre?',
            ],
            'chat' => [
                'untrusten_media_confirm' => 'Êtes-vous {sûr.ADJ@you}? Cela charge le média directement depuis sa source, qui verra votre adresse IP.',
                'paste_too_long_as_file' => 'Ce message est trop long pour le clavardage. Voulez-vous l’envoyer comme fichier?',
                'reply_text' => '{actor} a dit à {time} : {quote}',
                'reply_empty' => '{actor} a dit : {quote}',
                'reply_preview' => '{author} : {quote}',
                'reply_far' => 'Trop haut dans le clavardage. Cliquez pour y aller.',
                'leave_confirm' => 'Quitter ce groupe?',
                'send_rate_limited' => 'Vous envoyez des messages trop vite!',
            ],
            'search' => [
                'error' => 'Zut, nous avons fait tomber la loupe. Euh… pouvez-vous relancer la recherche?',
            ],
            'profile' => [
                'pin_label' => 'NIP : {pin}',
                'block_confirm' => 'Bloquer cet utilisateur?',
                'pin_limit' => 'Vous avez atteint la limite d’épingles. Voulez-vous retirer l’épingle la plus ancienne pour épingler ce message?',
            ],
            'settings' => [
                'preview_chat' => 'Message de clavardage',
                'chat_group' => 'Clavardage',
                'storage_chat_days' => 'Supprimer les clavardages non ouverts depuis',
                'storage_chat_msgs' => 'Messages conservés par clavardage',
                'storage_chats' => 'Clavardages',
                'rich_presence' => 'Autoriser la présence enrichie?',
                'public_pin_label' => 'NIP',
                'your_pin' => 'Votre NIP',
                'your_pin_warn' => 'Votre NIP est un identifiant privé. Partagez-le uniquement avec des personnes de confiance.',
                'can_be_callen_by' => 'Autorisations de clavardage vocal',
                'vc_server_members' => 'Autoriser les clavardages vocaux des membres du serveur',
                'vc_theatre_speakers' => 'Autoriser les clavardages vocaux des intervenants du théâtre',
                'vc_theatre_listeners' => 'Autoriser les clavardages vocaux des auditeurs du théâtre',
                'vc_groups' => 'Autoriser les clavardages vocaux des groupes',
                'vc_strangers' => 'Autoriser les clavardages vocaux d’inconnus',
                'chat_settings' => 'Paramètres du clavardage',
                'delete_account_confirm' => 'Rendre ce compte orphelin? Votre nom, votre adresse électronique et vos images sont effacés et ne peuvent pas être récupérés. Vos messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Êtes-vous {sûr.ADJ@you}?',
            ],
            'action_menu' => [
                'set_owner_confirm' => 'Nommer cette personne propriétaire? Vous lui céderez vos droits de propriétaire.',
                'remove_from_group_confirm' => 'Retirer cette personne du groupe?',
                'block_confirm' => 'Bloquer {ce_utilisateur.N@target}? Vous ne vous verrez plus {l_un_l_autre.PRON@pair}.',
            ],
            'errors' => [
                'invalid_pin' => 'NIP invalide',
            ],
            'prono' => [
                'amical' => [
                    'chat.untrusten_media_confirm' => 'Es-tu {sûr.ADJ@you}? Cela charge le média directement depuis sa source, qui verra ton adresse IP.',
                    'chat.paste_too_long_as_file' => 'Ce message est trop long pour le clavardage. Veux-tu l’envoyer comme fichier?',
                    'chat.reply_far' => 'Trop haut dans le clavardage. Clique pour y aller.',
                    'chat.send_rate_limited' => 'Tu envoies des messages trop vite!',
                    'search.error' => 'Zut, nous avons fait tomber la loupe. Euh… peux-tu relancer la recherche?',
                    'profile.pin_limit' => 'Tu as atteint la limite d’épingles. Veux-tu retirer l’épingle la plus ancienne pour épingler ce message?',
                    'settings.your_pin' => 'Ton NIP',
                    'settings.your_pin_warn' => 'Ton NIP est un identifiant privé. Partage-le uniquement avec des personnes de confiance.',
                    'settings.delete_account_confirm' => 'Rendre ce compte orphelin? Ton nom, ton adresse électronique et tes images sont effacés et ne peuvent pas être récupérés. Tes messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Es-tu {sûr.ADJ@you}?',
                    'action_menu.set_owner_confirm' => 'Nommer cette personne propriétaire? Tu lui céderas tes droits de propriétaire.',
                ],
            ],
        ],
        'che' => [
            'app' => [
                'lang' => 'fr-CH',
            ],
            'friends' => [
                'retract_confirm' => 'Retirer cette demande d’ami? Elle sera annulée.',
            ],
            'theatres' => [
                'leave_confirm' => 'Quitter ce théâtre?',
            ],
            'chat' => [
                'untrusten_media_confirm' => 'Êtes-vous {sûr.ADJ@you}? Cela charge le média directement depuis sa source, qui verra votre adresse IP.',
                'paste_too_long_as_file' => 'Ce message est trop long pour le chat. Voulez-vous l’envoyer comme fichier?',
                'leave_confirm' => 'Quitter ce groupe?',
                'send_rate_limited' => 'Vous envoyez des messages trop vite!',
                'reply_text' => '{actor} a dit à {time}: {quote}',
                'reply_empty' => '{actor} a dit: {quote}',
                'reply_preview' => '{author}: {quote}',
            ],
            'search' => [
                'error' => 'Zut, nous avons fait tomber la loupe. Euh… pouvez-vous relancer la recherche?',
            ],
            'profile' => [
                'block_confirm' => 'Bloquer cet utilisateur?',
                'pin_limit' => 'Vous avez atteint la limite d’épingles. Voulez-vous retirer l’épingle la plus ancienne pour épingler ce message?',
            ],
            'settings' => [
                'rich_presence' => 'Autoriser la présence enrichie?',
                'delete_account_confirm' => 'Rendre ce compte orphelin? Votre nom, votre adresse électronique et vos images sont effacés et ne peuvent pas être récupérés. Vos messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Êtes-vous {sûr.ADJ@you}?',
            ],
            'action_menu' => [
                'set_owner_confirm' => 'Nommer cette personne propriétaire? Vous lui céderez vos droits de propriétaire.',
                'remove_from_group_confirm' => 'Retirer cette personne du groupe?',
                'block_confirm' => 'Bloquer {ce_utilisateur.N@target}? Vous ne vous verrez plus {l_un_l_autre.PRON@pair}.',
            ],
            'prono' => [
                'amical' => [
                    'chat.untrusten_media_confirm' => 'Es-tu {sûr.ADJ@you}? Cela charge le média directement depuis sa source, qui verra ton adresse IP.',
                    'chat.paste_too_long_as_file' => 'Ce message est trop long pour le chat. Veux-tu l’envoyer comme fichier?',
                    'chat.send_rate_limited' => 'Tu envoies des messages trop vite!',
                    'search.error' => 'Zut, nous avons fait tomber la loupe. Euh… peux-tu relancer la recherche?',
                    'settings.delete_account_confirm' => 'Rendre ce compte orphelin? Ton nom, ton adresse électronique et tes images sont effacés et ne peuvent pas être récupérés. Tes messages demeurent, attribués à {un_orphelin_anonyme.N@you}. Es-tu {sûr.ADJ@you}?',
                    'profile.pin_limit' => 'Tu as atteint la limite d’épingles. Veux-tu retirer l’épingle la plus ancienne pour épingler ce message?',
                    'action_menu.set_owner_confirm' => 'Nommer cette personne propriétaire? Tu lui céderas tes droits de propriétaire.',
                ],
            ],
        ],
    ],
];
