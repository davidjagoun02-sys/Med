<?php
// profil_centre.php - Version 2026 Ultra Moderne avec traduction (FR/EN/RU)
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
        'page_title' => 'Medeval 2026 - Mon Profil Centre',
        'logo_text' => 'Medeval',
        'nav_dashboard' => 'Tableau de bord',
        'nav_profile' => 'Mon Profil',
        'nav_logout' => 'Déconnexion',
        'connected_as' => 'Connecté en tant que:',
        'page_header_badge' => '🏥 Centre de Santé',
        'page_title_h1' => 'Mon Profil Centre',
        'page_subtitle' => 'Gérez les informations de votre centre de santé',
        // Statistiques
        'stats_appointments' => 'Rendez-vous',
        'stats_articles' => 'Articles publiés',
        'stats_avg_rating' => 'Note moyenne IA',
        'stats_reviews' => 'Avis reçus',
        // Profil
        'profile_info_title' => '🏥 Informations du centre',
        'label_center_name' => 'Nom du centre',
        'label_address' => 'Adresse',
        'label_phone' => 'Téléphone',
        'label_email' => 'Email',
        'label_specialty' => 'Spécialité',
        'btn_update_profile' => 'Mettre à jour le profil',
        'btn_change_logo' => 'Changer le logo',
        // Informations du compte
        'account_info_title' => '👤 Informations du compte',
        'label_registration_date' => 'Date d\'inscription:',
        'label_status' => 'Statut:',
        'status_validated' => '✅ Validé',
        'status_pending' => '⏳ En attente',
        'status_rejected' => '❌ Rejeté',
        'label_ai_reviews' => 'Avis IA:',
        // Changement mot de passe
        'password_change_title' => '🔒 Changer le mot de passe',
        'label_current_password' => 'Mot de passe actuel',
        'label_new_password' => 'Nouveau mot de passe',
        'label_confirm_password' => 'Confirmation',
        'btn_change_password' => 'Changer le mot de passe',
        // Messages
        'error_fields_required' => 'Tous les champs obligatoires doivent être remplis.',
        'error_email_invalid' => 'L\'adresse email n\'est pas valide.',
        'error_email_already_used' => 'Cette adresse email est déjà utilisée par un autre centre.',
        'success_profile_updated' => 'Profil mis à jour avec succès!',
        'error_profile_update' => 'Une erreur s\'est produite. Veuillez réessayer.',
        'error_password_fields_required' => 'Tous les champs du mot de passe doivent être remplis.',
        'error_password_mismatch' => 'Les nouveaux mots de passe ne correspondent pas.',
        'error_current_password' => 'Le mot de passe actuel est incorrect.',
        'success_password_changed' => 'Mot de passe changé avec succès!',
        'error_technical' => 'Erreur: ',
        // Footer
        'footer_center' => 'Medeval Centre',
        'footer_public_services' => '🩺 Services Publics',
        'footer_admin' => 'Administration',
        'footer_dashboard' => '📊 Tableau de bord',
        'footer_profile' => '👤 Mon Profil',
        'footer_support' => 'Support',
        'footer_help_center' => '❓ Centre d\'aide',
        'footer_contact' => '📞 Contact',
        'footer_documentation' => '📋 Documentation',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Tous droits réservés',
        // Language
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - My Center Profile',
        'logo_text' => 'Medeval',
        'nav_dashboard' => 'Dashboard',
        'nav_profile' => 'My Profile',
        'nav_logout' => 'Logout',
        'connected_as' => 'Logged in as:',
        'page_header_badge' => '🏥 Health Center',
        'page_title_h1' => 'My Center Profile',
        'page_subtitle' => 'Manage your health center information',
        'stats_appointments' => 'Appointments',
        'stats_articles' => 'Published articles',
        'stats_avg_rating' => 'Average AI rating',
        'stats_reviews' => 'Reviews received',
        'profile_info_title' => '🏥 Center information',
        'label_center_name' => 'Center name',
        'label_address' => 'Address',
        'label_phone' => 'Phone',
        'label_email' => 'Email',
        'label_specialty' => 'Specialty',
        'btn_update_profile' => 'Update profile',
        'btn_change_logo' => 'Change logo',
        'account_info_title' => '👤 Account information',
        'label_registration_date' => 'Registration date:',
        'label_status' => 'Status:',
        'status_validated' => '✅ Validated',
        'status_pending' => '⏳ Pending',
        'status_rejected' => '❌ Rejected',
        'label_ai_reviews' => 'AI reviews:',
        'password_change_title' => '🔒 Change password',
        'label_current_password' => 'Current password',
        'label_new_password' => 'New password',
        'label_confirm_password' => 'Confirmation',
        'btn_change_password' => 'Change password',
        'error_fields_required' => 'All required fields must be filled.',
        'error_email_invalid' => 'The email address is invalid.',
        'error_email_already_used' => 'This email address is already used by another center.',
        'success_profile_updated' => 'Profile updated successfully!',
        'error_profile_update' => 'An error occurred. Please try again.',
        'error_password_fields_required' => 'All password fields must be filled.',
        'error_password_mismatch' => 'The new passwords do not match.',
        'error_current_password' => 'Current password is incorrect.',
        'success_password_changed' => 'Password changed successfully!',
        'error_technical' => 'Error: ',
        'footer_center' => 'Medeval Center',
        'footer_public_services' => '🩺 Public Services',
        'footer_admin' => 'Administration',
        'footer_dashboard' => '📊 Dashboard',
        'footer_profile' => '👤 My Profile',
        'footer_support' => 'Support',
        'footer_help_center' => '❓ Help Center',
        'footer_contact' => '📞 Contact',
        'footer_documentation' => '📋 Documentation',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | All rights reserved',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Мой профиль центра',
        'logo_text' => 'Medeval',
        'nav_dashboard' => 'Панель управления',
        'nav_profile' => 'Мой профиль',
        'nav_logout' => 'Выход',
        'connected_as' => 'Вход как:',
        'page_header_badge' => '🏥 Медицинский центр',
        'page_title_h1' => 'Мой профиль центра',
        'page_subtitle' => 'Управляйте информацией о вашем медицинском центре',
        'stats_appointments' => 'Записи',
        'stats_articles' => 'Опубликованные статьи',
        'stats_avg_rating' => 'Средняя оценка ИИ',
        'stats_reviews' => 'Получено отзывов',
        'profile_info_title' => '🏥 Информация о центре',
        'label_center_name' => 'Название центра',
        'label_address' => 'Адрес',
        'label_phone' => 'Телефон',
        'label_email' => 'Email',
        'label_specialty' => 'Специализация',
        'btn_update_profile' => 'Обновить профиль',
        'btn_change_logo' => 'Изменить логотип',
        'account_info_title' => '👤 Информация об аккаунте',
        'label_registration_date' => 'Дата регистрации:',
        'label_status' => 'Статус:',
        'status_validated' => '✅ Подтверждено',
        'status_pending' => '⏳ Ожидание',
        'status_rejected' => '❌ Отклонено',
        'label_ai_reviews' => 'Отзывы ИИ:',
        'password_change_title' => '🔒 Сменить пароль',
        'label_current_password' => 'Текущий пароль',
        'label_new_password' => 'Новый пароль',
        'label_confirm_password' => 'Подтверждение',
        'btn_change_password' => 'Сменить пароль',
        'error_fields_required' => 'Все обязательные поля должны быть заполнены.',
        'error_email_invalid' => 'Некорректный адрес email.',
        'error_email_already_used' => 'Этот адрес email уже используется другим центром.',
        'success_profile_updated' => 'Профиль успешно обновлен!',
        'error_profile_update' => 'Произошла ошибка. Пожалуйста, попробуйте снова.',
        'error_password_fields_required' => 'Все поля пароля должны быть заполнены.',
        'error_password_mismatch' => 'Новые пароли не совпадают.',
        'error_current_password' => 'Неверный текущий пароль.',
        'success_password_changed' => 'Пароль успешно изменен!',
        'error_technical' => 'Ошибка: ',
        'footer_center' => 'Medeval Центр',
        'footer_public_services' => '🩺 Публичные услуги',
        'footer_admin' => 'Администрирование',
        'footer_dashboard' => '📊 Панель управления',
        'footer_profile' => '👤 Мой профиль',
        'footer_support' => 'Поддержка',
        'footer_help_center' => '❓ Центр помощи',
        'footer_contact' => '📞 Контакты',
        'footer_documentation' => '📋 Документация',
        'footer_copyright' => '© 2026 Medeval - Версия 2026.1.0 | Все права защищены',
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

