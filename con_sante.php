<?php
// con_sante.php - Version 2026 Ultra Moderne avec traduction FR/EN/RU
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
        // Titre et messages
        'page_title' => 'Medeval 2026 - Espace Centre',
        'login_header_title' => 'Espace Centre',
        'login_header_subtitle' => 'Connectez-vous à votre espace professionnel',
        'logo_text' => 'Medeval',
        'email_label' => 'Email professionnel',
        'email_placeholder' => 'votre@centre.com',
        'password_label' => 'Mot de passe',
        'password_placeholder' => 'Votre mot de passe',
        'login_button' => 'Se connecter',
        'create_account' => 'Créer un compte',
        'forgot_password' => 'Mot de passe oublié ?',
        'back_home' => 'Retour à l\'accueil',
        // Messages d'erreur
        'error_fields_empty' => 'Veuillez remplir tous les champs.',
        'error_account_pending' => 'Votre compte est en attente de validation par un administrateur.',
        'error_account_rejected' => 'Votre compte a été rejeté. Veuillez contacter l\'administration.',
        'error_account_invalid' => 'Statut du compte invalide.',
        'error_password_incorrect' => 'Mot de passe incorrect.',
        'error_account_not_found' => 'Aucun compte trouvé avec cette adresse email.',
        'error_technical' => 'Erreur: ',
        // Langues
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - Center Space',
        'login_header_title' => 'Center Space',
        'login_header_subtitle' => 'Log in to your professional space',
        'logo_text' => 'Medeval',
        'email_label' => 'Professional email',
        'email_placeholder' => 'your@center.com',
        'password_label' => 'Password',
        'password_placeholder' => 'Your password',
        'login_button' => 'Log in',
        'create_account' => 'Create an account',
        'forgot_password' => 'Forgot password?',
        'back_home' => 'Back to home',
        'error_fields_empty' => 'Please fill in all fields.',
        'error_account_pending' => 'Your account is pending validation by an administrator.',
        'error_account_rejected' => 'Your account has been rejected. Please contact administration.',
        'error_account_invalid' => 'Invalid account status.',
        'error_password_incorrect' => 'Incorrect password.',
        'error_account_not_found' => 'No account found with this email address.',
        'error_technical' => 'Error: ',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Медицинский центр',
        'login_header_title' => 'Медицинский центр',
        'login_header_subtitle' => 'Войдите в свой профессиональный кабинет',
        'logo_text' => 'Medeval',
        'email_label' => 'Профессиональный email',
        'email_placeholder' => 'ваш@центр.com',
        'password_label' => 'Пароль',
        'password_placeholder' => 'Ваш пароль',
        'login_button' => 'Войти',
        'create_account' => 'Создать аккаунт',
        'forgot_password' => 'Забыли пароль?',
        'back_home' => 'На главную',
        'error_fields_empty' => 'Пожалуйста, заполните все поля.',
        'error_account_pending' => 'Ваша учетная запись ожидает проверки администратором.',
        'error_account_rejected' => 'Ваша учетная запись отклонена. Пожалуйста, свяжитесь с администрацией.',
        'error_account_invalid' => 'Неверный статус учетной записи.',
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

