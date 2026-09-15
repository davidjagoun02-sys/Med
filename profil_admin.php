<?php
// profil_admin.php - Version 2026 avec gestion multilingue (FR/EN/RU)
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
        'page_title' => 'Medeval 2026 - Gestion des habilitations',
        'logo_text' => 'Medeval Admin',
        'nav_accueil' => 'Accueil',
        'nav_admin' => 'Panneau Admin',
        'nav_aide' => 'Aide',
        'btn_logout' => 'Déconnexion',
        // Statistiques
        'stats_patients' => 'Patients',
        'stats_centres' => 'Centres',
        'stats_rdv' => 'Rendez-vous',
        'stats_avis' => 'Avis',
        'stats_admins' => 'Administrateurs',
        'stats_super_admins' => 'Super Admins',
        // Onglets
        'tab_profil' => '👤 Mon Profil',
        'tab_creer' => '➕ Créer Admin',
        'tab_liste' => '👥 Liste Admins',
        // Profil
        'card_my_info' => '👤 Mes Informations',
        'label_username' => 'Nom d\'utilisateur',
        'label_email' => 'Email',
        'label_role' => 'Rôle',
        'label_creation_date' => 'Date création',
        'card_edit_profile' => '✏️ Modifier mon profil',
        'btn_update' => 'Mettre à jour',
        'card_change_password' => '🔒 Changer mon mot de passe',
        'label_current_password' => 'Mot de passe actuel',
        'label_new_password' => 'Nouveau mot de passe',
        'label_confirm_password' => 'Confirmation',
        'btn_change' => 'Changer',
        // Création admin
        'card_create_admin' => '➕ Créer un nouvel administrateur',
        'username_placeholder' => 'Nom d\'utilisateur',
        'email_placeholder' => 'Email',
        'password_placeholder' => 'Mot de passe (8 caractères min)',
        'confirm_password_placeholder' => 'Confirmation',
        'role_label' => 'Rôle',
        'role_admin' => 'Administrateur standard',
        'role_moderator' => 'Modérateur',
        'role_super_admin' => 'Super Admin',
        'permissions_title' => 'Habilitations',
        'perm_patients' => '👥 Gestion patients',
        'perm_centres' => '🏥 Gestion centres',
        'perm_rendezvous' => '📅 Gestion rendez-vous',
        'perm_avis' => '⭐ Gestion avis',
        'perm_articles' => '📝 Gestion articles',
        'perm_admins' => '👑 Gestion admins',
        'perm_note_super' => '(super admin)',
        'perm_note' => 'Les Super Admins ont automatiquement toutes les permissions.',
        'btn_create' => 'Créer l\'administrateur',
        // Liste admins
        'list_title' => 'Liste des administrateurs',
        'no_admins' => 'Aucun administrateur trouvé.',
        'you_badge' => '(vous)',
        'role_super' => '👑 Super',
        'role_mod' => '🛡️ Modérateur',
        'role_admin_label' => '👤 Admin',
        'permissions' => 'Permissions:',
        'action_habilitations' => '🔧 Habilitations',
        'action_delete' => '🗑️ Supprimer',
        'your_account' => '⚡ C\'est votre compte',
        // Modal
        'modal_title' => '🔧 Modifier les habilitations',
        'modal_role' => 'Rôle',
        'modal_permissions' => 'Habilitations',
        'modal_warning' => '⚠️ Attention : Modifier les habilitations d\'un administrateur affecte son accès à l\'interface.',
        'btn_save' => 'Enregistrer les modifications',
        // Footer
        'footer_admin' => 'Medeval Admin',
        'footer_public_home' => 'Accueil public',
        'footer_admin_panel' => 'Panneau d\'administration',
        'footer_profile' => 'Mon profil',
        'footer_help' => 'Centre d\'aide',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Gestion des habilitations réservée aux Super Admins',
        // Messages
        'error_fields_required' => 'Tous les champs obligatoires doivent être remplis.',
        'error_email_invalid' => 'L\'adresse email n\'est pas valide.',
        'error_password_mismatch' => 'Les mots de passe ne correspondent pas.',
        'error_password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'error_username_email_exists' => 'Cette adresse email ou nom d\'utilisateur est déjà utilisé.',
        'success_profile_updated' => 'Profil mis à jour avec succès!',
        'success_password_changed' => 'Mot de passe changé avec succès!',
        'error_current_password' => 'Le mot de passe actuel est incorrect.',
        'error_self_modify' => 'Vous ne pouvez pas modifier vos propres habilitations.',
        'error_last_super_admin' => 'Impossible de rétrograder le dernier Super Administrateur.',
        'error_cannot_delete_self' => 'Vous ne pouvez pas supprimer votre propre compte.',
        'error_admin_not_found' => 'Administrateur non trouvé.',
        'error_cannot_delete_last_super' => 'Impossible de supprimer le dernier Super Administrateur.',
        'success_permissions_updated' => 'Habilitations mises à jour avec succès !',
        'error_permissions_update' => 'Erreur lors de la mise à jour.',
        'error_admin_exists' => 'Un administrateur avec cet email ou ce nom d\'utilisateur existe déjà.',
        'success_admin_created' => 'Administrateur créé avec succès !',
        'error_admin_creation' => 'Erreur lors de la création.',
        'success_admin_deleted' => 'Administrateur supprimé avec succès!',
        'error_admin_deletion' => 'Erreur lors de la suppression.',
        'error_technical' => 'Erreur: ',
        'fix_duplicates_confirm' => '⚠️ Cette action va supprimer les entrées en double. Continuer ?',
        'delete_confirm' => '⚠️ Êtes-vous sûr de vouloir supprimer cet administrateur ? Cette action est irréversible.',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - Permissions Management',
        'logo_text' => 'Medeval Admin',
        'nav_accueil' => 'Home',
        'nav_admin' => 'Admin Panel',
        'nav_aide' => 'Help',
        'btn_logout' => 'Logout',
        'stats_patients' => 'Patients',
        'stats_centres' => 'Centers',
        'stats_rdv' => 'Appointments',
        'stats_avis' => 'Reviews',
        'stats_admins' => 'Administrators',
        'stats_super_admins' => 'Super Admins',
        'tab_profil' => '👤 My Profile',
        'tab_creer' => '➕ Create Admin',
        'tab_liste' => '👥 Admin List',
        'card_my_info' => '👤 My Information',
        'label_username' => 'Username',
        'label_email' => 'Email',
        'label_role' => 'Role',
        'label_creation_date' => 'Creation date',
        'card_edit_profile' => '✏️ Edit my profile',
        'btn_update' => 'Update',
        'card_change_password' => '🔒 Change my password',
        'label_current_password' => 'Current password',
        'label_new_password' => 'New password',
        'label_confirm_password' => 'Confirmation',
        'btn_change' => 'Change',
        'card_create_admin' => '➕ Create a new administrator',
        'username_placeholder' => 'Username',
        'email_placeholder' => 'Email',
        'password_placeholder' => 'Password (min 8 characters)',
        'confirm_password_placeholder' => 'Confirmation',
        'role_label' => 'Role',
        'role_admin' => 'Standard administrator',
        'role_moderator' => 'Moderator',
        'role_super_admin' => 'Super Admin',
        'permissions_title' => 'Permissions',
        'perm_patients' => '👥 Patients management',
        'perm_centres' => '🏥 Centers management',
        'perm_rendezvous' => '📅 Appointments management',
        'perm_avis' => '⭐ Reviews management',
        'perm_articles' => '📝 Articles management',
        'perm_admins' => '👑 Admins management',
        'perm_note_super' => '(super admin)',
        'perm_note' => 'Super Admins automatically have all permissions.',
        'btn_create' => 'Create administrator',
        'list_title' => 'Administrators list',
        'no_admins' => 'No administrators found.',
        'you_badge' => '(you)',
        'role_super' => '👑 Super',
        'role_mod' => '🛡️ Moderator',
        'role_admin_label' => '👤 Admin',
        'permissions' => 'Permissions:',
        'action_habilitations' => '🔧 Permissions',
        'action_delete' => '🗑️ Delete',
        'your_account' => '⚡ This is your account',
        'modal_title' => '🔧 Edit permissions',
        'modal_role' => 'Role',
        'modal_permissions' => 'Permissions',
        'modal_warning' => '⚠️ Warning: Editing an administrator\'s permissions affects their access to the interface.',
        'btn_save' => 'Save changes',
        'footer_admin' => 'Medeval Admin',
        'footer_public_home' => 'Public home',
        'footer_admin_panel' => 'Admin panel',
        'footer_profile' => 'My profile',
        'footer_help' => 'Help Center',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Permission management reserved for Super Admins',
        'error_fields_required' => 'All required fields must be filled.',
        'error_email_invalid' => 'The email address is invalid.',
        'error_password_mismatch' => 'Passwords do not match.',
        'error_password_length' => 'Password must be at least 8 characters.',
        'error_username_email_exists' => 'This email address or username is already used.',
        'success_profile_updated' => 'Profile updated successfully!',
        'success_password_changed' => 'Password changed successfully!',
        'error_current_password' => 'Current password is incorrect.',
        'error_self_modify' => 'You cannot modify your own permissions.',
        'error_last_super_admin' => 'Cannot demote the last Super Administrator.',
        'error_cannot_delete_self' => 'You cannot delete your own account.',
        'error_admin_not_found' => 'Administrator not found.',
        'error_cannot_delete_last_super' => 'Cannot delete the last Super Administrator.',
        'success_permissions_updated' => 'Permissions updated successfully!',
        'error_permissions_update' => 'Error while updating.',
        'error_admin_exists' => 'An administrator with this email or username already exists.',
        'success_admin_created' => 'Administrator created successfully!',
        'error_admin_creation' => 'Error while creating.',
        'success_admin_deleted' => 'Administrator deleted successfully!',
        'error_admin_deletion' => 'Error while deleting.',
        'error_technical' => 'Error: ',
        'fix_duplicates_confirm' => '⚠️ This action will delete duplicate entries. Continue?',
        'delete_confirm' => '⚠️ Are you sure you want to delete this administrator? This action is irreversible.',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Управление правами',
        'logo_text' => 'Medeval Admin',
        'nav_accueil' => 'Главная',
        'nav_admin' => 'Панель админа',
        'nav_aide' => 'Помощь',
        'btn_logout' => 'Выход',
        'stats_patients' => 'Пациенты',
        'stats_centres' => 'Центры',
        'stats_rdv' => 'Записи',
        'stats_avis' => 'Отзывы',
        'stats_admins' => 'Администраторы',
        'stats_super_admins' => 'Супер-админы',
        'tab_profil' => '👤 Мой профиль',
        'tab_creer' => '➕ Создать админа',
        'tab_liste' => '👥 Список админов',
        'card_my_info' => '👤 Моя информация',
        'label_username' => 'Имя пользователя',
        'label_email' => 'Email',
        'label_role' => 'Роль',
        'label_creation_date' => 'Дата создания',
        'card_edit_profile' => '✏️ Редактировать профиль',
        'btn_update' => 'Обновить',
        'card_change_password' => '🔒 Сменить пароль',
        'label_current_password' => 'Текущий пароль',
        'label_new_password' => 'Новый пароль',
        'label_confirm_password' => 'Подтверждение',
        'btn_change' => 'Сменить',
        'card_create_admin' => '➕ Создать администратора',
        'username_placeholder' => 'Имя пользователя',
        'email_placeholder' => 'Email',
        'password_placeholder' => 'Пароль (мин. 8 символов)',
        'confirm_password_placeholder' => 'Подтверждение',
        'role_label' => 'Роль',
        'role_admin' => 'Стандартный администратор',
        'role_moderator' => 'Модератор',
        'role_super_admin' => 'Супер-админ',
        'permissions_title' => 'Права',
        'perm_patients' => '👥 Управление пациентами',
        'perm_centres' => '🏥 Управление центрами',
        'perm_rendezvous' => '📅 Управление записями',
        'perm_avis' => '⭐ Управление отзывами',
        'perm_articles' => '📝 Управление статьями',
        'perm_admins' => '👑 Управление админами',
        'perm_note_super' => '(супер-админ)',
        'perm_note' => 'Супер-администраторы автоматически имеют все права.',
        'btn_create' => 'Создать администратора',
        'list_title' => 'Список администраторов',
        'no_admins' => 'Администраторы не найдены.',
        'you_badge' => '(вы)',
        'role_super' => '👑 Супер',
        'role_mod' => '🛡️ Модератор',
        'role_admin_label' => '👤 Админ',
        'permissions' => 'Права:',
        'action_habilitations' => '🔧 Права',
        'action_delete' => '🗑️ Удалить',
        'your_account' => '⚡ Это ваша учетная запись',
        'modal_title' => '🔧 Редактировать права',
        'modal_role' => 'Роль',
        'modal_permissions' => 'Права',
        'modal_warning' => '⚠️ Внимание: Изменение прав администратора влияет на его доступ к интерфейсу.',
        'btn_save' => 'Сохранить изменения',
        'footer_admin' => 'Medeval Admin',
        'footer_public_home' => 'Публичная главная',
        'footer_admin_panel' => 'Панель администратора',
        'footer_profile' => 'Мой профиль',
        'footer_help' => 'Центр помощи',
        'footer_copyright' => '© 2026 Medeval - Версия 2026.1.0 | Управление правами доступно только супер-администраторам',
        'error_fields_required' => 'Пожалуйста, заполните все обязательные поля.',
        'error_email_invalid' => 'Некорректный адрес email.',
        'error_password_mismatch' => 'Пароли не совпадают.',
        'error_password_length' => 'Пароль должен содержать не менее 8 символов.',
        'error_username_email_exists' => 'Этот адрес email или имя пользователя уже используется.',
        'success_profile_updated' => 'Профиль успешно обновлен!',
        'success_password_changed' => 'Пароль успешно изменен!',
        'error_current_password' => 'Неверный текущий пароль.',
        'error_self_modify' => 'Вы не можете изменять свои собственные права.',
        'error_last_super_admin' => 'Невозможно понизить последнего супер-администратора.',
        'error_cannot_delete_self' => 'Вы не можете удалить свою собственную учетную запись.',
        'error_admin_not_found' => 'Администратор не найден.',
        'error_cannot_delete_last_super' => 'Невозможно удалить последнего супер-администратора.',
        'success_permissions_updated' => 'Права успешно обновлены!',
        'error_permissions_update' => 'Ошибка при обновлении.',
        'error_admin_exists' => 'Администратор с таким email или именем пользователя уже существует.',
        'success_admin_created' => 'Администратор успешно создан!',
        'error_admin_creation' => 'Ошибка при создании.',
        'success_admin_deleted' => 'Администратор успешно удален!',
        'error_admin_deletion' => 'Ошибка при удалении.',
        'error_technical' => 'Ошибка: ',
        'fix_duplicates_confirm' => '⚠️ Это действие удалит дубликаты записей. Продолжить?',
        'delete_confirm' => '⚠️ Вы уверены, что хотите удалить этого администратора? Это действие необратимо.',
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

