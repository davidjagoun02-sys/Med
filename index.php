<?php
// index.php - Version 2026 Ultra Moderne avec traduction et persistance langue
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
        'site_title' => 'Medeval 2026 - Révolutionnez votre santé',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_aide' => 'Aide',
        'btn_patient' => 'Patient',
        'btn_centre' => 'Centre',
        'btn_admin' => 'Admin',
        'btn_deconnexion' => 'Déconnexion',
        'hero_badge' => '⚡ Nouvelle version 2026',
        'hero_title' => 'Prenez rendez-vous <span>en un clic</span>',
        'hero_subtitle' => 'La plateforme qui révolutionne la prise de rendez-vous médicaux. Simple, rapide et intelligent.',
        'hero_btn_rdv' => '📅 Prendre rendez-vous',
        'hero_btn_centres' => '🔍 Découvrir les centres',
        'search_placeholder' => 'Spécialité, médecin ou centre de santé...',
        'search_button' => 'Rechercher',
        'stat_1_number' => '10K+',
        'stat_1_label' => 'Patients satisfaits',
        'stat_2_number' => '500+',
        'stat_2_label' => 'Centres partenaires',
        'stat_3_number' => '50K+',
        'stat_3_label' => 'Rendez-vous pris',
        'stat_4_number' => '4.8/5',
        'stat_4_label' => 'Note moyenne',
        'features_badge' => '✨ Fonctionnalités',
        'features_title' => 'Pourquoi choisir Medeval ?',
        'features_subtitle' => 'Une expérience utilisateur repensée pour votre santé',
        'feature_1_title' => 'Réservation express',
        'feature_1_desc' => 'Prenez rendez-vous en quelques secondes, 24h/24 et 7j/7, sans attente téléphonique.',
        'feature_2_title' => 'Géolocalisation',
        'feature_2_desc' => 'Trouvez les centres de santé et professionnels les plus proches de chez vous.',
        'feature_3_title' => 'Recherche intelligente',
        'feature_3_desc' => 'Filtrez par spécialité, disponibilité, mutuelle acceptée et avis des patients.',
        'feature_4_title' => 'Notifications push',
        'feature_4_desc' => 'Recevez des rappels intelligents et des confirmations en temps réel.',
        'feature_5_title' => 'Avis vérifiés',
        'feature_5_desc' => 'Consultez les retours d\'expérience authentiques des patients.',
        'feature_6_title' => 'IA intégrée',
        'feature_6_desc' => 'Notre intelligence artificielle analyse et note automatiquement les avis.',
        'how_badge' => '📋 Processus',
        'how_title' => 'Comment ça marche ?',
        'how_subtitle' => 'Trois étapes simples pour prendre rendez-vous',
        'step_1_title' => 'Recherchez',
        'step_1_desc' => 'Trouvez le professionnel ou le centre adapté à vos besoins en quelques clics.',
        'step_2_title' => 'Choisissez',
        'step_2_desc' => 'Sélectionnez un créneau disponible qui correspond à votre emploi du temps.',
        'step_3_title' => 'Confirmez',
        'step_3_desc' => 'Validez votre réservation et recevez une confirmation instantanée.',
        'testimonials_badge' => '💬 Témoignages',
        'testimonials_title' => 'Ils nous font confiance',
        'testimonials_subtitle' => 'Découvrez les retours de nos utilisateurs',
        'testimonial_1_text' => 'J\'ai pu prendre rendez-vous avec un spécialiste en moins de 2 minutes, alors que j\'avais essayé par téléphone sans succès pendant plusieurs jours. Un vrai gain de temps !',
        'testimonial_1_author' => 'Marie Laurent',
        'testimonial_1_city' => 'Paris',
        'testimonial_2_text' => 'L\'interface est intuitive et les rappels par SMS sont très pratiques. Je n\'oublie jamais mes rendez-vous maintenant. Le système de notation IA est impressionnant !',
        'testimonial_2_author' => 'Pierre Dubois',
        'testimonial_2_city' => 'Lyon',
        'testimonial_3_text' => 'En tant que personne à mobilité réduite, pouvoir vérifier l\'accessibilité des cabinets avant de prendre rendez-vous change tout. Merci Medeval pour cette attention !',
        'testimonial_3_author' => 'Sophie Martin',
        'testimonial_3_city' => 'Marseille',
        'cta_title' => 'Prêt à simplifier votre santé ?',
        'cta_subtitle' => 'Rejoignez des milliers de patients qui font déjà confiance à Medeval',
        'cta_btn_rdv' => '📅 Prendre rendez-vous',
        'cta_btn_compte' => '✨ Créer un compte',
        'footer_col1_title' => 'Medeval',
        'footer_col1_link1' => 'Accueil',
        'footer_col1_link2' => 'À propos',
        'footer_col1_link3' => 'Services',
        'footer_col1_link4' => 'Blog',
        'footer_col2_title' => 'Services',
        'footer_col2_link1' => 'Prendre rendez-vous',
        'footer_col2_link2' => 'Trouver un centre',
        'footer_col2_link3' => 'Donner un avis',
        'footer_col2_link4' => 'Inscription Centre',
        'footer_col3_title' => 'Aide',
        'footer_col3_link1' => 'Centre d\'aide',
        'footer_col3_link2' => 'FAQ',
        'footer_col3_link3' => 'Contact',
        'footer_col3_link4' => 'Mentions légales',
        'footer_col4_title' => 'Suivez-nous',
        'footer_address' => '📍 123 Avenue de la Santé<br>75001 Paris',
        'footer_copyright' => '© 2026 Medeval - Tous droits réservés | Version 2026.1.0',
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
    ],
    'en' => [
        'site_title' => 'Medeval 2026 - Revolutionize your health',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_aide' => 'Help',
        'btn_patient' => 'Patient',
        'btn_centre' => 'Center',
        'btn_admin' => 'Admin',
        'btn_deconnexion' => 'Logout',
        'hero_badge' => '⚡ New 2026 version',
        'hero_title' => 'Book an appointment <span>in one click</span>',
        'hero_subtitle' => 'The platform that revolutionizes medical appointments. Simple, fast and smart.',
        'hero_btn_rdv' => '📅 Book appointment',
        'hero_btn_centres' => '🔍 Discover centers',
        'search_placeholder' => 'Specialty, doctor or health center...',
        'search_button' => 'Search',
        'stat_1_number' => '10K+',
        'stat_1_label' => 'Satisfied patients',
        'stat_2_number' => '500+',
        'stat_2_label' => 'Partner centers',
        'stat_3_number' => '50K+',
        'stat_3_label' => 'Appointments made',
        'stat_4_number' => '4.8/5',
        'stat_4_label' => 'Average rating',
        'features_badge' => '✨ Features',
        'features_title' => 'Why choose Medeval?',
        'features_subtitle' => 'A redesigned user experience for your health',
        'feature_1_title' => 'Express booking',
        'feature_1_desc' => 'Book an appointment in seconds, 24/7, without waiting on the phone.',
        'feature_2_title' => 'Geolocation',
        'feature_2_desc' => 'Find the health centers and professionals closest to you.',
        'feature_3_title' => 'Smart search',
        'feature_3_desc' => 'Filter by specialty, availability, accepted insurance and patient reviews.',
        'feature_4_title' => 'Push notifications',
        'feature_4_desc' => 'Receive smart reminders and real-time confirmations.',
        'feature_5_title' => 'Verified reviews',
        'feature_5_desc' => 'Read authentic patient experiences.',
        'feature_6_title' => 'Integrated AI',
        'feature_6_desc' => 'Our artificial intelligence automatically analyzes and rates reviews.',
        'how_badge' => '📋 Process',
        'how_title' => 'How does it work?',
        'how_subtitle' => 'Three simple steps to book an appointment',
        'step_1_title' => 'Search',
        'step_1_desc' => 'Find the professional or center that suits your needs in a few clicks.',
        'step_2_title' => 'Choose',
        'step_2_desc' => 'Select an available slot that fits your schedule.',
        'step_3_title' => 'Confirm',
        'step_3_desc' => 'Validate your booking and receive instant confirmation.',
        'testimonials_badge' => '💬 Testimonials',
        'testimonials_title' => 'They trust us',
        'testimonials_subtitle' => 'Discover what our users say',
        'testimonial_1_text' => 'I was able to book an appointment with a specialist in less than 2 minutes, whereas I had tried by phone unsuccessfully for several days. A real time saver!',
        'testimonial_1_author' => 'Marie Laurent',
        'testimonial_1_city' => 'Paris',
        'testimonial_2_text' => 'The interface is intuitive and SMS reminders are very practical. I never miss my appointments now. The AI rating system is impressive!',
        'testimonial_2_author' => 'Pierre Dubois',
        'testimonial_2_city' => 'Lyon',
        'testimonial_3_text' => 'As a person with reduced mobility, being able to check the accessibility of practices before booking changes everything. Thank you Medeval for this attention!',
        'testimonial_3_author' => 'Sophie Martin',
        'testimonial_3_city' => 'Marseille',
        'cta_title' => 'Ready to simplify your health?',
        'cta_subtitle' => 'Join thousands of patients who already trust Medeval',
        'cta_btn_rdv' => '📅 Book appointment',
        'cta_btn_compte' => '✨ Create an account',
        'footer_col1_title' => 'Medeval',
        'footer_col1_link1' => 'Home',
        'footer_col1_link2' => 'About',
        'footer_col1_link3' => 'Services',
        'footer_col1_link4' => 'Blog',
        'footer_col2_title' => 'Services',
        'footer_col2_link1' => 'Book appointment',
        'footer_col2_link2' => 'Find a center',
        'footer_col2_link3' => 'Leave a review',
        'footer_col2_link4' => 'Center registration',
        'footer_col3_title' => 'Help',
        'footer_col3_link1' => 'Help center',
        'footer_col3_link2' => 'FAQ',
        'footer_col3_link3' => 'Contact',
        'footer_col3_link4' => 'Legal notice',
        'footer_col4_title' => 'Follow us',
        'footer_address' => '📍 123 Health Avenue<br>75001 Paris',
        'footer_copyright' => '© 2026 Medeval - All rights reserved | Version 2026.1.0',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
    ],
    'ru' => [
        'site_title' => 'Medeval 2026 - Революция в здравоохранении',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_aide' => 'Помощь',
        'btn_patient' => 'Пациент',
        'btn_centre' => 'Центр',
        'btn_admin' => 'Админ',
        'btn_deconnexion' => 'Выход',
        'hero_badge' => '⚡ Новая версия 2026',
        'hero_title' => 'Запишитесь <span>в один клик</span>',
        'hero_subtitle' => 'Платформа, которая революционизирует запись к врачу. Просто, быстро и умно.',
        'hero_btn_rdv' => '📅 Записаться',
        'hero_btn_centres' => '🔍 Найти центры',
        'search_placeholder' => 'Специализация, врач или медцентр...',
        'search_button' => 'Поиск',
        'stat_1_number' => '10K+',
        'stat_1_label' => 'Довольных пациентов',
        'stat_2_number' => '500+',
        'stat_2_label' => 'Партнерских центров',
        'stat_3_number' => '50K+',
        'stat_3_label' => 'Записей',
        'stat_4_number' => '4.8/5',
        'stat_4_label' => 'Средний рейтинг',
        'features_badge' => '✨ Возможности',
        'features_title' => 'Почему выбирают Medeval?',
        'features_subtitle' => 'Переосмысленный пользовательский опыт для вашего здоровья',
        'feature_1_title' => 'Экспресс-запись',
        'feature_1_desc' => 'Запишитесь за секунды, 24/7, без ожидания на телефоне.',
        'feature_2_title' => 'Геолокация',
        'feature_2_desc' => 'Найдите ближайшие медцентры и специалистов.',
        'feature_3_title' => 'Умный поиск',
        'feature_3_desc' => 'Фильтруйте по специальности, доступности, принимаемой страховке и отзывам.',
        'feature_4_title' => 'Push-уведомления',
        'feature_4_desc' => 'Получайте умные напоминания и подтверждения в реальном времени.',
        'feature_5_title' => 'Проверенные отзывы',
        'feature_5_desc' => 'Читайте подлинные отзывы пациентов.',
        'feature_6_title' => 'Встроенный ИИ',
        'feature_6_desc' => 'Наш искусственный интеллект автоматически анализирует и оценивает отзывы.',
        'how_badge' => '📋 Процесс',
        'how_title' => 'Как это работает?',
        'how_subtitle' => 'Три простых шага для записи',
        'step_1_title' => 'Поиск',
        'step_1_desc' => 'Найдите специалиста или центр, подходящий вам, за несколько кликов.',
        'step_2_title' => 'Выбор',
        'step_2_desc' => 'Выберите доступное время, которое подходит вам.',
        'step_3_title' => 'Подтверждение',
        'step_3_desc' => 'Подтвердите запись и получите мгновенное уведомление.',
        'testimonials_badge' => '💬 Отзывы',
        'testimonials_title' => 'Нам доверяют',
        'testimonials_subtitle' => 'Что говорят наши пользователи',
        'testimonial_1_text' => 'Я записалась к специалисту менее чем за 2 минуты, хотя несколько дней безуспешно пыталась дозвониться. Настоящая экономия времени!',
        'testimonial_1_author' => 'Мари Лоран',
        'testimonial_1_city' => 'Париж',
        'testimonial_2_text' => 'Интерфейс интуитивный, а SMS-напоминания очень удобны. Теперь я никогда не пропускаю прием. Система оценки ИИ впечатляет!',
        'testimonial_2_author' => 'Пьер Дюбуа',
        'testimonial_2_city' => 'Лион',
        'testimonial_3_text' => 'Как человек с ограниченной подвижностью, возможность проверить доступность кабинетов перед записью меняет всё. Спасибо Medeval за внимание!',
        'testimonial_3_author' => 'Софи Мартен',
        'testimonial_3_city' => 'Марсель',
        'cta_title' => 'Готовы упростить заботу о здоровье?',
        'cta_subtitle' => 'Присоединяйтесь к тысячам пациентов, которые уже доверяют Medeval',
        'cta_btn_rdv' => '📅 Записаться',
        'cta_btn_compte' => '✨ Создать аккаунт',
        'footer_col1_title' => 'Medeval',
        'footer_col1_link1' => 'Главная',
        'footer_col1_link2' => 'О нас',
        'footer_col1_link3' => 'Услуги',
        'footer_col1_link4' => 'Блог',
        'footer_col2_title' => 'Услуги',
        'footer_col2_link1' => 'Записаться',
        'footer_col2_link2' => 'Найти центр',
        'footer_col2_link3' => 'Оставить отзыв',
        'footer_col2_link4' => 'Регистрация центра',
        'footer_col3_title' => 'Помощь',
        'footer_col3_link1' => 'Центр помощи',
        'footer_col3_link2' => 'Часто задаваемые вопросы',
        'footer_col3_link3' => 'Контакты',
        'footer_col3_link4' => 'Правовая информация',
        'footer_col4_title' => 'Подписывайтесь',
        'footer_address' => '📍 123 Авеню де ла Санте<br>75001 Париж',
        'footer_copyright' => '© 2026 Medeval - Все права защищены | Версия 2026.1.0',
        'lang_fr' => 'Французский',
        'lang_en' => 'Английский',
        'lang_ru' => 'Русский',
    ],
];

