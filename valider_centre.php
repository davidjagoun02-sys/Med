<?php
// valider_centre.php - Validation des centres de santé avec vérification des permissions (multilingue)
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
        // Page
        'page_title' => 'Validation des centres - Medeval Admin',
        'logo_text' => 'Medeval Admin',
        'btn_dashboard' => 'Tableau de bord',
        'btn_logout' => 'Déconnexion',
        'page_header_title' => 'Validation des centres de santé',
        'permission_label' => '🔑 Permission : Gestion des centres',
        'no_pending_centers' => 'Aucun centre en attente de validation',
        'all_centers_processed' => 'Tous les centres ont déjà été traités.',
        'pending_centers_title' => 'Centres en attente',
        'validation_history_title' => 'Historique des validations',
        'center_name' => 'Nom',
        'center_address' => 'Adresse',
        'center_phone' => 'Téléphone',
        'center_email' => 'Email',
        'center_specialty' => 'Spécialité',
        'registration_date' => 'Inscription',
        'status' => 'Statut',
        'status_pending' => '⏳ En attente',
        'status_validated' => '✅ Validé',
        'status_rejected' => '❌ Refusé',
        'validated_by' => 'Validé par',
        'date' => 'Date',
        'btn_validate' => '✅ Valider',
        'btn_reject' => '❌ Refuser',
        'btn_confirm_reject' => 'Confirmer le refus',
        'btn_cancel' => 'Annuler',
        'modal_reject_title' => '❌ Refuser le centre',
        'modal_reject_reason' => 'Raison du refus *',
        'modal_center_label' => 'Centre :',
        'footer_copyright' => '© 2026 Medeval - Validation des centres de santé',
        // Messages
        'error_centre_id_missing' => 'ID du centre manquant.',
        'error_invalid_action' => 'Action invalide.',
        'error_reason_required' => 'Veuillez fournir une raison pour le rejet.',
        'error_centre_not_found' => 'Centre non trouvé ou déjà traité.',
        'success_validated' => 'Centre de santé validé avec succès !',
        'success_rejected' => 'Centre de santé refusé avec succès !',
        'error_technical' => 'Erreur technique : ',
        'error_no_permission' => 'Vous n\'avez pas la permission de valider des centres de santé.',
        // Langues
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
    ],
    'en' => [
        'page_title' => 'Center Validation - Medeval Admin',
        'logo_text' => 'Medeval Admin',
        'btn_dashboard' => 'Dashboard',
        'btn_logout' => 'Logout',
        'page_header_title' => 'Health Center Validation',
        'permission_label' => '🔑 Permission: Center management',
        'no_pending_centers' => 'No pending centers',
        'all_centers_processed' => 'All centers have already been processed.',
        'pending_centers_title' => 'Pending centers',
        'validation_history_title' => 'Validation history',
        'center_name' => 'Name',
        'center_address' => 'Address',
        'center_phone' => 'Phone',
        'center_email' => 'Email',
        'center_specialty' => 'Specialty',
        'registration_date' => 'Registration',
        'status' => 'Status',
        'status_pending' => '⏳ Pending',
        'status_validated' => '✅ Validated',
        'status_rejected' => '❌ Rejected',
        'validated_by' => 'Validated by',
        'date' => 'Date',
        'btn_validate' => '✅ Validate',
        'btn_reject' => '❌ Reject',
        'btn_confirm_reject' => 'Confirm rejection',
        'btn_cancel' => 'Cancel',
        'modal_reject_title' => '❌ Reject center',
        'modal_reject_reason' => 'Reason for rejection *',
        'modal_center_label' => 'Center:',
        'footer_copyright' => '© 2026 Medeval - Health center validation',
        // Messages
        'error_centre_id_missing' => 'Center ID missing.',
        'error_invalid_action' => 'Invalid action.',
        'error_reason_required' => 'Please provide a reason for rejection.',
        'error_centre_not_found' => 'Center not found or already processed.',
        'success_validated' => 'Health center validated successfully!',
        'success_rejected' => 'Health center rejected successfully!',
        'error_technical' => 'Technical error: ',
        'error_no_permission' => 'You do not have permission to validate health centers.',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
    ],
    'ru' => [
        'page_title' => 'Валидация центров - Medeval Admin',
        'logo_text' => 'Medeval Admin',
        'btn_dashboard' => 'Панель управления',
        'btn_logout' => 'Выход',
        'page_header_title' => 'Валидация медицинских центров',
        'permission_label' => '🔑 Права: Управление центрами',
        'no_pending_centers' => 'Нет центров, ожидающих проверки',
        'all_centers_processed' => 'Все центры уже обработаны.',
        'pending_centers_title' => 'Центры в ожидании',
        'validation_history_title' => 'История валидации',
        'center_name' => 'Название',
        'center_address' => 'Адрес',
        'center_phone' => 'Телефон',
        'center_email' => 'Email',
        'center_specialty' => 'Специализация',
        'registration_date' => 'Регистрация',
        'status' => 'Статус',
        'status_pending' => '⏳ В ожидании',
        'status_validated' => '✅ Подтвержден',
        'status_rejected' => '❌ Отклонен',
        'validated_by' => 'Подтвержден',
        'date' => 'Дата',
        'btn_validate' => '✅ Подтвердить',
        'btn_reject' => '❌ Отклонить',
        'btn_confirm_reject' => 'Подтвердить отклонение',
        'btn_cancel' => 'Отмена',
        'modal_reject_title' => '❌ Отклонить центр',
        'modal_reject_reason' => 'Причина отклонения *',
        'modal_center_label' => 'Центр:',
        'footer_copyright' => '© 2026 Medeval - Валидация медицинских центров',
        // Messages
        'error_centre_id_missing' => 'Отсутствует ID центра.',
        'error_invalid_action' => 'Неверное действие.',
        'error_reason_required' => 'Пожалуйста, укажите причину отклонения.',
        'error_centre_not_found' => 'Центр не найден или уже обработан.',
        'success_validated' => 'Медицинский центр успешно подтвержден!',
        'success_rejected' => 'Медицинский центр успешно отклонен!',
        'error_technical' => 'Техническая ошибка: ',
        'error_no_permission' => 'У вас нет прав на подтверждение медицинских центров.',
        'lang_fr' => 'Французский',
        'lang_en' => 'Английский',
        'lang_ru' => 'Русский',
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
// ==================== FIN GESTION LANGUE ====================

// Inclure les fonctions de permissions
require_once 'check_permissions.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: " . add_lang_param("admin_con.php"));
    exit();
}

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medeval";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}

