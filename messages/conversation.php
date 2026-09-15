<?php
// messages/conversation.php - Afficher une conversation Medeval 2026 (multilingue)
session_start();

// ==================== GESTION DE LA LANGUE ====================
$langues_disponibles = ['fr', 'en', 'ru'];
$langue_par_defaut = 'fr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $langues_disponibles)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$langue = $_SESSION['lang'] ?? $langue_par_defaut;

// ==================== TRADUCTIONS ====================
$traductions = [
    'fr' => [
        // Page title
        'page_title' => 'Conversation - Medeval 2026',
        // Header / Navigation
        'logo_text' => 'Medeval',
        'connected_as' => 'Connecté en tant que:',
        'back_to_inbox' => 'Retour',
        // Conversation header
        'conversation_with' => 'Conversation avec :',
        'created_on' => 'Créée le',
        // Empty state
        'no_messages_title' => 'Aucun message pour le moment',
        'no_messages_text' => 'Soyez le premier à écrire dans cette conversation.',
        // Message meta
        'today_at' => "Aujourd'hui à",
        'yesterday_at' => 'Hier à',
        'sent_status_sent' => 'Envoyé',
        'sent_status_read' => 'Lu',
        // Reply form
        'reply_placeholder' => 'Écrivez votre message...',
        'add_files' => 'Ajouter des fichiers',
        'send_button' => 'Envoyer',
        // File upload
        'file_upload_help' => 'Formats acceptés: images, PDF, documents',
        // Status messages
        'error_empty_message' => 'Veuillez écrire un message.',
        'error_send_failed' => 'Erreur lors de l\'envoi du message.',
        // Participant types
        'participant_patient' => '👤 Patient',
        'participant_clinique' => '🏥 Clinique',
        'participant_admin' => '⚙️ Admin',
        // Error messages
        'access_denied' => 'accès non autorisé',
        'conversation_not_found' => 'conversation introuvable',
    ],
    'en' => [
        'page_title' => 'Conversation - Medeval 2026',
        'logo_text' => 'Medeval',
        'connected_as' => 'Logged in as:',
        'back_to_inbox' => 'Back',
        'conversation_with' => 'Conversation with:',
        'created_on' => 'Created on',
        'no_messages_title' => 'No messages yet',
        'no_messages_text' => 'Be the first to write in this conversation.',
        'today_at' => 'Today at',
        'yesterday_at' => 'Yesterday at',
        'sent_status_sent' => 'Sent',
        'sent_status_read' => 'Read',
        'reply_placeholder' => 'Write your message...',
        'add_files' => 'Add files',
        'send_button' => 'Send',
        'file_upload_help' => 'Accepted formats: images, PDF, documents',
        'error_empty_message' => 'Please write a message.',
        'error_send_failed' => 'Error sending message.',
        'participant_patient' => '👤 Patient',
        'participant_clinique' => '🏥 Clinic',
        'participant_admin' => '⚙️ Admin',
        'access_denied' => 'access denied',
        'conversation_not_found' => 'conversation not found',
    ],
    'ru' => [
        'page_title' => 'Беседа - Medeval 2026',
        'logo_text' => 'Medeval',
        'connected_as' => 'Вход как:',
        'back_to_inbox' => 'Назад',
        'conversation_with' => 'Беседа с:',
        'created_on' => 'Создано',
        'no_messages_title' => 'Пока нет сообщений',
        'no_messages_text' => 'Будьте первым, кто напишет в этой беседе.',
        'today_at' => 'Сегодня в',
        'yesterday_at' => 'Вчера в',
        'sent_status_sent' => 'Отправлено',
        'sent_status_read' => 'Прочитано',
        'reply_placeholder' => 'Напишите сообщение...',
        'add_files' => 'Добавить файлы',
        'send_button' => 'Отправить',
        'file_upload_help' => 'Допустимые форматы: изображения, PDF, документы',
        'error_empty_message' => 'Пожалуйста, напишите сообщение.',
        'error_send_failed' => 'Ошибка при отправке сообщения.',
        'participant_patient' => '👤 Пациент',
        'participant_clinique' => '🏥 Клиника',
        'participant_admin' => '⚙️ Админ',
        'access_denied' => 'доступ запрещен',
        'conversation_not_found' => 'беседа не найдена',
    ],
];

