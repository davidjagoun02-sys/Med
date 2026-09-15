<?php
// admin_con.php - Version 2026 avec traduction multilingue (FR/EN/RU) et persistance langue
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
        'page_title' => 'Medeval 2026 - Connexion Administrateur',
        // Header / Navigation
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_patient' => 'Patient',
        'nav_centre' => 'Centre',
        'nav_admin' => 'Admin',
        // Login header
        'login_header_icon' => '⚙️',
        'login_title' => 'Administration',
        'login_subtitle' => 'Accès sécurisé au panneau d\'administration',
        // Stats mini
        'stats_admins' => 'Administrateurs',
        'stats_super_admins' => 'Super Admins',
        // Form labels
        'username_label' => 'Nom d\'utilisateur',
        'username_placeholder' => 'admin',
        'password_label' => 'Mot de passe',
        'password_placeholder' => '••••••••',
        'remember_me' => 'Se souvenir de moi',
        'forgot_password' => 'Mot de passe oublié ?',
        'login_button' => 'Se connecter',
        // Role info
        'role_info_title' => 'Gestion des rôles et permissions :',
        'role_super' => '👑 Super Admin',
        'role_admin' => '👤 Admin',
        'role_mod' => '🛡️ Modérateur',
        // Back link
        'back_home' => 'Retour à l\'accueil',
        // Footer
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Accueil',
        'footer_a_propos' => 'À propos',
        'footer_services' => 'Services',
        'footer_compte' => 'Compte',
        'footer_connexion_patient' => 'Connexion Patient',
        'footer_connexion_centre' => 'Connexion Centre',
        'footer_connexion_admin' => 'Connexion Admin',
        'footer_aide' => 'Aide',
        'footer_centre_aide' => 'Centre d\'aide',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Tous droits réservés',
        // Error messages
        'error_fields_empty' => 'Veuillez remplir tous les champs.',
        'error_account_locked' => 'Trop de tentatives échouées. Compte temporairement verrouillé. Veuillez réessayer dans 15 minutes.',
        'error_credentials' => 'Nom d\'utilisateur ou mot de passe incorrect.',
        'error_technical' => 'Erreur technique. Veuillez réessayer plus tard.',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - Administrator Login',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_patient' => 'Patient',
        'nav_centre' => 'Center',
        'nav_admin' => 'Admin',
        'login_header_icon' => '⚙️',
        'login_title' => 'Administration',
        'login_subtitle' => 'Secure access to the admin panel',
        'stats_admins' => 'Administrators',
        'stats_super_admins' => 'Super Admins',
        'username_label' => 'Username',
        'username_placeholder' => 'admin',
        'password_label' => 'Password',
        'password_placeholder' => '••••••••',
        'remember_me' => 'Remember me',
        'forgot_password' => 'Forgot password?',
        'login_button' => 'Login',
        'role_info_title' => 'Role and permissions management:',
        'role_super' => '👑 Super Admin',
        'role_admin' => '👤 Admin',
        'role_mod' => '🛡️ Moderator',
        'back_home' => 'Back to home',
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Home',
        'footer_a_propos' => 'About',
        'footer_services' => 'Services',
        'footer_compte' => 'Account',
        'footer_connexion_patient' => 'Patient Login',
        'footer_connexion_centre' => 'Center Login',
        'footer_connexion_admin' => 'Admin Login',
        'footer_aide' => 'Help',
        'footer_centre_aide' => 'Help Center',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | All rights reserved',
        'error_fields_empty' => 'Please fill in all fields.',
        'error_account_locked' => 'Too many failed attempts. Account temporarily locked. Please try again in 15 minutes.',
        'error_credentials' => 'Incorrect username or password.',
        'error_technical' => 'Technical error. Please try again later.',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Вход администратора',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_patient' => 'Пациент',
        'nav_centre' => 'Центр',
        'nav_admin' => 'Админ',
        'login_header_icon' => '⚙️',
        'login_title' => 'Администрирование',
        'login_subtitle' => 'Безопасный доступ к панели администратора',
        'stats_admins' => 'Администраторы',
        'stats_super_admins' => 'Супер-админы',
        'username_label' => 'Имя пользователя',
        'username_placeholder' => 'admin',
        'password_label' => 'Пароль',
        'password_placeholder' => '••••••••',
        'remember_me' => 'Запомнить меня',
        'forgot_password' => 'Забыли пароль?',
        'login_button' => 'Войти',
        'role_info_title' => 'Управление ролями и разрешениями:',
        'role_super' => '👑 Супер-админ',
        'role_admin' => '👤 Админ',
        'role_mod' => '🛡️ Модератор',
        'back_home' => 'На главную',
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Главная',
        'footer_a_propos' => 'О нас',
        'footer_services' => 'Услуги',
        'footer_compte' => 'Аккаунт',
        'footer_connexion_patient' => 'Вход пациента',
        'footer_connexion_centre' => 'Вход центра',
        'footer_connexion_admin' => 'Вход администратора',
        'footer_aide' => 'Помощь',
        'footer_centre_aide' => 'Центр помощи',
        'footer_faq' => 'Часто задаваемые вопросы',
        'footer_contact' => 'Контакты',
        'footer_copyright' => '© 2026 Medeval - Версия 2026.1.0 | Все права защищены',
        'error_fields_empty' => 'Пожалуйста, заполните все поля.',
        'error_account_locked' => 'Слишком много неудачных попыток. Учетная запись временно заблокирована. Повторите попытку через 15 минут.',
        'error_credentials' => 'Неверное имя пользователя или пароль.',
        'error_technical' => 'Техническая ошибка. Повторите попытку позже.',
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