// ============================================
// CRÉATION DE LA TABLE admin si elle n'existe pas
// ============================================
try {
    // Vérifier si la colonne role existe, sinon l'ajouter
    $stmt = $conn->query("SHOW COLUMNS FROM admin LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE admin ADD COLUMN role VARCHAR(50) DEFAULT 'admin' AFTER email");
        $conn->exec("ALTER TABLE admin ADD COLUMN permissions TEXT AFTER role");
        $conn->exec("ALTER TABLE admin ADD COLUMN remember_token VARCHAR(255) DEFAULT NULL AFTER permissions");
        
        // Mettre à jour le premier admin comme super_admin
        $conn->exec("UPDATE admin SET role = 'super_admin', permissions = '{\"patients\":1,\"centres\":1,\"rendezvous\":1,\"avis\":1,\"articles\":1,\"admins\":1}' WHERE id = 1");
    }
} catch(PDOException $e) {
    // Ignorer les erreurs
}

// Récupérer les informations de l'admin connecté
$admin_info = get_admin_info($conn, $admin_id);
$est_super_admin = is_super_admin($conn, $admin_id);

// ============================================
// CRÉATION D'UN NOUVEL ADMINISTRATEUR (réservé super admin)
// ============================================
$message_admin = "";
$message_admin_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['creer_admin'])) {
    if (!$est_super_admin) {
        $message_admin = __('error_super_admin_only'); // depuis check_permissions.php
        $message_admin_type = "error";
    } else {
        $nom_utilisateur = trim($_POST['nom_utilisateur']);
        $email = trim($_POST['email']);
        $mot_de_passe = $_POST['mot_de_passe'];
        $confirmation_mdp = $_POST['confirmation_mdp'];
        $role = $_POST['role'];
        
        // Récupérer les permissions
        $permissions = [];
        $permissions['patients'] = isset($_POST['perm_patients']) ? 1 : 0;
        $permissions['centres'] = isset($_POST['perm_centres']) ? 1 : 0;
        $permissions['rendezvous'] = isset($_POST['perm_rendezvous']) ? 1 : 0;
        $permissions['avis'] = isset($_POST['perm_avis']) ? 1 : 0;
        $permissions['articles'] = isset($_POST['perm_articles']) ? 1 : 0;
        $permissions['admins'] = isset($_POST['perm_admins']) ? 1 : 0;
        
        // Validation
        if (empty($nom_utilisateur) || empty($email) || empty($mot_de_passe) || empty($confirmation_mdp)) {
            $message_admin = __('error_fields_required');
            $message_admin_type = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message_admin = __('error_email_invalid');
            $message_admin_type = "error";
        } elseif ($mot_de_passe !== $confirmation_mdp) {
            $message_admin = __('error_password_mismatch');
            $message_admin_type = "error";
        } elseif (strlen($mot_de_passe) < 8) {
            $message_admin = __('error_password_length');
            $message_admin_type = "error";
        } else {
            $result = create_admin($conn, $nom_utilisateur, $email, $mot_de_passe, $role, $permissions, $admin_id);
            
            $message_admin = $result['message'];
            $message_admin_type = $result['success'] ? 'success' : 'error';
        }
    }
}