// Fonction de traduction
function __($key) {
    global $traductions, $langue;
    return $traductions[$langue][$key] ?? $traductions['fr'][$key] ?? $key;
}

// ==================== FONCTION POUR AJOUTER LE PARAMÈTRE LANG ====================
function add_lang_param($url) {
    global $langue, $langue_par_defaut;
    // On vérifie si l'URL contient déjà un paramètre
    $separator = (strpos($url, '?') === false) ? '?' : '&';
    // On évite de dupliquer le paramètre lang
    if (strpos($url, 'lang=') !== false) {
        // Remplacer la valeur existante
        return preg_replace('/([?&])lang=[^&]*/', '$1lang=' . $langue, $url);
    } else {
        return $url . $separator . 'lang=' . $langue;
    }
}

// Vérifier si l'utilisateur est connecté
$utilisateur_connecte = false;
$utilisateur_nom = null;

if (isset($_SESSION['utilisateur_id'])) {
    $utilisateur_connecte = true;
    $utilisateur_nom = $_SESSION['utilisateur_nom'];
}

// Vérifier si un centre est connecté
$centre_connecte = false;
$centre_nom = null;

if (isset($_SESSION['centre_logged_in'])) {
    $centre_connecte = true;
    $centre_nom = $_SESSION['centre_nom'];
}