// Redirection si déjà connecté
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: " . add_lang_param("service_admin.php"));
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

// ============================================
// FONCTIONS DE GESTION DES RÔLES
// ============================================

/**
 * Récupère les informations complètes d'un admin avec son rôle
 */
function get_admin_with_role($conn, $nom_utilisateur) {
    try {
        $stmt = $conn->prepare("SELECT id, nom_utilisateur, email, mot_de_passe, role, permissions FROM admin WHERE nom_utilisateur = :nom_utilisateur");
        $stmt->bindParam(':nom_utilisateur', $nom_utilisateur);
        $stmt->execute();
        
        if ($stmt->rowCount() == 1) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            $admin['permissions_array'] = json_decode($admin['permissions'], true);
            return $admin;
        }
        return null;
    } catch(PDOException $e) {
        error_log("Erreur get_admin_with_role: " . $e->getMessage());
        return null;
    }
}

/**
 * Journalise la connexion admin
 */
function log_admin_login($conn, $admin_id, $ip_address, $user_agent) {
    try {
        // Vérifier si la table admin_logs existe, sinon la créer
        $conn->exec("
            CREATE TABLE IF NOT EXISTS admin_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                admin_id INT NOT NULL,
                action VARCHAR(50) NOT NULL,
                ip_address VARCHAR(45),
                user_agent TEXT,
                details TEXT,
                date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX (admin_id),
                INDEX (date_action)
            )
        ");
        
        $stmt = $conn->prepare("INSERT INTO admin_logs (admin_id, action, ip_address, user_agent, details) VALUES (:admin_id, 'login', :ip, :ua, 'Connexion réussie')");
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':ip', $ip_address);
        $stmt->bindParam(':ua', $user_agent);
        $stmt->execute();
    } catch(PDOException $e) {
        // Ignorer les erreurs de log
        error_log("Erreur log_admin_login: " . $e->getMessage());
    }
}

/**
 * Vérifie si le compte est verrouillé (trop de tentatives)
 */
function is_account_locked($conn, $nom_utilisateur) {
    try {
        // Vérifier si la table login_attempts existe
        $conn->exec("
            CREATE TABLE IF NOT EXISTS login_attempts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) NOT NULL,
                ip_address VARCHAR(45),
                attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                success BOOLEAN DEFAULT FALSE,
                INDEX (username),
                INDEX (attempt_time)
            )
        ");
        
        // Compter les tentatives échouées des 15 dernières minutes
        $stmt = $conn->prepare("SELECT COUNT(*) as attempts FROM login_attempts 
                               WHERE username = :username AND success = FALSE 
                               AND attempt_time > DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $stmt->bindParam(':username', $nom_utilisateur);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['attempts'] >= 5; // Verrouiller après 5 tentatives
    } catch(PDOException $e) {
        return false;
    }
}

/**
 * Enregistre une tentative de connexion
 */
function log_login_attempt($conn, $nom_utilisateur, $ip_address, $success) {
    try {
        $stmt = $conn->prepare("INSERT INTO login_attempts (username, ip_address, success) VALUES (:username, :ip, :success)");
        $stmt->bindParam(':username', $nom_utilisateur);
        $stmt->bindParam(':ip', $ip_address);
        $stmt->bindParam(':success', $success, PDO::PARAM_BOOL);
        $stmt->execute();
    } catch(PDOException $e) {
        // Ignorer les erreurs
    }
}

// ============================================
// TRAITEMENT DU FORMULAIRE DE CONNEXION
// ============================================