// ============================================
// MODIFICATION DES HABILITATIONS (réservé super admin)
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_habilitations'])) {
    if (!$est_super_admin) {
        $message_admin = __('error_super_admin_only');
        $message_admin_type = "error";
    } else {
        $admin_cible = $_POST['admin_id'];
        
        // Empêcher la modification de ses propres habilitations
        if ($admin_cible == $admin_id) {
            $message_admin = __('error_self_modify');
            $message_admin_type = "error";
        } else {
            $role = $_POST['role'];
            
            $permissions = [];
            $permissions['patients'] = isset($_POST['perm_patients']) ? 1 : 0;
            $permissions['centres'] = isset($_POST['perm_centres']) ? 1 : 0;
            $permissions['rendezvous'] = isset($_POST['perm_rendezvous']) ? 1 : 0;
            $permissions['avis'] = isset($_POST['perm_avis']) ? 1 : 0;
            $permissions['articles'] = isset($_POST['perm_articles']) ? 1 : 0;
            $permissions['admins'] = isset($_POST['perm_admins']) ? 1 : 0;
            
            $result = update_admin_permissions($conn, $admin_cible, $role, $permissions, $admin_id);
            
            $message_admin = $result['message'];
            $message_admin_type = $result['success'] ? 'success' : 'error';
        }
    }
}