// Traitement de la déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('site_title'); ?></title>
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
            --shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            --shadow-outline: 0 0 0 3px rgba(124, 58, 237, 0.5);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
            --gradient-light: linear-gradient(135deg, var(--light) 0%, var(--lighter) 100%);
            --gradient-glass: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.95) 100%);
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

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--lighter);
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ===== ANIMATIONS 2026 ===== */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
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

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: var(--gradient-glass);
            backdrop-filter: var(--blur);
            border: 1px solid var(--glass-border);
            animation: float 15s infinite ease-in-out;
        }

        .bg-circle:nth-child(1) {
            width: 500px;
            height: 500px;
            top: -200px;
            left: -200px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            animation-delay: 0s;
        }

        .bg-circle:nth-child(2) {
            width: 600px;
            height: 600px;
            bottom: -300px;
            right: -300px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, rgba(124, 58, 237, 0.05) 100%);
            animation-delay: 3s;
        }

        .bg-circle:nth-child(3) {
            width: 300px;
            height: 300px;
            top: 50%;
            left: 20%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, rgba(124, 58, 237, 0.05) 100%);
            animation-delay: 6s;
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
            max-width: 1600px;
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
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            transform: rotate(-5deg);
            transition: var(--transition-bounce);
            box-shadow: var(--shadow-lg);
            animation: pulse 3s infinite;
        }

        .logo:hover .logo-icon {
            transform: rotate(0deg) scale(1.1);
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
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
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .nav-link.active {
            color: white;
            background: var(--gradient-primary);
            box-shadow: var(--shadow-md);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius-full);
            background: var(--gradient-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition-bounce);
        }

        .user-avatar:hover {
            transform: scale(1.1) rotate(5deg);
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

        /* ===== BOUTONS 2026 ===== */
        .btn {
            padding: 0.8rem 1.8rem;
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

        .btn-accent {
            background: var(--gradient-accent);
            color: white;
        }

        .btn-outline-light {
            background: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--primary);
        }

        /* ===== HERO SECTION 2026 ===== */
        .hero {
            position: relative;
            padding: 6rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><circle cx="50" cy="50" r="40"/></svg>') repeat;
            animation: rotate 60s linear infinite;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
            color: white;
            animation: slideUp 1s ease;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: var(--blur);
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-title span {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-full);
            padding: 0.5rem;
            display: flex;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: var(--shadow-xl);
        }

        .search-container input {
            flex: 1;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-size: 1rem;
            outline: none;
            background: transparent;
            color: white;
        }

        .search-container input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-container button {
            background: var(--gradient-accent);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
        }

        .search-container button:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }

        /* ===== STATS SECTION 2026 ===== */
        .stats-section {
            padding: 5rem 2rem;
            background: var(--lighter);
            position: relative;
        }

        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-md);
            transition: var(--transition-bounce);
            animation: slideUp 0.6s ease;
            animation-fill-mode: both;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-2xl);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* ===== FEATURES SECTION 2026 ===== */
        .features-section {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }

        .section-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 4rem;
        }

        .section-badge {
            display: inline-block;
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--gray-600);
            font-size: 1.2rem;
        }

        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            padding: 2.5rem 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-md);
            transition: var(--transition-bounce);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-2xl);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
            box-shadow: var(--shadow-lg);
            animation: float 3s infinite;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--gray-600);
        }

        /* ===== HOW IT WORKS 2026 ===== */
        .how-it-works {
            padding: 5rem 2rem;
            background: var(--lighter);
        }

        .steps-container {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            position: relative;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .steps-container::before {
            content: '';
            position: absolute;
            top: 50px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: var(--gradient-primary);
            transform: translateY(-50%);
            z-index: 1;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 200px;
            padding: 0 1rem;
            animation: slideUp 0.6s ease;
            animation-fill-mode: both;
        }

        .step:nth-child(1) { animation-delay: 0.1s; }
        .step:nth-child(2) { animation-delay: 0.3s; }
        .step:nth-child(3) { animation-delay: 0.5s; }

        .step-number {
            width: 100px;
            height: 100px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2.5rem;
            font-weight: 800;
            box-shadow: var(--shadow-xl);
            position: relative;
            animation: pulse 2s infinite;
        }

        .step h3 {
            font-size: 1.5rem;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .step p {
            color: var(--gray-600);
        }

        /* ===== TESTIMONIALS 2026 ===== */
        .testimonials-section {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }

        .testimonials-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .testimonial-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-md);
            transition: var(--transition-bounce);
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
        }

        .testimonial-quote {
            font-size: 3rem;
            color: var(--primary);
            opacity: 0.3;
            position: absolute;
            top: 1rem;
            right: 1rem;
        }

        .testimonial-text {
            font-size: 1.1rem;
            color: var(--gray-700);
            margin-bottom: 2rem;
            line-height: 1.7;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: var(--border-radius-full);
            background: var(--gradient-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .author-info h4 {
            color: var(--gray-800);
            margin-bottom: 0.2rem;
        }

        .author-info p {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .testimonial-rating {
            display: flex;
            gap: 0.2rem;
            margin-top: 0.5rem;
        }

        .star {
            color: #FBBF24;
            font-size: 1.2rem;
        }

        /* ===== CTA SECTION 2026 ===== */
        .cta-section {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><circle cx="50" cy="50" r="40"/></svg>') repeat;
            animation: rotate 40s linear infinite;
        }

        .cta-content {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            color: white;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .cta-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ===== FOOTER 2026 ===== */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 4rem 2rem 2rem;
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
            letter-spacing: 1px;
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
            transform: translateX(5px);
            display: inline-block;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius-full);
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition-bounce);
        }

        .social-icon:hover {
            background: var(--gradient-primary);
            transform: translateY(-5px) scale(1.1);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            text-align: center;
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        /* ===== ANIMATIONS ===== */
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        /* ===== MEDIA QUERIES ===== */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .user-menu {
                flex-direction: column;
                width: 100%;
            }

            .lang-switcher {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
                justify-content: center;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .hero-cta {
                flex-direction: column;
                align-items: stretch;
            }

            .search-container {
                flex-direction: column;
                border-radius: var(--border-radius-lg);
            }

            .search-container input,
            .search-container button {
                border-radius: var(--border-radius-lg);
            }

            .steps-container {
                flex-direction: column;
                gap: 2rem;
            }

            .steps-container::before {
                display: none;
            }

            .step {
                padding: 0;
            }

            .section-title {
                font-size: 2rem;
            }

            .cta-title {
                font-size: 2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-social {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Background animé -->
    <div class="bg-animation">
        <div class="bg-circle"></div>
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
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link active"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service.php'); ?>" class="nav-link"><?php echo __('nav_services'); ?></a>
                <a href="<?php echo add_lang_param('help.php'); ?>" class="nav-link"><?php echo __('nav_aide'); ?></a>
                
                <?php if ($utilisateur_connecte): ?>
                    <div class="user-menu">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($utilisateur_nom, 0, 1)); ?>
                        </div>
                        <span style="color: var(--gray-600);"><?php echo $utilisateur_nom; ?></span>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-accent" style="padding: 0.5rem 1.2rem;"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php elseif ($centre_connecte): ?>
                    <div class="user-menu">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($centre_nom, 0, 1)); ?>
                        </div>
                        <span style="color: var(--gray-600);"><?php echo $centre_nom; ?></span>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-accent" style="padding: 0.5rem 1.2rem;"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php else: ?>
                    <div class="user-menu">
                        <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_patient'); ?></a>
                        <a href="<?php echo add_lang_param('con_sante.php'); ?>" class="btn btn-secondary"><?php echo __('btn_centre'); ?></a>
                        <a href="<?php echo add_lang_param('admin_con.php'); ?>" class="btn btn-primary"><?php echo __('btn_admin'); ?></a>
                    </div>
                <?php endif; ?>

                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section 2026 -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <?php echo __('hero_badge'); ?>
            </div>
            <h1 class="hero-title">
                <?php echo __('hero_title'); ?>
            </h1>
            <p class="hero-subtitle">
                <?php echo __('hero_subtitle'); ?>
            </p>
            
            <div class="hero-cta">
                <a href="<?php echo add_lang_param('service.php#rendezvous'); ?>" class="btn btn-primary">
                    <?php echo __('hero_btn_rdv'); ?>
                </a>
                <a href="<?php echo add_lang_param('service.php#centres'); ?>" class="btn btn-outline-light">
                    <?php echo __('hero_btn_centres'); ?>
                </a>
            </div>
            
            <div class="search-container">
                <input type="text" placeholder="<?php echo __('search_placeholder'); ?>">
                <button><?php echo __('search_button'); ?></button>
            </div>
        </div>
    </section>

    <!-- Stats Section 2026 -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo __('stat_1_number'); ?></div>
                <div class="stat-label"><?php echo __('stat_1_label'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo __('stat_2_number'); ?></div>
                <div class="stat-label"><?php echo __('stat_2_label'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo __('stat_3_number'); ?></div>
                <div class="stat-label"><?php echo __('stat_3_label'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo __('stat_4_number'); ?></div>
                <div class="stat-label"><?php echo __('stat_4_label'); ?></div>
            </div>
        </div>
    </section>

    <!-- Features Section 2026 -->
    <section class="features-section">
        <div class="section-header">
            <div class="section-badge"><?php echo __('features_badge'); ?></div>
            <h2 class="section-title"><?php echo __('features_title'); ?></h2>
            <p class="section-subtitle"><?php echo __('features_subtitle'); ?></p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3><?php echo __('feature_1_title'); ?></h3>
                <p><?php echo __('feature_1_desc'); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📍</div>
                <h3><?php echo __('feature_2_title'); ?></h3>
                <p><?php echo __('feature_2_desc'); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3><?php echo __('feature_3_title'); ?></h3>
                <p><?php echo __('feature_3_desc'); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3><?php echo __('feature_4_title'); ?></h3>
                <p><?php echo __('feature_4_desc'); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⭐</div>
                <h3><?php echo __('feature_5_title'); ?></h3>
                <p><?php echo __('feature_5_desc'); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🤖</div>
                <h3><?php echo __('feature_6_title'); ?></h3>
                <p><?php echo __('feature_6_desc'); ?></p>
            </div>
        </div>
    </section>

    <!-- How It Works 2026 -->
    <section class="how-it-works">
        <div class="section-header">
            <div class="section-badge"><?php echo __('how_badge'); ?></div>
            <h2 class="section-title"><?php echo __('how_title'); ?></h2>
            <p class="section-subtitle"><?php echo __('how_subtitle'); ?></p>
        </div>
        
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <h3><?php echo __('step_1_title'); ?></h3>
                <p><?php echo __('step_1_desc'); ?></p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3><?php echo __('step_2_title'); ?></h3>
                <p><?php echo __('step_2_desc'); ?></p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3><?php echo __('step_3_title'); ?></h3>
                <p><?php echo __('step_3_desc'); ?></p>
            </div>
        </div>
    </section>

    <!-- Testimonials 2026 -->
    <section class="testimonials-section">
        <div class="section-header">
            <div class="section-badge"><?php echo __('testimonials_badge'); ?></div>
            <h2 class="section-title"><?php echo __('testimonials_title'); ?></h2>
            <p class="section-subtitle"><?php echo __('testimonials_subtitle'); ?></p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <div class="testimonial-text"><?php echo __('testimonial_1_text'); ?></div>
                <div class="testimonial-author">
                    <div class="author-avatar">ML</div>
                    <div class="author-info">
                        <h4><?php echo __('testimonial_1_author'); ?></h4>
                        <p><?php echo __('testimonial_1_city'); ?></p>
                        <div class="testimonial-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <div class="testimonial-text"><?php echo __('testimonial_2_text'); ?></div>
                <div class="testimonial-author">
                    <div class="author-avatar">PD</div>
                    <div class="author-info">
                        <h4><?php echo __('testimonial_2_author'); ?></h4>
                        <p><?php echo __('testimonial_2_city'); ?></p>
                        <div class="testimonial-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <div class="testimonial-text"><?php echo __('testimonial_3_text'); ?></div>
                <div class="testimonial-author">
                    <div class="author-avatar">SM</div>
                    <div class="author-info">
                        <h4><?php echo __('testimonial_3_author'); ?></h4>
                        <p><?php echo __('testimonial_3_city'); ?></p>
                        <div class="testimonial-rating">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section 2026 -->
    <section class="cta-section">
        <div class="cta-content">
            <h2 class="cta-title"><?php echo __('cta_title'); ?></h2>
            <p class="cta-subtitle"><?php echo __('cta_subtitle'); ?></p>
            <div class="cta-buttons">
                <a href="<?php echo add_lang_param('service.php#rendezvous'); ?>" class="btn btn-primary">
                    <?php echo __('cta_btn_rdv'); ?>
                </a>
                <a href="<?php echo add_lang_param('service.php#compte'); ?>" class="btn btn-outline-light">
                    <?php echo __('cta_btn_compte'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer 2026 -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3><?php echo __('footer_col1_title'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('footer_col1_link1'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_col1_link2'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php'); ?>"><?php echo __('footer_col1_link3'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_col1_link4'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_col2_title'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('service.php#rendezvous'); ?>"><?php echo __('footer_col2_link1'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php#centres'); ?>"><?php echo __('footer_col2_link2'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php#avis'); ?>"><?php echo __('footer_col2_link3'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php#inscription'); ?>"><?php echo __('footer_col2_link4'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_col3_title'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>"><?php echo __('footer_col3_link1'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_col3_link2'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_col3_link3'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_col3_link4'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_col4_title'); ?></h3>
                <div class="footer-social">
                    <a href="#" class="social-icon">📘</a>
                    <a href="#" class="social-icon">🐦</a>
                    <a href="#" class="social-icon">📷</a>
                    <a href="#" class="social-icon">💼</a>
                </div>
                <p style="color: var(--gray-500); margin-top: 1rem;">
                    <?php echo __('footer_address'); ?>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // Animation des statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const text = stat.textContent;
                if (text.includes('K+') || text.includes('/5')) {
                    return; // Ne pas animer les nombres avec des caractères spéciaux
                }
                
                const target = parseInt(text.replace(/[^0-9]/g, ''));
                if (isNaN(target)) return;
                
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.round(current) + (text.includes('+') ? '+' : '');
                }, 30);
            });
        });

        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .testimonial-card, .step').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>