// Rediriger si le centre est déjà connecté
if (isset($_SESSION['centre_logged_in']) && $_SESSION['centre_logged_in'] === true) {
    header("Location: " . add_lang_param("centre_sante.php"));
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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['connexion_centre'])) {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    if (empty($email) || empty($mot_de_passe)) {
        $message = __('error_fields_empty');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id, nom, email, mot_de_passe, statut, logo FROM centres_sante WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() == 1) {
                $centre = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($centre['statut'] != 'valide') {
                    if ($centre['statut'] == 'en_attente') {
                        $message = __('error_account_pending');
                    } elseif ($centre['statut'] == 'rejete') {
                        $message = __('error_account_rejected');
                    } else {
                        $message = __('error_account_invalid');
                    }
                    $message_type = "error";
                } else {
                    if (password_verify($mot_de_passe, $centre['mot_de_passe'])) {
                        $_SESSION['centre_logged_in'] = true;
                        $_SESSION['centre_id'] = $centre['id'];
                        $_SESSION['centre_nom'] = $centre['nom'];
                        $_SESSION['centre_email'] = $centre['email'];
                        $_SESSION['centre_logo'] = $centre['logo'];
                        
                        header("Location: " . add_lang_param("centre_sante.php"));
                        exit();
                    } else {
                        $message = __('error_password_incorrect');
                        $message_type = "error";
                    }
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

        /* ===== RESET & BASE - CORRIGÉ POUR LE DÉFILEMENT ===== */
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
            background: var(--lighter);
            color: var(--gray-800);
            line-height: 1.6;
            position: relative;
            overflow-y: auto;
            /* Le centrage est désormais géré par .main-content, on retire les propriétés de centrage du body */
            display: block;
            padding: 0;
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

        .bg-circle:nth-child(3) {
            width: 400px;
            height: 400px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(245, 158, 11, 0.1);
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-30px, 30px) rotate(240deg); }
        }

        /* ===== PARTICLES ===== */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: particleFloat 10s infinite linear;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        /* ===== LANGUAGE SWITCHER ===== */
        .lang-switcher {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 100;
            display: flex;
            gap: 0.5rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-md);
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

        /* ===== MAIN CONTENEUR QUI CENTRE LE FORMULAIRE ===== */
        .main-content {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* ===== LOGIN CONTAINER 2026 ===== */
        .login-wrapper {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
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

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ===== BODY ===== */
        .login-body {
            padding: 2.5rem 2rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            position: relative;
        }

        .logo-text::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .logo-text:hover::after {
            transform: scaleX(1);
            transform-origin: left;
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
            font-weight: 500;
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
            transform: scale(1.02);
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

        /* ===== BUTTONS ===== */
        .btn {
            padding: 1rem 2rem;
            border-radius: var(--border-radius-lg);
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

        /* ===== LINKS ===== */
        .login-links {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-links a {
            color: var(--primary);
            text-decoration: none;
            margin: 0 0.5rem;
            font-weight: 500;
            transition: var(--transition-normal);
            position: relative;
            display: inline-block;
        }

        .login-links a::after {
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

        .login-links a:hover {
            color: var(--secondary);
        }

        .login-links a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .separator {
            color: var(--gray-400);
            margin: 0 0.5rem;
        }

        /* ===== BACK HOME ===== */
        .back-home {
            text-align: center;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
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

        /* ===== LOADING ANIMATION ===== */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeOut 1s ease forwards 1.5s;
            pointer-events: none;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .main-content {
                padding: 1rem;
            }

            .login-header {
                padding: 2rem 1.5rem;
            }

            .login-header h1 {
                font-size: 2rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }

            .form-control {
                padding: 0.9rem 0.9rem 0.9rem 2.8rem;
            }

            .lang-switcher {
                top: 0.5rem;
                right: 0.5rem;
                padding: 0.3rem 0.8rem;
            }
        }

        /* ===== CUSTOM ANIMATIONS ===== */
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        /* ===== FLOATING LABELS ===== */
        .form-group {
            position: relative;
        }

        .form-group .input-wrapper .input-icon {
            transition: all 0.3s ease;
        }

        .form-group.focused .input-icon {
            color: var(--primary);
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

        /* ===== STYLES SUPPLÉMENTAIRES ===== */
        /* Effet de survol amélioré pour les champs */
        .form-control:hover {
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        /* Animation pour les messages */
        .message {
            animation: messageSlide 0.3s ease;
        }

        @keyframes messageSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Style pour les liens actifs */
        .login-links a:active {
            transform: scale(0.95);
        }

        /* Amélioration du contraste pour l'accessibilité */
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            color: var(--gray-900);
        }

        .form-control:focus {
            background: white;
        }

        /* Effet de lueur sur le focus */
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.2);
        }
    </style>
</head>
<body>
    <!-- Loading Animation -->
    <div class="loading">
        <div class="loading-spinner"></div>
    </div>

    <!-- Background Animé -->
    <div class="bg-animation">
        <div class="bg-gradient"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <!-- Particules -->
    <div class="particles" id="particles"></div>

    <!-- Sélecteur de langue -->
    <div class="lang-switcher">
        <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
        <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
        <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
    </div>

    <div class="main-content">
        <div class="login-wrapper">
            <div class="login-container">
                <div class="login-header">
                    <div class="header-icon">🏥</div>
                    <h1><?php echo __('login_header_title'); ?></h1>
                    <p><?php echo __('login_header_subtitle'); ?></p>
                </div>

                <div class="login-body">
                    <div class="logo">
                        <span class="logo-text"><?php echo __('logo_text'); ?></span>
                    </div>

                    <?php if (!empty($message)): ?>
                        <div class="message <?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>" id="loginForm">
                        <input type="hidden" name="connexion_centre" value="1">

                        <div class="form-group" id="emailGroup">
                            <label for="email"><?php echo __('email_label'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">✉️</span>
                                <input type="email" id="email" name="email" class="form-control" 
                                       placeholder="<?php echo __('email_placeholder'); ?>" required 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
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
                            <span>🚀</span> <?php echo __('login_button'); ?>
                        </button>
                    </form>

                    <div class="login-links">
                        <a href="<?php echo add_lang_param('service.php#inscription'); ?>"><?php echo __('create_account'); ?></a>
                        <span class="separator">•</span>
                        <a href="<?php echo add_lang_param('mot_de_passe_oublie.php'); ?>"><?php echo __('forgot_password'); ?></a>
                    </div>

                    <div class="back-home">
                        <a href="<?php echo add_lang_param('index.php'); ?>">
                            <span>←</span> <?php echo __('back_home'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Création des particules
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.width = Math.random() * 6 + 2 + 'px';
                particle.style.height = particle.style.width;
                particle.style.background = `rgba(255, 255, 255, ${Math.random() * 0.5})`;
                particlesContainer.appendChild(particle);
            }
        }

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
            
            // Si le champ a une valeur, le garder focused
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

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Animation d'entrée
            const loginContainer = document.querySelector('.login-container');
            loginContainer.style.opacity = '0';
            setTimeout(() => {
                loginContainer.style.transition = 'all 0.5s ease';
                loginContainer.style.opacity = '1';
            }, 100);
        });

        // Gestion des erreurs de chargement des images
        window.addEventListener('load', function() {
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('error', function() {
                    this.style.display = 'none';
                });
            });
        });

        // Auto-remplissage de démo (optionnel)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('demo') === '1') {
            document.getElementById('email').value = 'centre1@medeval.com';
            document.getElementById('mot_de_passe').value = 'centre123';
            document.getElementById('emailGroup').classList.add('focused');
            document.getElementById('passwordGroup').classList.add('focused');
        }
    </script>
</body>
</html>