$message = "";
$message_type = "";
$ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_utilisateur = trim($_POST['nom_utilisateur']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $remember_me = isset($_POST['remember_me']);
    
    if (empty($nom_utilisateur) || empty($mot_de_passe)) {
        $message = __('error_fields_empty');
        $message_type = "error";
    } else {
        try {
            // Vérifier si le compte est verrouillé
            if (is_account_locked($conn, $nom_utilisateur)) {
                $message = __('error_account_locked');
                $message_type = "error";
            } else {
                // Récupérer l'admin avec son rôle
                $admin = get_admin_with_role($conn, $nom_utilisateur);
                
                if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                    // Connexion réussie
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_nom'] = $admin['nom_utilisateur'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['admin_permissions'] = $admin['permissions_array'];
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['login_time'] = time();
                    
                    // Cookie "Se souvenir de moi" (30 jours)
                    if ($remember_me) {
                        $token = bin2hex(random_bytes(32));
                        $expires = time() + (30 * 24 * 60 * 60); // 30 jours
                        
                        // Stocker le token dans la base de données
                        try {
                            $stmt = $conn->prepare("UPDATE admin SET remember_token = :token WHERE id = :id");
                            $stmt->bindParam(':token', $token);
                            $stmt->bindParam(':id', $admin['id']);
                            $stmt->execute();
                            
                            setcookie('admin_remember', $token, $expires, '/', '', true, true);
                        } catch(PDOException $e) {
                            // Ignorer si la colonne n'existe pas
                        }
                    }
                    
                    // Journaliser la connexion
                    log_admin_login($conn, $admin['id'], $ip_address, $user_agent);
                    log_login_attempt($conn, $nom_utilisateur, $ip_address, true);
                    
                    // Redirection vers le tableau de bord avec la langue
                    header("Location: " . add_lang_param("service_admin.php"));
                    exit();
                } else {
                    // Échec de connexion
                    log_login_attempt($conn, $nom_utilisateur, $ip_address, false);
                    
                    // Message d'erreur générique (sécurité)
                    $message = __('error_credentials');
                    $message_type = "error";
                }
            }
        } catch(PDOException $e) {
            $message = __('error_technical');
            $message_type = "error";
            error_log("Erreur connexion admin: " . $e->getMessage());
        }
    }
}

// ============================================
// VÉRIFICATION DU COOKIE "SE SOUVENIR DE MOI"
// ============================================
if (isset($_COOKIE['admin_remember']) && !isset($_SESSION['admin_logged_in'])) {
    try {
        $token = $_COOKIE['admin_remember'];
        $stmt = $conn->prepare("SELECT id, nom_utilisateur, email, role, permissions FROM admin WHERE remember_token = :token");
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        
        if ($stmt->rowCount() == 1) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom_utilisateur'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_permissions'] = json_decode($admin['permissions'], true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['login_time'] = time();
            
            header("Location: " . add_lang_param("service_admin.php"));
            exit();
        }
    } catch(PDOException $e) {
        // Ignorer, rediriger vers la page de connexion
    }
}

