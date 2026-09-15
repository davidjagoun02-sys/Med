<?php
// mot_de_passe_oublie.php - Réinitialisation du mot de passe pour les centres (multilingue)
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
        'page_title' => 'Mot de passe oublié - Medeval',
        'header_title' => 'Mot de passe oublié',
        'header_subtitle' => 'Réinitialisez votre mot de passe',
        'logo_text' => 'Medeval',
        'logo_span' => 'Centre',
        'instructions' => 'Entrez votre adresse email professionnelle. Nous vous enverrons un lien pour réinitialiser votre mot de passe.',
        'email_label' => 'Email professionnel',
        'email_placeholder' => 'votre@centre.com',
        'submit_button' => 'Envoyer le lien de réinitialisation',
        'back_to_login' => '← Retour à la connexion',
        'create_account' => 'Créer un compte',
        'success_message' => 'Un lien de réinitialisation a été envoyé à votre adresse email. (Lien de démo: %s)',
        'error_empty_email' => 'Veuillez entrer votre adresse email.',
        'error_account_not_found' => 'Aucun compte trouvé avec cette adresse email.',
        'error_technical' => 'Erreur: ',
    ],
    'en' => [
        'page_title' => 'Forgot Password - Medeval',
        'header_title' => 'Forgot Password',
        'header_subtitle' => 'Reset your password',
        'logo_text' => 'Medeval',
        'logo_span' => 'Center',
        'instructions' => 'Enter your professional email address. We will send you a link to reset your password.',
        'email_label' => 'Professional email',
        'email_placeholder' => 'your@center.com',
        'submit_button' => 'Send reset link',
        'back_to_login' => '← Back to login',
        'create_account' => 'Create an account',
        'success_message' => 'A reset link has been sent to your email address. (Demo link: %s)',
        'error_empty_email' => 'Please enter your email address.',
        'error_account_not_found' => 'No account found with this email address.',
        'error_technical' => 'Error: ',
    ],
    'ru' => [
        'page_title' => 'Забыли пароль - Medeval',
        'header_title' => 'Забыли пароль',
        'header_subtitle' => 'Сброс пароля',
        'logo_text' => 'Medeval',
        'logo_span' => 'Центр',
        'instructions' => 'Введите свой профессиональный email. Мы отправим вам ссылку для сброса пароля.',
        'email_label' => 'Профессиональный email',
        'email_placeholder' => 'ваш@центр.com',
        'submit_button' => 'Отправить ссылку для сброса',
        'back_to_login' => '← Назад к входу',
        'create_account' => 'Создать аккаунт',
        'success_message' => 'Ссылка для сброса отправлена на ваш email. (Демо-ссылка: %s)',
        'error_empty_email' => 'Пожалуйста, введите адрес email.',
        'error_account_not_found' => 'Учетная запись с таким email не найдена.',
        'error_technical' => 'Ошибка: ',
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

// Traitement du formulaire de réinitialisation
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['demander_reinitialisation'])) {
    $email = trim($_POST['email']);
    
    // Validation
    if (empty($email)) {
        $message = __('error_empty_email');
        $message_type = "error";
    } else {
        // Vérifier si le centre existe
        try {
            $stmt = $conn->prepare("SELECT id, nom FROM centres_sante WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() == 1) {
                $centre = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Générer un token de réinitialisation
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Stocker le token dans la base de données
                $stmt = $conn->prepare("UPDATE centres_sante SET reset_token = :token, reset_expires = :expires WHERE id = :id");
                $stmt->bindParam(':token', $token);
                $stmt->bindParam(':expires', $expires);
                $stmt->bindParam(':id', $centre['id']);
                $stmt->execute();
                
                // Envoyer l'email (simulation)
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/reinitialiser_mdp.php?token=" . $token;
                
                $message = sprintf(__('success_message'), $reset_link);
                $message_type = "success";
                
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
        :root {
            --primary-blue: #1a73e8;
            --secondary-blue: #4285f4;
            --primary-red: #ea4335;
            --secondary-red: #f28b82;
            --light-gray: #f8f9fa;
            --dark-gray: #5f6368;
            --white: #ffffff;
            --success-green: #34a853;
            --error-red: #ea4335;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }
        
        /* Language switcher position */
        .lang-switcher {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 10;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            display: flex;
            gap: 0.5rem;
        }
        .lang-link {
            text-decoration: none;
            color: white;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            transition: 0.2s;
        }
        .lang-link.active {
            background: white;
            color: var(--primary-blue);
        }
        .lang-link:hover:not(.active) {
            background: rgba(255,255,255,0.3);
        }
        
        .reset-container {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        
        .reset-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 2.5rem 2rem;
            text-align: center;
        }
        
        .reset-header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        
        .reset-body {
            padding: 2.5rem 2rem;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo h2 {
            color: var(--primary-blue);
            font-size: 1.8rem;
        }
        
        .logo span {
            color: var(--primary-red);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: var(--light-gray);
        }
        
        .form-control:focus {
            border-color: var(--primary-blue);
            outline: none;
            background-color: var(--white);
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
        }
        
        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            border: none;
            width: 100%;
            font-size: 1rem;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.3);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }
        
        .btn-secondary:hover {
            background-color: rgba(26, 115, 232, 0.1);
        }
        
        .message {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .message.success {
            background-color: rgba(52, 168, 83, 0.1);
            color: var(--success-green);
            border: 1px solid rgba(52, 168, 83, 0.3);
        }
        
        .message.error {
            background-color: rgba(234, 67, 53, 0.1);
            color: var(--error-red);
            border: 1px solid rgba(234, 67, 53, 0.3);
        }
        
        .reset-links {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e1e5e9;
        }
        
        .reset-links a {
            color: var(--primary-blue);
            text-decoration: none;
            margin: 0 0.5rem;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .reset-links a:hover {
            color: var(--secondary-blue);
            text-decoration: underline;
        }
        
        .instructions {
            background-color: rgba(26, 115, 232, 0.05);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-blue);
        }
        
        .instructions p {
            color: var(--dark-gray);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }
            
            .reset-header {
                padding: 2rem 1.5rem;
            }
            
            .reset-body {
                padding: 2rem 1.5rem;
            }
            
            .lang-switcher {
                top: 0.5rem;
                right: 0.5rem;
                padding: 0.3rem 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Language switcher -->
    <div class="lang-switcher">
        <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
        <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
        <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
    </div>

    <div class="reset-container">
        <div class="reset-header">
            <h1><?php echo __('header_title'); ?></h1>
            <p><?php echo __('header_subtitle'); ?></p>
        </div>
        
        <div class="reset-body">
            <div class="logo">
                <h2><?php echo __('logo_text'); ?><span><?php echo __('logo_span'); ?></span></h2>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="instructions">
                <p><?php echo __('instructions'); ?></p>
            </div>
            
            <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>">
                <input type="hidden" name="demander_reinitialisation" value="1">
                
                <div class="form-group">
                    <label for="email"><?php echo __('email_label'); ?></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="<?php echo __('email_placeholder'); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary"><?php echo __('submit_button'); ?></button>
            </form>
            
            <div class="reset-links">
                <a href="<?php echo add_lang_param('con_sante.php'); ?>"><?php echo __('back_to_login'); ?></a> • 
                <a href="<?php echo add_lang_param('service.php#inscription'); ?>"><?php echo __('create_account'); ?></a>
            </div>
        </div>
    </div>
</body>
</html>