function __($key) {
    global $traductions, $langue;
    return $traductions[$langue][$key] ?? $traductions['fr'][$key] ?? $key;
}

function add_lang_param($url) {
    global $langue, $langue_par_defaut;
    $separator = (strpos($url, '?') === false) ? '?' : '&';
    if (strpos($url, 'lang=') !== false) {
        return preg_replace('/([?&])lang=[^&]*/', '$1lang=' . $langue, $url);
    } else {
        return $url . $separator . 'lang=' . $langue;
    }
}

// Définir le chemin absolu
define('BASE_PATH', 'C:/xampp/phpMyAdmin/MedEval/');

// Inclure les fichiers avec chemin absolu
require_once BASE_PATH . 'includes/db_connect.php';
require_once BASE_PATH . 'includes/functions.php';

// Vérifier le type d'utilisateur connecté
$user_type = null;
$user_id = null;
$user_name = null;

if (isset($_SESSION['utilisateur_id'])) {
    $user_type = 'patient';
    $user_id = $_SESSION['utilisateur_id'];
    $user_name = $_SESSION['utilisateur_nom'];
    $redirect_fallback = '../service.php';
} elseif (isset($_SESSION['centre_logged_in'])) {
    $user_type = 'clinique';
    $user_id = $_SESSION['centre_id'];
    $user_name = $_SESSION['centre_nom'];
    $redirect_fallback = '../centre_sante.php';
} elseif (isset($_SESSION['admin_logged_in'])) {
    $user_type = 'admin';
    $user_id = $_SESSION['admin_id'];
    $user_name = $_SESSION['admin_nom'];
    $redirect_fallback = '../service_admin.php';
} else {
    header("Location: ../index.php");
    exit();
}

$conversation_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Vérifier l'accès à la conversation
if (!can_access_conversation($conn, $conversation_id, $user_type, $user_id)) {
    header("Location: " . add_lang_param("inbox.php?error=" . urlencode(__('access_denied'))));
    exit();
}

// Récupérer les informations de la conversation
$stmt = $conn->prepare("SELECT * FROM conversations WHERE id = ?");
$stmt->execute([$conversation_id]);
$conversation = $stmt->fetch();

if (!$conversation) {
    header("Location: " . add_lang_param("inbox.php?error=" . urlencode(__('conversation_not_found'))));
    exit();
}

// Récupérer les participants
$stmt = $conn->prepare("SELECT user_type, user_id FROM conversation_participants WHERE conversation_id = ?");
$stmt->execute([$conversation_id]);
$participants = $stmt->fetchAll();

// Identifier l'autre participant
$other_participant = null;
foreach ($participants as $p) {
    if ($p['user_type'] != $user_type || $p['user_id'] != $user_id) {
        $other_participant = $p;
        break;
    }
}

$other_name = "Destinataire";
if ($other_participant) {
    $other_name = get_user_name($conn, $other_participant['user_type'], $other_participant['user_id']);
}

// Récupérer tous les messages de la conversation
$messages = get_conversation_messages($conn, $conversation_id, $user_type, $user_id);