// ============================================
// STATISTIQUES POUR LA PAGE DE CONNEXION
// ============================================
$stats = [];
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM admin");
    $stmt->execute();
    $stats['total_admins'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM admin WHERE role = 'super_admin'");
    $stmt->execute();
    $stats['super_admins'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
} catch(PDOException $e) {
    $stats['total_admins'] = 0;
    $stats['super_admins'] = 0;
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
            --gradient-primary-reverse: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            --blur: blur(10px);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;
            --transition-bounce: 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            background: var(--lighter);
        }

        /* ===== BACKGROUND ANIMÉ ===== */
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
            background: linear-gradient(-45deg, #667eea, #764ba2, #7C3AED, #10B981);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 1px solid var(--glass-border);
            animation: float 20s infinite ease-in-out;
        }

        .bg-circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            left: -200px;
            background: rgba(124, 58, 237, 0.1);
            animation-delay: 0s;
        }

        .bg-circle:nth-child(2) {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -150px;
            background: rgba(16, 185, 129, 0.1);
            animation-delay: 5s;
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

        /* ===== BOUTONS ===== */
        .btn {
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: none;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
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

        /* ===== LOGIN CONTAINER ===== */
        .login-wrapper {
            width: 100%;
            max-width: 450px;
            perspective: 1000px;
        }

        .login-container {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-2xl);
            overflow: hidden;
            transform-style: preserve-3d;
            animation: cardFloat 0.8s ease-out;
        }

        @keyframes cardFloat {
            from {
                opacity: 0;
                transform: translateY(30px) rotateX(5deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        /* ===== HEADER ===== */
        .login-header {
            background: var(--gradient-primary);
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .header-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: var(--blur);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s infinite;
        }

        .login-header h1 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }

        /* ===== BODY ===== */
        .login-body {
            padding: 2.5rem 2rem;
        }

        /* ===== STATS MINI ===== */
        .stats-mini {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .stat-mini-item {
            text-align: center;
        }

        .stat-mini-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
        }

        .stat-mini-label {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        /* ===== MESSAGES ===== */
        .message {
            padding: 1rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 1.5rem;
            text-align: center;
            border-left: 4px solid;
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 3rem;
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

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray-400);
            transition: var(--transition-normal);
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        /* ===== REMEMBER ME ===== */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary);
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition-normal);
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* ===== BACK HOME ===== */
        .back-home {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-home a {
            color: var(--gray-600);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition-normal);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
        }

        .back-home a:hover {
            color: var(--primary);
            transform: translateX(-5px);
            background: var(--glass);
        }

        /* ===== ROLE INFO ===== */
        .role-info {
            margin-top: 2rem;
            padding: 1rem;
            background: var(--gray-100);
            border-radius: var(--border-radius-lg);
            text-align: center;
        }

        .role-info p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .role-badge {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
            margin: 0 0.2rem;
        }

        .role-super {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #1F2937;
        }

        .role-admin {
            background: linear-gradient(135deg, #7C3AED, #10B981);
            color: white;
        }

        .role-mod {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .footer-column h3 {
            color: var(--gray-300);
            font-size: 1.1rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: var(--gray-500);
            text-decoration: none;
            transition: var(--transition-normal);
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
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
                <div class="logo-icon">M</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service.php'); ?>" class="nav-link"><?php echo __('nav_services'); ?></a>
                <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="nav-link"><?php echo __('nav_patient'); ?></a>
                <a href="<?php echo add_lang_param('con_sante.php'); ?>" class="nav-link"><?php echo __('nav_centre'); ?></a>
                <a href="<?php echo add_lang_param('admin_con.php'); ?>" class="nav-link active"><?php echo __('nav_admin'); ?></a>
                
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
        <div class="login-wrapper">
            <div class="login-container">
                <div class="login-header">
                    <div class="header-icon"><?php echo __('login_header_icon'); ?></div>
                    <h1><?php echo __('login_title'); ?></h1>
                    <p><?php echo __('login_subtitle'); ?></p>
                </div>

                <div class="login-body">
                    <!-- Mini statistiques -->
                    <div class="stats-mini">
                        <div class="stat-mini-item">
                            <div class="stat-mini-value"><?php echo $stats['total_admins']; ?></div>
                            <div class="stat-mini-label"><?php echo __('stats_admins'); ?></div>
                        </div>
                        <div class="stat-mini-item">
                            <div class="stat-mini-value"><?php echo $stats['super_admins']; ?></div>
                            <div class="stat-mini-label"><?php echo __('stats_super_admins'); ?></div>
                        </div>
                    </div>

                    <?php if (!empty($message)): ?>
                        <div class="message <?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>" id="loginForm">
                        <div class="form-group">
                            <label for="nom_utilisateur"><?php echo __('username_label'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" id="nom_utilisateur" name="nom_utilisateur" class="form-control" 
                                       placeholder="<?php echo __('username_placeholder'); ?>" required 
                                       value="<?php echo isset($_POST['nom_utilisateur']) ? htmlspecialchars($_POST['nom_utilisateur']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="mot_de_passe"><?php echo __('password_label'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" 
                                       placeholder="<?php echo __('password_placeholder'); ?>" required>
                                <span class="password-toggle" id="passwordToggle">👁️</span>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember_me" id="remember_me">
                                <span><?php echo __('remember_me'); ?></span>
                            </label>
                            <a href="<?php echo add_lang_param('admin_forgot.php'); ?>" class="forgot-link"><?php echo __('forgot_password'); ?></a>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <span>🔑</span> <?php echo __('login_button'); ?>
                        </button>
                    </form>

                    <!-- Information sur les rôles -->
                    <div class="role-info">
                        <p><?php echo __('role_info_title'); ?></p>
                        <div style="margin-top: 0.5rem;">
                            <span class="role-badge role-super"><?php echo __('role_super'); ?></span>
                            <span class="role-badge role-admin"><?php echo __('role_admin'); ?></span>
                            <span class="role-badge role-mod"><?php echo __('role_mod'); ?></span>
                        </div>
                    </div>

                    <div class="back-home">
                        <a href="<?php echo add_lang_param('index.php'); ?>">
                            <span>←</span> <?php echo __('back_home'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3><?php echo __('footer_medeval'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('footer_accueil'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_a_propos'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php'); ?>"><?php echo __('footer_services'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_compte'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('connexion_patient.php'); ?>"><?php echo __('footer_connexion_patient'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('con_sante.php'); ?>"><?php echo __('footer_connexion_centre'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('admin_con.php'); ?>"><?php echo __('footer_connexion_admin'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_aide'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>"><?php echo __('footer_centre_aide'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_faq'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_contact'); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // Toggle mot de passe
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('mot_de_passe');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '🔒';
        });

        // Animation de soumission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<span>⏳</span> <?php echo __('login_button'); ?>...';
            btn.disabled = true;
        });

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const loginContainer = document.querySelector('.login-container');
            loginContainer.style.opacity = '0';
            setTimeout(() => {
                loginContainer.style.transition = 'all 0.5s ease';
                loginContainer.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>