// ============================================
// SUPPRESSION D'UN ADMINISTRATEUR (réservé super admin)
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_admin'])) {
    if (!$est_super_admin) {
        $message_admin = __('error_super_admin_only');
        $message_admin_type = "error";
    } else {
        $admin_a_supprimer = $_POST['admin_id'];
        
        $result = delete_admin($conn, $admin_a_supprimer, $admin_id);
        
        $message_admin = $result['message'];
        $message_admin_type = $result['success'] ? 'success' : 'error';
        
        // Rafraîchir la page après suppression pour éviter les doublons
        if ($result['success']) {
            header("Location: " . add_lang_param("profil_admin.php?success=deleted"));
            exit();
        }
    }
}

// ============================================
// RÉCUPÉRATION DE LA LISTE DES ADMINS (CORRECTION DES DOUBLONS)
// ============================================
$liste_admins = [];
try {
    // Utiliser DISTINCT pour éviter les doublons
    $stmt = $conn->prepare("SELECT DISTINCT id, nom_utilisateur, email, role, permissions, date_creation FROM admin ORDER BY date_creation DESC");
    $stmt->execute();
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Filtrer les doublons manuellement (par sécurité)
    $ids_vus = [];
    foreach ($resultats as $admin) {
        if (!in_array($admin['id'], $ids_vus)) {
            $ids_vus[] = $admin['id'];
            $admin['permissions_array'] = json_decode($admin['permissions'], true);
            $liste_admins[] = $admin;
        }
    }
    
} catch(PDOException $e) {
    error_log("Erreur récupération admins: " . $e->getMessage());
}

// ============================================
// TRAITEMENT DE LA MODIFICATION DU PROFIL
// ============================================
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_profil'])) {
    $nom_utilisateur = trim($_POST['nom_utilisateur']);
    $email = trim($_POST['email']);
    
    if (empty($nom_utilisateur) || empty($email)) {
        $message = __('error_fields_required');
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = __('error_email_invalid');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id FROM admin WHERE (email = :email OR nom_utilisateur = :nom_utilisateur) AND id != :id");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':nom_utilisateur', $nom_utilisateur);
            $stmt->bindParam(':id', $admin_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $message = __('error_username_email_exists');
                $message_type = "error";
            } else {
                $stmt = $conn->prepare("UPDATE admin SET nom_utilisateur = :nom_utilisateur, email = :email WHERE id = :id");
                $stmt->bindParam(':nom_utilisateur', $nom_utilisateur);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':id', $admin_id);
                
                if ($stmt->execute()) {
                    $_SESSION['admin_nom'] = $nom_utilisateur;
                    $message = __('success_profile_updated');
                    $message_type = "success";
                    
                    // Journaliser l'action
                    log_admin_action($conn, $admin_id, 'update_profile', "Mise à jour du profil");
                    
                    // Recharger les informations
                    $admin_info = get_admin_info($conn, $admin_id);
                    
                    // Redirection pour éviter la resoumission
                    header("Location: " . add_lang_param("profil_admin.php?success=profile"));
                    exit();
                } else {
                    $message = __('error_technical');
                    $message_type = "error";
                }
            }
        } catch(PDOException $e) {
            $message = __('error_technical') . $e->getMessage();
            $message_type = "error";
        }
    }
}

// ============================================
// CHANGEMENT DE MOT DE PASSE
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['changer_mdp'])) {
    $mot_de_passe_actuel = $_POST['mot_de_passe_actuel'];
    $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $confirmation_mdp = $_POST['confirmation_mdp'];
    
    if (empty($mot_de_passe_actuel) || empty($nouveau_mot_de_passe) || empty($confirmation_mdp)) {
        $message = __('error_fields_required');
        $message_type = "error";
    } elseif ($nouveau_mot_de_passe !== $confirmation_mdp) {
        $message = __('error_password_mismatch');
        $message_type = "error";
    } elseif (strlen($nouveau_mot_de_passe) < 8) {
        $message = __('error_password_length');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT mot_de_passe FROM admin WHERE id = :id");
            $stmt->bindParam(':id', $admin_id);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($mot_de_passe_actuel, $admin['mot_de_passe'])) {
                $nouveau_mot_de_passe_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
                
                $stmt = $conn->prepare("UPDATE admin SET mot_de_passe = :mot_de_passe WHERE id = :id");
                $stmt->bindParam(':mot_de_passe', $nouveau_mot_de_passe_hash);
                $stmt->bindParam(':id', $admin_id);
                
                if ($stmt->execute()) {
                    $message = __('success_password_changed');
                    $message_type = "success";
                    
                    // Journaliser l'action
                    log_admin_action($conn, $admin_id, 'change_password', "Changement de mot de passe");
                    
                    // Redirection
                    header("Location: " . add_lang_param("profil_admin.php?success=password"));
                    exit();
                } else {
                    $message = __('error_technical');
                    $message_type = "error";
                }
            } else {
                $message = __('error_current_password');
                $message_type = "error";
            }
        } catch(PDOException $e) {
            $message = __('error_technical') . $e->getMessage();
            $message_type = "error";
        }
    }
}

