<?php

$S = [
    'app' => [
        'name' => '普羅諾', // Prono
        'lang' => 'zh-Hant',   // en-GB
    ],

    'nav' => [
        'home' => '首頁',          // Home
        'dms' => '私訊',           // Direct Messages
        'groups' => '群組',        // Groups
        'servers' => '伺服器',    // Servers
        'theatres' => '劇院',      // Theatres
        'settings' => '設定',      // Settings
        'notifications' => '通知', // Notifications
    ],

    'auth' => [
        'login_title' => '登入',                               // LOG-IN
        'enlist_title' => '註冊',                              // EN-LIST
        'email_placeholder' => '電子郵件',                   // Electronic Mail
        'password_placeholder' => '密碼',                      // Password
        'password_confirm_placeholder' => '確認密碼',        // Confirm Password
        'name_placeholder' => '顯示名稱',                    // Display Name
        'login_button' => '進入',                              // Enter
        'enlist_button' => '建立帳號',                       // Create Account
        'link_to_enlist' => '建立帳號',                      // Create account
        'link_to_login' => '已有帳號',                       // Already have account
        'error_fill_fields' => '請填寫所有欄位',          // Fill all fields
        'error_invalid_credentials' => '登入資料不正確',  // Invalid credentials
        'error_too_many' => '嘗試次數過多，請等待幾分鐘後再試。', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => '名稱須為 2 至 32 個字元', // Name must be 2-32 characters
        'error_invalid_email' => '電子郵件格式不正確',  // Invalid email format
        'error_password_length' => '密碼至少須有 8 個字元', // Password must be at least 8 characters
        'error_password_mismatch' => '兩次輸入的密碼不一致', // Passwords do not match
        'error_email_exists' => '此電子郵件已被註冊',   // Email already registered
        'error_email_banned' => '此電子郵件已被封鎖。', // This mail is banned.
        'link_to_forgot' => '我忘記密碼了',                // I forgot my password
        'download_client' => '下載 Windows 版普羅諾用戶端', // Download pronal client for Windows
        'download_client_android' => '下載 Android 版普羅諾用戶端', // Download pronal client for Android
        'open_in_client' => '在用戶端中開啟',             // Open in client
        'forgot_title' => '重設',                              // RE-SET
        'forgot_instruction' => '請輸入您的電子郵件。若已註冊，重設連結將寄到該信箱。', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => '寄送重設連結',                 // Send resetting link
        'forgot_sent' => '若該電子郵件已註冊，重設連結已在路上。請查看您的收件匣。', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => '信件暫時無法寄出，請稍後再試。', // The letter could not leave just now. Try again later.
        'back_to_login' => '返回登入',                       // Back to log-in
        'reset_title' => '新密碼',                            // NEW PASS-WORD
        'reset_button' => '儲存並登入',                     // Save & Log-in
        'reset_invalid' => '此重設連結無效或已過期。', // This resetting link is void or has expired.
        'reset_mail_subject' => '普羅諾 — 密碼重設',    // Prono — pass-word reset
        'reset_mail_intro' => '有人要求重設此普羅諾帳號的密碼。', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => '設定新密碼',                   // Set a new pass-word
        'reset_mail_ignore' => '若這不是您本人所為，請不必理會。請勿回覆此信。', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => '電子郵件或 P.I.-№',  // Electronic Mail or P.I.-№
        'error_not_verified' => '您尚未首次進入。請開啟我們寄給您的信。', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => '此帳號已被鎖定。',    // This account is locked.
        'enlist_check_mail' => '帳號已建立。一封載有您的 P.I.-№ 與一次性進入碼的信已在路上。請開啟它以首次進入。', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => '首次進入',                        // FIRST ENTRY
        'verify_instruction' => '請照信中所載，原樣輸入您的 P.I.-№ 與四個字母的代碼。', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-№',                  // P.I.-№
        'verify_code_placeholder' => '四個字母的代碼',    // Four-letter code
        'verify_button' => '進入',                             // Enter
        'verify_invalid_link' => '此進入連結無效或已過期。', // This entry link is void or has expired.
        'verify_burnt' => '已封鎖。',                        // Banned.
        'verify_mail_subject' => '普羅諾 — 您的 P.I.-№ 與進入碼', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => '歡迎。這是您新普羅諾帳號的鑰匙。', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => '您的 P.I.-№',            // Your P.I.-№
        'verify_mail_code_label' => '您的一次性進入碼',  // Your one-time entry code
        'verify_mail_cta' => '首次進入',                     // Enter for the first time
        'verify_mail_warn' => '請在進入頁面上原樣輸入兩者。錯一個字就會燒毀帳號並鎖定信箱。請勿回覆此信。', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => '歡迎，{name}',                         // Welcome, {name}
        'subtitle' => '從側邊欄選擇一個對話，或開始新的對話。', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN：{pin}',                            // PIN: {pin}
    ],

    'friends' => [
        'title' => '好友',                                     // Friends
        'count' => '好友（{count}）',                        // Friends ({count})
        'empty' => '尚無好友',                               // No friends yet
        'add_button' => '新增好友',                          // Add Friend
        'status_friends' => '好友',                            // Friends
        'status_pending' => '待處理',                         // Pending
        'status_declined' => '已拒絕',                        // Declined
        'status_blocked' => '已封鎖',                         // Blocked
        'request_pending' => '請求待處理',                  // Request Pending
        'accept' => '接受',                                    // Accept
        'decline' => '拒絕',                                   // Decline
        'retract' => '收回',                                   // Retract
        'retract_confirm' => '要收回這個好友請求嗎？它將被撤回。', // Retract this friend request? It will be withdrawn.
        'all' => '全部',                                       // All
        'incoming' => '收到的好友請求',                   // Incoming Friend Request
        'outgoing' => '送出的好友請求',                   // Outgoing Friend Request
        'empty_all' => '長船需要船員。',                  // A longship needs a crew.
        'empty_online' => '大廳裡一片寂靜。',            // All is quiet in the hall.
        'empty_pending' => '渡鴉普羅諾沒有東西可送。', // Prono the raven has nothing to carry.
        'empty_blocked' => '您沒有將任何人拒於門外。', // Your door is barred to no one.
        'gather_crew' => '召集船員',                         // Gather a crew
        'error_no_request' => '沒有可供您接受的待處理請求', // No pending request for you to accept
        'error_not_yours' => '這不是您的待處理請求',   // Not your pending request
        'send_message' => '傳送訊息',                        // Send Message
        'ignore' => '忽略',                                    // Ignore
    ],

    'dms' => [
        'title' => '私訊',                         // Direct Messages
        'empty' => '新增好友即可開始傳訊', // Add friends to start messaging
    ],

    'servers' => [
        'title' => '伺服器',                // Servers
        'count' => '伺服器（{count}）',   // Servers ({count})
        'empty' => '加入或建立伺服器', // Join or create a server
    ],

    'theatres' => [
        'title' => '劇院',                               // Theatres
        'count' => '劇院（{count}）',                  // Theatres ({count})
        'empty' => '沒有劇院',                         // No theatres
        'role_speaker' => '發言者',                     // SPEAKER
        'role_listener' => '聆聽者',                    // LISTENER
        'create' => '建立劇院',                        // Create Theatre
        'name_placeholder' => '劇院名稱',              // Theatre name
        'add' => '新增聆聽者',                        // Add listener
        'settings' => '劇院設定',                      // Theatre settings
        'leave' => '離開劇院',                         // Leave theatre
        'leave_confirm' => '要離開這間劇院嗎？',  // Leave this theatre?
        'rename_prompt' => '新的劇院名稱',           // New theatre name
        'broadcast_placeholder' => '向劇院廣播…',   // Broadcast to the theatre...
        'send' => '發送',                                // Transmit
        'no_friends_to_add' => '沒有可新增的好友', // No friends to add
        'promote' => '設為發言者',                    // Make SPEAKER
        'demote' => '設為聆聽者',                     // Make LISTENER
    ],

    'generic' => [
        'cancel' => '取消',  // Cancel
        'yes' => '是',        // Yes
        'no' => '否',         // No
        'confirm' => '確認', // Confirm
    ],

    'connection' => [
        'connecting' => '連線中…', // Connecting...
        'offline' => '網路連線受限或無法使用。',    // Network connectivity limited or unavailable.
    ],

    'call' => [
        'start' => '通話',                                     // Call
        'incoming' => '{name} 來電',                           // Call from {name}
        'accept' => '接聽',                                    // Accept
        'decline' => '拒接',                                   // Decline
        'calling' => '撥號中…',                             // Calling…
        'connecting' => '連線中…',                          // Connecting…
        'failed' => '無法連線（中繼）',                  // Could not connect (relay)
        'in_call' => '通話中',                                // In call
        'mute' => '靜音',                                      // Mute
        'unmute' => '取消靜音',                              // Unmute
        'hang_up' => '掛斷',                                   // Hang up
        'unavailable' => '使用者已離線',                   // User is offline
        'busy' => '使用者忙線中',                          // User is busy
        'declined' => '通話已被拒絕',                      // Call declined
        'ended' => '通話已結束',                            // Call ended
        'mic_denied' => '麥克風存取遭拒',                 // Microphone access denied
        'ringing' => '響鈴中',                                // Ringing
        'call_starter' => '發起人',                           // CS
        'group_incoming' => '{group} 中的群組通話',        // Group call in {group}
        'quality_good' => '連線延遲 {ms} 毫秒，狀況良好', // Connection is {ms} ms, it's good
        'quality_fair' => '連線延遲 {ms} 毫秒，狀況尚可', // Connection is {ms} ms, it's fair
        'quality_poor' => '連線延遲 {ms} 毫秒，狀況不佳', // Connection is {ms} ms, it's poor
        'quality_bad' => '連線延遲 {ms} 毫秒，狀況很差', // Connection is {ms} ms, it's bad
        'menu_microphone' => '麥克風',                        // Microphone
        'menu_speaker' => '喇叭',                              // Speaker
        'menu_noise' => '雜訊抑制',                          // Noise suppression
        'menu_echo' => '回音消除',                           // Echo cancellation
        'menu_gain' => '自動增益',                           // Auto gain
        'menu_ptt' => '按鍵發話',                            // Push to talk
        'menu_sensitivity' => '輸入靈敏度',                 // Input sensitivity
        'menu_call_code' => '通話代碼',                      // Call code
        'menu_camera' => '攝影機',                                     // Camera
        'menu_front' => '前鏡頭',                                      // Front
        'menu_back' => '後鏡頭',                                       // Back
        'menu_audio' => '音訊',                                      // Audio
        'menu_video' => '影片',                                      // Video
        'menu_stream' => '直播',                                     // Stream
        'menu_mirror' => '鏡像',                                     // Mirror
        'menu_resolution' => '解析度',                                 // Resolution
        'menu_fps' => 'FPS',                                        // FPS
        'menu_source' => '來源',                                     // Source
        'menu_change_source' => '變更來源',                              // Change source
        'menu_voice' => '語音',                                      // Voice
        'cap_screens' => '螢幕',                               // Screens
        'cap_programs' => '程式',                              // Programs
        'cap_start' => '開始',                                       // Start
    ],

    'activity' => [
        'heading' => '目前活動中', // Now active
        'elapsed' => '已經過',       // elapsed
        'left' => '剩餘',             // left
        'paused' => '已暫停。',     // Paused.
        'playing' => '遊玩中',       // Playing
        'streaming' => '直播中',     // Streaming
        'listening' => '聆聽中',     // Listening
        'watching' => '觀看中',      // Watching
        'competing' => '競賽中',     // Competing
        'listening_to' => '聆聽中',  // Listening to
        'competing_in' => '競賽中',  // Competing in
    ],

    'chat' => [
        'input_placeholder' => '輸入訊息…',                // Type a message...
        'filelarge' => '第 {n} 個檔案過大，無法上傳。', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => '無法載入附件',        // Attachment could not be loaded
        'previewuploadattachment' => '上傳中 {percentage} %', // Up-loading {percentage} %
        'listener_notice' => '您是聆聽者',                  // You are a LISTENER
        'edited' => '（已編輯）',                           // (edited)
        'untrusten_media' => '不受信任的媒體 — 點擊以載入', // Untrusted media — click to load
        'untrusten_media_confirm' => '確定嗎？這會直接從來源載入媒體，來源將看到您的 IP 位址。', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => '正在輸入…',                        // is typing...
        'are_typing' => '正在輸入…',                       // are typing...
        'replying_to' => '回覆給',                            // Replying to
        'like' => '讚',                                         // Like
        'paste_too_long_as_file' => '這則訊息太長，不適合聊天。要改以檔案傳送嗎？', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => '回覆',                                     // Reply
        'edit' => '編輯',                                      // Edit
        'delete' => '刪除',                                    // Delete
        'copy' => '複製',                                      // Copy
        'copy_raw' => '複製原文',                            // Copy raw
        'remove_like' => '收回讚',                            // Remove like
        'remove_likes' => '收回讚',                           // Remove likes
        'cut' => '剪下',                                       // Cut
        'paste' => '貼上',                                     // Paste
        'copy_image' => '複製圖片',                          // Copy image
        'copy_frame' => '複製影格',                          // Copy frame
        'copy_link' => '複製連結',                           // Copy link
        'open' => '開啟',                                      // Open
        'star' => '加入已按讚',                             // Add to liked
        'unstar' => '從已按讚中移除',                     // Remove from liked
        'copied' => '已複製',                                 // Copied
        'morethan10items' => '最多只能嵌入 10 個檔案！', // You can not embed more than 10 files !
        'editing_message' => '正在編輯訊息',               // Editing Message
        'editing_with_attachment_error' => '編輯時無法新增附件', // Attachments cannot be added while editing
        'overlayupload' => '停止拖曳即可嵌入檔案',     // Stop dragging to embed the file
        'unknown' => '未知',                                   // Unknown
        'said' => '說',                                         // said
        'reply_text' => '{actor}於{time}說：{quote}',
        'reply_empty' => '{actor}說：{quote}',
        'reply_preview' => '{author}：{quote}',
        'reply_media' => '{actor} 於 {time} 傳送的{kind}',   // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor} 於 {time} 傳送的附件', // {actor}’s sent attachment at {time}
        'reply_unavailable' => '原訊息無法使用',          // Original message unavailable
        'reply_far' => '在聊天室更上方。點擊前往。', // Too far up the chat. Click to go there.
        'media_image' => '圖片',                               // image
        'media_video' => '影片',                               // video
        'media_audio' => '音訊',                               // audio
        'media_file' => '檔案',                                // file
        'download' => '點擊下載已上傳的檔案',          // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} 個檔案 @ {size} KB',            // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => '建立群組',                        // Create Group
        'add_to_group' => '加入群組',                        // Add to Group
        'likes' => '讚',                                        // Likes
        'new_message_scroll_klick' => '{n} 則新訊息',        // {n} new {message.N@n}
        'liked_attachment' => '附件 @ {time}',                 // Attachment @ {time}
        'no_likes' => '沒有按讚的訊息',                   // No liked messages
        'group_settings' => '群組設定',                      // Group Settings
        'leave_group' => '離開群組',                         // Leave Group
        'leave_confirm' => '要離開這個群組嗎？',        // Leave this group?
        'go_to_latest' => '點擊回到最新的聊天',         // Click to go back to Latest chat
        'empty' => '尚無訊息。說點什麼開始吧。',    // No messages yet. Say something to get started.
        'start_dm' => '這是您與 {name} 的私訊紀錄開端。', // This is the beginning of your direct message history with {name}.
        'start_group' => '歡迎來到 {name} 群組的開端。', // Welcome to the beginning of the {name} group.
        'start_channel' => '歡迎來到 {name} 頻道的開端。', // Welcome to the beginning of the {name} channel.
        'load_failed' => '無法載入訊息。點擊重試。', // Could not load messages. Click to retry.
        'send_failed' => '訊息傳送失敗。按住即可重試。', // Failed to send message. Hold to retry.
        'resend' => '重新傳送訊息',                        // Resend message
        'send_refused' => '您的訊息無法送達，因為您與收件者沒有共同的伺服器，或您在共同的伺服器上停用了私訊、收件者只接受好友的私訊，或您已被收件者封鎖。', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => '您傳送訊息的速度太快了！', // You're sending messages too quickly!
        'send_too_long' => '請縮短您的訊息。為了體貼他人，我們將上限設為 {n} 個字元。', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => '搜尋',                                     // Search
        'dm_with' => '搜尋與 {name} 的私訊',               // Search DM with {name}
        'in' => '在 {name} 中搜尋',                          // Search in {name}
        'filter_from' => '來自',                               // from
        'filter_mentions' => '提及',                           // mentions
        'filter_has' => '包含',                                // has
        'answer_user' => '使用者',                            // user
        'answer_has' => '連結、嵌入內容或檔案',        // link, embed or file
        'has_link' => '連結',                                  // link
        'has_embed' => '嵌入內容',                           // embed
        'has_file' => '檔案',                                  // file
        'has_video' => '影片',                                 // video
        'has_image' => '圖片',                                 // image
        'has_sound' => '聲音',                                 // sound
        'header_options' => '搜尋選項',                      // Search Options
        'header_from' => '來自使用者',                      // From User
        'header_mentions' => '提及使用者',                  // Mentions User
        'header_has' => '訊息包含',                          // Message Contains
        'header_history' => '歷史紀錄',                      // History
        'clear_history' => '清除搜尋紀錄',                 // Clear Search History
        'no_results' => '我們上天下海都找遍了，可惜找不到任何結果。', // We searched far and wide. Unfortunately, no results were found.
        'error' => '糟糕，我們把放大鏡弄掉了。呃…您可以再搜尋一次試試嗎？', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => '個人檔案詳情',                   // Profile details
        'pin_label' => 'PIN：{pin}',                        // PIN: {pin}
        'message_button' => '傳訊',                        // Message
        'block_button' => '封鎖',                          // Block
        'unblock_button' => '解除封鎖',                  // Unblock
        'block_confirm' => '要封鎖這位使用者嗎？', // Block this user?
        'shared_friends' => '共同好友',                  // Shared Friends
        'shared_servers' => '共同伺服器',               // Shared Servers
        'shared_theatres' => '共同劇院',                 // Shared Theatres
        'no_shared_friends' => '沒有共同好友',         // No shared friends
        'no_shared_servers' => '沒有共同伺服器',      // No shared servers
        'no_shared_theatres' => '沒有共同劇院',        // No shared theatres
        'pin_limit' => '已達釘選上限。要移除最舊的釘選訊息以釘選這則訊息嗎？',                                   // You have reached the pin limit. Would you like to remove the oldest pin to pin this message ?
        'joined' => '加入日期：',                                      // Joined:
        'friends_since' => '成為好友：',                               // Friends since:
        'go_to_message' => '前往訊息',                               // Go to message
        'add_comment' => '新增留言',                                 // Add comment
        'post' => '發佈',                                        // Post
    ],

    'settings' => [
        'title' => '設定',                                     // Settings
        'account_section' => '帳號與安全',                  // Account & Security
        'session_section' => '工作階段',                     // Session
        'images_section' => '圖片',                            // Images
        'profile_section' => '個人檔案',                     // Profile
        'description' => '簡介',                               // Description
        'description_placeholder' => '寫點關於您自己的事…', // Write something about yourself…
        'description_preview' => '預覽',                       // Preview
        'preview_profile' => '個人檔案',                     // Profile
        'preview_friend' => '好友清單',                      // Friend list
        'preview_speaker' => '劇院發言者',                  // Theatre speaker
        'preview_chat' => '聊天訊息',                        // Chat message
        'language' => '語言',                                  // Language
        'dialect' => '方言',                                         // Dialect
        'lang_auto' => '自動',                                 // Automatic
        'seperator' => '分隔碼',                              // Separator
        'sex' => '性別',                                       // Sex
        'sex_female' => '女',                                   // M
        'sex_male' => '男',                                     // K
        'dm' => '深色模式',                                  // Dark Mode
        'appearance' => '外觀',                                // Appearance
        'theme' => '主題',                                     // Theme
        'theme_light' => '淺色',                               // Light
        'theme_dark' => '深色',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => '自訂',                              // Custom
        'fonts_reading' => '字型與閱讀',                    // Fonts & reading
        'font_size' => '字型大小',                           // Font size
        'message_spacing' => '訊息間距',                     // Message spacing
        'line_height' => '行高',                               // Line height
        'letter_spacing' => '字元間距',                      // Letter spacing
        'chat_group' => '聊天',                                // Chat
        'emoji_convert' => '將文字轉換為表情符號',     // Convert text to emoji
        'v31np_down' => '向下開啟 .v31np',                   // Open .v31np downwards
        'show_blocked' => '顯示已封鎖的訊息',            // Show blocked messages
        'storage' => '儲存空間',                             // Storage
        'storage_device' => '普羅諾佔用了這部裝置的 {p}', // Prono uses {p} of this device
        'storage_videos' => '影片',                            // Videos
        'storage_photos' => '相片',                            // Photos
        'storage_files' => '檔案',                             // Files
        'storage_packs' => '檔案包',                          // Packs
        'storage_pfps' => '個人檔案相片',                  // Profile photos
        'storage_gifs' => 'GIF 與表情符號',                 // GIFs & emojis
        'storage_mesh' => '網狀網路代傳',                  // Mesh carry
        'storage_messages' => '訊息',                          // Messages
        'storage_other' => '其他',                             // Other
        'storage_autodelete' => '自動刪除快取媒體',      // Auto-delete cached media
        'storage_direct' => '私訊',                            // Direct
        'storage_groups' => '群組',                            // Groups
        'storage_servers' => '伺服器',                        // Servers
        'storage_cap' => '快取大小上限',                   // Maximum cache size
        'storage_on_device' => '在這部裝置上',             // On this device
        'storage_chat_days' => '移除超過此期限未開啟的聊天', // Drop chats unopened for
        'storage_chat_msgs' => '每個聊天保留的訊息數', // Messages kept per chat
        'storage_gif_history' => 'GIF 歷史紀錄',             // GIF history
        'storage_gif_searches' => '保留的 GIF 搜尋紀錄數', // GIF searches kept
        'storage_emoji_days' => '最近使用表情符號的時間範圍', // Recent emojis span
        'storage_embeds' => '連結預覽',                      // Link previews
        'storage_avatars' => '他人的個人檔案相片',      // Profile photos of others
        'storage_my_pfps' => '我的舊個人檔案相片',      // My old profile photos
        'storage_chats' => '聊天',                             // Chats
        'storage_media' => '媒體',                             // Media
        'storage_audio' => '音訊',                             // Audio
        'storage_size' => '大小',                              // Size
        'storage_date' => '日期',                              // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 天',                                   // 1 day
        'step_week' => '1 週',                                  // 1 week
        'step_month' => '1 個月',                              // 1 month
        'step_months' => '{n} 個月',                           // {n} {month.N@n}
        'step_days' => '{n} 天',                                // {n} {day.N@n}
        'step_year' => '1 年',                                  // 1 year
        'step_never' => '永不',                                // Never
        'step_all' => '全部',                                  // All
        'step_last' => '最近 {n} 張',                         // Last {n}
        'overlay_position' => '覆蓋層位置',                 // Overlay position
        'pangram_1' => '清晨的山間飄著薄霧，鳥兒在樹梢輕聲歌唱。', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => '巷口那家老麵店的牛肉湯，香氣總能傳到街尾。', // Pack my box with five dozen liquor jugs.
        'pangram_3' => '週末要不要一起去河堤騎腳踏車，順便看夕陽？', // How vexingly quick daft zebras jump!
        'pangram_4' => '窗外下起了滂沱大雨，幸好我出門前帶了傘。', // Sphinx of black quartz, judge my vow.
        'pangram_5' => '圖書館三樓靠窗的座位，是整座城市最安靜的角落。', // The five boxing wizards jump quickly.
        'pangram_6' => '阿嬤種的蘿蔔又大又甜，鄰居們都搶著要。', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => '夜空繁星點點，銀河彷彿一條發光的緞帶。', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => '火車緩緩駛進月台，旅客提起行李準備上車。', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => '請記得澆花、餵貓，還有把冰箱裡的鮮奶喝完！', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => '龍舟競渡時鼓聲震天，兩岸觀眾齊聲喝采。', // Mr Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => '允許豐富狀態顯示嗎？',     // Allow rich presence?
        'close' => '關閉',                                     // Close
        'your_pin' => '您的 PIN',                              // Your PIN
        'frni_label' => 'FRNÍ',                                      // FRNÍ
        'public_pin_label' => 'PIN',                                // PIN
        'private_pin_label' => 'PPIN',                               // PPIN
        'your_pin_warn' => '您的 PIN 是私人識別碼，請只分享給可信任的對象。', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => '顯示名稱',                        // Display Name
        'change_name' => '更改名稱',                         // Change Name
        'localsettings' => '地區設定',                       // Locale
        'change_password' => '更改密碼',                     // Change Password
        'current_password' => '目前的密碼',                 // Current Password
        'new_password' => '新密碼',                           // New Password
        'confirm_password' => '確認密碼',                    // Confirm Password
        'avatar' => '大頭貼',                                 // Avatar
        'ambiance' => '氛圍圖片',                            // Ambiance Image
        'upload_avatar' => '上傳大頭貼',                    // Upload Avatar
        'upload_ambiance' => '上傳氛圍圖片',               // Upload Ambiance
        'max_size' => '上限 500 KB',                           // Max 500 KB
        'logout' => '登出',                                    // Logout
        'logout_desc' => '結束您目前的工作階段',       // End your current session
        'save' => '儲存',                                      // Save
        'saved' => '已儲存',                                  // Saved
        'error_name_taken' => '名稱已被使用',              // Name already taken
        'error_wrong_password' => '密碼錯誤',                // Wrong password
        'error_file_too_large' => '檔案過大（上限 500 KB）', // File too large (max 500 KB)
        'error_invalid_file' => '檔案類型無效',            // Invalid file type
        'notifications' => '通知',                             // Notifications
        'global_mute' => '全域靜音',                         // Global Mute
        'notification_types' => '通知類型',                  // Notification Types
        'friend_requests' => '好友請求',                     // Friend Requests
        'muting_settings' => '靜音設定',                     // Muting Settings
        'friend_mute' => '好友請求通知靜音',             // Friend request notification mute
        'friend_change_mute' => '好友變動通知靜音',      // Friend change notification mute
        'message_mute' => '訊息通知靜音',                  // Message notification mute
        'call_mute' => '通話通知靜音',                     // Call notification mute
        'friend_changes' => '好友已接受或已移除',       // Friend accepted or removed
        'wall_posts' => '我塗鴉牆上的貼文',                                      // Posts on my wall
        'wall_replies' => '塗鴉牆上對我的回覆',                                    // Replies to me on walls
        'wall_mentions' => '塗鴉牆上的提及',                                   // Mentions on walls
        'direct_messages' => '私訊',                           // Direct Messages
        'server_mentions' => '提及',                           // Mentions
        'mention_mute_prompt' => '提及通知靜音',           // Mention notification mute
        'lock_preview' => '鎖定畫面預覽',                  // Lock screen preview
        'lock_full' => '顯示傳送者與訊息',               // Show sender and message
        'lock_sender' => '僅顯示傳送者',                   // Show sender only
        'lock_none' => '不顯示任何內容',                  // Show nothing
        'account_settings' => '帳號設定',                    // ACCOUNT SETTINGS
        'current_email' => '目前的電子郵件',              // Current Electronic Mail
        'friend_request_filtering' => '好友請求篩選',      // Friend Request Filtering
        'filter_everyone' => '所有人',                        // Everyone
        'filter_fof' => '僅限好友的好友',                 // Only friends of friends
        'dm_permissions' => '私訊權限',                      // Direct Message Permissions
        'dm_server_members' => '允許伺服器成員傳送私訊', // Allow DMs from Server Members
        'dm_theatre_speakers' => '允許劇院發言者傳送私訊', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => '允許劇院聆聽者傳送私訊', // Allow DMs from Theatre listeners
        'dm_groups' => '允許群組傳送私訊',               // Allow DMs from groups
        'dm_strangers' => '允許陌生人傳送私訊',         // Allow DMs from strangers
        'can_be_callen_by' => '語音通話權限',              // Voice Chat Permissions
        'vc_server_members' => '允許伺服器成員發起語音通話', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => '允許劇院發言者發起語音通話', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => '允許劇院聆聽者發起語音通話', // Allow Voice Chats from Theatre listeners
        'vc_groups' => '允許群組發起語音通話',         // Allow Voice Chats from groups
        'vc_strangers' => '允許陌生人發起語音通話',   // Allow Voice Chats from strangers
        'wall_permissions' => '可在我塗鴉牆發文的對象',                                // Writers of My Wall
        'wall_friends' => '好友',                                    // Friends
        'wall_fof' => '好友的好友',                                        // Friends of friends
        'wall_all' => '所有人',                                        // Everyone
        'chat_settings' => '聊天設定',                       // Chat Settings
        'split_text_prompt' => '分割過長的訊息',          // Split long messages
        'setting_apperance' => '在同一頁顯示所有設定', // Show all settings on one page
        'junicode_show_prompt' => '使用網站的襯線體版本', // Use the serif version of the website
        'maru_marks' => '使用圓圈（丸）標記版本',     // Use the maru versions
        'off_set' => '時差',                                   // Time offset
        'day_time_saving' => '日光節約時間',               // Daylight saving time
        'session_management' => '工作階段管理',            // Session Management
        'log_all_out' => '全部登出［結束所有工作階段］', // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => '裝置',                           // Devices
        'this_device' => '這部裝置',                         // This device
        'log_out_device' => '登出',                            // Log out
        'devices_empty' => '沒有使用中的裝置',           // No active devices
        'view_people' => '顯示成員',                         // Show members
        'delete_account' => '刪除帳號',                      // Delete account
        'node_section' => '節點',                              // Node
        'node_carry' => '為他人代傳',                       // Carry for others
        'node_cap' => '代傳封包的儲存空間',             // Storage for carried packets
        'node_links' => '連線管道',                          // Links
        'node_lan' => '同一網路',                            // Same network
        'node_radio' => '藍牙與 Wi-Fi Direct',                // Bluetooth and Wi-Fi Direct
        'node_internet' => '網際網路',                       // Internet
        'node_order' => '傳送順序',                          // Send order
        'node_order_api1' => 'API1 優先',                      // API1 first
        'node_order_mesh' => '節點對節點優先',            // Node to node first
        'delete_account_confirm' => '要讓這個帳號成為孤兒嗎？您的名稱、電子郵件與圖片將被清除且無法復原。您的訊息會保留，並歸屬於一位匿名孤兒。確定嗎？', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => '普羅諾網路已更正您看過的訊息或成員。', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => '立即更正',                          // Correct now
        'prompt_later' => '稍後',                              // Later
    ],

    'groups' => [
        'title' => '群組',                    // Groups
        'count' => '群組（{count}）',       // Groups ({count})
        'empty' => '尚無群組',              // No groups yet
        'group_of' => '群組成員：{names}', // Group of : {names}
        'create' => '請輸入群組名稱',    // Enter a name for the group
    ],

    'status' => [
        'online' => '線上',           // Online
        'away' => '離開',             // Away
        'dnd' => '請勿打擾',        // Do Not Disturb
        'offline' => '離線',          // Offline
        'set_status' => '設定狀態', // Set Status
    ],

    'notifications' => [
        'title' => '通知',                                   // Notifications
        'empty' => '沒有通知',                             // No notifications
        'friend_request' => '{name} 向您發出好友請求', // {name} sent you a friend request
        'friend_accept' => '您與 {name} 現在是好友了', // You are now friends with {name}
        'friend_remove' => '{name} 已將您移出好友',     // {name} removed you as a friend
        'mention' => '{name} 提到了您',                    // {name} mentioned you
        'wall_post' => '{name} 在您的塗鴉牆上留言了',                                     // {name} wrote on your wall
        'wall_reply' => '{name} 在塗鴉牆上回覆了您',                                    // {name} replied to you on a wall
        'wall_mention' => '{name} 在塗鴉牆上提到了您',                                  // {name} mentioned you on a wall
        'server_invite' => '{name} 邀請您加入 {server}',  // {name} invited you to {server}
        'mark_read' => '標為已讀',                         // Mark as read
        'clear_all' => '全部清除',                         // Clear all
        'as_of' => '截至 {date}',                            // As of {date}
        'channel_messages' => '訊息',                        // Messages
        'channel_calls' => '通話',                           // Calls
        'channel_service' => '背景連線',                   // Background connection
        'service_text' => '正在接收通知',                // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'username#1234',                        // username#1234
        'button' => '新增',                                    // Add
        'success' => '好友請求已送出',                    // Friend request sent
        'error_not_found' => '找不到使用者',               // User not found
        'error_invalid_format' => '請使用格式：username#1234', // Use format: username#1234
        'error_self' => '無法新增自己',                    // Cannot add yourself
        'error_already_friends' => '已經是好友',            // Already friends
        'error_pending' => '請求待處理',                    // Request pending
        'error_blocked' => '已封鎖',                          // Blocked
        'error_system' => '無法將系統加為好友',         // Cannot friend system
        'error_other' => '嗯，沒有成功。請再次確認大小寫、拼字、空格和數字是否正確。', // Hm, didn't work. Double check that the capitalisation, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => '設定',                          // Settings
        'set_status' => '設定狀態',                  // Set Status
        'view_profile' => '檢視個人檔案',          // View Profile
        'open_my_profile' => '開啟我的個人檔案', // Open my profile
    ],

    'recent' => [
        'title' => '最近的對話', // Recent Conversations
        'empty' => '尚無對話',    // No conversations yet
    ],

    'people' => [
        'title' => '人物與伺服器', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => '開啟個人檔案',                  // Open profile
        'search_from' => '搜尋訊息',                         // Search messages
        'read_all' => '全部標為已讀',                      // Read all
        'silence' => '靜音',                                   // Silence
        'unsilence' => '取消靜音',                           // Unsilence
        'pin' => '釘選',                                       // Pin
        'unpin' => '取消釘選',                               // Unpin
        'close' => '關閉',                                     // Close
        'remove_friend' => '移除好友',                       // Remove Friend
        'leave_group' => '離開群組',                         // Leave group
        'remove_from_group' => '移出群組',                   // Remove from group
        'set_owner' => '設為擁有者',                        // Make owner
        'set_owner_confirm' => '要讓此人成為擁有者嗎？您將交出自己的擁有者權限。', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => '要將此人移出群組嗎？', // Remove this person from the group?
        'block_confirm' => '要封鎖這位使用者嗎？你們將不再看到彼此。', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} 加入了 {target}',            // {actor} added {target}
        'member_remove' => '{actor} 移除了 {target}',         // {actor} removed {target}
        'member_leave' => '{actor} 離開了',                   // {actor} left
        'member_join' => '{actor} 加入了',                    // {actor} joined
        'call' => '{actor} 發起了通話，持續 {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => '您錯過了 {actor} 的來電',       // You missed a call from {actor}
        'group_rename' => '{actor} 將群組命名為「{name}」', // {actor} named the group « {name} »
        'group_icon' => '{actor} 更換了群組圖示',         // {actor} changed the group icon
        'group_create' => '{actor} 建立了群組',             // {actor} created the group
        'owner_change' => '{target} 現在是擁有者',         // {target} is now the owner
        'friend' => '{actor} 與 {target} 現在是好友了',   // {actor} and {target} are now friends
        'like' => '{actor} 對 {n} 則訊息按讚',             // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => '搜尋表情符號…',        // SEARCH EMOJIS...
        'not_found' => '找不到表情符號',     // NO EMOJIS FOUND
        'recents' => '最近使用的表情符號', // RECENT EMOJIS
        'smileys' => '笑臉與情緒',             // SMILEYS AND EMOTION
        'people' => '人物與身體',              // PEOPLE AND BODY
        'animals' => '動物與自然',             // ANIMALS AND NATURE
        'food' => '飲食',                         // FOOD AND DRINK
        'activities' => '活動',                   // ACTIVITIES
        'travel' => '旅行與地點',              // TRAVEL & PLACES
        'objects' => '物品',                      // OBJECTS
        'symbols' => '符號',                      // SYMBOLS
        'flags' => '旗幟',                        // FLAGS
        'custom' => '自訂',                       // CUSTOM
        'user' => '您的表情符號',             // YOUR EMOJIS
        'tabs_emojis' => '表情符號',            // EMOJIS
        'tabs_gifs' => 'GIF',                       // GIFS
    ],

    'gif' => [
        'tab_history' => '歷史紀錄',                // HISTORY
        'tab_liked' => '已按讚',                     // LIKED
        'tab_tenor' => 'GIF',                           // GIFS
        'search' => '搜尋 GIF…',                    // SEARCH GIFS...
        'loading' => '載入中…',                    // Loading...
        'error' => '無法載入 GIF',                  // Could not load GIFs
        'empty' => '這裡還沒有東西',             // Nothing here yet
        'powered_by' => '由 KLIPY 提供技術支援', // Powered by KLIPY
    ],

    'crop' => [
        'title' => '調整圖片',                               // Adjust image
        'apply' => '套用',                                     // Apply
        'cancel' => '取消',                                    // Cancel
        'reset' => '重設',                                     // Reset
        'zoom' => '縮放',                                      // Zoom
        'trim' => '裁切',                                      // Trim
        'processing' => '處理中…',                          // Processing…
        'drag_hint' => '拖曳以重新定位 · 捲動以縮放', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => '關閉',               // Close
        'download' => '下載',            // Download
        'open_original' => '開啟原圖', // Open original
    ],

    'image' => [
        'change' => '更換',          // Change
        'view' => '檢視',            // View
        'revert' => '還原',          // Revert
        'uploading' => '上傳中…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => '未經授權',         // Unauthorised
        'invalid_pin' => 'PIN 無效',            // Invalid PIN
        'user_not_found' => '找不到使用者', // User not found
        'talk_not_found' => '找不到對話',    // Talk not found
        'invalid_talk' => '對話無效',         // Invalid talk
        'access_denied' => '存取遭拒',        // Access denied
    ],

    'rules' => [
        'quote' => [
            '1' => '「…」', // ‘…’
            '2' => '『…』', // “…”
        ],
        'apostrophe' => '', // ’
    ],
];