// Vérifier si le centre est connecté
if (!isset($_SESSION['centre_logged_in']) || $_SESSION['centre_logged_in'] !== true) {
    header("Location: " . add_lang_param("con_sante.php"));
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

$centre_id = $_SESSION['centre_id'];

// Récupérer les informations du centre
$centre_info = [];
try {
    $stmt = $conn->prepare("SELECT * FROM centres_sante WHERE id = :id");
    $stmt->bindParam(':id', $centre_id);
    $stmt->execute();
    $centre_info = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// Traitement de la modification du profil
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_profil'])) {
    $nom = trim($_POST['nom']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $specialite = trim($_POST['specialite']);
    
    // Gestion de l'upload du logo
    $logo = $centre_info['logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $upload_dir = "uploads/logos/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['logo']['name']);
        $target_file = $upload_dir . $file_name;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
                if (!empty($centre_info['logo']) && file_exists($centre_info['logo'])) {
                    unlink($centre_info['logo']);
                }
                $logo = $target_file;
            }
        }
    }
    
    if (empty($nom) || empty($adresse) || empty($telephone) || empty($email) || empty($specialite)) {
        $message = __('error_fields_required');
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = __('error_email_invalid');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id FROM centres_sante WHERE email = :email AND id != :id");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $centre_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $message = __('error_email_already_used');
                $message_type = "error";
            } else {
                $stmt = $conn->prepare("UPDATE centres_sante SET nom = :nom, adresse = :adresse, telephone = :telephone, email = :email, specialite = :specialite, logo = :logo WHERE id = :id");
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':adresse', $adresse);
                $stmt->bindParam(':telephone', $telephone);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':specialite', $specialite);
                $stmt->bindParam(':logo', $logo);
                $stmt->bindParam(':id', $centre_id);
                
                if ($stmt->execute()) {
                    $_SESSION['centre_nom'] = $nom;
                    
                    $message = __('success_profile_updated');
                    $message_type = "success";
                    
                    $stmt = $conn->prepare("SELECT * FROM centres_sante WHERE id = :id");
                    $stmt->bindParam(':id', $centre_id);
                    $stmt->execute();
                    $centre_info = $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $message = __('error_profile_update');
                    $message_type = "error";
                }
            }
        } catch(PDOException $e) {
            $message = __('error_technical') . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Traitement du changement de mot de passe
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['changer_mdp'])) {
    $mot_de_passe_actuel = $_POST['mot_de_passe_actuel'];
    $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $confirmation_mdp = $_POST['confirmation_mdp'];
    
    if (empty($mot_de_passe_actuel) || empty($nouveau_mot_de_passe) || empty($confirmation_mdp)) {
        $message = __('error_password_fields_required');
        $message_type = "error";
    } elseif ($nouveau_mot_de_passe !== $confirmation_mdp) {
        $message = __('error_password_mismatch');
        $message_type = "error";
    } else {
        try {
            $stmt = $conn->prepare("SELECT mot_de_passe FROM centres_sante WHERE id = :id");
            $stmt->bindParam(':id', $centre_id);
            $stmt->execute();
            $centre = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($mot_de_passe_actuel, $centre['mot_de_passe'])) {
                $nouveau_mot_de_passe_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
                
                $stmt = $conn->prepare("UPDATE centres_sante SET mot_de_passe = :mot_de_passe WHERE id = :id");
                $stmt->bindParam(':mot_de_passe', $nouveau_mot_de_passe_hash);
                $stmt->bindParam(':id', $centre_id);
                
                if ($stmt->execute()) {
                    $message = __('success_password_changed');
                    $message_type = "success";
                } else {
                    $message = __('error_profile_update');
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

// Récupérer les statistiques du centre avec IA
$stats = [];
try {
    // Nombre de rendez-vous
    $stmt = $conn->prepare("SELECT COUNT(*) as total_rdv FROM rendez_vous WHERE centre_sante_id = :centre_id");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $stats['total_rdv'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_rdv'] ?? 0;
    
    // Nombre d'articles publiés
    $stmt = $conn->prepare("SELECT COUNT(*) as total_articles FROM articles_sante WHERE centre_sante_id = :centre_id");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $stats['total_articles'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_articles'] ?? 0;
    
    // Note moyenne IA
    $stmt = $conn->prepare("SELECT AVG(a.note_ia) as note_moyenne FROM avis a JOIN rendez_vous r ON a.rendez_vous_id = r.id WHERE r.centre_sante_id = :centre_id AND a.statut_validation = 'valide' AND a.note_ia IS NOT NULL");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $stats['note_moyenne'] = round($stmt->fetch(PDO::FETCH_ASSOC)['note_moyenne'] ?? 0, 1);
    
    // Nombre d'avis IA
    $stmt = $conn->prepare("SELECT COUNT(*) as total_avis FROM avis a JOIN rendez_vous r ON a.rendez_vous_id = r.id WHERE r.centre_sante_id = :centre_id AND a.statut_validation = 'valide'");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $stats['total_avis'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_avis'] ?? 0;
    
} catch(PDOException $e) {}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
            --ai-purple: #8B5CF6;
            --ai-glow: #C4B5FD;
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
            --shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            --shadow-outline: 0 0 0 3px rgba(124, 58, 237, 0.5);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-ai: linear-gradient(135deg, var(--ai-purple) 0%, var(--primary) 100%);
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
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
            overflow-y: auto;
            position: relative;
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

        .bg-circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            left: -200px;
            background: rgba(124, 58, 237, 0.03);
            animation-delay: 0s;
        }

        .bg-circle:nth-child(2) {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -150px;
            background: rgba(16, 185, 129, 0.03);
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
            flex-shrink: 0;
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
            white-space: nowrap;
        }

        .nav-link:hover {
            color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .user-greeting {
            color: var(--gray-600);
            font-weight: 500;
        }

        .user-greeting strong {
            color: var(--primary);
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
            padding: 0.6rem 1.5rem;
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
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
            white-space: nowrap;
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

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            color: white;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1200px;
            width: 100%;
            margin: 3rem auto;
            padding: 0 2rem;
            animation: fadeInUp 0.8s ease;
            box-sizing: border-box;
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

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--gray-500);
            font-size: 1.1rem;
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

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
            width: 100%;
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-bounce);
            text-align: center;
            animation: slideUp 0.6s ease;
            animation-fill-mode: both;
            word-break: break-word;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 1rem;
            font-weight: 500;
        }

        /* ===== GLASS CARDS ===== */
        .glass-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-bounce);
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            word-break: break-word;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        /* ===== PROFILE CONTAINER ===== */
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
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
            font-size: 0.95rem;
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
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
            box-sizing: border-box;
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

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            padding-top: 1rem;
        }

        /* ===== LOGO ===== */
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
        }

        .logo-wrapper {
            position: relative;
            margin-bottom: 1rem;
        }

        .logo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid transparent;
            background: linear-gradient(white, white) padding-box,
                        var(--gradient-primary) border-box;
            box-shadow: var(--shadow-xl);
            transition: var(--transition-bounce);
            max-width: 100%;
            height: auto;
        }

        .logo-preview:hover {
            transform: scale(1.05);
        }

        .logo-preview.default {
            background: var(--gradient-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary);
        }

        .logo-upload-btn {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* ===== INFO CARD ===== */
        .info-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
            width: 100%;
            box-sizing: border-box;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--gray-800);
            background: var(--gradient-light);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            word-break: break-word;
            text-align: right;
        }

        /* ===== BADGES ===== */
        .status-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-confirmed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--secondary-dark);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .status-rejected {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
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
            padding: 4rem 2rem 2rem;
            margin-top: 4rem;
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
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            color: var(--gray-500);
        }

        /* ===== ANIMATIONS ===== */
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem;
            }
            .nav-links {
                flex-direction: column;
                width: 100%;
            }
            .user-info {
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
                padding: 0 1rem;
                margin: 2rem auto;
            }
            .glass-card, .info-card {
                padding: 1.5rem;
            }
            .stats-grid {
                gap: 1rem;
            }
            .btn {
                white-space: normal;
            }
            .nav-link {
                white-space: normal;
                text-align: center;
            }
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .info-value {
                text-align: left;
                width: 100%;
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
                <a href="<?php echo add_lang_param('centre_sante.php'); ?>" class="nav-link"><?php echo __('nav_dashboard'); ?></a>
                
                <div class="user-info">
                    <span class="user-greeting">
                        <?php echo __('connected_as'); ?> <strong><?php echo htmlspecialchars($_SESSION['centre_nom']); ?></strong>
                    </span>
                    <a href="<?php echo add_lang_param('centre_sante.php'); ?>" class="btn btn-secondary">📊 <?php echo __('nav_dashboard'); ?></a>
                    <a href="<?php echo add_lang_param('logout_centre.php'); ?>" class="btn btn-danger">🚪 <?php echo __('nav_logout'); ?></a>
                </div>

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
        <div class="page-header">
            <div class="header-badge"><?php echo __('page_header_badge'); ?></div>
            <h1><?php echo __('page_title_h1'); ?></h1>
            <p><?php echo __('page_subtitle'); ?></p>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistiques modernes -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-number"><?php echo $stats['total_rdv']; ?></div>
                <div class="stat-label"><?php echo __('stats_appointments'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-number"><?php echo $stats['total_articles']; ?></div>
                <div class="stat-label"><?php echo __('stats_articles'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-number"><?php echo $stats['note_moyenne']; ?>/5</div>
                <div class="stat-label"><?php echo __('stats_avg_rating'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💬</div>
                <div class="stat-number"><?php echo $stats['total_avis']; ?></div>
                <div class="stat-label"><?php echo __('stats_reviews'); ?></div>
            </div>
        </div>
        
        <div class="profile-container">
            <!-- Informations du centre - Glass Card -->
            <div class="glass-card">
                <h3 class="card-title">
                    <span>🏥</span> <?php echo __('profile_info_title'); ?>
                </h3>
                
                <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="modifier_profil" value="1">
                    
                    <div class="logo-container">
                        <div class="logo-wrapper">
                            <?php if (!empty($centre_info['logo'])): ?>
                                <img src="<?php echo htmlspecialchars($centre_info['logo']); ?>" alt="Logo" class="logo-preview" id="logoPreview">
                            <?php else: ?>
                                <div class="logo-preview default" id="logoPreview">
                                    🏥
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <input type="file" id="logo" name="logo" accept="image/*" style="display: none;">
                        <button type="button" class="logo-upload-btn" onclick="document.getElementById('logo').click()">
                            <span>📷</span> <?php echo __('btn_change_logo'); ?>
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label for="nom"><?php echo __('label_center_name'); ?></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🏷️</span>
                            <input type="text" id="nom" name="nom" class="form-control" value="<?php echo htmlspecialchars($centre_info['nom']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="adresse"><?php echo __('label_address'); ?></label>
                        <div class="input-wrapper">
                            <span class="input-icon">📍</span>
                            <textarea id="adresse" name="adresse" class="form-control" required><?php echo htmlspecialchars($centre_info['adresse']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone"><?php echo __('label_phone'); ?></label>
                        <div class="input-wrapper">
                            <span class="input-icon">📞</span>
                            <input type="tel" id="telephone" name="telephone" class="form-control" value="<?php echo htmlspecialchars($centre_info['telephone']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><?php echo __('label_email'); ?></label>
                        <div class="input-wrapper">
                            <span class="input-icon">✉️</span>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($centre_info['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="specialite"><?php echo __('label_specialty'); ?></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🎯</span>
                            <input type="text" id="specialite" name="specialite" class="form-control" value="<?php echo htmlspecialchars($centre_info['specialite']); ?>" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <span>💾</span> <?php echo __('btn_update_profile'); ?>
                    </button>
                </form>
            </div>
            
            <!-- Informations du compte & Mot de passe -->
            <div>
                <!-- Info Card -->
                <div class="info-card">
                    <h3 class="card-title">
                        <span>👤</span> <?php echo __('account_info_title'); ?>
                    </h3>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <span>📅</span> <?php echo __('label_registration_date'); ?>
                        </span>
                        <span class="info-value">
                            <?php echo date('d/m/Y', strtotime($centre_info['date_creation'] ?? 'now')); ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <span>📊</span> <?php echo __('label_status'); ?>
                        </span>
                        <span class="info-value">
                            <?php if (($centre_info['statut'] ?? '') == 'valide'): ?>
                                <span class="status-badge status-confirmed">✅ <?php echo __('status_validated'); ?></span>
                            <?php elseif (($centre_info['statut'] ?? '') == 'en_attente'): ?>
                                <span class="status-badge status-pending">⏳ <?php echo __('status_pending'); ?></span>
                            <?php else: ?>
                                <span class="status-badge status-rejected">❌ <?php echo __('status_rejected'); ?></span>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <span>🤖</span> <?php echo __('label_ai_reviews'); ?>
                        </span>
                        <span class="info-value">
                            <?php echo $stats['total_avis']; ?> <?php echo __('stats_reviews'); ?> • <?php echo $stats['note_moyenne']; ?>/5
                        </span>
                    </div>
                </div>
                
                <!-- Changement de mot de passe -->
                <div class="glass-card">
                    <h3 class="card-title">
                        <span>🔒</span> <?php echo __('password_change_title'); ?>
                    </h3>
                    
                    <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>">
                        <input type="hidden" name="changer_mdp" value="1">
                        
                        <div class="form-group">
                            <label for="mot_de_passe_actuel"><?php echo __('label_current_password'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔑</span>
                                <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="nouveau_mot_de_passe"><?php echo __('label_new_password'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔄</span>
                                <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmation_mdp"><?php echo __('label_confirm_password'); ?></label>
                            <div class="input-wrapper">
                                <span class="input-icon">✅</span>
                                <input type="password" id="confirmation_mdp" name="confirmation_mdp" class="form-control" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <span>🔐</span> <?php echo __('btn_change_password'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3><?php echo __('footer_center'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('centre_sante.php'); ?>">📊 <?php echo __('footer_dashboard'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php'); ?>">🩺 <?php echo __('footer_public_services'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_admin'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('profil_centre.php'); ?>">👤 <?php echo __('footer_profile'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('centre_sante.php'); ?>">📊 <?php echo __('footer_dashboard'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('logout_centre.php'); ?>">🚪 <?php echo __('nav_logout'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_support'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>">❓ <?php echo __('footer_help_center'); ?></a></li>
                    <li><a href="#">📞 <?php echo __('footer_contact'); ?></a></li>
                    <li><a href="#">📋 <?php echo __('footer_documentation'); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // Prévisualisation du logo
        document.getElementById('logo').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const logoPreview = document.getElementById('logoPreview');
                    if (logoPreview.tagName === 'IMG') {
                        logoPreview.src = e.target.result;
                    } else {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'logo-preview';
                        img.id = 'logoPreview';
                        img.alt = 'Logo';
                        logoPreview.parentNode.replaceChild(img, logoPreview);
                    }
                }
                reader.readAsDataURL(file);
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
                if (existingRipple) existingRipple.remove();
                
                button.style.position = 'relative';
                button.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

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