// Traitement de l'envoi d'un nouveau message
$message_status = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_reply'])) {
    $message_content = trim($_POST['message'] ?? '');
    
    if (empty($message_content)) {
        $message_status = __('error_empty_message');
        $message_type = "error";
    } else {
        $result = send_message($conn, $conversation_id, $user_type, $user_id, $message_content, $_FILES['attachments'] ?? []);
        
        if ($result) {
            header("Location: " . add_lang_param("conversation.php?id=" . $conversation_id));
            exit();
        } else {
            $message_status = __('error_send_failed');
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('page_title'); ?></title>
    <style>
        /* ===== VARIABLES 2026 ===== */
        :root {
            --primary: #7C3AED;
            --primary-light: #9F7AEA;
            --primary-dark: #5B21B6;
            --secondary: #10B981;
            --secondary-light: #34D399;
            --secondary-dark: #059669;
            --danger: #EF4444;
            --warning: #F59E0B;
            --info: #3B82F6;
            --dark: #1F2937;
            --darker: #111827;
            --light: #F9FAFB;
            --lighter: #FFFFFF;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --gray-900: #111827;
            --glass: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(124, 58, 237, 0.1);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-2xl: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
            --blur: blur(10px);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-bounce: 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            color: var(--gray-800);
        }

        /* ===== BACKGROUND ANIMÉ ===== */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            opacity: 0.5;
        }

        /* ===== HEADER ===== */
        .header {
            background: var(--glass);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            border-bottom: 1px solid var(--glass-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            transform: rotate(-5deg);
            transition: var(--transition-bounce);
            box-shadow: var(--shadow-lg);
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(-5deg); }
            50% { transform: scale(1.1) rotate(-5deg); }
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .user-badge {
            background: var(--glass);
            backdrop-filter: var(--blur);
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--glass-border);
            color: var(--gray-700);
            font-weight: 500;
        }

        .user-badge strong {
            color: var(--primary);
        }

        .btn-back {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition-normal);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* ===== LANGUE SWITCHER ===== */
        .lang-switcher {
            display: flex;
            gap: 0.5rem;
            margin-left: 1rem;
            padding-left: 1rem;
            border-left: 1px solid var(--gray-300);
        }
        .lang-link {
            text-decoration: none;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-normal);
            color: var(--gray-600);
        }
        .lang-link.active {
            background: var(--gradient-primary);
            color: white;
        }
        .lang-link:hover:not(.active) {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== CONVERSATION HEADER ===== */
        .conversation-header {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .conversation-info h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }

        .conversation-info p {
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .participant-badge {
            background: var(--primary);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ===== MESSAGES CONTAINER ===== */
        .messages-container {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .messages-container::-webkit-scrollbar {
            width: 8px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: var(--border-radius-full);
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: var(--border-radius-full);
        }

        /* ===== MESSAGE BUBBLES ===== */
        .message {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease;
        }

        .message.sent {
            flex-direction: row-reverse;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: var(--shadow-md);
        }

        .message.sent .message-avatar {
            background: var(--gradient-danger);
        }

        .message-content {
            max-width: 70%;
        }

        .message.sent .message-content {
            text-align: right;
        }

        .message-bubble {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-xl);
            border-top-left-radius: 0;
            box-shadow: var(--shadow-md);
            position: relative;
        }

        .message.sent .message-bubble {
            background: var(--gradient-primary);
            color: white;
            border-top-left-radius: var(--border-radius-xl);
            border-top-right-radius: 0;
        }

        .message-bubble p {
            margin-bottom: 0.5rem;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .message-bubble p:last-child {
            margin-bottom: 0;
        }

        .message-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 0.3rem;
            padding-left: 0.5rem;
        }

        .message.sent .message-meta {
            justify-content: flex-end;
            color: rgba(255, 255, 255, 0.7);
        }

        .message-status {
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gray-400);
        }

        .status-dot.read {
            background: var(--secondary);
        }

        /* ===== ATTACHMENTS ===== */
        .attachments {
            margin-top: 0.8rem;
            padding-top: 0.8rem;
            border-top: 1px solid var(--gray-200);
        }

        .message.sent .attachments {
            border-top-color: rgba(255, 255, 255, 0.2);
        }

        .attachment-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 1rem;
            background: var(--gray-100);
            border-radius: var(--border-radius-full);
            text-decoration: none;
            color: var(--gray-700);
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.3rem;
            transition: var(--transition-fast);
        }

        .message.sent .attachment-link {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .attachment-link:hover {
            background: var(--primary);
            color: white;
        }

        /* ===== REPLY FORM ===== */
        .reply-container {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            padding: 2rem;
        }

        .reply-form textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 0.95rem;
            resize: vertical;
            min-height: 100px;
            transition: var(--transition-bounce);
            margin-bottom: 1rem;
        }

        .reply-form textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        .reply-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .file-upload-label {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: 0.8rem 1.5rem;
            border-radius: var(--border-radius-full);
            cursor: pointer;
            transition: var(--transition-normal);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .file-upload-label:hover {
            background: var(--primary);
            color: white;
        }

        .btn-send {
            background: var(--gradient-primary);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius-full);
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: auto;
        }

        .btn-send:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .file-list {
            margin-top: 1rem;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            background: var(--gray-100);
            border-radius: var(--border-radius-md);
            margin-bottom: 0.3rem;
        }

        .file-item span {
            flex: 1;
            font-size: 0.9rem;
            color: var(--gray-700);
        }

        .remove-file {
            color: var(--danger);
            cursor: pointer;
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-fast);
        }

        .remove-file:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* ===== MESSAGES ===== */
        .message-status-global {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 500;
            animation: slideIn 0.3s ease;
            border-left: 4px solid;
        }

        .message-status-global.success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--secondary);
            color: var(--secondary-dark);
        }

        .message-status-global.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
        }

        /* ===== RIPPLE EFFECT ===== */
        .btn-send .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: scale(0);
            animation: ripple 0.6s linear;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .conversation-header {
                flex-direction: column;
                text-align: center;
            }

            .message-content {
                max-width: 85%;
            }

            .reply-actions {
                flex-direction: column;
            }

            .btn-send {
                width: 100%;
                margin-left: 0;
            }

            .file-upload-label {
                width: 100%;
                text-align: center;
            }

            .lang-switcher {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="user-info">
                <div class="user-badge">
                    <?php echo __('connected_as'); ?> <strong><?php echo htmlspecialchars($user_name); ?></strong>
                </div>
                <a href="<?php echo add_lang_param('inbox.php'); ?>" class="btn-back">
                    <span>←</span> <?php echo __('back_to_inbox'); ?>
                </a>
                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr&id=<?php echo $conversation_id; ?>" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en&id=<?php echo $conversation_id; ?>" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru&id=<?php echo $conversation_id; ?>" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($message_status)): ?>
            <div class="message-status-global <?php echo $message_type; ?>">
                <?php echo $message_status; ?>
            </div>
        <?php endif; ?>

        <!-- En-tête de la conversation -->
        <div class="conversation-header">
            <div class="conversation-info">
                <h1><?php echo htmlspecialchars($conversation['sujet']); ?></h1>
                <p>
                    <span><?php echo __('conversation_with'); ?></span>
                    <span class="participant-badge">
                        <?php 
                        if ($other_participant) {
                            switch($other_participant['user_type']) {
                                case 'patient': echo __('participant_patient'); break;
                                case 'clinique': echo __('participant_clinique'); break;
                                case 'admin': echo __('participant_admin'); break;
                            }
                            echo ' - ' . htmlspecialchars($other_name);
                        }
                        ?>
                    </span>
                </p>
            </div>
            <div class="conversation-meta">
                <p style="color: var(--gray-500);">
                    <?php echo __('created_on'); ?> <?php echo date('d/m/Y', strtotime($conversation['created_at'])); ?>
                </p>
            </div>
        </div>

        <!-- Messages -->
        <div class="messages-container" id="messagesContainer">
            <?php if (empty($messages)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--gray-500);">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💬</div>
                    <h3><?php echo __('no_messages_title'); ?></h3>
                    <p><?php echo __('no_messages_text'); ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg): 
                    $is_sent = ($msg['sender_type'] == $user_type && $msg['sender_id'] == $user_id);
                    $sender_name = '';
                    
                    if ($msg['sender_type'] == 'patient') {
                        $sender_name = $msg['patient_nom'];
                    } elseif ($msg['sender_type'] == 'clinique') {
                        $sender_name = $msg['clinique_nom'];
                    } elseif ($msg['sender_type'] == 'admin') {
                        $sender_name = $msg['admin_nom'];
                    }
                    
                    $sender_initial = strtoupper(substr($sender_name, 0, 1));
                    
                    // Formater la date
                    $date = new DateTime($msg['created_at']);
                    $now = new DateTime();
                    $diff = $now->diff($date);
                    
                    if ($diff->days == 0) {
                        $date_str = __('today_at') . ' ' . $date->format('H:i');
                    } elseif ($diff->days == 1) {
                        $date_str = __('yesterday_at') . ' ' . $date->format('H:i');
                    } else {
                        $date_str = $date->format('d/m/Y à H:i');
                    }
                ?>
                    <div class="message <?php echo $is_sent ? 'sent' : 'received'; ?>">
                        <div class="message-avatar">
                            <?php echo $sender_initial; ?>
                        </div>
                        <div class="message-content">
                            <div class="message-bubble">
                                <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                
                                <!-- Pièces jointes -->
                                <?php
                                $stmt = $conn->prepare("SELECT * FROM message_attachments WHERE message_id = ?");
                                $stmt->execute([$msg['id']]);
                                $attachments = $stmt->fetchAll();
                                
                                if (!empty($attachments)):
                                ?>
                                    <div class="attachments">
                                        <?php foreach ($attachments as $att): ?>
                                            <a href="<?php echo $att['file_path']; ?>" target="_blank" class="attachment-link">
                                                <span>📎</span>
                                                <?php echo htmlspecialchars($att['file_name']); ?>
                                                <small>(<?php echo round($att['file_size'] / 1024); ?> KB)</small>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="message-meta">
                                <span class="message-sender"><?php echo htmlspecialchars($sender_name); ?></span>
                                <span class="message-time"><?php echo $date_str; ?></span>
                                <?php if ($is_sent): ?>
                                    <span class="message-status">
                                        <?php if ($msg['vu']): ?>
                                            <span class="status-dot read"></span> <?php echo __('sent_status_read'); ?>
                                        <?php else: ?>
                                            <span class="status-dot"></span> <?php echo __('sent_status_sent'); ?>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Formulaire de réponse -->
        <div class="reply-container">
            <form method="POST" enctype="multipart/form-data" class="reply-form" id="replyForm">
                <input type="hidden" name="send_reply" value="1">
                
                <textarea name="message" placeholder="<?php echo __('reply_placeholder'); ?>" required></textarea>
                
                <div class="reply-actions">
                    <label class="file-upload-label">
                        <span>📎</span> <?php echo __('add_files'); ?>
                        <input type="file" name="attachments[]" multiple style="display: none;" onchange="updateFileList()">
                    </label>
                    
                    <button type="submit" class="btn-send">
                        <span>📤</span> <?php echo __('send_button'); ?>
                    </button>
                </div>
                
                <div id="fileList" class="file-list"></div>
                <small style="color: var(--gray-500); margin-top: 0.5rem; display: block;"><?php echo __('file_upload_help'); ?></small>
            </form>
        </div>
    </main>

    <script>
        // Scroll automatique vers le bas
        function scrollToBottom() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        }

        // Mettre à jour la liste des fichiers
        function updateFileList() {
            const input = document.querySelector('input[name="attachments[]"]');
            const fileList = document.getElementById('fileList');
            fileList.innerHTML = '';
            
            if (input.files.length > 0) {
                for (let i = 0; i < input.files.length; i++) {
                    const file = input.files[i];
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    fileItem.innerHTML = `
                        <span>📎 ${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                        <span class="remove-file" onclick="removeFile(${i})">✕</span>
                    `;
                    fileList.appendChild(fileItem);
                }
            }
        }

        // Retirer un fichier
        function removeFile(index) {
            const input = document.querySelector('input[name="attachments[]"]');
            const dt = new DataTransfer();
            
            for (let i = 0; i < input.files.length; i++) {
                if (i !== index) {
                    dt.items.add(input.files[i]);
                }
            }
            
            input.files = dt.files;
            updateFileList();
        }

        // Effet de ripple sur le bouton
        const sendButton = document.querySelector('.btn-send');
        if (sendButton) {
            sendButton.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = e.clientX - rect.left - size/2 + 'px';
                ripple.style.top = e.clientY - rect.top - size/2 + 'px';
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                
                const existingRipple = this.querySelector('.ripple');
                if (existingRipple) existingRipple.remove();
                
                this.style.position = 'relative';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        }

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                scrollToBottom();
            }, 100);
        });

        // Recharger automatiquement toutes les 30 secondes pour voir les nouveaux messages
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>