<?php
// messages/inbox.php - Boîte de réception Medeval 2026 (multilingue)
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
        'page_title' => 'Messagerie - Medeval 2026',
        // Header / Navigation
        'logo_text' => 'Medeval',
        'patient' => 'Patient',
        'clinique' => 'Centre de santé',
        'admin' => 'Administrateur',
        'back_button' => 'Retour',
        // Inbox header
        'inbox_title' => 'Messagerie',
        'new_message' => 'Nouveau message',
        'unread_singular' => 'non lu',
        'unread_plural' => 'non lus',
        // Sidebar
        'statistics' => 'Statistiques',
        'total_conversations' => 'Total conversations',
        'unread' => 'Non lus',
        'filters' => 'Filtres',
        'all_messages' => 'Tous les messages',
        'unread_messages' => 'Non lus',
        'types' => 'Types',
        'patients' => 'Patients',
        'clinics' => 'Cliniques',
        'administrators' => 'Administrateurs',
        // Empty state
        'empty_inbox_title' => 'Boîte de réception vide',
        'empty_inbox_text' => 'Vous n\'avez aucune conversation pour le moment.',
        'start_conversation' => 'Commencer une conversation',
        // Conversation preview
        'no_message' => 'Aucun message',
        'today_at' => "Aujourd'hui à",
        'yesterday' => 'Hier',
        'days_ago' => 'Il y a %d jours',
        'hours_ago' => 'Il y a %d h',
        'minutes_ago' => 'Il y a %d min',
        'just_now' => 'À l\'instant',
        // Filter options
        'all' => 'Tous',
        'unread' => 'Non lus',
        // Participant types (used in tags)
        'participant_patient' => '👤 Patient',
        'participant_clinique' => '🏥 Clinique',
        'participant_admin' => '⚙️ Admin',
        // Error messages (if needed later)
        'error_no_access' => 'Accès non autorisé',
    ],
    'en' => [
        'page_title' => 'Messaging - Medeval 2026',
        'logo_text' => 'Medeval',
        'patient' => 'Patient',
        'clinique' => 'Health Center',
        'admin' => 'Administrator',
        'back_button' => 'Back',
        'inbox_title' => 'Messaging',
        'new_message' => 'New message',
        'unread_singular' => 'unread',
        'unread_plural' => 'unread',
        'statistics' => 'Statistics',
        'total_conversations' => 'Total conversations',
        'unread' => 'Unread',
        'filters' => 'Filters',
        'all_messages' => 'All messages',
        'unread_messages' => 'Unread',
        'types' => 'Types',
        'patients' => 'Patients',
        'clinics' => 'Clinics',
        'administrators' => 'Administrators',
        'empty_inbox_title' => 'Empty inbox',
        'empty_inbox_text' => 'You have no conversations yet.',
        'start_conversation' => 'Start a conversation',
        'no_message' => 'No message',
        'today_at' => 'Today at',
        'yesterday' => 'Yesterday',
        'days_ago' => '%d days ago',
        'hours_ago' => '%d h ago',
        'minutes_ago' => '%d min ago',
        'just_now' => 'Just now',
        'all' => 'All',
        'unread' => 'Unread',
        'participant_patient' => '👤 Patient',
        'participant_clinique' => '🏥 Clinic',
        'participant_admin' => '⚙️ Admin',
        'error_no_access' => 'Access denied',
    ],
    'ru' => [
        'page_title' => 'Сообщения - Medeval 2026',
        'logo_text' => 'Medeval',
        'patient' => 'Пациент',
        'clinique' => 'Медицинский центр',
        'admin' => 'Администратор',
        'back_button' => 'Назад',
        'inbox_title' => 'Сообщения',
        'new_message' => 'Новое сообщение',
        'unread_singular' => 'непрочитано',
        'unread_plural' => 'непрочитано',
        'statistics' => 'Статистика',
        'total_conversations' => 'Всего диалогов',
        'unread' => 'Непрочитанные',
        'filters' => 'Фильтры',
        'all_messages' => 'Все сообщения',
        'unread_messages' => 'Непрочитанные',
        'types' => 'Типы',
        'patients' => 'Пациенты',
        'clinics' => 'Клиники',
        'administrators' => 'Администраторы',
        'empty_inbox_title' => 'Входящих сообщений нет',
        'empty_inbox_text' => 'У вас пока нет диалогов.',
        'start_conversation' => 'Начать диалог',
        'no_message' => 'Нет сообщений',
        'today_at' => 'Сегодня в',
        'yesterday' => 'Вчера',
        'days_ago' => '%d дн. назад',
        'hours_ago' => '%d ч назад',
        'minutes_ago' => '%d мин назад',
        'just_now' => 'Только что',
        'all' => 'Все',
        'unread' => 'Непрочитанные',
        'participant_patient' => '👤 Пациент',
        'participant_clinique' => '🏥 Клиника',
        'participant_admin' => '⚙️ Админ',
        'error_no_access' => 'Доступ запрещен',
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
$user_initial = '';
$redirect_fallback = '../index.php';

if (isset($_SESSION['utilisateur_id'])) {
    $user_type = 'patient';
    $user_id = $_SESSION['utilisateur_id'];
    $user_name = $_SESSION['utilisateur_nom'];
    $redirect_fallback = '../service.php';
    $user_initial = strtoupper(substr($user_name, 0, 1));
    
} elseif (isset($_SESSION['centre_logged_in'])) {
    $user_type = 'clinique';
    $user_id = $_SESSION['centre_id'];
    $user_name = $_SESSION['centre_nom'];
    $redirect_fallback = '../centre_sante.php';
    $user_initial = strtoupper(substr($user_name, 0, 1));
    
} elseif (isset($_SESSION['admin_logged_in'])) {
    $user_type = 'admin';
    $user_id = $_SESSION['admin_id'];
    $user_name = $_SESSION['admin_nom'];
    $redirect_fallback = '../service_admin.php';
    $user_initial = strtoupper(substr($user_name, 0, 1));
} else {
    header("Location: ../index.php");
    exit();
}

// Fonction pour obtenir les informations d'un participant (SANS avatar)
function get_participant_info($conn, $user_type, $user_id) {
    $info = ['nom' => 'Inconnu'];
    
    switch($user_type) {
        case 'patient':
            $stmt = $conn->prepare("SELECT nom FROM patients WHERE id = ?");
            break;
        case 'clinique':
            $stmt = $conn->prepare("SELECT nom FROM centres_sante WHERE id = ?");
            break;
        case 'admin':
            $stmt = $conn->prepare("SELECT nom_utilisateur as nom FROM admin WHERE id = ?");
            break;
        default:
            return $info;
    }
    
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    if ($result) {
        $info['nom'] = $result['nom'];
    }
    return $info;
}

// Récupérer les conversations de l'utilisateur
$conversations = get_user_conversations($conn, $user_type, $user_id);

// Compter les messages non lus pour le badge
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM messages m 
                        JOIN conversation_participants cp ON m.conversation_id = cp.conversation_id 
                        WHERE cp.user_type = ? AND cp.user_id = ? 
                        AND m.sender_type != ? AND m.vu = 0");
$stmt->execute([$user_type, $user_id, $user_type]);
$non_lus_total = $stmt->fetch()['total'] ?? 0;

// Statistiques par type
$stats = [
    'patient' => 0,
    'clinique' => 0,
    'admin' => 0,
    'non_lus' => $non_lus_total
];

foreach ($conversations as $conv) {
    $stmt = $conn->prepare("SELECT user_type FROM conversation_participants WHERE conversation_id = ? AND user_type != ?");
    $stmt->execute([$conv['id'], $user_type]);
    $others = $stmt->fetchAll();
    foreach ($others as $other) {
        $stats[$other['user_type']]++;
    }
}

// Fonction pour formater la date
function formatConversationTime($datetime) {
    global $langue;
    if (!$datetime) return '';
    
    $now = new DateTime();
    $msg_time = new DateTime($datetime);
    $diff = $now->getTimestamp() - $msg_time->getTimestamp();
    
    if ($diff < 60) {
        return __('just_now');
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return sprintf(__('minutes_ago'), $minutes);
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return sprintf(__('hours_ago'), $hours);
    } elseif ($diff < 172800) {
        return __('yesterday');
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return sprintf(__('days_ago'), $days);
    } else {
        return $msg_time->format('d/m/Y');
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
            max-width: 1400px;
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

        .user-card {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            padding: 0.5rem 1.5rem 0.5rem 0.5rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--glass-border);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-details {
            line-height: 1.3;
        }

        .user-name {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.95rem;
        }

        .user-type {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .btn-back {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.6rem 1.5rem;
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
            max-width: 1400px;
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

        /* ===== HEADER SECTION ===== */
        .inbox-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .inbox-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-total {
            background: var(--danger);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-new {
            background: var(--gradient-primary);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition-bounce);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow-md);
        }

        .btn-new:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        /* ===== INBOX GRID ===== */
        .inbox-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            min-height: 600px;
        }

        @media (max-width: 1024px) {
            .inbox-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ===== SIDEBAR ===== */
        .inbox-sidebar {
            background: white;
            border-right: 1px solid var(--gray-200);
            padding: 1.5rem;
        }

        .sidebar-header {
            margin-bottom: 2rem;
        }

        .sidebar-header h3 {
            color: var(--gray-800);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .sidebar-stats {
            background: var(--gray-100);
            padding: 1rem;
            border-radius: var(--border-radius-lg);
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .stat-item:last-child {
            margin-bottom: 0;
        }

        .stat-value {
            background: var(--primary);
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .filters {
            margin: 1.5rem 0;
        }

        .filter-title {
            font-size: 0.9rem;
            color: var(--gray-500);
            margin-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .filter-option {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            background: transparent;
            color: var(--gray-600);
            cursor: pointer;
            transition: var(--transition-normal);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-option:hover {
            background: rgba(124, 58, 237, 0.05);
            color: var(--primary);
        }

        .filter-option.active {
            background: var(--gradient-primary);
            color: white;
        }

        .filter-option .count {
            margin-left: auto;
            background: var(--gray-200);
            color: var(--gray-600);
            padding: 0.1rem 0.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
        }

        .filter-option.active .count {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* ===== CONVERSATIONS LIST ===== */
        .conversations-list {
            overflow-y: auto;
            max-height: 600px;
        }

        .conversations-list::-webkit-scrollbar {
            width: 6px;
        }

        .conversations-list::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: var(--border-radius-full);
        }

        .conversations-list::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: var(--border-radius-full);
        }

        .conversation-item {
            display: flex;
            gap: 1rem;
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            cursor: pointer;
            transition: var(--transition-normal);
            text-decoration: none;
            color: inherit;
        }

        .conversation-item:hover {
            background: rgba(124, 58, 237, 0.05);
        }

        .conversation-item.unread {
            background: rgba(124, 58, 237, 0.05);
            border-left: 3px solid var(--primary);
        }

        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .conversation-content {
            flex: 1;
            min-width: 0;
        }

        .conversation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.3rem;
        }

        .participant-name {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 1rem;
        }

        .conversation-time {
            font-size: 0.7rem;
            color: var(--gray-500);
        }

        .conversation-subject {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.3rem;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .conversation-preview {
            color: var(--gray-600);
            font-size: 0.85rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.3rem;
        }

        .unread-badge {
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        .participant-tag {
            display: inline-block;
            background: var(--gray-200);
            color: var(--gray-600);
            padding: 0.2rem 0.6rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            margin-right: 0.3rem;
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: var(--gray-500);
        }

        .empty-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            animation: float 3s infinite;
        }

        .empty-state h3 {
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            margin-bottom: 2rem;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            padding: 1rem 2rem;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition-bounce);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* ===== RIPPLE EFFECT ===== */
        .btn .ripple {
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
            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .user-info {
                flex-direction: column;
                width: 100%;
            }

            .user-card {
                width: 100%;
                justify-content: center;
            }

            .btn-back {
                width: 100%;
                justify-content: center;
            }

            .inbox-header h1 {
                font-size: 2rem;
            }

            .header-actions {
                width: 100%;
            }

            .btn-new {
                width: 100%;
                justify-content: center;
            }

            .conversation-item {
                padding: 1rem;
            }

            .conversation-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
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
                <div class="user-card">
                    <div class="user-avatar">
                        <?php echo $user_initial; ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="user-type">
                            <?php 
                            switch($user_type) {
                                case 'patient': echo __('patient'); break;
                                case 'clinique': echo __('clinique'); break;
                                case 'admin': echo __('admin'); break;
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <a href="<?php echo add_lang_param($redirect_fallback); ?>" class="btn-back">
                    <span>←</span> <?php echo __('back_button'); ?>
                </a>
                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="inbox-header">
            <h1>
                <span>📬</span> <?php echo __('inbox_title'); ?>
                <?php if ($non_lus_total > 0): ?>
                    <span class="badge-total"><?php echo $non_lus_total; ?> <?php echo $non_lus_total > 1 ? __('unread_plural') : __('unread_singular'); ?></span>
                <?php endif; ?>
            </h1>
            <div class="header-actions">
                <a href="<?php echo add_lang_param('send_message.php'); ?>" class="btn-new">
                    <span>✏️</span> <?php echo __('new_message'); ?>
                </a>
            </div>
        </div>

        <div class="inbox-grid">
            <!-- Sidebar -->
            <div class="inbox-sidebar">
                <div class="sidebar-header">
                    <h3><?php echo __('statistics'); ?></h3>
                    <div class="sidebar-stats">
                        <div class="stat-item">
                            <span><?php echo __('total_conversations'); ?></span>
                            <span class="stat-value"><?php echo count($conversations); ?></span>
                        </div>
                        <div class="stat-item">
                            <span><?php echo __('unread'); ?></span>
                            <span class="stat-value" style="background: var(--danger);"><?php echo $non_lus_total; ?></span>
                        </div>
                    </div>
                </div>

                <div class="filters">
                    <div class="filter-title"><?php echo __('filters'); ?></div>
                    <div class="filter-options">
                        <div class="filter-option active" onclick="filterConversations('all', this)">
                            <span>📬</span> <?php echo __('all_messages'); ?>
                            <span class="count"><?php echo count($conversations); ?></span>
                        </div>
                        <div class="filter-option" onclick="filterConversations('unread', this)">
                            <span>🔴</span> <?php echo __('unread_messages'); ?>
                            <span class="count"><?php echo $non_lus_total; ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($user_type == 'admin'): ?>
                <div class="filters">
                    <div class="filter-title"><?php echo __('types'); ?></div>
                    <div class="filter-options">
                        <?php if ($stats['patient'] > 0): ?>
                        <div class="filter-option" onclick="filterConversations('patient', this)">
                            <span>👤</span> <?php echo __('patients'); ?>
                            <span class="count"><?php echo $stats['patient']; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($stats['clinique'] > 0): ?>
                        <div class="filter-option" onclick="filterConversations('clinique', this)">
                            <span>🏥</span> <?php echo __('clinics'); ?>
                            <span class="count"><?php echo $stats['clinique']; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($stats['admin'] > 0): ?>
                        <div class="filter-option" onclick="filterConversations('admin', this)">
                            <span>⚙️</span> <?php echo __('administrators'); ?>
                            <span class="count"><?php echo $stats['admin']; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Liste des conversations -->
            <div class="conversations-list" id="conversationsList">
                <?php if (empty($conversations)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📪</div>
                        <h3><?php echo __('empty_inbox_title'); ?></h3>
                        <p><?php echo __('empty_inbox_text'); ?></p>
                        <a href="<?php echo add_lang_param('send_message.php'); ?>" class="btn-primary">
                            <span>✏️</span> <?php echo __('start_conversation'); ?>
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): 
                        // Récupérer les participants
                        $stmt = $conn->prepare("SELECT user_type, user_id FROM conversation_participants WHERE conversation_id = ? AND (user_type != ? OR user_id != ?)");
                        $stmt->execute([$conv['id'], $user_type, $user_id]);
                        $autres = $stmt->fetchAll();
                        
                        $time_str = formatConversationTime($conv['derniere_activite'] ?? $conv['created_at']);
                        
                        // Déterminer le type principal pour le filtrage
                        $conv_type = '';
                        if (!empty($autres)) {
                            $conv_type = $autres[0]['user_type'];
                        }
                    ?>
                        <a href="<?php echo add_lang_param('conversation.php?id=' . $conv['id']); ?>" class="conversation-item <?php echo ($conv['non_lus'] ?? 0) > 0 ? 'unread' : ''; ?>" data-type="<?php echo $conv_type; ?>">
                            <div class="conversation-avatar">
                                <?php 
                                if (!empty($autres)) {
                                    $first = $autres[0];
                                    switch($first['user_type']) {
                                        case 'patient': echo '👤'; break;
                                        case 'clinique': echo '🏥'; break;
                                        case 'admin': echo '⚙️'; break;
                                        default: echo '📬';
                                    }
                                } else {
                                    echo '📬';
                                }
                                ?>
                            </div>
                            <div class="conversation-content">
                                <div class="conversation-header">
                                    <span class="participant-name">
                                        <?php 
                                        $noms = [];
                                        foreach ($autres as $autre) {
                                            $info = get_participant_info($conn, $autre['user_type'], $autre['user_id']);
                                            $noms[] = $info['nom'];
                                        }
                                        echo htmlspecialchars(implode(', ', $noms));
                                        ?>
                                    </span>
                                    <span class="conversation-time"><?php echo $time_str; ?></span>
                                </div>
                                <div class="conversation-subject">
                                    <?php echo htmlspecialchars($conv['sujet']); ?>
                                    <?php if (($conv['non_lus'] ?? 0) > 0): ?>
                                        <span class="unread-badge"><?php echo $conv['non_lus']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="conversation-preview">
                                    <?php 
                                    $preview = $conv['dernier_message'] ?? __('no_message');
                                    echo htmlspecialchars(substr($preview, 0, 80)) . '...';
                                    ?>
                                </div>
                                <div>
                                    <?php foreach ($autres as $autre): ?>
                                        <span class="participant-tag">
                                            <?php 
                                            switch($autre['user_type']) {
                                                case 'patient': echo __('participant_patient'); break;
                                                case 'clinique': echo __('participant_clinique'); break;
                                                case 'admin': echo __('participant_admin'); break;
                                            }
                                            ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        // Fonction de filtrage des conversations
        function filterConversations(type, element) {
            const items = document.querySelectorAll('.conversation-item');
            const filterOptions = document.querySelectorAll('.filter-option');
            
            // Mettre à jour l'état actif des filtres
            filterOptions.forEach(opt => opt.classList.remove('active'));
            element.classList.add('active');
            
            items.forEach(item => {
                if (type === 'all') {
                    item.style.display = 'flex';
                } else if (type === 'unread') {
                    if (item.classList.contains('unread')) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                } else {
                    const itemType = item.getAttribute('data-type');
                    if (itemType === type) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        }

        // Effet de ripple sur les boutons
        const buttons = document.querySelectorAll('.btn-new, .btn-primary, .btn-back');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                const rect = button.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = e.clientX - rect.left - size/2 + 'px';
                ripple.style.top = e.clientY - rect.top - size/2 + 'px';
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                
                const existingRipple = button.querySelector('.ripple');
                if (existingRipple) existingRipple.remove();
                
                button.style.position = 'relative';
                button.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>