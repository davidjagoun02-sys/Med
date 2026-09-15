<?php
// messages/send_message.php - Nouveau message Medeval 2026 (multilingue)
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
        'page_title' => 'Nouveau message - Medeval 2026',
        'logo_text' => 'Medeval',
        'connected_as' => 'Connecté en tant que:',
        'back_to_inbox' => 'Retour à la messagerie',
        'new_message_title' => 'Nouveau message',
        'new_message_desc' => 'Envoyez un message à un patient, une clinique ou un administrateur',
        'recipient_type' => 'Type de destinataire *',
        'select_type' => 'Sélectionnez un type',
        'patient_option' => '👤 Patient',
        'clinic_option' => '🏥 Clinique',
        'admin_option' => '⚙️ Administrateur',
        'recipient' => 'Destinataire *',
        'select_recipient_first' => 'Sélectionnez d\'abord le type',
        'choose_recipient' => 'Choisir un destinataire',
        'subject' => 'Sujet *',
        'subject_placeholder' => 'Objet de votre message',
        'message_label' => 'Message *',
        'message_placeholder' => 'Écrivez votre message ici...',
        'attachments' => 'Pièces jointes (optionnel)',
        'click_to_add' => 'Cliquez pour ajouter des fichiers',
        'file_help' => 'Formats acceptés: Images, PDF, DOC (Max 5MB par fichier)',
        'send_button' => 'Envoyer le message',
        'cancel_button' => 'Annuler',
        'success_message' => 'Message envoyé avec succès!',
        'redirecting' => 'Redirection vers la conversation...',
        'error_recipient_empty' => 'Veuillez sélectionner un destinataire.',
        'error_subject_empty' => 'Veuillez entrer un sujet.',
        'error_message_empty' => 'Veuillez écrire un message.',
        'error_send_failed' => 'Erreur lors de l\'envoi du message.',
        'error_conversation_create' => 'Erreur lors de la création de la conversation.',
        'patient_label' => 'Patient',
        'clinic_label' => 'Centre de santé',
        'admin_label' => 'Administrateur',
    ],
    'en' => [
        'page_title' => 'New message - Medeval 2026',
        'logo_text' => 'Medeval',
        'connected_as' => 'Logged in as:',
        'back_to_inbox' => 'Back to inbox',
        'new_message_title' => 'New message',
        'new_message_desc' => 'Send a message to a patient, clinic or administrator',
        'recipient_type' => 'Recipient type *',
        'select_type' => 'Select a type',
        'patient_option' => '👤 Patient',
        'clinic_option' => '🏥 Clinic',
        'admin_option' => '⚙️ Administrator',
        'recipient' => 'Recipient *',
        'select_recipient_first' => 'Select the type first',
        'choose_recipient' => 'Choose a recipient',
        'subject' => 'Subject *',
        'subject_placeholder' => 'Message subject',
        'message_label' => 'Message *',
        'message_placeholder' => 'Write your message here...',
        'attachments' => 'Attachments (optional)',
        'click_to_add' => 'Click to add files',
        'file_help' => 'Accepted formats: Images, PDF, DOC (Max 5MB per file)',
        'send_button' => 'Send message',
        'cancel_button' => 'Cancel',
        'success_message' => 'Message sent successfully!',
        'redirecting' => 'Redirecting to conversation...',
        'error_recipient_empty' => 'Please select a recipient.',
        'error_subject_empty' => 'Please enter a subject.',
        'error_message_empty' => 'Please write a message.',
        'error_send_failed' => 'Error sending message.',
        'error_conversation_create' => 'Error creating conversation.',
        'patient_label' => 'Patient',
        'clinic_label' => 'Health center',
        'admin_label' => 'Administrator',
    ],
    'ru' => [
        'page_title' => 'Новое сообщение - Medeval 2026',
        'logo_text' => 'Medeval',
        'connected_as' => 'Вход как:',
        'back_to_inbox' => 'Назад к сообщениям',
        'new_message_title' => 'Новое сообщение',
        'new_message_desc' => 'Отправьте сообщение пациенту, клинике или администратору',
        'recipient_type' => 'Тип получателя *',
        'select_type' => 'Выберите тип',
        'patient_option' => '👤 Пациент',
        'clinic_option' => '🏥 Клиника',
        'admin_option' => '⚙️ Администратор',
        'recipient' => 'Получатель *',
        'select_recipient_first' => 'Сначала выберите тип',
        'choose_recipient' => 'Выберите получателя',
        'subject' => 'Тема *',
        'subject_placeholder' => 'Тема сообщения',
        'message_label' => 'Сообщение *',
        'message_placeholder' => 'Напишите сообщение здесь...',
        'attachments' => 'Вложения (необязательно)',
        'click_to_add' => 'Нажмите, чтобы добавить файлы',
        'file_help' => 'Допустимые форматы: Изображения, PDF, DOC (макс. 5 МБ на файл)',
        'send_button' => 'Отправить сообщение',
        'cancel_button' => 'Отмена',
        'success_message' => 'Сообщение успешно отправлено!',
        'redirecting' => 'Перенаправление к диалогу...',
        'error_recipient_empty' => 'Пожалуйста, выберите получателя.',
        'error_subject_empty' => 'Пожалуйста, введите тему.',
        'error_message_empty' => 'Пожалуйста, напишите сообщение.',
        'error_send_failed' => 'Ошибка при отправке сообщения.',
        'error_conversation_create' => 'Ошибка при создании диалога.',
        'patient_label' => 'Пациент',
        'clinic_label' => 'Медицинский центр',
        'admin_label' => 'Администратор',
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

$message = "";
$message_type = "";
$message_success = "";

// Récupérer les destinataires possibles
$patients = [];
$cliniques = [];
$admins = [];

try {
    if ($user_type == 'admin') {
        $stmt = $conn->query("SELECT id, nom FROM patients ORDER BY nom");
        $patients = $stmt->fetchAll();
        
        $stmt = $conn->query("SELECT id, nom FROM centres_sante WHERE statut = 'valide' ORDER BY nom");
        $cliniques = $stmt->fetchAll();
        
        $stmt = $conn->prepare("SELECT id, nom_utilisateur as nom FROM admin WHERE id != ? ORDER BY nom_utilisateur");
        $stmt->execute([$user_id]);
        $admins = $stmt->fetchAll();
        
    } elseif ($user_type == 'clinique') {
        $stmt = $conn->prepare("SELECT DISTINCT p.id, p.nom 
                                FROM patients p
                                JOIN rendez_vous r ON p.id = r.patient_id
                                WHERE r.centre_sante_id = ?
                                ORDER BY p.nom");
        $stmt->execute([$user_id]);
        $patients = $stmt->fetchAll();
        
        $stmt = $conn->query("SELECT id, nom_utilisateur as nom FROM admin ORDER BY nom_utilisateur");
        $admins = $stmt->fetchAll();
        
    } elseif ($user_type == 'patient') {
        $stmt = $conn->prepare("SELECT DISTINCT c.id, c.nom 
                                FROM centres_sante c
                                JOIN rendez_vous r ON c.id = r.centre_sante_id
                                WHERE r.patient_id = ? AND c.statut = 'valide'
                                ORDER BY c.nom");
        $stmt->execute([$user_id]);
        $cliniques = $stmt->fetchAll();
        
        $stmt = $conn->query("SELECT id, nom_utilisateur as nom FROM admin ORDER BY nom_utilisateur");
        $admins = $stmt->fetchAll();
    }
} catch(PDOException $e) {
    $message = "Erreur: " . $e->getMessage();
    $message_type = "error";
}

// Traitement de l'envoi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $destinataire_type = $_POST['destinataire_type'] ?? '';
    $destinataire_id = $_POST['destinataire_id'] ?? '';
    $sujet = trim($_POST['sujet'] ?? '');
    $message_content = trim($_POST['message'] ?? '');
    
    if (empty($destinataire_type) || empty($destinataire_id)) {
        $message = __('error_recipient_empty');
        $message_type = "error";
    } elseif (empty($sujet)) {
        $message = __('error_subject_empty');
        $message_type = "error";
    } elseif (empty($message_content)) {
        $message = __('error_message_empty');
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("SELECT c.id FROM conversations c
                                JOIN conversation_participants cp1 ON c.id = cp1.conversation_id
                                JOIN conversation_participants cp2 ON c.id = cp2.conversation_id
                                WHERE cp1.user_type = ? AND cp1.user_id = ?
                                AND cp2.user_type = ? AND cp2.user_id = ?");
        $stmt->execute([$user_type, $user_id, $destinataire_type, $destinataire_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $conversation_id = $existing['id'];
        } else {
            $type_conversation = $user_type . '-' . $destinataire_type;
            $participants = [
                ['type' => $user_type, 'id' => $user_id],
                ['type' => $destinataire_type, 'id' => $destinataire_id]
            ];
            
            $conversation_id = create_conversation($conn, $sujet, $type_conversation, $participants);
        }
        
        if ($conversation_id) {
            $result = send_message($conn, $conversation_id, $user_type, $user_id, $message_content, $_FILES['attachments'] ?? []);
            
            if ($result) {
                $message_success = __('success_message');
                header("refresh:2;url=" . add_lang_param("conversation.php?id=" . $conversation_id));
            } else {
                $message = __('error_send_failed');
                $message_type = "error";
            }
        } else {
            $message = __('error_conversation_create');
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
            max-width: 800px;
            margin: 3rem auto;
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

        /* ===== MESSAGES ===== */
        .message {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 500;
            animation: slideIn 0.3s ease;
            border-left: 4px solid;
        }

        .message.success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--secondary);
            color: var(--secondary-dark);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
        }

        .message.info {
            background: rgba(124, 58, 237, 0.1);
            border-left-color: var(--primary);
            color: var(--primary-dark);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ===== CARD ===== */
        .card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .card-header {
            background: white;
            padding: 2rem 2rem 1rem 2rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .card-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-header p {
            color: var(--gray-500);
            font-size: 1rem;
        }

        .card-body {
            padding: 2rem;
            background: white;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.2rem;
            padding-right: 2.5rem;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        /* ===== FILE UPLOAD ===== */
        .file-upload-area {
            border: 2px dashed var(--gray-200);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition-normal);
            margin-bottom: 0.5rem;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .file-upload-area i {
            font-size: 2rem;
            color: var(--gray-400);
            margin-bottom: 0.5rem;
        }

        .file-upload-area p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .file-upload-area small {
            color: var(--gray-400);
            font-size: 0.8rem;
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

        .file-item .remove-file {
            color: var(--danger);
            cursor: pointer;
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-fast);
        }

        .file-item .remove-file:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            width: 100%;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
        }

        /* ===== FOOTER ===== */
        .footer-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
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
            .container {
                padding: 0 1rem;
                margin: 2rem auto;
            }

            .card-header h1 {
                font-size: 1.8rem;
            }

            .footer-actions {
                flex-direction: column;
            }

            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .user-info {
                flex-direction: column;
                width: 100%;
            }

            .btn-back {
                width: 100%;
                justify-content: center;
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
                    <span><?php echo __('connected_as'); ?> <strong><?php echo htmlspecialchars($user_name); ?></strong></span>
                </div>
                <a href="<?php echo add_lang_param('inbox.php'); ?>" class="btn-back">
                    <span>←</span> <?php echo __('back_to_inbox'); ?>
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
        <?php if (!empty($message_success)): ?>
            <div class="message success">
                <?php echo $message_success; ?>
                <br><small><?php echo __('redirecting'); ?></small>
            </div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h1>
                    <span>✉️</span> <?php echo __('new_message_title'); ?>
                </h1>
                <p><?php echo __('new_message_desc'); ?></p>
            </div>

            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" id="messageForm">
                    <input type="hidden" name="send_message" value="1">
                    
                    <!-- Type de destinataire -->
                    <div class="form-group">
                        <label for="destinataire_type"><?php echo __('recipient_type'); ?></label>
                        <select name="destinataire_type" id="destinataire_type" class="form-control" required onchange="loadDestinataires()">
                            <option value=""><?php echo __('select_type'); ?></option>
                            <?php if (!empty($patients)): ?>
                                <option value="patient"><?php echo __('patient_option'); ?></option>
                            <?php endif; ?>
                            <?php if (!empty($cliniques)): ?>
                                <option value="clinique"><?php echo __('clinic_option'); ?></option>
                            <?php endif; ?>
                            <?php if (!empty($admins)): ?>
                                <option value="admin"><?php echo __('admin_option'); ?></option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Liste des destinataires -->
                    <div class="form-group">
                        <label for="destinataire_id"><?php echo __('recipient'); ?></label>
                        <select name="destinataire_id" id="destinataire_id" class="form-control" required>
                            <option value=""><?php echo __('select_recipient_first'); ?></option>
                        </select>
                    </div>

                    <!-- Sujet -->
                    <div class="form-group">
                        <label for="sujet"><?php echo __('subject'); ?></label>
                        <input type="text" name="sujet" id="sujet" class="form-control" placeholder="<?php echo __('subject_placeholder'); ?>" required maxlength="255">
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label for="message"><?php echo __('message_label'); ?></label>
                        <textarea name="message" id="message" class="form-control" placeholder="<?php echo __('message_placeholder'); ?>" required></textarea>
                    </div>

                    <!-- Pièces jointes -->
                    <div class="form-group">
                        <label><?php echo __('attachments'); ?></label>
                        <div class="file-upload-area" onclick="document.getElementById('attachments').click()">
                            <i>📎</i>
                            <p><?php echo __('click_to_add'); ?></p>
                            <small><?php echo __('file_help'); ?></small>
                        </div>
                        <input type="file" name="attachments[]" id="attachments" multiple style="display: none;" onchange="updateFileList()">
                        <div id="fileList" class="file-list"></div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="footer-actions">
                        <button type="submit" class="btn btn-primary">
                            <span>📤</span> <?php echo __('send_button'); ?>
                        </button>
                        <a href="<?php echo add_lang_param('inbox.php'); ?>" class="btn btn-secondary">
                            <span>↩️</span> <?php echo __('cancel_button'); ?>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Données des destinataires
        const destinataires = {
            <?php if (!empty($patients)): ?>
            patient: <?php echo json_encode($patients); ?>,
            <?php endif; ?>
            <?php if (!empty($cliniques)): ?>
            clinique: <?php echo json_encode($cliniques); ?>,
            <?php endif; ?>
            <?php if (!empty($admins)): ?>
            admin: <?php echo json_encode($admins); ?>
            <?php endif; ?>
        };

        // Charger les destinataires selon le type sélectionné
        function loadDestinataires() {
            const type = document.getElementById('destinataire_type').value;
            const select = document.getElementById('destinataire_id');
            
            select.innerHTML = '<option value=""><?php echo __('choose_recipient'); ?></option>';
            
            if (type && destinataires[type]) {
                destinataires[type].forEach(d => {
                    const option = document.createElement('option');
                    option.value = d.id;
                    option.textContent = d.nom;
                    select.appendChild(option);
                });
            }
        }

        // Mettre à jour la liste des fichiers sélectionnés
        function updateFileList() {
            const files = document.getElementById('attachments').files;
            const fileList = document.getElementById('fileList');
            fileList.innerHTML = '';
            
            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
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

        // Retirer un fichier de la sélection
        function removeFile(index) {
            const input = document.getElementById('attachments');
            const dt = new DataTransfer();
            
            for (let i = 0; i < input.files.length; i++) {
                if (i !== index) {
                    dt.items.add(input.files[i]);
                }
            }
            
            input.files = dt.files;
            updateFileList();
        }

        // Effet de ripple sur les boutons
        const buttons = document.querySelectorAll('.btn');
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

        // Empêcher l'envoi du formulaire si aucun destinataire
        document.getElementById('messageForm').addEventListener('submit', function(e) {
            const destinataireId = document.getElementById('destinataire_id').value;
            if (!destinataireId) {
                e.preventDefault();
                alert('<?php echo __('error_recipient_empty'); ?>');
            }
        });
    </script>
</body>
</html>