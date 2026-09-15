<?php
// connexion_patient.php - Version 2026 Ultra Moderne avec traduction FR/EN/RU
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
        'page_title' => 'Medeval 2026 - Connexion Patient',
        // Header / Navigation
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_centre' => 'Centre',
        'nav_admin' => 'Admin',
        'nav_patient' => 'Patient',
        // Login header
        'login_title' => 'Connexion Patient',
        'login_subtitle' => 'Accédez à votre espace personnel',
        'email_label' => 'Adresse email',
        'email_placeholder' => 'votre@email.com',
        'password_label' => 'Mot de passe',
        'password_placeholder' => '••••••••',
        'login_button' => 'Se connecter',
        'no_account' => 'Vous n\'avez pas de compte ?',
        'create_account' => 'Créer un compte patient',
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
        'error_password_incorrect' => 'Mot de passe incorrect.',
        'error_account_not_found' => 'Aucun compte trouvé avec cette adresse email.',
        'error_technical' => 'Erreur: ',
        // Language
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - Patient Login',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_centre' => 'Center',
        'nav_admin' => 'Admin',
        'nav_patient' => 'Patient',
        'login_title' => 'Patient Login',
        'login_subtitle' => 'Access your personal space',
        'email_label' => 'Email address',
        'email_placeholder' => 'your@email.com',
        'password_label' => 'Password',
        'password_placeholder' => '••••••••',
        'login_button' => 'Log in',
        'no_account' => 'Don\'t have an account?',
        'create_account' => 'Create a patient account',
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
        'error_password_incorrect' => 'Incorrect password.',
        'error_account_not_found' => 'No account found with this email address.',
        'error_technical' => 'Error: ',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Вход пациента',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_centre' => 'Центр',
        'nav_admin' => 'Админ',
        'nav_patient' => 'Пациент',
        'login_title' => 'Вход пациента',
        'login_subtitle' => 'Доступ к личному кабинету',
        'email_label' => 'Email',
        'email_placeholder' => 'ваш@email.com',
        'password_label' => 'Пароль',
        'password_placeholder' => '••••••••',
        'login_button' => 'Войти',
        'no_account' => 'Нет аккаунта?',
        'create_account' => 'Создать аккаунт пациента',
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
        'error_password_incorrect' => 'Неверный пароль.',
        'error_account_not_found' => 'Учетная запись с таким email не найдена.',
        'error_technical' => 'Ошибка: ',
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

// Redirection si déjà connecté
if (isset($_SESSION['utilisateur_id'])) {
    header("Location: " . add_lang_param("service.php"));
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
    echo "Erreur de connexion: " . $e->getMessage();
}

