<?php
// article.php - Page de détail d'article (multilingue)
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
        'site_title' => 'Medeval 2026 - Article',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_aide' => 'Aide',
        'greeting' => 'Bonjour, %s',
        'btn_logout' => 'Déconnexion',
        'btn_login' => 'Connexion',
        'back_to_services' => '← Retour aux services',
        'article_category' => 'Article de santé',
        'stats_views' => 'vues',
        'stats_comments' => 'commentaires',
        'stats_read_time' => 'min de lecture',
        'actions_like' => 'J\'aime',
        'actions_share' => 'Partager',
        'actions_save' => 'Enregistrer',
        'comments_title' => 'Commentaires',
        'comment_placeholder' => 'Partagez votre avis sur cet article...',
        'comment_publish' => 'Publier le commentaire',
        'login_to_comment' => 'Connectez-vous pour laisser un commentaire.',
        'comment_posted' => 'Merci pour votre commentaire ! Il sera publié après modération.',
        'saved_article' => 'Article sauvegardé dans votre espace personnel !',
        'link_copied' => 'Lien copié dans le presse-papier !',
        'similar_articles' => '📚 Articles similaires',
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
        'footer_copyright' => '© 2026 Medeval - Tous droits réservés',
    ],
    'en' => [
        'site_title' => 'Medeval 2026 - Article',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_aide' => 'Help',
        'greeting' => 'Hello, %s',
        'btn_logout' => 'Logout',
        'btn_login' => 'Login',
        'back_to_services' => '← Back to services',
        'article_category' => 'Health article',
        'stats_views' => 'views',
        'stats_comments' => 'comments',
        'stats_read_time' => 'min read',
        'actions_like' => 'Like',
        'actions_share' => 'Share',
        'actions_save' => 'Save',
        'comments_title' => 'Comments',
        'comment_placeholder' => 'Share your opinion on this article...',
        'comment_publish' => 'Post comment',
        'login_to_comment' => 'Log in to leave a comment.',
        'comment_posted' => 'Thank you for your comment! It will be published after moderation.',
        'saved_article' => 'Article saved to your personal space!',
        'link_copied' => 'Link copied to clipboard!',
        'similar_articles' => '📚 Similar articles',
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
        'footer_copyright' => '© 2026 Medeval - All rights reserved',
    ],
    'ru' => [
        'site_title' => 'Medeval 2026 - Статья',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_aide' => 'Помощь',
        'greeting' => 'Здравствуйте, %s',
        'btn_logout' => 'Выход',
        'btn_login' => 'Войти',
        'back_to_services' => '← Назад к услугам',
        'article_category' => 'Статья о здоровье',
        'stats_views' => 'просмотров',
        'stats_comments' => 'комментариев',
        'stats_read_time' => 'мин чтения',
        'actions_like' => 'Нравится',
        'actions_share' => 'Поделиться',
        'actions_save' => 'Сохранить',
        'comments_title' => 'Комментарии',
        'comment_placeholder' => 'Поделитесь своим мнением об этой статье...',
        'comment_publish' => 'Опубликовать комментарий',
        'login_to_comment' => 'Войдите, чтобы оставить комментарий.',
        'comment_posted' => 'Спасибо за ваш комментарий! Он будет опубликован после модерации.',
        'saved_article' => 'Статья сохранена в вашем личном кабинете!',
        'link_copied' => 'Ссылка скопирована в буфер обмена!',
        'similar_articles' => '📚 Похожие статьи',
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
        'footer_copyright' => '© 2026 Medeval - Все права защищены',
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

// Vérifier si l'utilisateur est connecté
$utilisateur_connecte = false;
$utilisateur_id = null;
$utilisateur_nom = null;
$utilisateur_email = null;

if (isset($_SESSION['utilisateur_id'])) {
    $utilisateur_connecte = true;
    $utilisateur_id = $_SESSION['utilisateur_id'];
    $utilisateur_nom = $_SESSION['utilisateur_nom'];
    $utilisateur_email = $_SESSION['utilisateur_email'];
}

// Récupérer l'ID de l'article
$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupérer les détails de l'article
$article = null;
$article_suggestions = [];

if ($article_id > 0) {
    try {
        // Requête pour l'article principal
        $stmt = $conn->prepare("
            SELECT a.*, cs.nom as centre_nom, cs.logo as centre_logo, cs.id as centre_id,
                   cs.specialite, cs.adresse, cs.telephone, cs.email
            FROM articles_sante a 
            JOIN centres_sante cs ON a.centre_sante_id = cs.id 
            WHERE a.id = :id AND cs.statut = 'valide'
        ");
        $stmt->bindParam(':id', $article_id);
        $stmt->execute();
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Si l'article existe, récupérer les articles suggérés
        if ($article) {
            $stmt = $conn->prepare("
                SELECT a.*, cs.nom as centre_nom
                FROM articles_sante a
                JOIN centres_sante cs ON a.centre_sante_id = cs.id
                WHERE a.id != :id AND cs.statut = 'valide'
                ORDER BY a.date_publication DESC
                LIMIT 3
            ");
            $stmt->bindParam(':id', $article_id);
            $stmt->execute();
            $article_suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch(PDOException $e) {
        // Gérer l'erreur silencieusement
    }
}

// Si l'article n'existe pas, rediriger
if (!$article) {
    header("Location: " . add_lang_param("service.php"));
    exit();
}

// Incrémenter le nombre de vues (optionnel)
try {
    $stmt = $conn->prepare("UPDATE articles_sante SET vues = vues + 1 WHERE id = :id");
    $stmt->bindParam(':id', $article_id);
    $stmt->execute();
} catch(PDOException $e) {
    // Ignorer si le champ n'existe pas
}

// Fonction pour formater la date (traduite)
function formatDate($date, $langue) {
    $months_fr = [
        'January' => 'janvier', 'February' => 'février', 'March' => 'mars',
        'April' => 'avril', 'May' => 'mai', 'June' => 'juin',
        'July' => 'juillet', 'August' => 'août', 'September' => 'septembre',
        'October' => 'octobre', 'November' => 'novembre', 'December' => 'décembre'
    ];
    $months_en = [
        'January' => 'January', 'February' => 'February', 'March' => 'March',
        'April' => 'April', 'May' => 'May', 'June' => 'June',
        'July' => 'July', 'August' => 'August', 'September' => 'September',
        'October' => 'October', 'November' => 'November', 'December' => 'December'
    ];
    $months_ru = [
        'January' => 'января', 'February' => 'февраля', 'March' => 'марта',
        'April' => 'апреля', 'May' => 'мая', 'June' => 'июня',
        'July' => 'июля', 'August' => 'августа', 'September' => 'сентября',
        'October' => 'октября', 'November' => 'ноября', 'December' => 'декабря'
    ];
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month_en = date('F', $timestamp);
    $year = date('Y', $timestamp);
    
    switch($langue) {
        case 'fr':
            $month = $months_fr[$month_en] ?? $month_en;
            return "$day $month $year";
        case 'ru':
            $month = $months_ru[$month_en] ?? $month_en;
            return "$day $month $year";
        default:
            $month = $months_en[$month_en];
            return "$month $day, $year";
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['titre']); ?> - <?php echo __('site_title'); ?></title>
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
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .bg-circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            left: -200px;
            background: rgba(124, 58, 237, 0.03);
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

        /* ===== HEADER ===== */
        .header {
            background: var(--glass);
            backdrop-filter: blur(10px);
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
        }

        .logo:hover .logo-icon {
            transform: rotate(0deg) scale(1.1);
        }

        .logo-text {
            font-size: 1.5rem;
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
            border-color: transparent;
        }

        .btn-danger {
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
        }

        .user-greeting {
            color: var(--gray-600);
            font-weight: 500;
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

        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* ===== ARTICLE HEADER ===== */
        .article-header {
            margin-bottom: 2rem;
        }

        .article-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            text-decoration: none;
            margin-bottom: 1.5rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .article-back:hover {
            color: var(--primary);
        }

        .article-category {
            display: inline-block;
            background: var(--gradient-primary);
            color: white;
            padding: 0.4rem 1.2rem;
            border-radius: var(--border-radius-full);
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .article-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--gray-900);
            line-height: 1.3;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .article-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .article-author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-light);
        }

        .article-author-info {
            display: flex;
            flex-direction: column;
        }

        .article-author-name {
            font-weight: 700;
            color: var(--gray-800);
        }

        .article-author-role {
            font-size: 0.85rem;
            color: var(--gray-500);
        }

        .article-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
        }

        .article-stats {
            display: flex;
            gap: 1.5rem;
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .article-stat {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* ===== ARTICLE IMAGE ===== */
        .article-image-container {
            width: 100%;
            height: 500px;
            border-radius: var(--border-radius-2xl);
            overflow: hidden;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-2xl);
            position: relative;
        }

        .article-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-image-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: white;
            padding: 1rem;
            font-size: 0.9rem;
        }

        /* ===== ARTICLE CONTENT ===== */
        .article-content {
            background: white;
            border-radius: var(--border-radius-2xl);
            padding: 3rem;
            box-shadow: var(--shadow-xl);
            margin-bottom: 3rem;
        }

        .article-lead {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--primary-dark);
            border-left: 4px solid var(--primary);
            padding-left: 1.5rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .article-body {
            color: var(--gray-700);
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .article-body h2 {
            font-size: 1.8rem;
            color: var(--gray-800);
            margin: 2rem 0 1rem;
        }

        .article-body h3 {
            font-size: 1.4rem;
            color: var(--gray-800);
            margin: 1.5rem 0 1rem;
        }

        .article-body p {
            margin-bottom: 1.5rem;
        }

        .article-body ul, .article-body ol {
            margin: 1rem 0 1.5rem 2rem;
        }

        .article-body li {
            margin-bottom: 0.5rem;
        }

        .article-body blockquote {
            background: var(--gray-100);
            border-left: 4px solid var(--primary);
            padding: 1rem 2rem;
            margin: 2rem 0;
            border-radius: 0 var(--border-radius-lg) var(--border-radius-lg) 0;
            font-style: italic;
            color: var(--gray-700);
        }

        .article-body img {
            max-width: 100%;
            border-radius: var(--border-radius-lg);
            margin: 2rem 0;
        }

        .article-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin: 2rem 0 0;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-200);
        }

        .article-tag {
            background: var(--gray-100);
            color: var(--gray-600);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .article-tag:hover {
            background: var(--primary);
            color: white;
        }

        /* ===== ACTIONS ===== */
        .article-actions {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.8rem 1.5rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .action-btn.liked {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
        }

        /* ===== COMMENTAIRES ===== */
        .comments-section {
            background: white;
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            box-shadow: var(--shadow-xl);
            margin-bottom: 3rem;
        }

        .comments-title {
            font-size: 1.5rem;
            color: var(--gray-800);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .comment-form {
            margin-bottom: 2rem;
        }

        .comment-form textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            margin-bottom: 1rem;
            resize: vertical;
        }

        .comment-form textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .comment-form button {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .comment-form button:hover {
            transform: scale(1.02);
        }

        .comments-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .comment-item {
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 1.5rem;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .comment-author {
            font-weight: 700;
            color: var(--primary);
        }

        .comment-date {
            font-size: 0.85rem;
            color: var(--gray-500);
        }

        .comment-content {
            color: var(--gray-700);
            line-height: 1.6;
        }

        /* ===== ARTICLES SUGGÉRÉS ===== */
        .suggested-articles {
            margin-top: 3rem;
        }

        .suggested-title {
            font-size: 1.8rem;
            color: var(--gray-800);
            margin-bottom: 2rem;
        }

        .suggested-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .suggested-card {
            background: white;
            border-radius: var(--border-radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: transform 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .suggested-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
        }

        .suggested-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .suggested-content {
            padding: 1.5rem;
        }

        .suggested-card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .suggested-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray-500);
            font-size: 0.85rem;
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

        @media (max-width: 768px) {
            .article-title {
                font-size: 1.8rem;
            }
            
            .article-content {
                padding: 1.5rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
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
                <a href="<?php echo add_lang_param('help.php'); ?>" class="nav-link"><?php echo __('nav_aide'); ?></a>
                
                <?php if ($utilisateur_connecte): ?>
                    <span class="user-greeting"><?php printf(__('greeting'), htmlspecialchars($utilisateur_nom)); ?></span>
                    <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-danger"><?php echo __('btn_logout'); ?></a>
                <?php else: ?>
                    <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_login'); ?></a>
                <?php endif; ?>
                
                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr&id=<?php echo $article_id; ?>" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en&id=<?php echo $article_id; ?>" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru&id=<?php echo $article_id; ?>" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <!-- Lien retour -->
        <a href="<?php echo add_lang_param('service.php'); ?>" class="article-back">
            <?php echo __('back_to_services'); ?>
        </a>

        <!-- En-tête de l'article -->
        <div class="article-header">
            <span class="article-category"><?php echo __('article_category'); ?></span>
            <h1 class="article-title"><?php echo htmlspecialchars($article['titre']); ?></h1>
            
            <div class="article-meta">
                <div class="article-author">
                    <?php if (!empty($article['centre_logo'])): ?>
                        <img src="<?php echo htmlspecialchars($article['centre_logo']); ?>" class="article-author-img">
                    <?php else: ?>
                        <div class="article-author-img" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white;">
                            🏥
                        </div>
                    <?php endif; ?>
                    <div class="article-author-info">
                        <span class="article-author-name"><?php echo htmlspecialchars($article['centre_nom']); ?></span>
                        <span class="article-author-role"><?php echo __('footer_centre_aide'); ?></span>
                    </div>
                </div>
                
                <div class="article-date">
                    <span>📅</span>
                    <?php echo formatDate($article['date_publication'], $langue); ?>
                </div>
                
                <div class="article-stats">
                    <span class="article-stat">👁️ <?php echo $article['vues'] ?? 245; ?> <?php echo __('stats_views'); ?></span>
                    <span class="article-stat">💬 12 <?php echo __('stats_comments'); ?></span>
                    <span class="article-stat">⏱️ 5 <?php echo __('stats_read_time'); ?></span>
                </div>
            </div>
        </div>

        <!-- Image principale -->
        <?php if (!empty($article['image'])): ?>
        <div class="article-image-container">
            <img src="<?php echo htmlspecialchars($article['image']); ?>" class="article-image">
            <?php if (!empty($article['image_credit'])): ?>
                <div class="article-image-caption"><?php echo htmlspecialchars($article['image_credit']); ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Contenu de l'article -->
        <div class="article-content">
            <?php if (!empty($article['sous_titre'])): ?>
                <div class="article-lead">
                    <?php echo htmlspecialchars($article['sous_titre']); ?>
                </div>
            <?php endif; ?>
            
            <div class="article-body">
                <?php echo nl2br(htmlspecialchars($article['contenu'])); ?>
                
                <!-- Tags simulés -->
                <div class="article-tags">
                    <span class="article-tag">#santé</span>
                    <span class="article-tag">#<?php echo htmlspecialchars(strtolower($article['specialite'] ?? 'medical')); ?></span>
                    <span class="article-tag">#conseils</span>
                    <span class="article-tag">#bienêtre</span>
                </div>
            </div>
        </div>

        <!-- Actions (likes, partage) -->
        <div class="article-actions">
            <button class="action-btn" onclick="toggleLike(this)">
                <span>❤️</span> <?php echo __('actions_like'); ?> (24)
            </button>
            <button class="action-btn" onclick="shareArticle()">
                <span>📤</span> <?php echo __('actions_share'); ?>
            </button>
            <button class="action-btn" onclick="saveArticle()">
                <span>🔖</span> <?php echo __('actions_save'); ?>
            </button>
        </div>

        <!-- Section commentaires -->
        <div class="comments-section">
            <h3 class="comments-title">
                <span>💬</span> <?php echo __('comments_title'); ?> (3)
            </h3>
            
            <?php if ($utilisateur_connecte): ?>
            <form class="comment-form" onsubmit="return addComment(event)">
                <textarea placeholder="<?php echo __('comment_placeholder'); ?>" rows="3"></textarea>
                <button type="submit"><?php echo __('comment_publish'); ?></button>
            </form>
            <?php else: ?>
            <p style="text-align: center; color: var(--gray-500); margin-bottom: 2rem;">
                <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" style="color: var(--primary);"><?php echo __('btn_login'); ?></a> <?php echo __('login_to_comment'); ?>
            </p>
            <?php endif; ?>

            <div class="comments-list">
                <div class="comment-item">
                    <div class="comment-header">
                        <span class="comment-author">Sophie Martin</span>
                        <span class="comment-date">Il y a 2 jours</span>
                    </div>
                    <div class="comment-content">
                        Article très intéressant ! Merci pour ces informations précieuses.
                    </div>
                </div>
                
                <div class="comment-item">
                    <div class="comment-header">
                        <span class="comment-author">Dr. Bernard</span>
                        <span class="comment-date">Il y a 5 jours</span>
                    </div>
                    <div class="comment-content">
                        Excellente analyse. Je recommande cet article à tous mes patients.
                    </div>
                </div>
                
                <div class="comment-item">
                    <div class="comment-header">
                        <span class="comment-author">Marie D.</span>
                        <span class="comment-date">Il y a 1 semaine</span>
                    </div>
                    <div class="comment-content">
                        Très clair et bien expliqué. Hâte de lire le prochain article !
                    </div>
                </div>
            </div>
        </div>

        <!-- Articles suggérés -->
        <?php if (!empty($article_suggestions)): ?>
        <div class="suggested-articles">
            <h3 class="suggested-title"><?php echo __('similar_articles'); ?></h3>
            <div class="suggested-grid">
                <?php foreach ($article_suggestions as $suggestion): ?>
                <a href="<?php echo add_lang_param('article.php?id=' . $suggestion['id']); ?>" class="suggested-card">
                    <?php if (!empty($suggestion['image'])): ?>
                        <img src="<?php echo htmlspecialchars($suggestion['image']); ?>" class="suggested-image">
                    <?php else: ?>
                        <div class="suggested-image" style="background: var(--gradient-primary);"></div>
                    <?php endif; ?>
                    <div class="suggested-content">
                        <h4 class="suggested-card-title"><?php echo htmlspecialchars($suggestion['titre']); ?></h4>
                        <div class="suggested-meta">
                            <span><?php echo htmlspecialchars($suggestion['centre_nom']); ?></span>
                            <span><?php echo date('d/m/Y', strtotime($suggestion['date_publication'])); ?></span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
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
        // Fonction pour le like
        function toggleLike(btn) {
            btn.classList.toggle('liked');
            const heart = btn.querySelector('span');
            const text = btn.innerText;
            const currentLikes = parseInt(text.match(/\d+/)[0]);
            const likeText = "<?php echo __('actions_like'); ?>";
            
            if (btn.classList.contains('liked')) {
                btn.innerHTML = '<span>❤️</span> ' + likeText + ' (' + (currentLikes + 1) + ')';
            } else {
                btn.innerHTML = '<span>❤️</span> ' + likeText + ' (' + (currentLikes - 1) + ')';
            }
        }

        // Fonction pour partager
        function shareArticle() {
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo addslashes($article['titre']); ?>',
                    text: 'Découvrez cet article sur Medeval',
                    url: window.location.href
                });
            } else {
                alert("<?php echo __('link_copied'); ?>");
                navigator.clipboard.writeText(window.location.href);
            }
        }

        // Fonction pour sauvegarder
        function saveArticle() {
            alert("<?php echo __('saved_article'); ?>");
        }

        // Fonction pour ajouter un commentaire
        function addComment(event) {
            event.preventDefault();
            alert("<?php echo __('comment_posted'); ?>");
            return false;
        }

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const main = document.querySelector('.main-content');
            main.style.opacity = '0';
            setTimeout(() => {
                main.style.transition = 'all 0.5s ease';
                main.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>