$admin_id = $_SESSION['admin_id'];

// Vérifier la permission spécifique pour les centres
if (!check_permission($conn, $admin_id, 'centres')) {
    $_SESSION['error_message'] = __('error_no_permission');
    $_SESSION['error_type'] = "error";
    header("Location: " . add_lang_param("service_admin.php"));
    exit();
}

// Récupérer les informations de l'admin
$admin_info = get_admin_info($conn, $admin_id);
$est_super_admin = is_super_admin($conn, $admin_id);

// Traitement de la validation/refus
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['valider_centre'])) {
        $centre_id = $_POST['centre_id'];
        $action = $_POST['action']; // 'valide' ou 'rejete'
        $raison_rejet = isset($_POST['raison_rejet']) ? trim($_POST['raison_rejet']) : '';
        
        // Validation des données
        if (empty($centre_id)) {
            $message = __('error_centre_id_missing');
            $message_type = "error";
        } elseif (!in_array($action, ['valide', 'rejete'])) {
            $message = __('error_invalid_action');
            $message_type = "error";
        } elseif ($action == 'rejete' && empty($raison_rejet)) {
            $message = __('error_reason_required');
            $message_type = "error";
        } else {
            try {
                // Vérifier que le centre existe et est en attente
                $check = $conn->prepare("SELECT id, nom, email FROM centres_sante WHERE id = :id AND statut = 'en_attente'");
                $check->bindParam(':id', $centre_id);
                $check->execute();
                $centre = $check->fetch(PDO::FETCH_ASSOC);
                
                if (!$centre) {
                    $message = __('error_centre_not_found');
                    $message_type = "error";
                } else {
                    // Mettre à jour le statut
                    $stmt = $conn->prepare("UPDATE centres_sante SET statut = :statut, date_validation = NOW(), valide_par = :admin_id WHERE id = :id");
                    $stmt->bindParam(':statut', $action);
                    $stmt->bindParam(':admin_id', $admin_id);
                    $stmt->bindParam(':id', $centre_id);
                    
                    if ($stmt->execute()) {
                        // Envoyer une notification au centre
                        if ($action == 'valide') {
                            $notification_message = "Félicitations ! Votre centre de santé a été validé par l'administrateur.";
                            $type_notification = 'centre_valide';
                        } else {
                            $notification_message = "Votre centre de santé a été refusé. Raison : " . $raison_rejet;
                            $type_notification = 'centre_rejete';
                        }
                        
                        // On suppose que la table centres_sante a une colonne email_notification
                        // Sinon, on peut stocker dans une table notifications_centres
                        
                        $message = ($action == 'valide') ? __('success_validated') : __('success_rejected');
                        $message_type = "success";
                        
                        // Redirection après succès
                        header("Location: " . add_lang_param("service_admin.php?success=centre&action=" . $action));
                        exit();
                        
                    } else {
                        $message = __('error_technical');
                        $message_type = "error";
                    }
                }
            } catch(PDOException $e) {
                $message = __('error_technical') . $e->getMessage();
                $message_type = "error";
                error_log("valider_centre.php: Erreur SQL - " . $e->getMessage());
            }
        }
    }
}