// ============================================
// MESSAGES DE SUCCÈS VIA GET
// ============================================
if (isset($_GET['success'])) {
    if ($_GET['success'] == 'deleted') {
        $message_admin = __('success_admin_deleted');
        $message_admin_type = "success";
    } elseif ($_GET['success'] == 'profile') {
        $message = __('success_profile_updated');
        $message_type = "success";
    } elseif ($_GET['success'] == 'password') {
        $message = __('success_password_changed');
        $message_type = "success";
    }
}

// ============================================
// STATISTIQUES GLOBALES
// ============================================
$stats = [];
try {
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM patients");
    $stmt->execute();
    $stats['total_patients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM centres_sante");
    $stmt->execute();
    $stats['total_centres'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM rendez_vous");
    $stmt->execute();
    $stats['total_rdv'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM avis");
    $stmt->execute();
    $stats['total_avis'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM centres_sante WHERE statut = 'en_attente'");
    $stmt->execute();
    $stats['centres_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM avis WHERE statut_validation = 'en_attente'");
    $stmt->execute();
    $stats['avis_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM admin");
    $stmt->execute();
    $stats['total_admins'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM admin WHERE role = 'super_admin'");
    $stmt->execute();
    $stats['super_admins'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM admin WHERE role = 'admin'");
    $stmt->execute();
    $stats['admins'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT id) as total FROM admin WHERE role = 'moderator'");
    $stmt->execute();
    $stats['moderators'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
} catch(PDOException $e) {
    error_log("Erreur stats: " . $e->getMessage());
}

// ============================================
// VÉRIFICATION ET SUPPRESSION DES DOUBLONS DANS LA BASE DE DONNÉES
// ============================================
if ($est_super_admin && isset($_GET['fix_duplicates'])) {
    try {
        // Trouver les doublons par email
        $stmt = $conn->query("
            SELECT email, COUNT(*) as count 
            FROM admin 
            GROUP BY email 
            HAVING count > 1
        ");
        $doublons_email = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($doublons_email as $doublon) {
            // Garder le plus ancien, supprimer les autres
            $stmt = $conn->prepare("
                DELETE FROM admin 
                WHERE email = :email 
                AND id NOT IN (
                    SELECT id FROM (
                        SELECT MIN(id) as id 
                        FROM admin 
                        WHERE email = :email
                    ) as tmp
                )
            ");
            $stmt->bindParam(':email', $doublon['email']);
            $stmt->execute();
        }
        
        // Trouver les doublons par nom_utilisateur
        $stmt = $conn->query("
            SELECT nom_utilisateur, COUNT(*) as count 
            FROM admin 
            GROUP BY nom_utilisateur 
            HAVING count > 1
        ");
        $doublons_nom = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($doublons_nom as $doublon) {
            $stmt = $conn->prepare("
                DELETE FROM admin 
                WHERE nom_utilisateur = :nom 
                AND id NOT IN (
                    SELECT id FROM (
                        SELECT MIN(id) as id 
                        FROM admin 
                        WHERE nom_utilisateur = :nom
                    ) as tmp
                )
            ");
            $stmt->bindParam(':nom', $doublon['nom_utilisateur']);
            $stmt->execute();
        }
        
        $message_admin = __('success_admin_deleted'); // message approximatif
        $message_admin_type = "success";
        
        // Recharger la page sans le paramètre
        header("Location: " . add_lang_param("profil_admin.php"));
        exit();
        
    } catch(PDOException $e) {
        error_log("Erreur suppression doublons: " . $e->getMessage());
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
            --accent: #F59E0B;
            --accent-light: #FBBF24;
            --accent-dark: #D97706;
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
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-super: linear-gradient(135deg, #FFD700, #FFA500);
            --blur: blur(10px);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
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
            background: var(--lighter);
            color: var(--gray-800);
            line-height: 1.6;
        }

        /* ===== BACKGROUND ===== */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            opacity: 0.5;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(124, 58, 237, 0.05);
            backdrop-filter: var(--blur);
            border: 1px solid rgba(124, 58, 237, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-30px, 30px) rotate(240deg); }
        }

        /* ===== HEADER ===== */
        .header {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-bottom: 1px solid var(--glass-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }

        .nav-container {
            max-width: 1280px;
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

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-normal);
        }

        .nav-link:hover {
            color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .nav-link.active {
            background: var(--gradient-primary);
            color: white;
        }

        .admin-badge {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .role-super-badge {
            background: var(--gradient-super);
            color: var(--dark);
        }

        .role-admin-badge {
            background: var(--gradient-primary);
            color: white;
        }

        .role-mod-badge {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
        }

        /* ===== LANGUAGE SWITCHER ===== */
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

        /* ===== BOUTONS ===== */
        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-danger {
            background: var(--gradient-danger);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
            color: white;
        }

        .btn-warning {
            background: var(--gradient-accent);
            color: white;
        }

        /* ===== MAIN ===== */
        .main-content {
            max-width: 1280px;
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

        .section-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-badge {
            display: inline-block;
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* ===== TABS ===== */
        .tabs-header {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .tab-btn {
            padding: 0.8rem 1.5rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 1px solid var(--glass-border);
            color: var(--gray-600);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-normal);
            border-radius: var(--border-radius-full);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-btn:hover {
            color: var(--primary);
            background: rgba(124, 58, 237, 0.1);
        }

        .tab-btn.active {
            background: var(--gradient-primary);
            color: white;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ===== MESSAGES ===== */
        .message {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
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

        /* ===== STATISTIQUES ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-xl);
            padding: 1.2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-md);
            text-align: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.8rem;
        }

        /* ===== FORMULAIRES ===== */
        .glass-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background: var(--glass);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-normal);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        .btn-form {
            width: 100%;
            padding: 1rem;
            border-radius: var(--border-radius-lg);
            font-weight: 600;
            background: var(--gradient-primary);
            color: white;
            border: none;
            cursor: pointer;
            transition: var(--transition-bounce);
        }

        .btn-form:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        /* ===== PERMISSIONS ===== */
        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }

        .permission-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gray-100);
            padding: 0.8rem;
            border-radius: var(--border-radius-lg);
        }

        .permission-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary);
        }

        /* ===== TABLEAU ADMIN ===== */
        .admins-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .admin-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-normal);
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .admin-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .role-tag {
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.75rem;
            font-weight: 600;
        }

        .role-super-tag {
            background: var(--gradient-super);
            color: var(--dark);
        }

        .role-admin-tag {
            background: var(--gradient-primary);
            color: white;
        }

        .role-mod-tag {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
        }

        .perm-badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            background: var(--gray-200);
            color: var(--gray-600);
            margin-right: 0.3rem;
            margin-bottom: 0.3rem;
        }

        .perm-yes {
            background: rgba(16, 185, 129, 0.1);
            color: var(--secondary-dark);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .fix-duplicates-btn {
            background: var(--gradient-accent);
            color: white;
            margin-bottom: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            text-decoration: none;
        }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: var(--blur);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-2xl);
            animation: slideUp 0.3s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: var(--gray-400);
            transition: var(--transition-normal);
        }

        .close-btn:hover {
            color: var(--danger);
            transform: scale(1.1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
        }

        .info-value {
            font-weight: 600;
            color: var(--gray-800);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 3rem 2rem 2rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            color: var(--gray-500);
        }

        /* ===== RESPONSIVE ===== */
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
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="bg-gradient"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">A</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service_admin.php'); ?>" class="nav-link"><?php echo __('nav_admin'); ?></a>
                <a href="<?php echo add_lang_param('help.php'); ?>" class="nav-link"><?php echo __('nav_aide'); ?></a>
                
                <span class="admin-badge <?php 
                    if ($est_super_admin) echo 'role-super-badge';
                    elseif ($admin_info['role'] == 'moderator') echo 'role-mod-badge';
                    else echo 'role-admin-badge';
                ?>">
                    <?php 
                        if ($est_super_admin) echo '👑';
                        elseif ($admin_info['role'] == 'moderator') echo '🛡️';
                        else echo '👤';
                    ?>
                    <?php echo htmlspecialchars($_SESSION['admin_nom']); ?>
                </span>
                <a href="<?php echo add_lang_param('logout_admin.php'); ?>" class="btn btn-danger"><?php echo __('btn_logout'); ?></a>

                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="section-header">
            <div class="header-badge">
                <?php echo get_role_label($admin_info['role']); ?>
            </div>
            <h1><?php echo __('page_title'); ?></h1>
        </div>

        <?php if (!empty($message_admin)): ?>
            <div class="message <?php echo $message_admin_type; ?>">
                <?php echo $message_admin; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($est_super_admin && count($liste_admins) != $stats['total_admins']): ?>
            <a href="?fix_duplicates=1" class="fix-duplicates-btn" onclick="return confirm('<?php echo __('fix_duplicates_confirm'); ?>')">
                🛠️ <?php echo __('fix_duplicates_confirm'); ?>
            </a>
        <?php endif; ?>

        <div class="tabs-header">
            <button class="tab-btn active" data-tab="profil"><?php echo __('tab_profil'); ?></button>
            <?php if ($est_super_admin): ?>
                <button class="tab-btn" data-tab="creer"><?php echo __('tab_creer'); ?></button>
                <button class="tab-btn" data-tab="liste"><?php echo __('tab_liste'); ?> (<?php echo count($liste_admins); ?>)</button>
            <?php endif; ?>
        </div>

        <!-- Tab Mon Profil -->
        <div class="tab-content active" id="profil">
            <!-- Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_patients'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_patients'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_centres'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_centres'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_rdv'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_rdv'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_avis'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_avis'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_admins'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_admins'); ?></div>
                </div>
                <?php if ($est_super_admin): ?>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['super_admins'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo __('stats_super_admins'); ?></div>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Informations personnelles -->
                <div class="glass-card">
                    <h3 class="card-title"><?php echo __('card_my_info'); ?></h3>
                    
                    <div class="info-item">
                        <span class="info-label"><?php echo __('label_username'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars($admin_info['nom_utilisateur']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo __('label_email'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars($admin_info['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo __('label_role'); ?></span>
                        <span class="info-value">
                            <span class="role-tag <?php 
                                if ($est_super_admin) echo 'role-super-tag';
                                elseif ($admin_info['role'] == 'moderator') echo 'role-mod-tag';
                                else echo 'role-admin-tag';
                            ?>">
                                <?php echo get_role_label($admin_info['role']); ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo __('label_creation_date'); ?></span>
                        <span class="info-value"><?php echo date('d/m/Y', strtotime($admin_info['date_creation'])); ?></span>
                    </div>
                </div>

                <!-- Modifier profil -->
                <div class="glass-card">
                    <h3 class="card-title"><?php echo __('card_edit_profile'); ?></h3>
                    
                    <form method="POST">
                        <input type="hidden" name="modifier_profil" value="1">
                        
                        <div class="form-group">
                            <label><?php echo __('label_username'); ?></label>
                            <input type="text" name="nom_utilisateur" class="form-control" 
                                   value="<?php echo htmlspecialchars($admin_info['nom_utilisateur']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_email'); ?></label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($admin_info['email']); ?>" required>
                        </div>
                        
                        <button type="submit" class="btn-form"><?php echo __('btn_update'); ?></button>
                    </form>
                </div>

                <!-- Changer mot de passe -->
                <div class="glass-card" style="grid-column: span 2;">
                    <h3 class="card-title"><?php echo __('card_change_password'); ?></h3>
                    
                    <form method="POST">
                        <input type="hidden" name="changer_mdp" value="1">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label><?php echo __('label_current_password'); ?></label>
                                <input type="password" name="mot_de_passe_actuel" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('label_new_password'); ?></label>
                                <input type="password" name="nouveau_mot_de_passe" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('label_confirm_password'); ?></label>
                                <input type="password" name="confirmation_mdp" class="form-control" required>
                            </div>
                            
                            <div class="form-group" style="display: flex; align-items: flex-end;">
                                <button type="submit" class="btn-form"><?php echo __('btn_change'); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($est_super_admin): ?>
        <!-- Tab Créer Admin -->
        <div class="tab-content" id="creer">
            <div class="glass-card">
                <h3 class="card-title"><?php echo __('card_create_admin'); ?></h3>
                
                <form method="POST">
                    <input type="hidden" name="creer_admin" value="1">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <!-- Informations de base -->
                        <div>
                            <div class="form-group">
                                <label><?php echo __('label_username'); ?> *</label>
                                <input type="text" name="nom_utilisateur" class="form-control" placeholder="<?php echo __('username_placeholder'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('label_email'); ?> *</label>
                                <input type="email" name="email" class="form-control" placeholder="<?php echo __('email_placeholder'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('label_new_password'); ?> * (8 caractères min)</label>
                                <input type="password" name="mot_de_passe" class="form-control" placeholder="<?php echo __('password_placeholder'); ?>" required minlength="8">
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('label_confirm_password'); ?> *</label>
                                <input type="password" name="confirmation_mdp" class="form-control" placeholder="<?php echo __('confirm_password_placeholder'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label><?php echo __('role_label'); ?></label>
                                <select name="role" class="form-control">
                                    <option value="admin"><?php echo __('role_admin'); ?></option>
                                    <option value="moderator"><?php echo __('role_moderator'); ?></option>
                                    <option value="super_admin"><?php echo __('role_super_admin'); ?></option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Habilitations -->
                        <div>
                            <label style="display: block; margin-bottom: 1rem; font-weight: 600;"><?php echo __('permissions_title'); ?></label>
                            
                            <div class="permissions-grid">
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_patients" id="create_perm_patients" checked>
                                    <label for="create_perm_patients"><?php echo __('perm_patients'); ?></label>
                                </div>
                                
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_centres" id="create_perm_centres" checked>
                                    <label for="create_perm_centres"><?php echo __('perm_centres'); ?></label>
                                </div>
                                
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_rendezvous" id="create_perm_rendezvous" checked>
                                    <label for="create_perm_rendezvous"><?php echo __('perm_rendezvous'); ?></label>
                                </div>
                                
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_avis" id="create_perm_avis" checked>
                                    <label for="create_perm_avis"><?php echo __('perm_avis'); ?></label>
                                </div>
                                
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_articles" id="create_perm_articles" checked>
                                    <label for="create_perm_articles"><?php echo __('perm_articles'); ?></label>
                                </div>
                                
                                <div class="permission-item">
                                    <input type="checkbox" name="perm_admins" id="create_perm_admins">
                                    <label for="create_perm_admins"><?php echo __('perm_admins'); ?></label>
                                    <small style="color: var(--gray-500); margin-left: 0.5rem;">(<?php echo __('perm_note_super'); ?>)</small>
                                </div>
                            </div>
                            
                            <p style="color: var(--gray-500); font-size: 0.85rem; margin-top: 1rem;">
                                <?php echo __('perm_note'); ?>
                            </p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-form" style="margin-top: 2rem;">
                        <?php echo __('btn_create'); ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Tab Liste Admins -->
        <div class="tab-content" id="liste">
            <h3 style="margin-bottom: 1.5rem;"><?php echo __('list_title'); ?> (<?php echo count($liste_admins); ?>)</h3>
            
            <?php if (empty($liste_admins)): ?>
                <div class="glass-card" style="text-align: center; padding: 3rem;">
                    <p><?php echo __('no_admins'); ?></p>
                </div>
            <?php else: ?>
                <div class="admins-grid">
                    <?php foreach ($liste_admins as $index => $admin): 
                        $perms = $admin['permissions_array'] ?? [];
                        $est_admin_courant = ($admin['id'] == $admin_id);
                    ?>
                        <div class="admin-card" data-admin-id="<?php echo $admin['id']; ?>">
                            <div class="admin-header">
                                <span class="admin-name">
                                    <?php echo htmlspecialchars($admin['nom_utilisateur']); ?>
                                    <?php if ($est_admin_courant): ?>
                                        <span style="font-size: 0.8rem; color: var(--primary);"><?php echo __('you_badge'); ?></span>
                                    <?php endif; ?>
                                </span>
                                <span class="role-tag <?php 
                                    if ($admin['role'] == 'super_admin') echo 'role-super-tag';
                                    elseif ($admin['role'] == 'moderator') echo 'role-mod-tag';
                                    else echo 'role-admin-tag';
                                ?>">
                                    <?php 
                                        if ($admin['role'] == 'super_admin') echo __('role_super');
                                        elseif ($admin['role'] == 'moderator') echo __('role_mod');
                                        else echo __('role_admin_label');
                                    ?>
                                </span>
                            </div>
                            
                            <p style="color: var(--gray-600); margin-bottom: 1rem;">
                                ✉️ <?php echo htmlspecialchars($admin['email']); ?><br>
                                📅 <?php echo date('d/m/Y', strtotime($admin['date_creation'])); ?>
                            </p>
                            
                            <?php if (!empty($perms)): ?>
                                <div style="margin: 1rem 0;">
                                    <strong style="font-size: 0.85rem; color: var(--gray-600);"><?php echo __('permissions'); ?></strong>
                                    <div style="margin-top: 0.5rem;">
                                        <?php if ($perms['patients'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_patients'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($perms['centres'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_centres'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($perms['rendezvous'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_rendezvous'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($perms['avis'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_avis'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($perms['articles'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_articles'); ?></span>
                                        <?php endif; ?>
                                        <?php if ($perms['admins'] ?? 0): ?>
                                            <span class="perm-badge perm-yes"><?php echo __('perm_admins'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!$est_admin_courant): ?>
                                <div class="action-buttons">
                                    <button class="btn btn-warning" style="flex: 1;" 
                                            onclick='openPermissionsModal(
                                                <?php echo $admin['id']; ?>, 
                                                "<?php echo $admin['role']; ?>",
                                                <?php echo json_encode($perms); ?>
                                            )'>
                                        <?php echo __('action_habilitations'); ?>
                                    </button>
                                    
                                    <form method="POST" style="display: inline; flex: 1;" 
                                          onsubmit="return confirm('<?php echo __('delete_confirm'); ?>')">
                                        <input type="hidden" name="supprimer_admin" value="1">
                                        <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="width: 100%;">
                                            <?php echo __('action_delete'); ?>
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <p style="text-align: center; color: var(--primary); font-weight: 600; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                                    <?php echo __('your_account'); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </main>

    <!-- Modal Habilitations -->
    <div class="modal" id="permissionsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><?php echo __('modal_title'); ?></h3>
                <button class="close-btn" onclick="closePermissionsModal()">&times;</button>
            </div>
            
            <form method="POST" id="permissionsForm">
                <input type="hidden" name="modifier_habilitations" value="1">
                <input type="hidden" name="admin_id" id="perm_admin_id">
                
                <div class="form-group">
                    <label><?php echo __('modal_role'); ?></label>
                    <select name="role" id="perm_role" class="form-control">
                        <option value="admin"><?php echo __('role_admin'); ?></option>
                        <option value="moderator"><?php echo __('role_moderator'); ?></option>
                        <option value="super_admin"><?php echo __('role_super_admin'); ?></option>
                    </select>
                </div>
                
                <label style="display: block; margin: 1rem 0;"><?php echo __('modal_permissions'); ?></label>
                
                <div class="permissions-grid">
                    <div class="permission-item">
                        <input type="checkbox" name="perm_patients" id="modal_perm_patients">
                        <label for="modal_perm_patients"><?php echo __('perm_patients'); ?></label>
                    </div>
                    
                    <div class="permission-item">
                        <input type="checkbox" name="perm_centres" id="modal_perm_centres">
                        <label for="modal_perm_centres"><?php echo __('perm_centres'); ?></label>
                    </div>
                    
                    <div class="permission-item">
                        <input type="checkbox" name="perm_rendezvous" id="modal_perm_rendezvous">
                        <label for="modal_perm_rendezvous"><?php echo __('perm_rendezvous'); ?></label>
                    </div>
                    
                    <div class="permission-item">
                        <input type="checkbox" name="perm_avis" id="modal_perm_avis">
                        <label for="modal_perm_avis"><?php echo __('perm_avis'); ?></label>
                    </div>
                    
                    <div class="permission-item">
                        <input type="checkbox" name="perm_articles" id="modal_perm_articles">
                        <label for="modal_perm_articles"><?php echo __('perm_articles'); ?></label>
                    </div>
                    
                    <div class="permission-item">
                        <input type="checkbox" name="perm_admins" id="modal_perm_admins">
                        <label for="modal_perm_admins"><?php echo __('perm_admins'); ?></label>
                    </div>
                </div>
                
                <p style="color: var(--warning); font-size: 0.85rem; margin: 1rem 0;">
                    <?php echo __('modal_warning'); ?>
                </p>
                
                <button type="submit" class="btn-form">
                    <?php echo __('btn_save'); ?>
                </button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3><?php echo __('footer_admin'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('footer_public_home'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service_admin.php'); ?>"><?php echo __('footer_admin_panel'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_profile'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('profil_admin.php'); ?>"><?php echo __('footer_profile'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('logout_admin.php'); ?>"><?php echo __('btn_logout'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('nav_aide'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>"><?php echo __('footer_help'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_faq'); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // Gestion des onglets
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                btn.classList.add('active');
                document.getElementById(btn.dataset.tab).classList.add('active');
            });
        });

        // Ouvrir le premier onglet par défaut si aucun n'est actif
        if (!document.querySelector('.tab-btn.active')) {
            document.querySelector('.tab-btn')?.click();
        }

        // Modal habilitations
        function openPermissionsModal(adminId, role, permissions) {
            document.getElementById('perm_admin_id').value = adminId;
            document.getElementById('perm_role').value = role;
            
            // Remplir les permissions
            document.getElementById('modal_perm_patients').checked = permissions?.patients ? true : false;
            document.getElementById('modal_perm_centres').checked = permissions?.centres ? true : false;
            document.getElementById('modal_perm_rendezvous').checked = permissions?.rendezvous ? true : false;
            document.getElementById('modal_perm_avis').checked = permissions?.avis ? true : false;
            document.getElementById('modal_perm_articles').checked = permissions?.articles ? true : false;
            document.getElementById('modal_perm_admins').checked = permissions?.admins ? true : false;
            
            document.getElementById('permissionsModal').style.display = 'flex';
        }

        function closePermissionsModal() {
            document.getElementById('permissionsModal').style.display = 'none';
        }

        // Fermer avec Échap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePermissionsModal();
            }
        });

        // Fermer en cliquant à l'extérieur
        window.onclick = function(e) {
            if (e.target === document.getElementById('permissionsModal')) {
                closePermissionsModal();
            }
        };

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const mainContent = document.querySelector('.main-content');
            mainContent.style.opacity = '0';
            setTimeout(() => {
                mainContent.style.transition = 'all 0.5s ease';
                mainContent.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>