<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'es',    // en-GB
    ],

    'nav' => [
        'home' => 'Inicio',                  // Home
        'dms' => 'Mensajes directos',        // Direct Messages
        'groups' => 'Grupos',                // Groups
        'servers' => 'Servidores',           // Servers
        'theatres' => 'Teatros',             // Theatres
        'settings' => 'Configuración',      // Settings
        'notifications' => 'Notificaciones', // Notifications
    ],

    'auth' => [
        'login_title' => 'INICIAR SESIÓN',                      // LOG-IN
        'enlist_title' => 'REGISTRARSE',                         // EN-LIST
        'email_placeholder' => 'Correo electrónico',            // Electronic Mail
        'password_placeholder' => 'Contraseña',                 // Password
        'password_confirm_placeholder' => 'Confirmar contraseña', // Confirm Password
        'name_placeholder' => 'Nombre visible',                  // Display Name
        'login_button' => 'Entrar',                              // Enter
        'enlist_button' => 'Crear cuenta',                       // Create Account
        'link_to_enlist' => 'Crear cuenta',                      // Create account
        'link_to_login' => 'Ya tengo una cuenta',                // Already have account
        'error_fill_fields' => 'Rellena todos los campos',       // Fill all fields
        'error_invalid_credentials' => 'Credenciales no válidas', // Invalid credentials
        'error_too_many' => 'Demasiados intentos. Espera unos minutos e inténtalo de nuevo.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'El nombre debe tener entre 2 y 32 caracteres', // Name must be 2-32 characters
        'error_invalid_email' => 'Formato de correo no válido', // Invalid email format
        'error_password_length' => 'La contraseña debe tener al menos 8 caracteres', // Password must be at least 8 characters
        'error_password_mismatch' => 'Las contraseñas no coinciden', // Passwords do not match
        'error_email_exists' => 'Este correo ya está registrado', // Email already registered
        'error_email_banned' => 'Este correo está prohibido.',  // This mail is banned.
        'link_to_forgot' => 'Olvidé mi contraseña',            // I forgot my password
        'download_client' => 'Descargar el cliente pronal para Windows', // Download pronal client for Windows
        'download_client_android' => 'Descargar el cliente pronal para Android', // Download pronal client for Android
        'open_in_client' => 'Abrir en el cliente',               // Open in client
        'forgot_title' => 'RESTABLECER',                         // RE-SET
        'forgot_instruction' => 'Escribe tu correo electrónico. Si está registrado, un enlace de restablecimiento viaja hacia él.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Enviar enlace de restablecimiento',  // Send resetting link
        'forgot_sent' => 'Si ese correo está registrado, un enlace de restablecimiento va en camino. Revisa tu bandeja de entrada.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'La carta no pudo salir ahora. Inténtalo de nuevo más tarde.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Volver a iniciar sesión',           // Back to log-in
        'reset_title' => 'NUEVA CONTRASEÑA',                    // NEW PASS-WORD
        'reset_button' => 'Guardar e iniciar sesión',           // Save & Log-in
        'reset_invalid' => 'Este enlace de restablecimiento es nulo o ha caducado.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — restablecimiento de contraseña', // Prono — pass-word reset
        'reset_mail_intro' => 'Alguien pidió restablecer la contraseña de esta cuenta pronal.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Establecer una contraseña nueva',  // Set a new pass-word
        'reset_mail_ignore' => 'Si no fuiste tú, no le des importancia. No respondas a esta carta.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Correo electrónico o P.I.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Todavía no has entrado por primera vez. Abre la carta que te enviamos.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'Esta cuenta está bloqueada.', // This account is locked.
        'enlist_check_mail' => 'Cuenta creada. Una carta con tu P.I.-№ y un código de entrada de un solo uso va en camino. Ábrela para entrar por primera vez.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'PRIMERA ENTRADA',                     // FIRST ENTRY
        'verify_instruction' => 'Reproduce tu P.I.-№ y el código de cuatro letras de la carta.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-№',                  // P.I.-№
        'verify_code_placeholder' => 'Código de cuatro letras', // Four-letter code
        'verify_button' => 'Entrar',                             // Enter
        'verify_invalid_link' => 'Este enlace de entrada es nulo o ha caducado.', // This entry link is void or has expired.
        'verify_burnt' => 'Prohibido.',                          // Banned.
        'verify_mail_subject' => 'Prono — tu P.I.-№ y tu código de entrada', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Te damos la bienvenida. Aquí tienes las llaves de tu nueva cuenta pronal.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'Tu P.I.-№',                // Your P.I.-№
        'verify_mail_code_label' => 'Tu código de entrada de un solo uso', // Your one-time entry code
        'verify_mail_cta' => 'Entrar por primera vez',           // Enter for the first time
        'verify_mail_warn' => 'Reproduce ambos exactamente en la página de entrada. Un solo trazo equivocado quema la cuenta y bloquea el correo. No respondas a esta carta.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Esta cuenta está bloqueada.', // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Te damos la bienvenida, {name}',          // Welcome, {name}
        'subtitle' => 'Elige una conversación en la barra lateral o empieza una nueva.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => '{Amigo.N@friends}',                          // Friends
        'count' => '{Amigo.N@friends} ({count})',                // Friends ({count})
        'empty' => 'Aún no hay amigos',                         // No friends yet
        'add_button' => 'Añadir {amigo.N@target}',              // Add Friend
        'status_friends' => '{Amigo.N@pair}',                    // Friends
        'status_pending' => 'Pendiente',                         // Pending
        'status_declined' => 'Rechazada',                        // Declined
        'status_blocked' => '{Bloqueado.ADJ@blocked}',           // Blocked
        'request_pending' => 'Solicitud pendiente',              // Request Pending
        'accept' => 'Aceptar',                                   // Accept
        'decline' => 'Rechazar',                                 // Decline
        'retract' => 'Retirar',                                  // Retract
        'retract_confirm' => '¿Retirar esta solicitud de amistad? Será retirada.', // Retract this friend request? It will be withdrawn.
        'all' => '{Todo.DET@friends}',                           // All
        'incoming' => 'Solicitud de amistad entrante',           // Incoming Friend Request
        'outgoing' => 'Solicitud de amistad saliente',           // Outgoing Friend Request
        'empty_all' => 'Un drakkar necesita tripulación.',      // A longship needs a crew.
        'empty_online' => 'Todo está tranquilo en el salón.',  // All is quiet in the hall.
        'empty_pending' => 'Prono, el cuervo, no tiene nada que llevar.', // Prono the raven has nothing to carry.
        'empty_blocked' => 'Tu puerta no está cerrada para nadie.', // Your door is barred to no one.
        'gather_crew' => 'Reunir una tripulación',              // Gather a crew
        'error_no_request' => 'No hay ninguna solicitud pendiente que puedas aceptar', // No pending request for you to accept
        'error_not_yours' => 'Esa solicitud pendiente no es tuya', // Not your pending request
        'send_message' => 'Enviar mensaje',                      // Send Message
        'ignore' => 'Ignorar',                                   // Ignore
    ],

    'dms' => [
        'title' => 'Mensajes directos',                    // Direct Messages
        'empty' => 'Añade amigos para empezar a chatear', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Servidores',                      // Servers
        'count' => 'Servidores ({count})',            // Servers ({count})
        'empty' => 'Únete a un servidor o crea uno', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Teatros',                                    // Theatres
        'count' => 'Teatros ({count})',                          // Theatres ({count})
        'empty' => 'No hay teatros',                             // No theatres
        'role_speaker' => 'ORADOR',                              // SPEAKER
        'role_listener' => 'OYENTE',                             // LISTENER
        'create' => 'Crear teatro',                              // Create Theatre
        'name_placeholder' => 'Nombre del teatro',               // Theatre name
        'add' => 'Añadir oyente',                               // Add listener
        'settings' => 'Configuración del teatro',               // Theatre settings
        'leave' => 'Salir del teatro',                           // Leave theatre
        'leave_confirm' => '¿Salir de este teatro?',            // Leave this theatre?
        'rename_prompt' => 'Nuevo nombre del teatro',            // New theatre name
        'broadcast_placeholder' => 'Transmitir al teatro…',    // Broadcast to the theatre...
        'send' => 'Transmitir',                                  // Transmit
        'no_friends_to_add' => 'No hay {amigo.N@friends} que añadir', // No friends to add
        'promote' => 'Hacer {ORADOR.N@target}',                  // Make SPEAKER
        'demote' => 'Hacer OYENTE',                              // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Cancelar',   // Cancel
        'yes' => 'Sí',           // Yes
        'no' => 'No',             // No
        'confirm' => 'Confirmar', // Confirm
    ],

    'connection' => [
        'connecting' => 'Conectando…',                         // Connecting...
        'offline' => 'Conectividad de red limitada o no disponible.', // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => 'Llamar',                                     // Call
        'incoming' => 'Llamada de {name}',                       // Call from {name}
        'accept' => 'Aceptar',                                   // Accept
        'decline' => 'Rechazar',                                 // Decline
        'calling' => 'Llamando…',                              // Calling…
        'connecting' => 'Conectando…',                         // Connecting…
        'failed' => 'No se pudo conectar (relé)',               // Could not connect (relay)
        'in_call' => 'En llamada',                               // In call
        'mute' => 'Silenciar',                                   // Mute
        'unmute' => 'Dejar de silenciar',                        // Unmute
        'hang_up' => 'Colgar',                                   // Hang up
        'unavailable' => '{El.DET@peer} {usuario.N@peer} está {desconectado.ADJ@peer}', // User is offline
        'busy' => '{El.DET@peer} {usuario.N@peer} está {ocupado.ADJ@peer}', // User is busy
        'declined' => 'Llamada rechazada',                       // Call declined
        'ended' => 'Llamada finalizada',                         // Call ended
        'mic_denied' => 'Acceso al micrófono denegado',         // Microphone access denied
        'ringing' => 'Sonando',                                  // Ringing
        'call_starter' => 'IL',                                  // CS
        'group_incoming' => 'Llamada de grupo en {group}',       // Group call in {group}
        'quality_good' => 'La conexión es de {ms} ms, es buena', // Connection is {ms} ms, it's good
        'quality_fair' => 'La conexión es de {ms} ms, es aceptable', // Connection is {ms} ms, it's fair
        'quality_poor' => 'La conexión es de {ms} ms, es deficiente', // Connection is {ms} ms, it's poor
        'quality_bad' => 'La conexión es de {ms} ms, es mala',  // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Micrófono',                       // Microphone
        'menu_speaker' => 'Altavoz',                             // Speaker
        'menu_noise' => 'Supresión de ruido',                   // Noise suppression
        'menu_echo' => 'Cancelación de eco',                    // Echo cancellation
        'menu_gain' => 'Ganancia automática',                   // Auto gain
        'menu_ptt' => 'Pulsar para hablar',                      // Push to talk
        'menu_sensitivity' => 'Sensibilidad de entrada',         // Input sensitivity
        'menu_call_code' => 'Código de llamada',                // Call code
        'menu_camera' => 'Cámara',                              // Camera
        'menu_front' => 'Frontal',                               // Front
        'menu_back' => 'Trasera',                                // Back
        'menu_audio' => 'Audio',                                 // Audio
        'menu_video' => 'Vídeo',                                // Video
        'menu_stream' => 'Transmisión',                         // Stream
        'menu_mirror' => 'Espejo',                               // Mirror
        'menu_resolution' => 'Resolución',                      // Resolution
        'menu_fps' => 'FPS',                                     // FPS
        'menu_source' => 'Fuente',                               // Source
        'menu_change_source' => 'Cambiar fuente',                // Change source
        'menu_voice' => 'Voz',                                   // Voice
        'cap_screens' => 'Pantallas',                            // Screens
        'cap_programs' => 'Programas',                           // Programs
        'cap_start' => 'Iniciar',                                // Start
    ],

    'activity' => [
        'heading' => '{Activo.ADJ@name} ahora', // Now active
        'elapsed' => 'transcurrido',            // elapsed
        'left' => 'restante',                   // left
        'paused' => 'En pausa.',                // Paused.
        'playing' => 'Jugando',                 // Playing
        'streaming' => 'Transmitiendo',         // Streaming
        'listening' => 'Escuchando',            // Listening
        'watching' => 'Viendo',                 // Watching
        'competing' => 'Compitiendo',           // Competing
        'listening_to' => 'Escuchando',         // Listening to
        'competing_in' => 'Compitiendo en',     // Competing in
    ],

    'chat' => [
        'input_placeholder' => 'Escribe un mensaje…',          // Type a message...
        'filelarge' => 'El archivo n.º {n} es demasiado grande, no se puede subir.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'No se pudo cargar el adjunto', // Attachment could not be loaded
        'previewuploadattachment' => 'Subiendo {percentage} %',  // Up-loading {percentage} %
        'listener_notice' => 'Eres OYENTE',                      // You are a LISTENER
        'edited' => '(editado)',                                 // (edited)
        'untrusten_media' => 'Contenido multimedia no confiable — haz clic para cargarlo', // Untrusted media — click to load
        'untrusten_media_confirm' => '¿{Seguro.ADJ@you}? Esto carga el contenido directamente desde su origen, que verá tu dirección IP.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'está escribiendo…',                   // is typing...
        'are_typing' => 'están escribiendo…',                 // are typing...
        'replying_to' => 'Respondiendo a',                       // Replying to
        'like' => 'Me gusta',                                    // Like
        'paste_too_long_as_file' => 'Este mensaje es demasiado largo para el chat. ¿Prefieres enviarlo como archivo?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Responder',                                  // Reply
        'edit' => 'Editar',                                      // Edit
        'delete' => 'Eliminar',                                  // Delete
        'copy' => 'Copiar',                                      // Copy
        'copy_raw' => 'Copiar texto sin formato',                // Copy raw
        'remove_like' => 'Quitar Me gusta',                      // Remove like
        'remove_likes' => 'Quitar los Me gusta',                 // Remove likes
        'cut' => 'Cortar',                                       // Cut
        'paste' => 'Pegar',                                      // Paste
        'copy_image' => 'Copiar imagen',                         // Copy image
        'copy_frame' => 'Copiar fotograma',                      // Copy frame
        'copy_link' => 'Copiar enlace',                          // Copy link
        'open' => 'Abrir',                                       // Open
        'star' => 'Añadir a Me gusta',                          // Add to liked
        'unstar' => 'Quitar de Me gusta',                        // Remove from liked
        'copied' => 'Copiado',                                   // Copied
        'morethan10items' => '¡No puedes incrustar más de 10 archivos!', // You can not embed more than 10 files !
        'editing_message' => 'Editando mensaje',                 // Editing Message
        'editing_with_attachment_error' => 'No puedes añadir adjuntos mientras editas', // Attachments cannot be added while editing
        'overlayupload' => 'Deja de arrastrar para incrustar el archivo', // Stop dragging to embed the file
        'unknown' => 'Desconocido',                              // Unknown
        'said' => 'dijo',                                        // said
        'reply_text' => '{actor} dijo a las {time}: {quote}',
        'reply_empty' => '{actor} dijo: {quote}',
        'reply_preview' => '{author}: {quote}',
        'reply_media' => '{actor} envió un archivo de {kind} a las {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => 'Adjunto enviado por {actor} a las {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'El mensaje original no está disponible', // Original message unavailable
        'reply_far' => 'Demasiado arriba en el chat. Haz clic para ir allí.', // Too far up the chat. Click to go there.
        'media_image' => 'imagen',                               // image
        'media_video' => 'vídeo',                               // video
        'media_audio' => 'audio',                                // audio
        'media_file' => 'archivo',                               // file
        'download' => 'Haz clic para descargar el archivo subido', // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {archivo.N@n} @ {size} KB',        // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Crear grupo',                         // Create Group
        'add_to_group' => 'Añadir al grupo',                    // Add to Group
        'likes' => 'Me gusta',                                   // Likes
        'new_message_scroll_klick' => '{n} {mensaje.N@n} {nuevo.ADJ@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Adjunto @ {time}',                // Attachment @ {time}
        'no_likes' => 'No hay mensajes que te gusten',           // No liked messages
        'group_settings' => 'Configuración del grupo',          // Group Settings
        'leave_group' => 'Salir del grupo',                      // Leave Group
        'leave_confirm' => '¿Salir de este grupo?',             // Leave this group?
        'go_to_latest' => 'Haz clic para volver al chat más reciente', // Click to go back to Latest chat
        'empty' => 'Aún no hay mensajes. Di algo para empezar.', // No messages yet. Say something to get started.
        'start_dm' => 'Este es el comienzo de tu historial de mensajes directos con {name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Te damos la bienvenida al comienzo del grupo {name}.', // Welcome to the beginning of the {name} group.
        'start_channel' => 'Te damos la bienvenida al comienzo del canal {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'No se pudieron cargar los mensajes. Haz clic para reintentar.', // Could not load messages. Click to retry.
        'send_failed' => 'No se pudo enviar el mensaje. Mantén pulsado para reintentarlo.', // Failed to send message. Hold to retry.
        'resend' => 'Reenviar mensaje',                          // Resend message
        'send_refused' => 'No se pudo entregar tu mensaje porque no compartes ningún servidor con {el.DET@peer} {destinatario.N@peer} o desactivaste los mensajes directos en el servidor compartido, {el.DET@peer} {destinatario.N@peer} solo acepta mensajes directos de amigos o {el.DET@peer} {destinatario.N@peer} te bloqueó.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => '¡Estás enviando mensajes demasiado rápido!', // You're sending messages too quickly!
        'send_too_long' => 'Acorta tu mensaje. Hemos fijado el límite en {n} {carácter.N@n} por cortesía hacia los demás.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Buscar',                                     // Search
        'dm_with' => 'Buscar en los mensajes directos con {name}', // Search DM with {name}
        'in' => 'Buscar en {name}',                              // Search in {name}
        'filter_from' => 'de',                                   // from
        'filter_mentions' => 'menciona',                         // mentions
        'filter_has' => 'tiene',                                 // has
        'answer_user' => 'usuario',                              // user
        'answer_has' => 'enlace, incrustación o archivo',       // link, embed or file
        'has_link' => 'enlace',                                  // link
        'has_embed' => 'incrustación',                          // embed
        'has_file' => 'archivo',                                 // file
        'has_video' => 'vídeo',                                 // video
        'has_image' => 'imagen',                                 // image
        'has_sound' => 'sonido',                                 // sound
        'header_options' => 'Opciones de búsqueda',             // Search Options
        'header_from' => 'Del usuario',                          // From User
        'header_mentions' => 'Menciona al usuario',              // Mentions User
        'header_has' => 'El mensaje contiene',                   // Message Contains
        'header_history' => 'Historial',                         // History
        'clear_history' => 'Borrar el historial de búsqueda',   // Clear Search History
        'no_results' => 'Buscamos por todas partes. Lamentablemente, no se encontraron resultados.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Mecachis, se nos cayó la lupa. Eh… ¿puedes intentar buscar otra vez?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Detalles del perfil',                      // Profile details
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
        'message_button' => 'Mensaje',                           // Message
        'block_button' => 'Bloquear',                            // Block
        'unblock_button' => 'Desbloquear',                       // Unblock
        'block_confirm' => '¿Bloquear a este usuario?',         // Block this user?
        'shared_friends' => '{Amigo.N@shared} en común',        // Shared Friends
        'shared_servers' => 'Servidores en común',              // Shared Servers
        'shared_theatres' => 'Teatros en común',                // Shared Theatres
        'no_shared_friends' => 'No hay amigos en común',        // No shared friends
        'no_shared_servers' => 'No hay servidores en común',    // No shared servers
        'no_shared_theatres' => 'No hay teatros en común',      // No shared theatres
        'pin_limit' => 'Has alcanzado el límite de mensajes fijados. ¿Quieres quitar el más antiguo para fijar este mensaje?', // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => 'Miembro desde:',                            // Joined:
        'friends_since' => 'Amistad desde:',                     // Friends since:
        'go_to_message' => 'Ir al mensaje',                      // Go to message
        'add_comment' => 'Añadir comentario',                   // Add comment
        'post' => 'Publicar',                                    // Post
    ],

    'settings' => [
        'title' => 'Configuración',                             // Settings
        'account_section' => 'Cuenta y seguridad',               // Account & Security
        'session_section' => 'Sesión',                          // Session
        'images_section' => 'Imágenes',                         // Images
        'profile_section' => 'Perfil',                           // Profile
        'description' => 'Descripción',                         // Description
        'description_placeholder' => 'Escribe algo sobre ti…', // Write something about yourself…
        'description_preview' => 'Vista previa',                 // Preview
        'preview_profile' => 'Perfil',                           // Profile
        'preview_friend' => 'Lista de {amigo.N@friends}',        // Friend list
        'preview_speaker' => '{Orador.N@you} del teatro',        // Theatre speaker
        'preview_chat' => 'Mensaje de chat',                     // Chat message
        'language' => 'Idioma',                                  // Language
        'dialect' => 'Dialecto',                                 // Dialect
        'lang_auto' => 'Automático',                            // Automatic
        'seperator' => 'Separador',                              // Separator
        'sex' => 'Sexo',                                         // Sex
        'sex_female' => 'F',                                     // M
        'sex_male' => 'M',                                       // K
        'dm' => 'Modo oscuro',                                   // Dark Mode
        'appearance' => 'Apariencia',                            // Appearance
        'theme' => 'Tema',                                       // Theme
        'theme_light' => 'Claro',                                // Light
        'theme_dark' => 'Oscuro',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Personalizado',                       // Custom
        'fonts_reading' => 'Fuentes y lectura',                  // Fonts & reading
        'font_size' => 'Tamaño de fuente',                      // Font size
        'message_spacing' => 'Espaciado entre mensajes',         // Message spacing
        'line_height' => 'Altura de línea',                     // Line height
        'letter_spacing' => 'Espaciado entre letras',            // Letter spacing
        'chat_group' => 'Chat',                                  // Chat
        'emoji_convert' => 'Convertir texto en emojis',          // Convert text to emoji
        'v31np_down' => 'Abrir .v31np hacia abajo',              // Open .v31np downwards
        'show_blocked' => 'Mostrar mensajes bloqueados',         // Show blocked messages
        'storage' => 'Almacenamiento',                           // Storage
        'storage_device' => 'Prono usa {p} de este dispositivo', // Prono uses {p} of this device
        'storage_videos' => 'Vídeos',                           // Videos
        'storage_photos' => 'Fotos',                             // Photos
        'storage_files' => 'Archivos',                           // Files
        'storage_packs' => 'Paquetes',                           // Packs
        'storage_pfps' => 'Fotos de perfil',                     // Profile photos
        'storage_gifs' => 'GIFs y emojis',                       // GIFs & emojis
        'storage_mesh' => 'Transporte en malla',                 // Mesh carry
        'storage_messages' => 'Mensajes',                        // Messages
        'storage_other' => 'Otros',                              // Other
        'storage_autodelete' => 'Eliminar automáticamente el contenido multimedia en caché', // Auto-delete cached media
        'storage_direct' => 'Directos',                          // Direct
        'storage_groups' => 'Grupos',                            // Groups
        'storage_servers' => 'Servidores',                       // Servers
        'storage_cap' => 'Tamaño máximo de la caché',         // Maximum cache size
        'storage_on_device' => 'En este dispositivo',            // On this device
        'storage_chat_days' => 'Descartar los chats sin abrir durante', // Drop chats unopened for
        'storage_chat_msgs' => 'Mensajes conservados por chat',  // Messages kept per chat
        'storage_gif_history' => 'Historial de GIFs',            // GIF history
        'storage_gif_searches' => 'Búsquedas de GIFs conservadas', // GIF searches kept
        'storage_emoji_days' => 'Periodo de emojis recientes',   // Recent emojis span
        'storage_embeds' => 'Vistas previas de enlaces',         // Link previews
        'storage_avatars' => 'Fotos de perfil de otras personas', // Profile photos of others
        'storage_my_pfps' => 'Mis fotos de perfil antiguas',     // My old profile photos
        'storage_chats' => 'Chats',                              // Chats
        'storage_media' => 'Multimedia',                         // Media
        'storage_audio' => 'Audio',                              // Audio
        'storage_size' => 'Tamaño',                             // Size
        'storage_date' => 'Fecha',                               // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 día',                                  // 1 day
        'step_week' => '1 semana',                               // 1 week
        'step_month' => '1 mes',                                 // 1 month
        'step_months' => '{n} {mes.N@n}',                        // {n} {month.N@n}
        'step_days' => '{n} {día.N@n}',                         // {n} {day.N@n}
        'step_year' => '1 año',                                 // 1 year
        'step_never' => 'Nunca',                                 // Never
        'step_all' => 'Todo',                                    // All
        'step_last' => '{Último.ADJ@n} {n}',                    // Last {n}
        'overlay_position' => 'Posición de la superposición',  // Overlay position
        'pangram_1' => 'El veloz murciélago hindú comía feliz cardillo y kiwi. La cigüeña tocaba el saxofón detrás del palenque de paja.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Jovencillo emponzoñado de whisky: ¡qué figurota exhibe!', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Benjamín pidió una bebida de kiwi y fresa. Noé, sin vergüenza, la más exquisita champaña del menú.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'El pingüino Wenceslao hizo kilómetros bajo exhaustiva lluvia y frío; añoraba a su querido cachorro.', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Whisky bueno: ¡excitad mi frágil pequeña vejez!', // The five boxing wizards jump quickly.
        'pangram_6' => 'Queda gazpacho, fibra, látex, jamón, kiwi y viñas.', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'José compró una vieja zampoña en Perú. Excusándose, Sofía tiró su whisky al desagüe de la banqueta.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Fabio me exige, sin tapujos, que añada cerveza al whisky.', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Es extraño mojar queso en la cerveza o probar whisky de garrafa.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Un jugoso zumo de piña y kiwi bien frío es exquisito y no lleva alcohol.', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => '¿Permitir presencia enriquecida?',  // Allow rich presence?
        'close' => 'Cerrar',                                     // Close
        'your_pin' => 'Tu PIN',                                  // Your PIN
        'frni_label' => 'FRNÍ',                                 // FRNÍ
        'public_pin_label' => 'PIN',                             // PIN
        'private_pin_label' => 'PPIN',                           // PPIN
        'your_pin_warn' => 'Tu PIN es un identificador privado. Compártelo solo con fuentes de confianza.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Nombre visible',                      // Display Name
        'change_name' => 'Cambiar nombre',                       // Change Name
        'localsettings' => 'Configuración regional',            // Locale
        'change_password' => 'Cambiar contraseña',              // Change Password
        'current_password' => 'Contraseña actual',              // Current Password
        'new_password' => 'Contraseña nueva',                   // New Password
        'confirm_password' => 'Confirmar contraseña',           // Confirm Password
        'avatar' => 'Avatar',                                    // Avatar
        'ambiance' => 'Imagen de ambiente',                      // Ambiance Image
        'upload_avatar' => 'Subir avatar',                       // Upload Avatar
        'upload_ambiance' => 'Subir ambiente',                   // Upload Ambiance
        'max_size' => 'Máx. 500 KB',                            // Max 500 KB
        'logout' => 'Cerrar sesión',                            // Logout
        'logout_desc' => 'Finaliza tu sesión actual',           // End your current session
        'save' => 'Guardar',                                     // Save
        'saved' => 'Guardado',                                   // Saved
        'error_name_taken' => 'El nombre ya está en uso',       // Name already taken
        'error_wrong_password' => 'Contraseña incorrecta',      // Wrong password
        'error_file_too_large' => 'Archivo demasiado grande (máx. 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Tipo de archivo no válido',    // Invalid file type
        'notifications' => 'Notificaciones',                     // Notifications
        'global_mute' => 'Silencio global',                      // Global Mute
        'notification_types' => 'Tipos de notificación',        // Notification Types
        'friend_requests' => 'Solicitudes de amistad',           // Friend Requests
        'muting_settings' => 'Configuración de silencio',       // Muting Settings
        'friend_mute' => 'Silenciar notificaciones de solicitudes de amistad', // Friend request notification mute
        'friend_change_mute' => 'Silenciar notificaciones de cambios de amigos', // Friend change notification mute
        'message_mute' => 'Silenciar notificaciones de mensajes', // Message notification mute
        'call_mute' => 'Silenciar notificaciones de llamadas',   // Call notification mute
        'friend_changes' => 'Amigo aceptado o eliminado',        // Friend accepted or removed
        'wall_posts' => 'Publicaciones en mi muro',              // Posts on my wall
        'wall_replies' => 'Respuestas a mí en muros',           // Replies to me on walls
        'wall_mentions' => 'Menciones en muros',                 // Mentions on walls
        'direct_messages' => 'Mensajes directos',                // Direct Messages
        'server_mentions' => 'Menciones',                        // Mentions
        'mention_mute_prompt' => 'Silenciar notificaciones de menciones', // Mention notification mute
        'lock_preview' => 'Vista previa en la pantalla de bloqueo', // Lock screen preview
        'lock_full' => 'Mostrar remitente y mensaje',            // Show sender and message
        'lock_sender' => 'Mostrar solo el remitente',            // Show sender only
        'lock_none' => 'No mostrar nada',                        // Show nothing
        'account_settings' => 'CONFIGURACIÓN DE LA CUENTA',     // ACCOUNT SETTINGS
        'current_email' => 'Correo electrónico actual',         // Current Electronic Mail
        'friend_request_filtering' => 'Filtro de solicitudes de amistad', // Friend Request Filtering
        'filter_everyone' => 'Todos',                            // Everyone
        'filter_fof' => 'Solo amigos de {amigo.N@friends}',      // Only friends of friends
        'dm_permissions' => 'Permisos de mensajes directos',     // Direct Message Permissions
        'dm_server_members' => 'Permitir mensajes directos de miembros del servidor', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Permitir mensajes directos de oradores del teatro', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Permitir mensajes directos de oyentes del teatro', // Allow DMs from Theatre listeners
        'dm_groups' => 'Permitir mensajes directos de grupos',   // Allow DMs from groups
        'dm_strangers' => 'Permitir mensajes directos de desconocidos', // Allow DMs from strangers
        'can_be_callen_by' => 'Permisos de chat de voz',         // Voice Chat Permissions
        'vc_server_members' => 'Permitir chats de voz de miembros del servidor', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Permitir chats de voz de oradores del teatro', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Permitir chats de voz de oyentes del teatro', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Permitir chats de voz de grupos',        // Allow Voice Chats from groups
        'vc_strangers' => 'Permitir chats de voz de desconocidos', // Allow Voice Chats from strangers
        'wall_permissions' => 'Autores de mi muro',              // Writers of My Wall
        'wall_friends' => '{Amigo.N@friends}',                   // Friends
        'wall_fof' => 'Amigos de {amigo.N@friends}',             // Friends of friends
        'wall_all' => 'Todos',                                   // Everyone
        'chat_settings' => 'Configuración del chat',            // Chat Settings
        'split_text_prompt' => 'Dividir mensajes largos',        // Split long messages
        'setting_apperance' => 'Mostrar toda la configuración en una página', // Show all settings on one page
        'junicode_show_prompt' => 'Usar la versión con serifa del sitio web', // Use the serif version of the website
        'maru_marks' => 'Usar las versiones maru (círculo)',    // Use the maru versions
        'off_set' => 'Desfase horario',                          // Time offset
        'day_time_saving' => 'Horario de verano',                // Daylight saving time
        'session_management' => 'Gestión de sesiones',          // Session Management
        'log_all_out' => 'CERRAR TODAS LAS SESIONES [ FINALIZAR TODAS LAS SESIONES ]', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Dispositivos',                     // Devices
        'this_device' => 'Este dispositivo',                     // This device
        'log_out_device' => 'Cerrar sesión',                    // Log out
        'devices_empty' => 'No hay dispositivos activos',        // No active devices
        'view_people' => 'Mostrar miembros',                     // Show members
        'delete_account' => 'Eliminar cuenta',                   // Delete account
        'node_section' => 'Nodo',                                // Node
        'node_carry' => 'Transportar para los demás',           // Carry for others
        'node_cap' => 'Almacenamiento para paquetes transportados', // Storage for carried packets
        'node_links' => 'Enlaces',                               // Links
        'node_lan' => 'Misma red',                               // Same network
        'node_radio' => 'Bluetooth y Wi-Fi Direct',              // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Orden de envío',                       // Send order
        'node_order_api1' => 'API1 primero',                     // API1 first
        'node_order_mesh' => 'Primero de nodo a nodo',           // Node to node first
        'delete_account_confirm' => '¿Dejar esta cuenta huérfana? Tu nombre, correo e imágenes se borran y no se pueden recuperar. Tus mensajes permanecen, atribuidos a {un.DET@you} {huérfano.N@you} {anónimo.ADJ@you}. ¿{Seguro.ADJ@you}?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'La red pronal ha corregido mensajes o miembros que ya has visto.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Corregir ahora',                        // Correct now
        'prompt_later' => 'Más tarde',                          // Later
    ],

    'groups' => [
        'title' => 'Grupos',                           // Groups
        'count' => 'Grupos ({count})',                 // Groups ({count})
        'empty' => 'Aún no hay grupos',               // No groups yet
        'group_of' => 'Grupo de: {names}',             // Group of : {names}
        'create' => 'Escribe un nombre para el grupo', // Enter a name for the group
    ],

    'status' => [
        'online' => 'En línea',                // Online
        'away' => 'Ausente',                    // Away
        'dnd' => 'No molestar',                 // Do Not Disturb
        'offline' => '{Desconectado.ADJ@name}', // Offline
        'set_status' => 'Establecer estado',    // Set Status
    ],

    'notifications' => [
        'title' => 'Notificaciones',                             // Notifications
        'empty' => 'No hay notificaciones',                      // No notifications
        'friend_request' => '{name} te envió una solicitud de amistad', // {name} sent you a friend request
        'friend_accept' => 'Ahora eres {amigo.N@you} de {name}', // You are now friends with {name}
        'friend_remove' => '{name} te eliminó de sus amigos',   // {name} removed you as a friend
        'mention' => '{name} te mencionó',                      // {name} mentioned you
        'wall_post' => '{name} escribió en tu muro',            // {name} wrote on your wall
        'wall_reply' => '{name} te respondió en un muro',       // {name} replied to you on a wall
        'wall_mention' => '{name} te mencionó en un muro',      // {name} mentioned you on a wall
        'server_invite' => '{name} te invitó a {server}',       // {name} invited you to {server}
        'mark_read' => 'Marcar como leído',                     // Mark as read
        'clear_all' => 'Borrar todo',                            // Clear all
        'as_of' => 'A fecha de {date}',                          // As of {date}
        'channel_messages' => 'Mensajes',                        // Messages
        'channel_calls' => 'Llamadas',                           // Calls
        'channel_service' => 'Conexión en segundo plano',       // Background connection
        'service_text' => 'Recibiendo notificaciones',           // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'username#1234',                        // username#1234
        'button' => 'Añadir',                                   // Add
        'success' => 'Solicitud de amistad enviada',             // Friend request sent
        'error_not_found' => 'Usuario no encontrado',            // User not found
        'error_invalid_format' => 'Usa el formato: username#1234', // Use format: username#1234
        'error_self' => 'No puedes añadirte a ti {mismo.DET@you}', // Cannot add yourself
        'error_already_friends' => 'Ya son {amigo.N.LOW@pair}',  // Already friends
        'error_pending' => 'Solicitud pendiente',                // Request pending
        'error_blocked' => 'Bloqueado',                          // Blocked
        'error_system' => 'No se puede añadir al sistema como amigo', // Cannot friend system
        'error_other' => 'Mmm, no funcionó. Comprueba que las mayúsculas, la ortografía, los espacios y los números sean correctos.', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Configuración',         // Settings
        'set_status' => 'Establecer estado',    // Set Status
        'view_profile' => 'Ver perfil',         // View Profile
        'open_my_profile' => 'Abrir mi perfil', // Open my profile
    ],

    'recent' => [
        'title' => 'Conversaciones recientes',   // Recent Conversations
        'empty' => 'Aún no hay conversaciones', // No conversations yet
    ],

    'people' => [
        'title' => 'Personas y servidores', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Abrir perfil',                        // Open profile
        'search_from' => 'Buscar mensajes',                      // Search messages
        'read_all' => 'Marcar todo como leído',                 // Read all
        'silence' => 'Silenciar',                                // Silence
        'unsilence' => 'Dejar de silenciar',                     // Unsilence
        'pin' => 'Fijar',                                        // Pin
        'unpin' => 'Dejar de fijar',                             // Unpin
        'close' => 'Cerrar',                                     // Close
        'remove_friend' => 'Eliminar {amigo.N@target}',          // Remove Friend
        'leave_group' => 'Salir del grupo',                      // Leave group
        'remove_from_group' => 'Quitar del grupo',               // Remove from group
        'set_owner' => 'Hacer {propietario.N@target}',           // Make owner
        'set_owner_confirm' => '¿Hacer propietaria a esta persona? Cederás tus derechos de {propietario.N@you}.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => '¿Quitar a esta persona del grupo?', // Remove this person from the group?
        'block_confirm' => '¿Bloquear a {este.DET@target} {usuario.N@target}? Ya no se verán mutuamente.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} añadió a {target}',           // {actor} added {target}
        'member_remove' => '{actor} quitó a {target}',          // {actor} removed {target}
        'member_leave' => '{actor} salió',                      // {actor} left
        'member_join' => '{actor} se unió',                     // {actor} joined
        'call' => '{actor} inició una llamada que duró {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Perdiste una llamada de {actor}',      // You missed a call from {actor}
        'group_rename' => '{actor} nombró al grupo « {name} »', // {actor} named the group « {name} »
        'group_icon' => '{actor} cambió el icono del grupo',    // {actor} changed the group icon
        'group_create' => '{actor} creó el grupo',              // {actor} created the group
        'owner_change' => '{target} es ahora {propietario.N@target}', // {target} is now the owner
        'friend' => '{actor} y {target} ahora son {amigo.N.LOW@pair}', // {actor} and {target} are now friends
        'like' => 'A {actor} le {gustar.V.PST@n} {n} {mensaje.N@n}', // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'BUSCAR EMOJIS…',            // SEARCH EMOJIS...
        'not_found' => 'NO SE ENCONTRARON EMOJIS', // NO EMOJIS FOUND
        'recents' => 'EMOJIS RECIENTES',           // RECENT EMOJIS
        'smileys' => 'CARAS Y EMOCIONES',          // SMILEYS AND EMOTION
        'people' => 'PERSONAS Y CUERPO',           // PEOPLE AND BODY
        'animals' => 'ANIMALES Y NATURALEZA',      // ANIMALS AND NATURE
        'food' => 'COMIDA Y BEBIDA',               // FOOD AND DRINK
        'activities' => 'ACTIVIDADES',             // ACTIVITIES
        'travel' => 'VIAJES Y LUGARES',            // TRAVEL & PLACES
        'objects' => 'OBJETOS',                    // OBJECTS
        'symbols' => 'SÍMBOLOS',                  // SYMBOLS
        'flags' => 'BANDERAS',                     // FLAGS
        'custom' => 'PERSONALIZADOS',              // CUSTOM
        'user' => 'TUS EMOJIS',                    // YOUR EMOJIS
        'tabs_emojis' => 'EMOJIS',                 // EMOJIS
        'tabs_gifs' => 'GIFS',                     // GIFS
    ],

    'gif' => [
        'tab_history' => 'HISTORIAL',                // HISTORY
        'tab_liked' => 'ME GUSTAN',                  // LIKED
        'tab_tenor' => 'GIFS',                       // GIFS
        'search' => 'BUSCAR GIFS…',                // SEARCH GIFS...
        'loading' => 'Cargando…',                  // Loading...
        'error' => 'No se pudieron cargar los GIFs', // Could not load GIFs
        'empty' => 'Aún no hay nada aquí',         // Nothing here yet
        'powered_by' => 'Con tecnología de KLIPY',  // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Ajustar imagen',                             // Adjust image
        'apply' => 'Aplicar',                                    // Apply
        'cancel' => 'Cancelar',                                  // Cancel
        'reset' => 'Restablecer',                                // Reset
        'zoom' => 'Zoom',                                        // Zoom
        'trim' => 'Recortar',                                    // Trim
        'processing' => 'Procesando…',                         // Processing…
        'drag_hint' => 'Arrastra para reposicionar · desplaza para ampliar', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Cerrar',                 // Close
        'download' => 'Descargar',           // Download
        'open_original' => 'Abrir original', // Open original
    ],

    'image' => [
        'change' => 'Cambiar',        // Change
        'view' => 'Ver',              // View
        'revert' => 'Revertir',       // Revert
        'uploading' => 'Subiendo…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'No autorizado',                 // Unauthorised
        'invalid_pin' => 'PIN no válido',                 // Invalid PIN
        'user_not_found' => 'Usuario no encontrado',       // User not found
        'talk_not_found' => 'Conversación no encontrada', // Talk not found
        'invalid_talk' => 'Conversación no válida',      // Invalid talk
        'access_denied' => 'Acceso denegado',              // Access denied
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n = 1',                        // n = 1
        'MANY' => 'n % 1000000 = 0 and n != 0', // (not in base English)
        'PL' => '',                             // 
        'quote' => [
            '1' => '«…»',   // ‘…’
            '2' => '“…”', // “…”
            '3' => '‘…’', // (not in base English)
        ],
        'apostrophe' => '’',                  // ’
    ],

    'forms' => [
        'archivo.N.SG' => 'archivo', // (not in base English)
        'archivo.N.MANY' => 'de archivos', // (not in base English)
        'archivo.N.PL' => 'archivos', // (not in base English)
        'mensaje.N.SG' => 'mensaje', // (not in base English)
        'mensaje.N.MANY' => 'de mensajes', // (not in base English)
        'mensaje.N.PL' => 'mensajes', // (not in base English)
        'nuevo.ADJ.SG' => 'nuevo', // (not in base English)
        'nuevo.ADJ.MANY' => 'nuevos', // (not in base English)
        'nuevo.ADJ.PL' => 'nuevos', // (not in base English)
        'carácter.N.SG' => 'carácter', // (not in base English)
        'carácter.N.MANY' => 'de caracteres', // (not in base English)
        'carácter.N.PL' => 'caracteres', // (not in base English)
        'mes.N.SG' => 'mes', // (not in base English)
        'mes.N.MANY' => 'de meses', // (not in base English)
        'mes.N.PL' => 'meses', // (not in base English)
        'día.N.SG' => 'día', // (not in base English)
        'día.N.MANY' => 'de días', // (not in base English)
        'día.N.PL' => 'días', // (not in base English)
        'Último.ADJ.SG' => 'Última', // (not in base English)
        'Último.ADJ.MANY' => 'Últimas', // (not in base English)
        'Último.ADJ.PL' => 'Últimas', // (not in base English)
        'gustar.V.PST.SG' => 'gustó', // (not in base English)
        'gustar.V.PST.MANY' => 'gustaron', // (not in base English)
        'gustar.V.PST.PL' => 'gustaron', // (not in base English)
        'amigo.N.MASC.SG' => 'amigo', // (not in base English)
        'amigo.N.FEM.SG' => 'amiga', // (not in base English)
        'ORADOR.N.MASC.SG' => 'ORADOR', // (not in base English)
        'ORADOR.N.FEM.SG' => 'ORADORA', // (not in base English)
        'Orador.N.MASC.SG' => 'Orador', // (not in base English)
        'Orador.N.FEM.SG' => 'Oradora', // (not in base English)
        'El.DET.MASC.SG' => 'El', // (not in base English)
        'El.DET.FEM.SG' => 'La', // (not in base English)
        'el.DET.MASC.SG' => 'el', // (not in base English)
        'el.DET.FEM.SG' => 'la', // (not in base English)
        'este.DET.MASC.SG' => 'este', // (not in base English)
        'este.DET.FEM.SG' => 'esta', // (not in base English)
        'un.DET.MASC.SG' => 'un', // (not in base English)
        'un.DET.FEM.SG' => 'una', // (not in base English)
        'usuario.N.MASC.SG' => 'usuario', // (not in base English)
        'usuario.N.FEM.SG' => 'usuaria', // (not in base English)
        'destinatario.N.MASC.SG' => 'destinatario', // (not in base English)
        'destinatario.N.FEM.SG' => 'destinataria', // (not in base English)
        'desconectado.ADJ.MASC.SG' => 'desconectado', // (not in base English)
        'desconectado.ADJ.FEM.SG' => 'desconectada', // (not in base English)
        'ocupado.ADJ.MASC.SG' => 'ocupado', // (not in base English)
        'ocupado.ADJ.FEM.SG' => 'ocupada', // (not in base English)
        'huérfano.N.MASC.SG' => 'huérfano', // (not in base English)
        'huérfano.N.FEM.SG' => 'huérfana', // (not in base English)
        'anónimo.ADJ.MASC.SG' => 'anónimo', // (not in base English)
        'anónimo.ADJ.FEM.SG' => 'anónima', // (not in base English)
        'mismo.DET.MASC.SG' => 'mismo', // (not in base English)
        'mismo.DET.FEM.SG' => 'misma', // (not in base English)
        'propietario.N.MASC.SG' => 'propietario', // (not in base English)
        'propietario.N.FEM.SG' => 'propietaria', // (not in base English)
        'Amigo.N.MASC.PL' => 'Amigos', // (not in base English)
        'Amigo.N.FEM.PL' => 'Amigas', // (not in base English)
        'amigo.N.MASC.PL' => 'amigos', // (not in base English)
        'amigo.N.FEM.PL' => 'amigas', // (not in base English)
        'Todo.DET.MASC.PL' => 'Todos', // (not in base English)
        'Todo.DET.FEM.PL' => 'Todas', // (not in base English)
        'Bloqueado.ADJ.MASC.PL' => 'Bloqueado', // (not in base English)
        'Bloqueado.ADJ.FEM.PL' => 'Bloqueada', // (not in base English)
        'Seguro.ADJ.MASC.SG' => 'Seguro', // (not in base English)
        'Seguro.ADJ.FEM.SG' => 'Segura', // (not in base English)
        'Activo.ADJ.MASC.SG' => 'Activo', // (not in base English)
        'Activo.ADJ.FEM.SG' => 'Activa', // (not in base English)
        'Desconectado.ADJ.MASC.SG' => 'Desconectado', // (not in base English)
        'Desconectado.ADJ.FEM.SG' => 'Desconectada', // (not in base English)
        'amigo.N.LOW.MASC.PL' => 'amigos', // (not in base English)
        'amigo.N.LOW.FEM.PL' => 'amigas', // (not in base English)
    ],

    'di' => [
        'mex' => [
            'app' => [
                'lang' => 'es-MX',
            ],
            'auth' => [
                'error_fill_fields' => 'Completa todos los campos',
            ],
            'friends' => [
                'add_button' => 'Agregar {amigo.N@target}',
            ],
            'dms' => [
                'empty' => 'Agrega amigos para empezar a chatear',
            ],
            'theatres' => [
                'add' => 'Agregar oyente',
                'no_friends_to_add' => 'No hay {amigo.N@friends} que agregar',
            ],
            'call' => [
                'menu_ptt' => 'Presionar para hablar',
                'menu_video' => 'Video',
            ],
            'chat' => [
                'star' => 'Agregar a Me gusta',
                'editing_with_attachment_error' => 'No puedes agregar adjuntos mientras editas',
                'media_video' => 'video',
                'add_to_group' => 'Agregar al grupo',
                'send_failed' => 'No se pudo enviar el mensaje. Mantén presionado para reintentarlo.',
            ],
            'search' => [
                'has_video' => 'video',
                'error' => 'Ups, se nos cayó la lupa. Eh… ¿puedes intentar buscar otra vez?',
            ],
            'profile' => [
                'add_comment' => 'Agregar comentario',
            ],
            'settings' => [
                'storage_videos' => 'Videos',
            ],
            'add_friend' => [
                'button' => 'Agregar',
                'error_self' => 'No puedes agregarte a ti {mismo.DET@you}',
                'error_system' => 'No se puede agregar al sistema como amigo',
            ],
            'system' => [
                'member_add' => '{actor} agregó a {target}',
            ],
        ],
        'arg' => [
            'app' => [
                'lang' => 'es-AR',
            ],
            'auth' => [
                'error_fill_fields' => 'Completá todos los campos',
                'error_too_many' => 'Demasiados intentos. Esperá unos minutos e intentalo de nuevo.',
                'forgot_instruction' => 'Escribí tu correo electrónico. Si está registrado, un enlace de restablecimiento viaja hacia él.',
                'forgot_sent' => 'Si ese correo está registrado, un enlace de restablecimiento va en camino. Revisá tu bandeja de entrada.',
                'forgot_send_fail' => 'La carta no pudo salir ahora. Intentalo de nuevo más tarde.',
                'reset_mail_ignore' => 'Si no fuiste vos, no le des importancia. No respondas a esta carta.',
                'error_not_verified' => 'Todavía no has entrado por primera vez. Abrí la carta que te enviamos.',
                'enlist_check_mail' => 'Cuenta creada. Una carta con tu P.I.-№ y un código de entrada de un solo uso va en camino. Abrila para entrar por primera vez.',
                'verify_instruction' => 'Reproducí tu P.I.-№ y el código de cuatro letras de la carta.',
                'verify_mail_intro' => 'Te damos la bienvenida. Acá tenés las llaves de tu nueva cuenta pronal.',
                'verify_mail_warn' => 'Reproducí ambos exactamente en la página de entrada. Un solo trazo equivocado quema la cuenta y bloquea el correo. No respondas a esta carta.',
            ],
            'welcome' => [
                'subtitle' => 'Elegí una conversación en la barra lateral o empezá una nueva.',
            ],
            'friends' => [
                'add_button' => 'Agregar {amigo.N@target}',
            ],
            'dms' => [
                'empty' => 'Agregá amigos para empezar a chatear',
            ],
            'servers' => [
                'empty' => 'Unite a un servidor o creá uno',
            ],
            'theatres' => [
                'add' => 'Agregar oyente',
                'no_friends_to_add' => 'No hay {amigo.N@friends} que agregar',
            ],
            'call' => [
                'menu_ptt' => 'Presionar para hablar',
                'menu_video' => 'Video',
            ],
            'chat' => [
                'input_placeholder' => 'Escribí un mensaje…',
                'listener_notice' => 'Sos OYENTE',
                'untrusten_media' => 'Contenido multimedia no confiable — hacé clic para cargarlo',
                'paste_too_long_as_file' => 'Este mensaje es demasiado largo para el chat. ¿Preferís enviarlo como archivo?',
                'star' => 'Agregar a Me gusta',
                'morethan10items' => '¡No podés incrustar más de 10 archivos!',
                'editing_with_attachment_error' => 'No podés agregar adjuntos mientras editás',
                'overlayupload' => 'Dejá de arrastrar para incrustar el archivo',
                'reply_far' => 'Demasiado arriba en el chat. Hacé clic para ir allí.',
                'media_video' => 'video',
                'download' => 'Hacé clic para descargar el archivo subido',
                'add_to_group' => 'Agregar al grupo',
                'go_to_latest' => 'Hacé clic para volver al chat más reciente',
                'empty' => 'Aún no hay mensajes. Decí algo para empezar.',
                'load_failed' => 'No se pudieron cargar los mensajes. Hacé clic para reintentar.',
                'send_failed' => 'No se pudo enviar el mensaje. Mantené presionado para reintentarlo.',
                'send_refused' => 'No se pudo entregar tu mensaje porque no compartís ningún servidor con {el.DET@peer} {destinatario.N@peer} o desactivaste los mensajes directos en el servidor compartido, {el.DET@peer} {destinatario.N@peer} solo acepta mensajes directos de amigos o {el.DET@peer} {destinatario.N@peer} te bloqueó.',
                'send_too_long' => 'Acortá tu mensaje. Hemos fijado el límite en {n} {carácter.N@n} por cortesía hacia los demás.',
            ],
            'search' => [
                'has_video' => 'video',
                'error' => 'Ups, se nos cayó la lupa. Eh… ¿podés intentar buscar otra vez?',
            ],
            'profile' => [
                'pin_limit' => 'Has alcanzado el límite de mensajes fijados. ¿Querés quitar el más antiguo para fijar este mensaje?',
                'add_comment' => 'Agregar comentario',
            ],
            'settings' => [
                'description_placeholder' => 'Escribí algo sobre vos…',
                'storage_videos' => 'Videos',
                'your_pin_warn' => 'Tu PIN es un identificador privado. Compartilo solo con fuentes de confianza.',
                'logout_desc' => 'Finalizá tu sesión actual',
            ],
            'groups' => [
                'create' => 'Escribí un nombre para el grupo',
            ],
            'notifications' => [
                'friend_accept' => 'Ahora sos {amigo.N@you} de {name}',
            ],
            'add_friend' => [
                'button' => 'Agregar',
                'error_invalid_format' => 'Usá el formato: username#1234',
                'error_self' => 'No podés agregarte a vos {mismo.DET@you}',
                'error_system' => 'No se puede agregar al sistema como amigo',
                'error_other' => 'Mmm, no funcionó. Comprobá que las mayúsculas, la ortografía, los espacios y los números sean correctos.',
            ],
            'system' => [
                'member_add' => '{actor} agregó a {target}',
            ],
            'crop' => [
                'drag_hint' => 'Arrastrá para reposicionar · desplazá para ampliar',
            ],
        ],
        'col' => [
            'app' => [
                'lang' => 'es-CO',
            ],
            'auth' => [
                'error_fill_fields' => 'Complete todos los campos',
                'error_too_many' => 'Demasiados intentos. Espere unos minutos e inténtelo de nuevo.',
                'forgot_instruction' => 'Escriba su correo electrónico. Si está registrado, un enlace de restablecimiento viaja hacia él.',
                'forgot_sent' => 'Si ese correo está registrado, un enlace de restablecimiento va en camino. Revise su bandeja de entrada.',
                'forgot_send_fail' => 'La carta no pudo salir ahora. Inténtelo de nuevo más tarde.',
                'reset_mail_ignore' => 'Si no fue usted, no le dé importancia. No responda a esta carta.',
                'error_not_verified' => 'Todavía no ha entrado por primera vez. Abra la carta que le enviamos.',
                'enlist_check_mail' => 'Cuenta creada. Una carta con su P.I.-№ y un código de entrada de un solo uso va en camino. Ábrala para entrar por primera vez.',
                'verify_instruction' => 'Reproduzca su P.I.-№ y el código de cuatro letras de la carta.',
                'verify_mail_subject' => 'Prono — su P.I.-№ y su código de entrada',
                'verify_mail_intro' => 'Le damos la bienvenida. Aquí tiene las llaves de su nueva cuenta pronal.',
                'verify_mail_pin_label' => 'Su P.I.-№',
                'verify_mail_code_label' => 'Su código de entrada de un solo uso',
                'verify_mail_warn' => 'Reproduzca ambos exactamente en la página de entrada. Un solo trazo equivocado quema la cuenta y bloquea el correo. No responda a esta carta.',
            ],
            'welcome' => [
                'greeting' => 'Le damos la bienvenida, {name}',
                'subtitle' => 'Elija una conversación en la barra lateral o empiece una nueva.',
            ],
            'friends' => [
                'add_button' => 'Agregar {amigo.N@target}',
                'empty_blocked' => 'Su puerta no está cerrada para nadie.',
                'error_no_request' => 'No hay ninguna solicitud pendiente que pueda aceptar',
                'error_not_yours' => 'Esa solicitud pendiente no es suya',
            ],
            'dms' => [
                'empty' => 'Agregue amigos para empezar a chatear',
            ],
            'servers' => [
                'empty' => 'Únase a un servidor o cree uno',
            ],
            'theatres' => [
                'add' => 'Agregar oyente',
                'no_friends_to_add' => 'No hay {amigo.N@friends} que agregar',
            ],
            'call' => [
                'menu_ptt' => 'Presionar para hablar',
                'menu_video' => 'Video',
            ],
            'chat' => [
                'input_placeholder' => 'Escriba un mensaje…',
                'listener_notice' => 'Usted es OYENTE',
                'untrusten_media' => 'Contenido multimedia no confiable — haga clic para cargarlo',
                'untrusten_media_confirm' => '¿{Seguro.ADJ@you}? Esto carga el contenido directamente desde su origen, que verá su dirección IP.',
                'paste_too_long_as_file' => 'Este mensaje es demasiado largo para el chat. ¿Prefiere enviarlo como archivo?',
                'star' => 'Agregar a Me gusta',
                'morethan10items' => '¡No puede incrustar más de 10 archivos!',
                'editing_with_attachment_error' => 'No puede agregar adjuntos mientras edita',
                'overlayupload' => 'Deje de arrastrar para incrustar el archivo',
                'reply_far' => 'Demasiado arriba en el chat. Haga clic para ir allí.',
                'media_video' => 'video',
                'download' => 'Haga clic para descargar el archivo subido',
                'add_to_group' => 'Agregar al grupo',
                'no_likes' => 'No hay mensajes que le gusten',
                'go_to_latest' => 'Haga clic para volver al chat más reciente',
                'empty' => 'Aún no hay mensajes. Diga algo para empezar.',
                'start_dm' => 'Este es el comienzo de su historial de mensajes directos con {name}.',
                'start_group' => 'Le damos la bienvenida al comienzo del grupo {name}.',
                'start_channel' => 'Le damos la bienvenida al comienzo del canal {name}.',
                'load_failed' => 'No se pudieron cargar los mensajes. Haga clic para reintentar.',
                'send_failed' => 'No se pudo enviar el mensaje. Mantenga presionado para reintentarlo.',
                'send_refused' => 'No se pudo entregar su mensaje porque no comparte ningún servidor con {el.DET@peer} {destinatario.N@peer} o desactivó los mensajes directos en el servidor compartido, {el.DET@peer} {destinatario.N@peer} solo acepta mensajes directos de amigos o {el.DET@peer} {destinatario.N@peer} {lo.PRON@you} bloqueó.',
                'send_rate_limited' => '¡Está enviando mensajes demasiado rápido!',
                'send_too_long' => 'Acorte su mensaje. Hemos fijado el límite en {n} {carácter.N@n} por cortesía hacia los demás.',
            ],
            'search' => [
                'has_video' => 'video',
                'error' => 'Ups, se nos cayó la lupa. Eh… ¿puede intentar buscar otra vez?',
            ],
            'profile' => [
                'pin_limit' => 'Ha alcanzado el límite de mensajes fijados. ¿Quiere quitar el más antiguo para fijar este mensaje?',
                'add_comment' => 'Agregar comentario',
            ],
            'settings' => [
                'description_placeholder' => 'Escriba algo sobre usted…',
                'storage_videos' => 'Videos',
                'your_pin' => 'Su PIN',
                'your_pin_warn' => 'Su PIN es un identificador privado. Compártalo solo con fuentes de confianza.',
                'logout_desc' => 'Finalice su sesión actual',
                'delete_account_confirm' => '¿Dejar esta cuenta huérfana? Su nombre, correo e imágenes se borran y no se pueden recuperar. Sus mensajes permanecen, atribuidos a {un.DET@you} {huérfano.N@you} {anónimo.ADJ@you}. ¿{Seguro.ADJ@you}?',
            ],
            'mesh' => [
                'prompt_text' => 'La red pronal ha corregido mensajes o miembros que ya ha visto.',
            ],
            'groups' => [
                'create' => 'Escriba un nombre para el grupo',
            ],
            'notifications' => [
                'friend_request' => '{name} le envió una solicitud de amistad',
                'friend_accept' => 'Ahora usted es {amigo.N@you} de {name}',
                'friend_remove' => '{name} {lo.PRON@you} eliminó de sus amigos',
                'mention' => '{name} {lo.PRON@you} mencionó',
                'wall_post' => '{name} escribió en su muro',
                'wall_reply' => '{name} le respondió en un muro',
                'wall_mention' => '{name} {lo.PRON@you} mencionó en un muro',
                'server_invite' => '{name} {lo.PRON@you} invitó a {server}',
            ],
            'add_friend' => [
                'button' => 'Agregar',
                'error_invalid_format' => 'Use el formato: username#1234',
                'error_self' => 'No puede agregarse a usted {mismo.DET@you}',
                'error_system' => 'No se puede agregar al sistema como amigo',
                'error_other' => 'Mmm, no funcionó. Compruebe que las mayúsculas, la ortografía, los espacios y los números sean correctos.',
            ],
            'action_menu' => [
                'set_owner_confirm' => '¿Hacer propietaria a esta persona? Cederá sus derechos de {propietario.N@you}.',
            ],
            'system' => [
                'member_add' => '{actor} agregó a {target}',
                'call_missed' => 'Usted perdió una llamada de {actor}',
            ],
            'emoji' => [
                'user' => 'SUS EMOJIS',
            ],
            'crop' => [
                'drag_hint' => 'Arrastre para reposicionar · desplace para ampliar',
            ],
            'forms' => [
                'lo.PRON.MASC.SG' => 'lo',
                'lo.PRON.FEM.SG' => 'la',
            ],
        ],
    ],
];