// Récupérer les centres en attente pour affichage
$centres_attente = [];
try {
    $stmt = $conn->prepare("SELECT * FROM centres_sante WHERE statut = 'en_attente' ORDER BY date_inscription DESC");
    $stmt->execute();
    $centres_attente = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("valider_centre.php: Erreur récupération centres - " . $e->getMessage());
}

// Récupérer l'historique des validations (si disponible)
$historique_validations = [];
try {
    $stmt = $conn->prepare("
        SELECT cs.*, a.nom_utilisateur as valide_par_nom 
        FROM centres_sante cs 
        LEFT JOIN admin a ON cs.valide_par = a.id 
        WHERE cs.statut != 'en_attente' 
        ORDER BY cs.date_validation DESC 
        LIMIT 20
    ");
    $stmt->execute();
    $historique_validations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Ignorer si la colonne n'existe pas
}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('page_title'); ?></title>
    <style>
        :root {
            --primary: #7C3AED;
            --primary-light: #9F7AEA;
            --secondary: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-500: #6B7280;
            --gray-800: #1F2937;
            --glass: rgba(255, 255, 255, 0.9);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --border-radius-2xl: 2rem;
            --border-radius-lg: 1rem;
            --border-radius-full: 9999px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #F9FAFB;
            color: var(--gray-800);
        }
        
        .header {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(124, 58, 237, 0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #7C3AED, #10B981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #7C3AED, #10B981);
            color: white;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #7C3AED;
            color: #7C3AED;
        }
        
        .btn-outline:hover {
            background: #7C3AED;
            color: white;
        }
        
        /* Language switcher */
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
        
        .main-container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .permission-badge {
            display: inline-block;
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .message {
            padding: 1rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            border-left: 4px solid;
        }
        
        .message.success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--secondary);
            color: #059669;
        }
        
        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: #B91C1C;
        }
        
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-2xl);
            padding: 1.5rem;
            border: 1px solid rgba(124, 58, 237, 0.1);
            box-shadow: var(--shadow-lg);
        }
        
        .centre-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .centre-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .status-badge {
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .info-item {
            margin-bottom: 0.5rem;
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
            flex: 1;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
            flex: 1;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #F59E0B, #FBBF24);
            color: white;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .close-btn {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: var(--gray-500);
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: var(--border-radius-2xl);
            color: var(--gray-500);
        }
        
        .table-container {
            overflow-x: auto;
            background: white;
            border-radius: var(--border-radius-2xl);
            padding: 1rem;
            margin-top: 2rem;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            text-align: left;
            padding: 1rem;
            background: var(--gray-100);
        }
        
        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .role-badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .role-super {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #1F2937;
        }
        
        .footer {
            margin-top: 3rem;
            padding: 2rem;
            background: #1F2937;
            color: white;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }
            .nav-links {
                flex-direction: column;
                width: 100%;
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
    <header class="header">
        <nav class="nav-container">
            <div class="logo"><?php echo __('logo_text'); ?></div>
            <div class="nav-links">
                <span class="role-badge <?php echo get_role_badge_class($admin_info['role'] ?? 'admin'); ?>">
                    <?php echo get_role_label($admin_info['role'] ?? 'admin'); ?>
                </span>
                <a href="<?php echo add_lang_param('service_admin.php'); ?>" class="btn btn-outline"><?php echo __('btn_dashboard'); ?></a>
                <a href="<?php echo add_lang_param('logout_admin.php'); ?>" class="btn btn-outline"><?php echo __('btn_logout'); ?></a>
                
                <!-- Language switcher -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="main-container">
        <div class="page-header">
            <h1><?php echo __('page_header_title'); ?></h1>
            <p class="permission-badge"><?php echo __('permission_label'); ?></p>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($centres_attente)): ?>
            <div class="empty-state">
                <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                <h3><?php echo __('no_pending_centers'); ?></h3>
                <p><?php echo __('all_centers_processed'); ?></p>
            </div>
        <?php else: ?>
            <h2 style="margin-bottom: 1rem;"><?php echo __('pending_centers_title'); ?> (<?php echo count($centres_attente); ?>)</h2>
            <div class="cards-grid">
                <?php foreach ($centres_attente as $centre): ?>
                    <div class="glass-card">
                        <div class="centre-header">
                            <span class="centre-name"><?php echo htmlspecialchars($centre['nom']); ?></span>
                            <span class="status-badge"><?php echo __('status_pending'); ?></span>
                        </div>
                        
                        <?php if (!empty($centre['logo'])): ?>
                            <img src="<?php echo $centre['logo']; ?>" alt="Logo" style="width: 80px; height: 80px; border-radius: 20px; object-fit: cover; margin-bottom: 1rem;">
                        <?php endif; ?>
                        
                        <div class="info-item">📍 <?php echo htmlspecialchars($centre['adresse']); ?></div>
                        <div class="info-item">📞 <?php echo htmlspecialchars($centre['telephone']); ?></div>
                        <div class="info-item">✉️ <?php echo htmlspecialchars($centre['email']); ?></div>
                        <div class="info-item">🏥 <?php echo htmlspecialchars($centre['specialite']); ?></div>
                        <div class="info-item">📅 <?php echo __('registration_date'); ?> : <?php echo date('d/m/Y H:i', strtotime($centre['date_inscription'])); ?></div>
                        
                        <div class="action-buttons">
                            <form method="POST" style="flex: 1;">
                                <input type="hidden" name="valider_centre" value="1">
                                <input type="hidden" name="centre_id" value="<?php echo $centre['id']; ?>">
                                <input type="hidden" name="action" value="valide">
                                <button type="submit" class="btn btn-success" style="width: 100%;"><?php echo __('btn_validate'); ?></button>
                            </form>
                            <button class="btn btn-danger" style="flex: 1;" onclick="openRejectModal(<?php echo $centre['id']; ?>, '<?php echo htmlspecialchars($centre['nom']); ?>')">
                                <?php echo __('btn_reject'); ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($historique_validations)): ?>
            <h2 style="margin: 2rem 0 1rem;"><?php echo __('validation_history_title'); ?></h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?php echo __('center_name'); ?></th>
                            <th><?php echo __('status'); ?></th>
                            <th><?php echo __('validated_by'); ?></th>
                            <th><?php echo __('date'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historique_validations as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nom']); ?></td>
                                <td>
                                    <?php if ($item['statut'] == 'valide'): ?>
                                        <span class="role-badge" style="background: rgba(16,185,129,0.1); color: #059669;"><?php echo __('status_validated'); ?></span>
                                    <?php else: ?>
                                        <span class="role-badge" style="background: rgba(239,68,68,0.1); color: #B91C1C;"><?php echo __('status_rejected'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($item['valide_par_nom'] ?? 'Admin'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($item['date_validation'] ?? $item['date_inscription'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
    
    <!-- Modal de rejet -->
    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><?php echo __('modal_reject_title'); ?></h2>
                <button class="close-btn" onclick="closeRejectModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="valider_centre" value="1">
                <input type="hidden" name="action" value="rejete">
                <input type="hidden" name="centre_id" id="reject_centre_id">
                
                <div class="form-group">
                    <label><?php echo __('modal_center_label'); ?> <span id="reject_centre_name"></span></label>
                </div>
                
                <div class="form-group">
                    <label for="raison_rejet"><?php echo __('modal_reject_reason'); ?></label>
                    <textarea name="raison_rejet" id="raison_rejet" class="form-control" rows="4" required></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-danger" style="flex: 1;"><?php echo __('btn_confirm_reject'); ?></button>
                    <button type="button" class="btn btn-outline" style="flex: 1;" onclick="closeRejectModal()"><?php echo __('btn_cancel'); ?></button>
                </div>
            </form>
        </div>
    </div>
    
    <footer class="footer">
        <p><?php echo __('footer_copyright'); ?></p>
    </footer>
    
    <script>
        function openRejectModal(centreId, centreName) {
            document.getElementById('reject_centre_id').value = centreId;
            document.getElementById('reject_centre_name').textContent = centreName;
            document.getElementById('rejectModal').style.display = 'flex';
        }
        
        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('rejectModal')) {
                closeRejectModal();
            }
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRejectModal();
            }
        });
    </script>
</body>
</html>