// Traitement du formulaire de connexion
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    if (empty($email) || empty($mot_de_passe)) {
        $message = __('error_fields_empty');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id, nom, email, mot_de_passe FROM patients WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() == 1) {
                $patient = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($mot_de_passe, $patient['mot_de_passe'])) {
                    $_SESSION['utilisateur_id'] = $patient['id'];
                    $_SESSION['utilisateur_nom'] = $patient['nom'];
                    $_SESSION['utilisateur_email'] = $patient['email'];
                    
                    header("Location: " . add_lang_param("service.php"));
                    exit();
                } else {
                    $message = __('error_password_incorrect');
                    $message_type = "error";
                }
            } else {
                $message = __('error_account_not_found');
                $message_type = "error";
            }
        } catch(PDOException $e) {
            $message = __('error_technical') . $e->getMessage();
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
            --glass: rgba(255, 255, 255, 0.25);
            --glass-dark: rgba(0, 0, 0, 0.25);
            --glass-border: rgba(255, 255, 255, 0.18);
            --glass-border-dark: rgba(0, 0, 0, 0.1);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-2xl: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
            --shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            --shadow-outline: 0 0 0 3px rgba(124, 58, 237, 0.5);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-primary-reverse: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
            --gradient-light: linear-gradient(135deg, var(--light) 0%, var(--lighter) 100%);
            --gradient-glass: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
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

        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-y: auto;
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

        /* ===== HEADER 2026 ===== */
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

        .logo:hover .logo-icon {
            transform: rotate(0deg) scale(1.1);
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
            box-shadow: var(--shadow-md);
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

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem 2rem;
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
            max-width: 480px;
            perspective: 1000px;
        }

        .login-container {
            background: var(--glass);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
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
            padding: 3rem 2rem;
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

        .login-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
        }

        .login-header h1 {
            color: white;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            position: relative;
            z-index: 2;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s infinite;
        }

        /* ===== BODY ===== */
        .login-body {
            padding: 2.5rem 2rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
        }

        /* ===== MESSAGES ===== */
        .message {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 500;
            backdrop-filter: var(--blur);
            animation: slideIn 0.3s ease;
            border-left: 4px solid;
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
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

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: var(--transition-normal);
        }

        .form-group.focused label {
            color: var(--primary);
            transform: translateX(5px);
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
            transition: var(--transition-normal);
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
            position: relative;
            z-index: 1;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
            transform: scale(1.01);
        }

        .form-control:hover {
            border-color: var(--primary-light);
        }

        .form-control::placeholder {
            color: var(--gray-400);
            font-size: 0.95rem;
        }

        /* ===== PASSWORD TOGGLE ===== */
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray-400);
            transition: var(--transition-normal);
            z-index: 2;
            font-size: 1.2rem;
        }

        .password-toggle:hover {
            color: var(--primary);
            transform: translateY(-50%) scale(1.1);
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
            width: 100%;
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

        .btn:active {
            transform: translateY(0) scale(0.98);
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
            border-color: transparent;
        }

        /* ===== FOOTER LINKS ===== */
        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-footer p {
            color: var(--gray-600);
            margin-bottom: 0.5rem;
        }

        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition-normal);
            position: relative;
            display: inline-block;
        }

        .login-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .login-footer a:hover {
            color: var(--secondary);
        }

        .login-footer a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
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
            background: var(--glass);
            backdrop-filter: var(--blur);
        }

        .back-home a:hover {
            color: var(--primary);
            transform: translateX(-5px);
            background: var(--glass);
            box-shadow: var(--shadow-md);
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

        /* ===== FOOTER ===== */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 3rem 2rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
        }

        .footer-column h3 {
            color: var(--gray-300);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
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

            .main-content {
                padding: 2rem 1rem;
            }

            .login-header h1 {
                font-size: 2rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animé -->
    <div class="bg-animation">
        <div class="bg-gradient"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <!-- Header 2026 -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service.php'); ?>" class="nav-link"><?php echo __('nav_services'); ?></a>
                <a href="<?php echo add_lang_param('con_sante.php'); ?>" class="nav-link"><?php echo __('nav_centre'); ?></a>
                <a href="<?php echo add_lang_param('admin_con.php'); ?>" class="nav-link"><?php echo __('nav_admin'); ?></a>
                <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="nav-link active"><?php echo __('nav_patient'); ?></a>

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
                    <div class="header-icon">👤</div>
                    <h1><?php echo __('login_title'); ?></h1>
                    <p><?php echo __('login_subtitle'); ?></p>
                </div>

                <div class="login-body">
                    <?php if (!empty($message)): ?>
                        <div class="message <?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>" id="loginForm">
                        <div class="form-group" id="emailGroup">
                            <label for="email"><?php echo __('email_label'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">✉️</span>
                                <input type="email" id="email" name="email" class="form-control" 
                                       placeholder="<?php echo __('email_placeholder'); ?>" required 
                                       value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group" id="passwordGroup">
                            <label for="mot_de_passe"><?php echo __('password_label'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" 
                                       placeholder="<?php echo __('password_placeholder'); ?>" required>
                                <span class="password-toggle" id="passwordToggle">👁️</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <span>🔑</span> <?php echo __('login_button'); ?>
                        </button>
                    </form>

                    <div class="login-footer">
                        <p><?php echo __('no_account'); ?></p>
                        <a href="<?php echo add_lang_param('service.php#compte'); ?>"><?php echo __('create_account'); ?></a>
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
        // Basculer la visibilité du mot de passe
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('mot_de_passe');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '🔒';
        });

        // Gestion du focus sur les champs
        const formGroups = document.querySelectorAll('.form-group');
        formGroups.forEach(group => {
            const input = group.querySelector('input');
            
            input.addEventListener('focus', () => {
                group.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                if (!input.value) {
                    group.classList.remove('focused');
                }
            });
            
            if (input.value) {
                group.classList.add('focused');
            }
        });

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
                if (existingRipple) {
                    existingRipple.remove();
                }
                
                button.style.position = 'relative';
                button.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Animation de soumission du formulaire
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