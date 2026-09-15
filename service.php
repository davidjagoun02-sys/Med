<?php
// service.php - Version 2026 avec traduction FR/EN/RU et persistance langue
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
        // Header / Navigation
        'site_title' => 'Medeval 2026 - Services',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_aide' => 'Aide',
        'btn_connexion' => 'Connexion',
        'btn_inscription' => 'Inscription',
        'btn_profil' => 'Profil',
        'btn_deconnexion' => 'Déconnexion',
        'greeting' => 'Bonjour, %s',
        'messages' => 'Messages',
        'notifications' => 'Notifications',
        'no_notifications' => 'Aucune notification',
        'mark_read' => 'Marquer comme lu',
        // Section header
        'services_title' => 'Services Medeval',
        'services_subtitle' => 'Trouvez le centre de santé qui vous correspond',
        // Top cliniques
        'top_cliniques_title' => '🏆 Top 10 Meilleures Cliniques',
        'top_clinique_avis' => 'avis',
        // Articles
        'articles_title' => 'Articles de santé',
        'search_placeholder' => 'Rechercher un article...',
        'search_button' => 'Rechercher',
        'categories_all' => 'Tous',
        'categories_conseils' => 'Conseils',
        'categories_nutrition' => 'Nutrition',
        'categories_prevention' => 'Prévention',
        'categories_actualites' => 'Actualités',
        'read_more' => 'Lire l\'article complet →',
        'views' => 'vues',
        'comments' => 'commentaires',
        // Onglets
        'tab_centres' => '🏥 Tous les Centres',
        'tab_rendezvous' => '📅 Prendre Rendez-vous',
        'tab_avis' => '⭐ Donner mon avis',
        'tab_inscriptionCentre' => '🏥 Inscription Centre',
        'tab_inscriptionPatient' => '👤 Inscription Patient',
        'tab_connexion' => '🔑 Connexion',
        // Filtres
        'filters_title' => 'Filtrer les centres de santé',
        'filter_note' => 'Note minimale',
        'filter_all_notes' => 'Toutes les notes',
        'filter_4plus' => '4 étoiles et plus',
        'filter_3plus' => '3 étoiles et plus',
        'filter_2plus' => '2 étoiles et plus',
        'filter_specialite' => 'Spécialité',
        'filter_all_specialites' => 'Toutes les spécialités',
        'btn_apply_filters' => 'Appliquer les filtres',
        'btn_reset_filters' => 'Réinitialiser',
        'empty_centres' => 'Aucun centre ne correspond aux filtres sélectionnés.',
        // Centre card
        'avis_title' => '📝 Avis vérifiés',
        'ia_badge' => 'IA',
        'no_avis' => 'Aucun avis pour le moment',
        'btn_prendre_rdv' => 'Prendre rendez-vous',
        // Formulaire RDV
        'form_rdv_title' => 'Prendre un Rendez-vous',
        'label_nom' => 'Nom complet',
        'label_email' => 'Email',
        'label_telephone' => 'Téléphone',
        'label_centre' => 'Centre de santé',
        'label_date_heure' => 'Date et heure',
        'label_motif' => 'Motif',
        'btn_confirm_rdv' => 'Confirmer le rendez-vous',
        'rdv_info_code' => 'Vous recevrez un code de confirmation par notification',
        // Formulaire avis
        'form_avis_title' => 'Donner votre avis',
        'label_select_rdv' => 'Sélectionnez un rendez-vous',
        'label_commentaire' => 'Votre commentaire',
        'btn_envoyer_avis' => 'Envoyer',
        'avis_connect_required' => 'Veuillez vous connecter pour donner votre avis.',
        // Formulaire inscription centre
        'form_centre_title' => 'Inscription Centre de Santé',
        'label_nom_centre' => 'Nom du Centre *',
        'label_specialite_centre' => 'Spécialité *',
        'label_adresse' => 'Adresse complète *',
        'label_telephone_centre' => 'Téléphone *',
        'label_email_centre' => 'Email professionnel *',
        'label_logo' => 'Logo du centre',
        'logo_help' => 'Formats acceptés: JPG, PNG, GIF. Optionnel',
        'label_mdp_centre' => 'Mot de passe *',
        'label_confirmation_mdp_centre' => 'Confirmation *',
        'btn_soumettre_centre' => 'Soumettre l\'inscription',
        'centre_validation_info' => 'Votre inscription sera validée par un administrateur avant publication.',
        // Formulaire inscription patient
        'form_patient_title' => 'Inscription Patient',
        'label_nom_patient' => 'Nom complet *',
        'label_email_patient' => 'Email *',
        'label_telephone_patient' => 'Téléphone *',
        'label_mdp_patient' => 'Mot de passe *',
        'label_confirmation_mdp_patient' => 'Confirmation *',
        'btn_creer_compte' => 'Créer mon compte',
        // Formulaire connexion
        'form_connexion_title' => 'Connexion Patient',
        'label_email_connexion' => 'Email',
        'label_mdp_connexion' => 'Mot de passe',
        'btn_se_connecter' => 'Se connecter',
        'lien_inscription' => 'Pas encore de compte ? Inscrivez-vous',
        // Footer
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Accueil',
        'footer_a_propos' => 'À propos',
        'footer_services' => 'Services',
        'footer_compte' => 'Compte',
        'footer_connexion_patient' => 'Connexion Patient',
        'footer_connexion_centre' => 'Connexion Centre',
        'footer_connexion_admin' => 'Connexion Admin',
        'footer_messagerie' => 'Messagerie',
        'footer_aide' => 'Aide',
        'footer_centre_aide' => 'Centre d\'aide',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Tous droits réservés',
        // Messages d'erreur/succès
        'msg_inscription_success' => 'Votre compte patient a été créé avec succès! Vous pouvez maintenant vous connecter.',
        'msg_inscription_error' => 'Une erreur s\'est produite. Veuillez réessayer.',
        'msg_email_exist' => 'Cette adresse email est déjà utilisée.',
        'msg_mdp_not_match' => 'Les mots de passe ne correspondent pas.',
        'msg_fields_required' => 'Tous les champs obligatoires doivent être remplis.',
        'msg_email_invalid' => 'L\'adresse email n\'est pas valide.',
        'msg_connexion_success' => 'Connexion réussie.',
        'msg_connexion_error' => 'Email ou mot de passe incorrect.',
        'msg_centre_inscription_success' => 'Votre demande d\'inscription a été envoyée! Elle sera validée par un administrateur.',
        'msg_centre_inscription_error' => 'Une erreur s\'est produite. Veuillez réessayer.',
        'msg_rdv_success' => 'Votre demande de rendez-vous a été enregistrée! Vous recevrez une notification de confirmation.',
        'msg_rdv_error' => 'Erreur lors de l\'enregistrement du rendez-vous.',
        'msg_avis_success' => 'Votre avis a été enregistré! Merci pour votre retour.',
        'msg_avis_error' => 'Erreur lors de l\'enregistrement de l\'avis.',
        'msg_pending_opinion' => 'Vous ne pouvez pas prendre un nouveau rendez-vous tant que vous n\'avez pas donné votre avis sur votre précédent rendez-vous. Merci de donner votre avis d\'abord.',
    ],
    'en' => [
        // Header / Navigation
        'site_title' => 'Medeval 2026 - Services',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_aide' => 'Help',
        'btn_connexion' => 'Login',
        'btn_inscription' => 'Sign up',
        'btn_profil' => 'Profile',
        'btn_deconnexion' => 'Logout',
        'greeting' => 'Hello, %s',
        'messages' => 'Messages',
        'notifications' => 'Notifications',
        'no_notifications' => 'No notifications',
        'mark_read' => 'Mark as read',
        // Section header
        'services_title' => 'Medeval Services',
        'services_subtitle' => 'Find the health center that suits you',
        // Top cliniques
        'top_cliniques_title' => '🏆 Top 10 Best Clinics',
        'top_clinique_avis' => 'reviews',
        // Articles
        'articles_title' => 'Health Articles',
        'search_placeholder' => 'Search an article...',
        'search_button' => 'Search',
        'categories_all' => 'All',
        'categories_conseils' => 'Tips',
        'categories_nutrition' => 'Nutrition',
        'categories_prevention' => 'Prevention',
        'categories_actualites' => 'News',
        'read_more' => 'Read full article →',
        'views' => 'views',
        'comments' => 'comments',
        // Onglets
        'tab_centres' => '🏥 All Centers',
        'tab_rendezvous' => '📅 Book Appointment',
        'tab_avis' => '⭐ Give my opinion',
        'tab_inscriptionCentre' => '🏥 Center Registration',
        'tab_inscriptionPatient' => '👤 Patient Registration',
        'tab_connexion' => '🔑 Login',
        // Filtres
        'filters_title' => 'Filter health centers',
        'filter_note' => 'Minimum rating',
        'filter_all_notes' => 'All ratings',
        'filter_4plus' => '4 stars and above',
        'filter_3plus' => '3 stars and above',
        'filter_2plus' => '2 stars and above',
        'filter_specialite' => 'Specialty',
        'filter_all_specialites' => 'All specialties',
        'btn_apply_filters' => 'Apply filters',
        'btn_reset_filters' => 'Reset',
        'empty_centres' => 'No centers match the selected filters.',
        // Centre card
        'avis_title' => '📝 Verified reviews',
        'ia_badge' => 'AI',
        'no_avis' => 'No reviews yet',
        'btn_prendre_rdv' => 'Book appointment',
        // Formulaire RDV
        'form_rdv_title' => 'Book an Appointment',
        'label_nom' => 'Full name',
        'label_email' => 'Email',
        'label_telephone' => 'Phone',
        'label_centre' => 'Health center',
        'label_date_heure' => 'Date and time',
        'label_motif' => 'Reason',
        'btn_confirm_rdv' => 'Confirm appointment',
        'rdv_info_code' => 'You will receive a confirmation code by notification',
        // Formulaire avis
        'form_avis_title' => 'Give your opinion',
        'label_select_rdv' => 'Select an appointment',
        'label_commentaire' => 'Your comment',
        'btn_envoyer_avis' => 'Send',
        'avis_connect_required' => 'Please log in to give your opinion.',
        // Formulaire inscription centre
        'form_centre_title' => 'Health Center Registration',
        'label_nom_centre' => 'Center Name *',
        'label_specialite_centre' => 'Specialty *',
        'label_adresse' => 'Full address *',
        'label_telephone_centre' => 'Phone *',
        'label_email_centre' => 'Professional email *',
        'label_logo' => 'Center logo',
        'logo_help' => 'Accepted formats: JPG, PNG, GIF. Optional',
        'label_mdp_centre' => 'Password *',
        'label_confirmation_mdp_centre' => 'Confirmation *',
        'btn_soumettre_centre' => 'Submit registration',
        'centre_validation_info' => 'Your registration will be validated by an administrator before publication.',
        // Formulaire inscription patient
        'form_patient_title' => 'Patient Registration',
        'label_nom_patient' => 'Full name *',
        'label_email_patient' => 'Email *',
        'label_telephone_patient' => 'Phone *',
        'label_mdp_patient' => 'Password *',
        'label_confirmation_mdp_patient' => 'Confirmation *',
        'btn_creer_compte' => 'Create my account',
        // Formulaire connexion
        'form_connexion_title' => 'Patient Login',
        'label_email_connexion' => 'Email',
        'label_mdp_connexion' => 'Password',
        'btn_se_connecter' => 'Login',
        'lien_inscription' => 'No account yet? Sign up',
        // Footer
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Home',
        'footer_a_propos' => 'About',
        'footer_services' => 'Services',
        'footer_compte' => 'Account',
        'footer_connexion_patient' => 'Patient Login',
        'footer_connexion_centre' => 'Center Login',
        'footer_connexion_admin' => 'Admin Login',
        'footer_messagerie' => 'Messaging',
        'footer_aide' => 'Help',
        'footer_centre_aide' => 'Help Center',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | All rights reserved',
        // Messages
        'msg_inscription_success' => 'Your patient account has been created successfully! You can now log in.',
        'msg_inscription_error' => 'An error occurred. Please try again.',
        'msg_email_exist' => 'This email address is already used.',
        'msg_mdp_not_match' => 'Passwords do not match.',
        'msg_fields_required' => 'All required fields must be filled.',
        'msg_email_invalid' => 'The email address is invalid.',
        'msg_connexion_success' => 'Login successful.',
        'msg_connexion_error' => 'Incorrect email or password.',
        'msg_centre_inscription_success' => 'Your registration request has been sent! It will be validated by an administrator.',
        'msg_centre_inscription_error' => 'An error occurred. Please try again.',
        'msg_rdv_success' => 'Your appointment request has been recorded! You will receive a confirmation notification.',
        'msg_rdv_error' => 'Error while recording the appointment.',
        'msg_avis_success' => 'Your review has been recorded! Thank you for your feedback.',
        'msg_avis_error' => 'Error while recording the review.',
        'msg_pending_opinion' => 'You cannot book a new appointment until you have given your opinion on your previous appointment. Please give your opinion first.',
    ],
    'ru' => [
        // Header / Navigation
        'site_title' => 'Medeval 2026 - Услуги',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_aide' => 'Помощь',
        'btn_connexion' => 'Войти',
        'btn_inscription' => 'Регистрация',
        'btn_profil' => 'Профиль',
        'btn_deconnexion' => 'Выход',
        'greeting' => 'Здравствуйте, %s',
        'messages' => 'Сообщения',
        'notifications' => 'Уведомления',
        'no_notifications' => 'Нет уведомлений',
        'mark_read' => 'Отметить как прочитанное',
        // Section header
        'services_title' => 'Услуги Medeval',
        'services_subtitle' => 'Найдите подходящий медицинский центр',
        // Top cliniques
        'top_cliniques_title' => '🏆 Топ-10 лучших клиник',
        'top_clinique_avis' => 'отзывов',
        // Articles
        'articles_title' => 'Статьи о здоровье',
        'search_placeholder' => 'Поиск статьи...',
        'search_button' => 'Поиск',
        'categories_all' => 'Все',
        'categories_conseils' => 'Советы',
        'categories_nutrition' => 'Питание',
        'categories_prevention' => 'Профилактика',
        'categories_actualites' => 'Новости',
        'read_more' => 'Читать полностью →',
        'views' => 'просмотров',
        'comments' => 'комментариев',
        // Onglets
        'tab_centres' => '🏥 Все центры',
        'tab_rendezvous' => '📅 Записаться',
        'tab_avis' => '⭐ Оставить отзыв',
        'tab_inscriptionCentre' => '🏥 Регистрация центра',
        'tab_inscriptionPatient' => '👤 Регистрация пациента',
        'tab_connexion' => '🔑 Вход',
        // Filtres
        'filters_title' => 'Фильтр медицинских центров',
        'filter_note' => 'Минимальный рейтинг',
        'filter_all_notes' => 'Все рейтинги',
        'filter_4plus' => '4 звезды и выше',
        'filter_3plus' => '3 звезды и выше',
        'filter_2plus' => '2 звезды и выше',
        'filter_specialite' => 'Специализация',
        'filter_all_specialites' => 'Все специализации',
        'btn_apply_filters' => 'Применить фильтры',
        'btn_reset_filters' => 'Сбросить',
        'empty_centres' => 'Нет центров, соответствующих выбранным фильтрам.',
        // Centre card
        'avis_title' => '📝 Проверенные отзывы',
        'ia_badge' => 'ИИ',
        'no_avis' => 'Пока нет отзывов',
        'btn_prendre_rdv' => 'Записаться',
        // Formulaire RDV
        'form_rdv_title' => 'Запись на прием',
        'label_nom' => 'Полное имя',
        'label_email' => 'Email',
        'label_telephone' => 'Телефон',
        'label_centre' => 'Медицинский центр',
        'label_date_heure' => 'Дата и время',
        'label_motif' => 'Причина',
        'btn_confirm_rdv' => 'Подтвердить запись',
        'rdv_info_code' => 'Вы получите код подтверждения в уведомлении',
        // Formulaire avis
        'form_avis_title' => 'Оставить отзыв',
        'label_select_rdv' => 'Выберите прием',
        'label_commentaire' => 'Ваш комментарий',
        'btn_envoyer_avis' => 'Отправить',
        'avis_connect_required' => 'Пожалуйста, войдите, чтобы оставить отзыв.',
        // Formulaire inscription centre
        'form_centre_title' => 'Регистрация медицинского центра',
        'label_nom_centre' => 'Название центра *',
        'label_specialite_centre' => 'Специализация *',
        'label_adresse' => 'Полный адрес *',
        'label_telephone_centre' => 'Телефон *',
        'label_email_centre' => 'Профессиональный email *',
        'label_logo' => 'Логотип центра',
        'logo_help' => 'Допустимые форматы: JPG, PNG, GIF. Необязательно',
        'label_mdp_centre' => 'Пароль *',
        'label_confirmation_mdp_centre' => 'Подтверждение *',
        'btn_soumettre_centre' => 'Отправить заявку',
        'centre_validation_info' => 'Ваша регистрация будет проверена администратором перед публикацией.',
        // Formulaire inscription patient
        'form_patient_title' => 'Регистрация пациента',
        'label_nom_patient' => 'Полное имя *',
        'label_email_patient' => 'Email *',
        'label_telephone_patient' => 'Телефон *',
        'label_mdp_patient' => 'Пароль *',
        'label_confirmation_mdp_patient' => 'Подтверждение *',
        'btn_creer_compte' => 'Создать аккаунт',
        // Formulaire connexion
        'form_connexion_title' => 'Вход пациента',
        'label_email_connexion' => 'Email',
        'label_mdp_connexion' => 'Пароль',
        'btn_se_connecter' => 'Войти',
        'lien_inscription' => 'Нет аккаунта? Зарегистрируйтесь',
        // Footer
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Главная',
        'footer_a_propos' => 'О нас',
        'footer_services' => 'Услуги',
        'footer_compte' => 'Аккаунт',
        'footer_connexion_patient' => 'Вход пациента',
        'footer_connexion_centre' => 'Вход центра',
        'footer_connexion_admin' => 'Вход администратора',
        'footer_messagerie' => 'Сообщения',
        'footer_aide' => 'Помощь',
        'footer_centre_aide' => 'Центр помощи',
        'footer_faq' => 'Часто задаваемые вопросы',
        'footer_contact' => 'Контакты',
        'footer_copyright' => '© 2026 Medeval - Версия 2026.1.0 | Все права защищены',
        // Messages
        'msg_inscription_success' => 'Ваш аккаунт пациента успешно создан! Теперь вы можете войти.',
        'msg_inscription_error' => 'Произошла ошибка. Пожалуйста, попробуйте снова.',
        'msg_email_exist' => 'Этот адрес электронной почты уже используется.',
        'msg_mdp_not_match' => 'Пароли не совпадают.',
        'msg_fields_required' => 'Все обязательные поля должны быть заполнены.',
        'msg_email_invalid' => 'Некорректный адрес электронной почты.',
        'msg_connexion_success' => 'Вход выполнен успешно.',
        'msg_connexion_error' => 'Неверный email или пароль.',
        'msg_centre_inscription_success' => 'Ваша заявка на регистрацию отправлена! Она будет проверена администратором.',
        'msg_centre_inscription_error' => 'Произошла ошибка. Пожалуйста, попробуйте снова.',
        'msg_rdv_success' => 'Ваша заявка на прием зарегистрирована! Вы получите уведомление с подтверждением.',
        'msg_rdv_error' => 'Ошибка при регистрации приема.',
        'msg_avis_success' => 'Ваш отзыв сохранен! Спасибо за ваш отзыв.',
        'msg_avis_error' => 'Ошибка при сохранении отзыва.',
        'msg_pending_opinion' => 'Вы не можете записаться на новый прием, пока не оставите отзыв о предыдущем приеме. Пожалуйста, сначала оставьте отзыв.',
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
    $separator = (strpos($url, '?') === false) ? '?' : '&';
    if (strpos($url, 'lang=') !== false) {
        return preg_replace('/([?&])lang=[^&]*/', '$1lang=' . $langue, $url);
    } else {
        return $url . $separator . 'lang=' . $langue;
    }
}

// --- Configuration BDD ---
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

// --- Fonctions utilitaires ---

/**
 * Récupère le nombre de messages non lus pour un utilisateur
 */
function get_non_lus_messages($conn, $user_type, $user_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM messages m 
                            JOIN conversation_participants cp ON m.conversation_id = cp.conversation_id 
                            WHERE cp.user_type = ? AND cp.user_id = ? 
                            AND m.sender_type != ? AND m.vu = 0");
    $stmt->execute([$user_type, $user_id, $user_type]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
}

/**
 * Vérifie si un patient a des rendez-vous passés sans avis
 */
function has_pending_opinion($conn, $patient_id) {
    $sql = "
        SELECT COUNT(*) as nb 
        FROM rendez_vous rv 
        LEFT JOIN avis a ON rv.id = a.rendez_vous_id 
        WHERE rv.patient_id = :patient_id 
          AND rv.date_heure < NOW() 
          AND a.id IS NULL
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['nb'] > 0;
}

/**
 * Récupère le téléphone d'un patient
 */
function get_patient_telephone($conn, $patient_id) {
    $stmt = $conn->prepare("SELECT telephone FROM patients WHERE id = ?");
    $stmt->execute([$patient_id]);
    return $stmt->fetchColumn();
}

// --- Variables de session ---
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

// ============================================
// ENDPOINT AJAX : Vérifier si le patient a un avis en attente
// ============================================
if (isset($_GET['ajax']) && $_GET['ajax'] === 'check_pending_opinion' && $utilisateur_connecte) {
    header('Content-Type: application/json');
    $has_pending = has_pending_opinion($conn, $utilisateur_id);
    echo json_encode(['has_pending' => $has_pending]);
    exit();
}

// --- Traitement des actions POST et GET ---

// Déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Marquage d'une notification comme lue (AJAX ou normal)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['marquer_lu'])) {
    $notification_id = (int)$_POST['notification_id'];
    if ($utilisateur_connecte) {
        $stmt = $conn->prepare("UPDATE notifications SET lu = TRUE WHERE id = ? AND patient_id = ?");
        $stmt->execute([$notification_id, $utilisateur_id]);
        if (isset($_POST['ajax'])) {
            echo json_encode(['success' => true]);
            exit();
        }
        header("Location: service.php");
        exit();
    }
}

// --- Inscription patient ---
$message_inscription = "";
$message_type_inscription = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inscription_patient'])) {
    $nom = trim($_POST['nom_patient']);
    $email = trim($_POST['email_patient']);
    $telephone = trim($_POST['telephone_patient']);
    $mot_de_passe = $_POST['mot_de_passe_patient'];
    $confirmation = $_POST['confirmation_mdp_patient'];

    if (empty($nom) || empty($email) || empty($telephone) || empty($mot_de_passe)) {
        $message_inscription = __('msg_fields_required');
        $message_type_inscription = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_inscription = __('msg_email_invalid');
        $message_type_inscription = "error";
    } elseif ($mot_de_passe !== $confirmation) {
        $message_inscription = __('msg_mdp_not_match');
        $message_type_inscription = "error";
    } else {
        $stmt = $conn->prepare("SELECT id FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $message_inscription = __('msg_email_exist');
            $message_type_inscription = "error";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO patients (nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nom, $email, $telephone, $hash])) {
                $message_inscription = __('msg_inscription_success');
                $message_type_inscription = "success";
            } else {
                $message_inscription = __('msg_inscription_error');
                $message_type_inscription = "error";
            }
        }
    }
}

// --- Connexion patient ---
$message_connexion = "";
$message_type_connexion = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['connexion_patient'])) {
    $email = trim($_POST['email_connexion']);
    $mot_de_passe = $_POST['mot_de_passe_connexion'];
    if (empty($email) || empty($mot_de_passe)) {
        $message_connexion = __('msg_fields_required');
        $message_type_connexion = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, nom, email, mot_de_passe FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($mot_de_passe, $row['mot_de_passe'])) {
                $_SESSION['utilisateur_id'] = $row['id'];
                $_SESSION['utilisateur_nom'] = $row['nom'];
                $_SESSION['utilisateur_email'] = $row['email'];
                header("Location: service.php");
                exit();
            } else {
                $message_connexion = __('msg_connexion_error');
                $message_type_connexion = "error";
            }
        } else {
            $message_connexion = __('msg_connexion_error');
            $message_type_connexion = "error";
        }
    }
}

// --- Inscription centre de santé ---
$message_centre = "";
$message_type_centre = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inscription_centre'])) {
    $nom = trim($_POST['nom_centre']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email_centre']);
    $specialite = trim($_POST['specialite']);
    $mot_de_passe = $_POST['mot_de_passe_centre'];
    $confirmation = $_POST['confirmation_mdp_centre'];

    // Upload logo
    $logo = "";
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $upload_dir = "uploads/logos/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES['logo']['name']);
        $target = $upload_dir . $filename;
        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif']) && move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
            $logo = $target;
        }
    }

    if (empty($nom) || empty($adresse) || empty($telephone) || empty($email) || empty($specialite) || empty($mot_de_passe)) {
        $message_centre = __('msg_fields_required');
        $message_type_centre = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_centre = __('msg_email_invalid');
        $message_type_centre = "error";
    } elseif ($mot_de_passe !== $confirmation) {
        $message_centre = __('msg_mdp_not_match');
        $message_type_centre = "error";
    } else {
        $stmt = $conn->prepare("SELECT id FROM centres_sante WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $message_centre = __('msg_email_exist');
            $message_type_centre = "error";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO centres_sante (nom, adresse, telephone, email, mot_de_passe, specialite, logo, statut) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, 'en_attente')");
            if ($stmt->execute([$nom, $adresse, $telephone, $email, $hash, $specialite, $logo])) {
                $message_centre = __('msg_centre_inscription_success');
                $message_type_centre = "success";
            } else {
                $message_centre = __('msg_centre_inscription_error');
                $message_type_centre = "error";
            }
        }
    }
}

// --- Prise de rendez-vous avec vérification des avis en attente (backend) ---
$message_rdv = "";
$message_type_rdv = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['prendre_rdv'])) {
    // Récupération des données patient
    if ($utilisateur_connecte) {
        $patient_nom = $utilisateur_nom;
        $patient_email = $utilisateur_email;
        $patient_telephone = get_patient_telephone($conn, $utilisateur_id);
    } else {
        $patient_nom = trim($_POST['patient_nom']);
        $patient_email = trim($_POST['patient_email']);
        $patient_telephone = trim($_POST['patient_telephone']);
    }
    $centre_sante_id = (int)$_POST['centre_sante'];
    $date_heure = $_POST['date_heure'];
    $motif = trim($_POST['motif']);

    if (empty($patient_nom) || empty($patient_email) || empty($patient_telephone) || empty($centre_sante_id) || empty($date_heure) || empty($motif)) {
        $message_rdv = __('msg_fields_required');
        $message_type_rdv = "error";
    } else {
        $allow_rdv = true;
        // Vérification pour les patients connectés
        if ($utilisateur_connecte && has_pending_opinion($conn, $utilisateur_id)) {
            $allow_rdv = false;
            $message_rdv = __('msg_pending_opinion');
            $message_type_rdv = "error";
        }

        if ($allow_rdv) {
            try {
                if ($utilisateur_connecte) {
                    $stmt = $conn->prepare("INSERT INTO rendez_vous (patient_id, patient_nom, patient_email, patient_telephone, centre_sante_id, date_heure, motif) 
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$utilisateur_id, $patient_nom, $patient_email, $patient_telephone, $centre_sante_id, $date_heure, $motif]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO rendez_vous (patient_nom, patient_email, patient_telephone, centre_sante_id, date_heure, motif) 
                                            VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$patient_nom, $patient_email, $patient_telephone, $centre_sante_id, $date_heure, $motif]);
                }
                $message_rdv = __('msg_rdv_success');
                $message_type_rdv = "success";
            } catch(PDOException $e) {
                $message_rdv = __('msg_rdv_error');
                $message_type_rdv = "error";
            }
        }
    }
}

// --- Donner un avis ---
$message_avis = "";
$message_type_avis = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['donner_avis'])) {
    $rendez_vous_id = (int)$_POST['rendez_vous_id'];
    $commentaire = trim($_POST['commentaire']);
    if (empty($rendez_vous_id) || empty($commentaire)) {
        $message_avis = __('msg_fields_required');
        $message_type_avis = "error";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO avis (rendez_vous_id, commentaire, statut_validation, date_creation) 
                                    VALUES (?, ?, 'en_attente', NOW())");
            $stmt->execute([$rendez_vous_id, $commentaire]);
            $message_avis = __('msg_avis_success');
            $message_type_avis = "success";
        } catch(PDOException $e) {
            $message_avis = __('msg_avis_error');
            $message_type_avis = "error";
        }
    }
}

// ==================== RÉCUPÉRATION DES DONNÉES POUR AFFICHAGE ====================

// --- Top cliniques ---
$top_cliniques = [];
try {
    $stmt = $conn->query("
        SELECT 
            cs.id, cs.nom, cs.specialite, cs.logo,
            AVG(a.note_ia) as note_moyenne,
            COUNT(a.id) as nombre_avis
        FROM centres_sante cs
        LEFT JOIN rendez_vous rv ON cs.id = rv.centre_sante_id
        LEFT JOIN avis a ON rv.id = a.rendez_vous_id AND a.statut_validation = 'valide' AND a.note_ia IS NOT NULL
        WHERE cs.statut = 'valide'
        GROUP BY cs.id
        HAVING note_moyenne >= 4 AND nombre_avis >= 1
        ORDER BY note_moyenne DESC, nombre_avis DESC
        LIMIT 10
    ");
    $top_cliniques = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// --- Articles récents approuvés ---
$articles_recents = [];
try {
    $stmt = $conn->query("
        SELECT a.*, cs.nom as centre_nom, cs.logo as centre_logo
        FROM articles_sante a 
        JOIN centres_sante cs ON a.centre_sante_id = cs.id 
        WHERE cs.statut = 'valide' AND a.statut_approbation = 'approuve'
        ORDER BY a.date_publication DESC 
        LIMIT 12
    ");
    $articles_recents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// --- Filtres ---
$filtre_note = $_GET['note'] ?? 'tous';
$filtre_specialite = $_GET['specialite'] ?? 'tous';

$specialites = [];
try {
    $stmt = $conn->query("SELECT DISTINCT specialite FROM centres_sante WHERE statut = 'valide' ORDER BY specialite");
    $specialites = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {}

// Construction requête centres filtrés
$sql_centres = "
    SELECT 
        cs.id, cs.nom, cs.adresse, cs.telephone, cs.email, cs.specialite, cs.logo,
        AVG(a.note_ia) as note_moyenne,
        COUNT(a.id) as nombre_avis
    FROM centres_sante cs
    LEFT JOIN rendez_vous rv ON cs.id = rv.centre_sante_id
    LEFT JOIN avis a ON rv.id = a.rendez_vous_id AND a.statut_validation = 'valide' AND a.note_ia IS NOT NULL
    WHERE cs.statut = 'valide'
";
$params = [];
if ($filtre_specialite != 'tous') {
    $sql_centres .= " AND cs.specialite = ?";
    $params[] = $filtre_specialite;
}
$sql_centres .= " GROUP BY cs.id";
if ($filtre_note != 'tous') {
    $sql_centres .= " HAVING note_moyenne >= ?";
    $params[] = (int)$filtre_note;
}
$sql_centres .= " ORDER BY note_moyenne DESC";

$centres_avec_avis = [];
try {
    $stmt = $conn->prepare($sql_centres);
    $stmt->execute($params);
    $centres_avec_avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// --- Avis validés par centre ---
$avis_par_centre = [];
try {
    $stmt = $conn->query("
        SELECT a.*, rv.patient_nom, rv.centre_sante_id
        FROM avis a
        JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
        WHERE a.statut_validation = 'valide' AND a.note_ia IS NOT NULL
        ORDER BY a.date_creation DESC
    ");
    $tous_avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($tous_avis as $avis) {
        $avis_par_centre[$avis['centre_sante_id']][] = $avis;
    }
} catch(PDOException $e) {}

// --- Centres pour le formulaire de RDV ---
$centres_sante = [];
try {
    $stmt = $conn->query("SELECT id, nom, logo FROM centres_sante WHERE statut = 'valide' ORDER BY nom");
    $centres_sante = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// --- Rendez-vous du patient pour l'avis ---
$mes_rendez_vous = [];
if ($utilisateur_connecte) {
    try {
        $stmt = $conn->prepare("
            SELECT rv.id, cs.nom as centre_nom, rv.date_heure,
                   (SELECT COUNT(*) FROM avis WHERE rendez_vous_id = rv.id) as a_deja_avis
            FROM rendez_vous rv
            JOIN centres_sante cs ON rv.centre_sante_id = cs.id
            WHERE rv.patient_id = ?
            ORDER BY rv.date_heure DESC
        ");
        $stmt->execute([$utilisateur_id]);
        $mes_rendez_vous = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// --- Notifications ---
$notifications = [];
$nombre_notifications_non_lues = 0;
if ($utilisateur_connecte) {
    try {
        $stmt = $conn->prepare("SELECT * FROM notifications WHERE patient_id = ? ORDER BY date_creation DESC LIMIT 20");
        $stmt->execute([$utilisateur_id]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE patient_id = ? AND lu = FALSE");
        $stmt->execute([$utilisateur_id]);
        $nombre_notifications_non_lues = $stmt->fetchColumn();
    } catch(PDOException $e) {}
}

// --- Messages non lus ---
$nombre_messages_non_lus = 0;
if ($utilisateur_connecte) {
    $nombre_messages_non_lus = get_non_lus_messages($conn, 'patient', $utilisateur_id);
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
            --gradient-primary-reverse: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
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
            background: var(--gradient-danger);
            color: white;
        }

        /* ===== BOUTON MESSAGERIE ===== */
        .btn-message {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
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
            font-size: 0.95rem;
            position: relative;
        }

        .btn-message:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .badge-message {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        /* ===== NOTIFICATIONS ===== */
        .notification-container {
            position: relative;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--gray-600);
            padding: 0.5rem;
            transition: transform 0.2s;
        }

        .notification-bell:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        .notification-count {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--danger);
            color: white;
            border-radius: var(--border-radius-full);
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            width: 320px;
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-xl);
            display: none;
            z-index: 1000;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid var(--gray-200);
        }

        .notification-dropdown.active {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-header {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
            font-weight: 600;
            color: var(--primary);
            position: sticky;
            top: 0;
            background: white;
        }

        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-100);
            transition: background 0.3s;
        }

        .notification-item:hover {
            background: var(--gray-50);
        }

        .notification-item.unread {
            background: #f0f5ff;
            border-left: 3px solid var(--primary);
        }

        .notification-code {
            background: var(--gradient-primary);
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin: 0.3rem 0;
        }

        .notification-date {
            font-size: 0.7rem;
            color: var(--gray-400);
        }

        .mark-read-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            cursor: pointer;
            margin-top: 0.3rem;
            transition: background 0.3s;
        }

        .mark-read-btn:hover {
            background: var(--primary-dark);
        }

        /* ===== MAIN CONTENT ===== */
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

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .section-header p {
            color: var(--gray-500);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== TABS ===== */
        .tabs {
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
            font-size: 1rem;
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
            transform: translateY(-2px);
        }

        .tab-btn.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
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

        /* ===== TOP CLINIQUES SECTION ===== */
        .top-cliniques-section {
            margin-bottom: 3rem;
        }

        .section-subtitle {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-subtitle span {
            background: var(--gradient-primary);
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
        }

        .top-cliniques-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
        }

        .top-clinique-card-modern {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: 1.2rem;
            padding: 1rem;
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }

        .top-clinique-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .top-clinique-card-modern:hover::before {
            opacity: 1;
        }

        .top-clinique-card-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(124, 58, 237, 0.15);
            border-color: var(--primary-light);
        }

        .top-clinique-rank {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            min-width: 40px;
            text-align: center;
            line-height: 1;
        }

        .top-clinique-logo-small {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--primary-light);
            box-shadow: 0 5px 10px rgba(124, 58, 237, 0.2);
        }

        .top-clinique-info-compact {
            flex: 1;
        }

        .top-clinique-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.2rem;
            line-height: 1.2;
        }

        .top-clinique-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .top-clinique-stars {
            color: var(--accent);
            font-size: 0.7rem;
            letter-spacing: 1px;
        }

        .top-clinique-rating-badge {
            background: var(--gradient-primary);
            color: white;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .top-clinique-specialite-tag {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .top-clinique-rdv-btn {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .top-clinique-rdv-btn:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
            transform: scale(1.1);
        }

        /* ===== ARTICLES SECTION ===== */
        .articles-page {
            margin: 3rem 0;
        }

        .articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .articles-title {
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .articles-search {
            display: flex;
            gap: 0.5rem;
            background: white;
            padding: 0.3rem;
            border-radius: 40px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
        }

        .articles-search input {
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 40px;
            width: 250px;
            font-size: 0.9rem;
        }

        .articles-search input:focus {
            outline: none;
        }

        .articles-search button {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 40px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .articles-search button:hover {
            transform: scale(1.02);
        }

        .articles-categories {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .article-category-btn {
            padding: 0.4rem 1rem;
            background: var(--glass);
            border: 1px solid var(--gray-200);
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s;
        }

        .article-category-btn:hover,
        .article-category-btn.active {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
        }

        .articles-grid-modern {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }

        .article-card-modern {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
        }

        .article-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
            border-color: var(--primary-light);
        }

        .article-image-wrapper {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .article-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .article-card-modern:hover .article-image-wrapper img {
            transform: scale(1.05);
        }

        .article-category-tag {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
            box-shadow: var(--shadow-md);
        }

        .article-content-modern {
            padding: 1.5rem;
            flex: 1;
        }

        .article-title-modern {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }

        .article-excerpt-modern {
            color: var(--gray-600);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.2rem;
        }

        .article-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .article-author {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .article-author-img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .article-author-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
        }

        .article-date-modern {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .article-stats {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .article-stat {
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        .read-more-btn-modern {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            margin-top: 1rem;
            display: block;
            text-decoration: none;
        }

        .read-more-btn-modern:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
        }

        .articles-pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }

        .pagination-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: white;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.2s;
        }

        .pagination-btn:hover,
        .pagination-btn.active {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
        }

        /* ===== FILTRES ===== */
        .filters-section {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
        }

        .filters-title {
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .filters-grid {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .filter-select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 0.95rem;
            background: white;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .filter-reset {
            background: var(--gray-100);
            color: var(--gray-600);
            padding: 0.8rem 1.5rem;
            border-radius: var(--border-radius-lg);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .filter-reset:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }

        /* ===== CENTRES GRID ===== */
        .centres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .centre-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 1.8rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-bounce);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .centre-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
            border-color: rgba(124, 58, 237, 0.2);
        }

        .centre-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: var(--gradient-primary);
            transition: height 0.3s ease;
        }

        .centre-card:hover::before {
            height: 100%;
        }

        .centre-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .centre-info-main {
            display: flex;
            gap: 1.2rem;
            align-items: center;
        }

        .centre-logo {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            object-fit: cover;
            background: #f8f9ff;
            border: 2px solid #f0f2ff;
            transition: transform 0.3s ease;
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.1);
        }

        .centre-card:hover .centre-logo {
            transform: scale(1.05);
            border-color: var(--primary);
        }

        .centre-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.3rem;
            letter-spacing: -0.02em;
        }

        .centre-specialite {
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(124, 58, 237, 0.1);
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
        }

        .centre-rating-modern {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        .centre-info {
            margin: 1rem 0 1.2rem;
            background: var(--light);
            border-radius: 20px;
            padding: 1rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.7rem;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item span:first-child {
            font-size: 1.1rem;
            min-width: 24px;
        }

        .avis-section {
            margin-top: 1rem;
            border-top: 1px solid var(--gray-200);
            padding-top: 1.2rem;
        }

        .avis-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .ia-badge {
            background: var(--gradient-primary);
            color: white;
            font-size: 0.65rem;
            padding: 0.2rem 0.7rem;
            border-radius: 30px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .avis-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            max-height: 220px;
            overflow-y: auto;
            padding-right: 0.3rem;
        }

        .avis-list::-webkit-scrollbar {
            width: 4px;
        }

        .avis-list::-webkit-scrollbar-track {
            background: var(--gray-200);
            border-radius: 10px;
        }

        .avis-list::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
        }

        .avis-item {
            background: var(--lighter);
            border-radius: 16px;
            padding: 1rem;
            border: 1px solid var(--gray-200);
            transition: all 0.2s ease;
        }

        .avis-item:hover {
            border-color: var(--primary);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.08);
        }

        .avis-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .avis-patient {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .avis-patient::before {
            content: '👤';
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .avis-note-ia {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--gray-100);
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-600);
        }

        .avis-note-ia span:first-child {
            color: var(--accent);
            font-size: 0.9rem;
        }

        .avis-confiance {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .avis-comment {
            color: var(--gray-600);
            font-size: 0.85rem;
            line-height: 1.5;
            margin-top: 0.3rem;
            padding-left: 0.5rem;
            border-left: 2px solid var(--primary);
            font-style: normal;
        }

        .btn-rdv {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1.2rem;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
        }

        .btn-rdv:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(220, 38, 38, 0.2);
        }

        .btn-rdv::before {
            content: '📅';
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .btn-rdv:hover::before {
            transform: rotate(10deg) scale(1.1);
        }

        /* ===== FORMULAIRES ===== */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-2xl);
        }

        .form-container h3 {
            font-size: 2rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 2rem;
        }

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

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state-modern {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--glass);
            border-radius: var(--border-radius-2xl);
            color: var(--gray-500);
            font-size: 1.1rem;
            box-shadow: var(--shadow-lg);
        }

        .empty-state-modern .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            animation: float 3s infinite;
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
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .footer-column {
            display: flex;
            flex-direction: column;
        }

        .footer-column h3 {
            color: var(--gray-300);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--gray-500);
            text-decoration: none;
            transition: var(--transition-normal);
            display: inline-block;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            color: var(--gray-500);
            font-size: 0.9rem;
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

            .centres-grid,
            .top-cliniques-grid,
            .articles-grid-modern {
                grid-template-columns: 1fr;
            }

            .filters-grid {
                flex-direction: column;
            }

            .tabs {
                flex-direction: column;
            }

            .tab-btn {
                width: 100%;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-links a:hover {
                transform: none;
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

    <!-- Header 2026 avec Messagerie -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service.php'); ?>" class="nav-link active"><?php echo __('nav_services'); ?></a>
                <a href="<?php echo add_lang_param('help.php'); ?>" class="nav-link"><?php echo __('nav_aide'); ?></a>
                
                <?php if ($utilisateur_connecte): ?>
                    <div class="user-info">
                        <span class="user-greeting">
                            <?php printf(__('greeting'), htmlspecialchars($utilisateur_nom)); ?>
                        </span>
                        
                        <!-- Bouton Messagerie avec badge non lus -->
                        <a href="<?php echo add_lang_param('messages/inbox.php'); ?>" class="btn-message">
                            <span>📬</span> <?php echo __('messages'); ?>
                            <?php if ($nombre_messages_non_lus > 0): ?>
                                <span class="badge-message"><?php echo $nombre_messages_non_lus; ?></span>
                            <?php endif; ?>
                        </a>
                        
                        <div class="notification-container">
                            <div class="notification-bell" id="notificationBell">
                                🔔
                                <?php if ($nombre_notifications_non_lues > 0): ?>
                                    <span class="notification-count"><?php echo $nombre_notifications_non_lues; ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="notification-dropdown" id="notificationDropdown">
                                <div class="notification-header">
                                    <?php echo __('notifications'); ?>
                                    <?php if ($nombre_notifications_non_lues > 0): ?>
                                        (<?php echo $nombre_notifications_non_lues; ?> non lues)
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (empty($notifications)): ?>
                                    <div style="padding: 2rem; text-align: center; color: var(--gray-400);">
                                        <?php echo __('no_notifications'); ?>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($notifications as $notif): ?>
                                        <div class="notification-item <?php echo !$notif['lu'] ? 'unread' : ''; ?>">
                                            <div><?php echo htmlspecialchars($notif['message']); ?></div>
                                            
                                            <?php if (preg_match('/code de rendez-vous est : ([A-Z0-9]{6})/', $notif['message'], $matches)): ?>
                                                <div class="notification-code"><?php echo $matches[1]; ?></div>
                                            <?php endif; ?>
                                            
                                            <div class="notification-date">
                                                <?php echo date('d/m/Y H:i', strtotime($notif['date_creation'])); ?>
                                            </div>
                                            
                                            <?php if (!$notif['lu']): ?>
                                                <button class="mark-read-btn" onclick="markAsRead(<?php echo $notif['id']; ?>, this)">
                                                    <?php echo __('mark_read'); ?>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <a href="<?php echo add_lang_param('profil_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_profil'); ?></a>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-danger"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php else: ?>
                    <div class="user-info">
                        <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_connexion'); ?></a>
                        <a href="#compte" class="btn btn-primary" onclick="switchToTab('compte')"><?php echo __('btn_inscription'); ?></a>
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

    <main class="main-content">
        <div class="section-header">
            <h2><?php echo __('services_title'); ?></h2>
            <p><?php echo __('services_subtitle'); ?></p>
        </div>

        <!-- Section Top Cliniques -->
        <?php if (!empty($top_cliniques)): ?>
        <div class="top-cliniques-section">
            <div class="section-subtitle">
                <span>🏆</span> <?php echo __('top_cliniques_title'); ?>
            </div>
            <div class="top-cliniques-grid">
                <?php foreach ($top_cliniques as $index => $clinique): 
                    $note = round($clinique['note_moyenne'], 1);
                    $rank = $index + 1;
                ?>
                    <div class="top-clinique-card-modern">
                        <div class="top-clinique-rank">#<?php echo $rank; ?></div>
                        
                        <?php if (!empty($clinique['logo'])): ?>
                            <img src="<?php echo htmlspecialchars($clinique['logo']); ?>" class="top-clinique-logo-small">
                        <?php else: ?>
                            <div class="top-clinique-logo-small" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem;">
                                🏥
                            </div>
                        <?php endif; ?>
                        
                        <div class="top-clinique-info-compact">
                            <h4 class="top-clinique-name"><?php echo htmlspecialchars($clinique['nom']); ?></h4>
                            <div class="top-clinique-meta">
                                <span class="top-clinique-stars">★★★★★</span>
                                <span class="top-clinique-rating-badge"><?php echo $note; ?></span>
                                <span class="top-clinique-specialite-tag"><?php echo htmlspecialchars(substr($clinique['specialite'], 0, 15)); ?></span>
                            </div>
                            <div style="font-size: 0.7rem; color: var(--gray-500);">
                                <?php echo $clinique['nombre_avis']; ?> <?php echo __('top_clinique_avis'); ?>
                            </div>
                        </div>
                        
                        <button class="top-clinique-rdv-btn" onclick="selectCentre(<?php echo $clinique['id']; ?>)">📅</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Section Articles Récents (uniquement les approuvés) -->
        <?php if (!empty($articles_recents)): ?>
        <div class="articles-page" id="articlesPage">
            <div class="articles-header">
                <h2 class="articles-title"><?php echo __('articles_title'); ?></h2>
                <div class="articles-search">
                    <input type="text" id="articleSearch" placeholder="<?php echo __('search_placeholder'); ?>">
                    <button onclick="searchArticles()"><?php echo __('search_button'); ?></button>
                </div>
            </div>
            
            <div class="articles-categories">
                <button class="article-category-btn active" onclick="filterArticles('all')"><?php echo __('categories_all'); ?></button>
                <button class="article-category-btn" onclick="filterArticles('conseils')"><?php echo __('categories_conseils'); ?></button>
                <button class="article-category-btn" onclick="filterArticles('nutrition')"><?php echo __('categories_nutrition'); ?></button>
                <button class="article-category-btn" onclick="filterArticles('prevention')"><?php echo __('categories_prevention'); ?></button>
                <button class="article-category-btn" onclick="filterArticles('actualites')"><?php echo __('categories_actualites'); ?></button>
            </div>

            <div class="articles-grid-modern" id="articlesGrid">
                <?php foreach ($articles_recents as $article): 
                    $categories = ['conseils', 'nutrition', 'prevention', 'actualites'];
                    $categorie = $categories[array_rand($categories)];
                    $vues = rand(150, 2500);
                    $commentaires = rand(0, 45);
                ?>
                    <div class="article-card-modern" data-category="<?php echo $categorie; ?>">
                        <div class="article-image-wrapper">
                            <?php if (!empty($article['image'])): ?>
                                <img src="<?php echo htmlspecialchars($article['image']); ?>" alt="Article">
                            <?php else: ?>
                                <img src="https://picsum.photos/400/200?random=<?php echo $article['id']; ?>" alt="Article">
                            <?php endif; ?>
                            <span class="article-category-tag"><?php echo ucfirst(__('categories_'.$categorie)); ?></span>
                        </div>
                        <div class="article-content-modern">
                            <h3 class="article-title-modern"><?php echo htmlspecialchars($article['titre']); ?></h3>
                            <p class="article-excerpt-modern">
                                <?php echo htmlspecialchars(substr(strip_tags($article['contenu']), 0, 100)) . '...'; ?>
                            </p>
                            
                            <div class="article-footer">
                                <div class="article-author">
                                    <?php if (!empty($article['centre_logo'])): ?>
                                        <img src="<?php echo htmlspecialchars($article['centre_logo']); ?>" class="article-author-img">
                                    <?php else: ?>
                                        <div class="article-author-img" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem;">
                                            🏥
                                        </div>
                                    <?php endif; ?>
                                    <span class="article-author-name"><?php echo htmlspecialchars($article['centre_nom']); ?></span>
                                </div>
                                <span class="article-date-modern"><?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></span>
                            </div>
                            
                            <div class="article-stats">
                                <span class="article-stat">👁️ <?php echo $vues; ?> <?php echo __('views'); ?></span>
                                <span class="article-stat">💬 <?php echo $commentaires; ?> <?php echo __('comments'); ?></span>
                            </div>
                            
                            <a href="<?php echo add_lang_param('article.php?id=' . $article['id']); ?>" class="read-more-btn-modern">
                                <?php echo __('read_more'); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="articles-pagination">
                <button class="pagination-btn active">1</button>
                <button class="pagination-btn">2</button>
                <button class="pagination-btn">3</button>
                <button class="pagination-btn">4</button>
                <button class="pagination-btn">5</button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Reste des onglets -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="centres"><?php echo __('tab_centres'); ?></button>
            <button class="tab-btn" data-tab="rendezvous"><?php echo __('tab_rendezvous'); ?></button>
            <button class="tab-btn" data-tab="avis"><?php echo __('tab_avis'); ?></button>
            <button class="tab-btn" data-tab="inscriptionCentre"><?php echo __('tab_inscriptionCentre'); ?></button>
            <?php if (!$utilisateur_connecte): ?>
                <button class="tab-btn" data-tab="inscriptionPatient"><?php echo __('tab_inscriptionPatient'); ?></button>
                <button class="tab-btn" data-tab="connexion"><?php echo __('tab_connexion'); ?></button>
            <?php endif; ?>
        </div>

        <!-- Tab Centres avec Design Moderne -->
        <div class="tab-content active" id="centres">
            <!-- Section de filtrage -->
            <div class="filters-section">
                <div class="filters-title"><?php echo __('filters_title'); ?></div>
                <form method="GET" action="<?php echo add_lang_param('service.php'); ?>" class="filters-grid">
                    <div class="filter-group">
                        <label><?php echo __('filter_note'); ?></label>
                        <select name="note" class="filter-select">
                            <option value="tous" <?php echo $filtre_note == 'tous' ? 'selected' : ''; ?>><?php echo __('filter_all_notes'); ?></option>
                            <option value="4" <?php echo $filtre_note == '4' ? 'selected' : ''; ?>><?php echo __('filter_4plus'); ?></option>
                            <option value="3" <?php echo $filtre_note == '3' ? 'selected' : ''; ?>><?php echo __('filter_3plus'); ?></option>
                            <option value="2" <?php echo $filtre_note == '2' ? 'selected' : ''; ?>><?php echo __('filter_2plus'); ?></option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label><?php echo __('filter_specialite'); ?></label>
                        <select name="specialite" class="filter-select">
                            <option value="tous" <?php echo $filtre_specialite == 'tous' ? 'selected' : ''; ?>><?php echo __('filter_all_specialites'); ?></option>
                            <?php foreach ($specialites as $spec): ?>
                                <option value="<?php echo htmlspecialchars($spec); ?>" <?php echo $filtre_specialite == $spec ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($spec); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn btn-primary"><?php echo __('btn_apply_filters'); ?></button>
                        <a href="<?php echo add_lang_param('service.php'); ?>" class="filter-reset"><?php echo __('btn_reset_filters'); ?></a>
                    </div>
                </form>
            </div>

            <!-- Liste des centres avec design moderne -->
            <?php if (empty($centres_avec_avis)): ?>
                <div class="empty-state-modern">
                    <div class="icon">🏥</div>
                    <p><?php echo __('empty_centres'); ?></p>
                </div>
            <?php else: ?>
                <div class="centres-grid">
                    <?php foreach ($centres_avec_avis as $centre): 
                        $note_moyenne = $centre['note_moyenne'] ? round($centre['note_moyenne'], 1) : 0;
                        $nombre_avis = $centre['nombre_avis'] ?: 0;
                    ?>
                        <div class="centre-card">
                            <div class="centre-header">
                                <div class="centre-info-main">
                                    <?php if (!empty($centre['logo'])): ?>
                                        <img src="<?php echo htmlspecialchars($centre['logo']); ?>" class="centre-logo" alt="Logo">
                                    <?php else: ?>
                                        <div class="centre-logo" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                            🏥
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h3 class="centre-name"><?php echo htmlspecialchars($centre['nom']); ?></h3>
                                        <span class="centre-specialite"><?php echo htmlspecialchars($centre['specialite']); ?></span>
                                    </div>
                                </div>
                                <div class="centre-rating-modern">
                                    <?php echo $note_moyenne; ?> ★
                                </div>
                            </div>

                            <div class="centre-info">
                                <div class="info-item">
                                    <span>📍</span> <?php echo htmlspecialchars($centre['adresse']); ?>
                                </div>
                                <div class="info-item">
                                    <span>📞</span> <?php echo htmlspecialchars($centre['telephone']); ?>
                                </div>
                                <div class="info-item">
                                    <span>✉️</span> <?php echo htmlspecialchars($centre['email']); ?>
                                </div>
                            </div>

                            <?php if (isset($avis_par_centre[$centre['id']]) && !empty($avis_par_centre[$centre['id']])): ?>
                                <div class="avis-section">
                                    <div class="avis-title">
                                        <span><?php echo __('avis_title'); ?></span>
                                        <span class="ia-badge"><?php echo __('ia_badge'); ?></span>
                                    </div>
                                    <div class="avis-list">
                                        <?php foreach (array_slice($avis_par_centre[$centre['id']], 0, 3) as $avis): ?>
                                            <div class="avis-item">
                                                <div class="avis-header">
                                                    <span class="avis-patient"><?php echo htmlspecialchars($avis['patient_nom']); ?></span>
                                                    <span class="avis-note-ia">
                                                        <span>★</span> <?php echo $avis['note_ia']; ?>
                                                        <?php if (!is_null($avis['confiance_ia'])): ?>
                                                            <span class="avis-confiance"><?php echo round($avis['confiance_ia'] * 100); ?>%</span>
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                                <?php if (!empty($avis['commentaire'])): ?>
                                                    <div class="avis-comment"><?php echo htmlspecialchars($avis['commentaire']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="avis-section">
                                    <div class="avis-title" style="opacity: 0.5;">
                                        <span><?php echo __('no_avis'); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <button class="btn-rdv" onclick="selectCentre(<?php echo $centre['id']; ?>)">
                                <?php echo __('btn_prendre_rdv'); ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab Rendez-vous -->
        <div class="tab-content" id="rendezvous">
            <div class="form-container">
                <h3><?php echo __('form_rdv_title'); ?></h3>
                
                <?php if (!empty($message_rdv)): ?>
                    <div class="message <?php echo $message_type_rdv; ?>">
                        <?php echo $message_rdv; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="rdvForm">
                    <input type="hidden" name="prendre_rdv" value="1">
                    
                    <?php if (!$utilisateur_connecte): ?>
                        <div class="form-group">
                            <label><?php echo __('label_nom'); ?></label>
                            <input type="text" name="patient_nom" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label><?php echo __('label_email'); ?></label>
                            <input type="email" name="patient_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label><?php echo __('label_telephone'); ?></label>
                            <input type="tel" name="patient_telephone" class="form-control" required>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label><?php echo __('label_centre'); ?></label>
                        <select name="centre_sante" id="centreSelect" class="form-control" required>
                            <option value="">Sélectionner</option>
                            <?php foreach ($centres_sante as $centre): ?>
                                <option value="<?php echo $centre['id']; ?>"><?php echo htmlspecialchars($centre['nom']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_date_heure'); ?></label>
                        <input type="datetime-local" name="date_heure" class="form-control" required 
                               min="<?php echo date('Y-m-d\TH:i'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_motif'); ?></label>
                        <textarea name="motif" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('btn_confirm_rdv'); ?></button>
                </form>
                
                <p style="text-align: center; margin-top: 1rem; color: var(--gray-500); font-size: 0.9rem;">
                    <?php echo __('rdv_info_code'); ?>
                </p>
            </div>
        </div>

        <!-- Tab Avis -->
        <div class="tab-content" id="avis">
            <div class="form-container">
                <h3><?php echo __('form_avis_title'); ?></h3>
                
                <?php if (!empty($message_avis)): ?>
                    <div class="message <?php echo $message_type_avis; ?>">
                        <?php echo $message_avis; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($utilisateur_connecte): ?>
                    <form method="POST">
                        <input type="hidden" name="donner_avis" value="1">
                        
                        <div class="form-group">
                            <label><?php echo __('label_select_rdv'); ?></label>
                            <select name="rendez_vous_id" class="form-control" required>
                                <option value="">Choisissez</option>
                                <?php foreach ($mes_rendez_vous as $rdv): ?>
                                    <option value="<?php echo $rdv['id']; ?>" <?php echo $rdv['a_deja_avis'] > 0 ? 'disabled' : ''; ?>>
                                        <?php echo htmlspecialchars($rdv['centre_nom']) . ' - ' . date('d/m/Y', strtotime($rdv['date_heure'])); ?>
                                        <?php echo $rdv['a_deja_avis'] > 0 ? ' (déjà avis)' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_commentaire'); ?></label>
                            <textarea name="commentaire" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('btn_envoyer_avis'); ?></button>
                    </form>
                <?php else: ?>
                    <p style="text-align: center; color: var(--gray-500);">
                        <?php echo __('avis_connect_required'); ?>
                    </p>
                    <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="btn btn-primary" style="display: block; text-align: center;"><?php echo __('btn_connexion'); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab Inscription Centre -->
        <div class="tab-content" id="inscriptionCentre">
            <div class="form-container">
                <h3><?php echo __('form_centre_title'); ?></h3>
                
                <?php if (!empty($message_centre)): ?>
                    <div class="message <?php echo $message_type_centre; ?>">
                        <?php echo $message_centre; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="inscription_centre" value="1">
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label><?php echo __('label_nom_centre'); ?></label>
                            <input type="text" name="nom_centre" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_specialite_centre'); ?></label>
                            <input type="text" name="specialite" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_adresse'); ?></label>
                        <textarea name="adresse" class="form-control" rows="2" required></textarea>
                    </div>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label><?php echo __('label_telephone_centre'); ?></label>
                            <input type="tel" name="telephone" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_email_centre'); ?></label>
                            <input type="email" name="email_centre" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_logo'); ?></label>
                        <input type="file" name="logo" class="form-control" accept="image/*" id="logoInput">
                        <small style="color: var(--gray-500);"><?php echo __('logo_help'); ?></small>
                        <div id="logoPreview"></div>
                    </div>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label><?php echo __('label_mdp_centre'); ?></label>
                            <input type="password" name="mot_de_passe_centre" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_confirmation_mdp_centre'); ?></label>
                            <input type="password" name="confirmation_mdp_centre" class="form-control" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('btn_soumettre_centre'); ?></button>
                </form>
                
                <p style="text-align: center; margin-top: 1rem; color: var(--gray-500); font-size: 0.9rem;">
                    <?php echo __('centre_validation_info'); ?>
                </p>
            </div>
        </div>

        <!-- Tab Inscription Patient -->
        <?php if (!$utilisateur_connecte): ?>
        <div class="tab-content" id="inscriptionPatient">
            <div class="form-container">
                <h3><?php echo __('form_patient_title'); ?></h3>
                
                <?php if (!empty($message_inscription)): ?>
                    <div class="message <?php echo $message_type_inscription; ?>">
                        <?php echo $message_inscription; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="inscription_patient" value="1">
                    
                    <div class="form-group">
                        <label><?php echo __('label_nom_patient'); ?></label>
                        <input type="text" name="nom_patient" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_email_patient'); ?></label>
                        <input type="email" name="email_patient" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_telephone_patient'); ?></label>
                        <input type="tel" name="telephone_patient" class="form-control" required>
                    </div>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label><?php echo __('label_mdp_patient'); ?></label>
                            <input type="password" name="mot_de_passe_patient" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('label_confirmation_mdp_patient'); ?></label>
                            <input type="password" name="confirmation_mdp_patient" class="form-control" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('btn_creer_compte'); ?></button>
                </form>
            </div>
        </div>

        <!-- Tab Connexion Patient -->
        <div class="tab-content" id="connexion">
            <div class="form-container">
                <h3><?php echo __('form_connexion_title'); ?></h3>
                
                <?php if (!empty($message_connexion)): ?>
                    <div class="message <?php echo $message_type_connexion; ?>">
                        <?php echo $message_connexion; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="connexion_patient" value="1">
                    
                    <div class="form-group">
                        <label><?php echo __('label_email_connexion'); ?></label>
                        <input type="email" name="email_connexion" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label><?php echo __('label_mdp_connexion'); ?></label>
                        <input type="password" name="mot_de_passe_connexion" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo __('btn_se_connecter'); ?></button>
                </form>
                
                <p style="text-align: center; margin-top: 1rem;">
                    <a href="#inscriptionPatient" onclick="switchTab('inscriptionPatient')" style="color: var(--primary);"><?php echo __('lien_inscription'); ?></a>
                </p>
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
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_a_propos'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php'); ?>"><?php echo __('footer_services'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_compte'); ?></h3>
                <ul class="footer-links">
                    <li><a href="#compte" onclick="switchTab('compte')"><?php echo __('footer_connexion_patient'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('con_sante.php'); ?>"><?php echo __('footer_connexion_centre'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('admin_con.php'); ?>"><?php echo __('footer_connexion_admin'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('messages/inbox.php'); ?>"><?php echo __('footer_messagerie'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_aide'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>"><?php echo __('footer_centre_aide'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_faq'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('#'); ?>"><?php echo __('footer_contact'); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // ============================================
        // Gestion des onglets
        // ============================================
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                btn.classList.add('active');
                document.getElementById(btn.dataset.tab).classList.add('active');
            });
        });

        function switchTab(tabId) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            const tabButton = document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
            if (tabButton) {
                tabButton.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            }
        }

        // ============================================
        // Vérification des avis en attente (AJAX)
        // ============================================
        async function checkPendingOpinion() {
            try {
                const response = await fetch('service.php?ajax=check_pending_opinion');
                const data = await response.json();
                return data.has_pending;
            } catch (error) {
                console.error('Erreur vérification avis:', error);
                return false;
            }
        }

        // ============================================
        // Désactiver l'onglet RDV si avis en attente
        // ============================================
        document.addEventListener('DOMContentLoaded', async function() {
            const isLoggedIn = <?php echo $utilisateur_connecte ? 'true' : 'false'; ?>;
            if (isLoggedIn) {
                const hasPending = await checkPendingOpinion();
                if (hasPending) {
                    const rdvTab = document.querySelector('.tab-btn[data-tab="rendezvous"]');
                    if (rdvTab) {
                        rdvTab.style.opacity = '0.5';
                        rdvTab.style.pointerEvents = 'none';
                        rdvTab.title = "<?php echo __('msg_pending_opinion'); ?>";
                    }
                    alert("<?php echo __('msg_pending_opinion'); ?>");
                }
            }
        });

        // ============================================
        // Bloquer la soumission du formulaire RDV si avis en attente
        // ============================================
        const rdvForm = document.getElementById('rdvForm');
        if (rdvForm) {
            rdvForm.addEventListener('submit', async function(e) {
                const isLoggedIn = <?php echo $utilisateur_connecte ? 'true' : 'false'; ?>;
                if (isLoggedIn) {
                    const hasPending = await checkPendingOpinion();
                    if (hasPending) {
                        e.preventDefault();
                        alert("<?php echo __('msg_pending_opinion'); ?>");
                    }
                }
            });
        }

        // ============================================
        // Redéfinir selectCentre pour vérifier avant de changer d'onglet
        // ============================================
        const originalSelectCentre = window.selectCentre;
        window.selectCentre = async function(centreId) {
            const isLoggedIn = <?php echo $utilisateur_connecte ? 'true' : 'false'; ?>;
            if (isLoggedIn) {
                const hasPending = await checkPendingOpinion();
                if (hasPending) {
                    alert("<?php echo __('msg_pending_opinion'); ?>");
                    return;
                }
            }
            // Appel à la fonction originale
            if (originalSelectCentre) {
                originalSelectCentre(centreId);
            } else {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                document.querySelector('[data-tab="rendezvous"]').classList.add('active');
                document.getElementById('rendezvous').classList.add('active');
                const select = document.getElementById('centreSelect');
                if (select) {
                    setTimeout(() => { select.value = centreId; }, 100);
                }
            }
        };

        // ============================================
        // Autres fonctions (notifications, logo, ripple, articles)
        // ============================================
        document.getElementById('notificationBell')?.addEventListener('click', function() {
            document.getElementById('notificationDropdown').classList.toggle('active');
        });

        document.addEventListener('click', function(e) {
            const container = document.querySelector('.notification-container');
            if (container && !container.contains(e.target)) {
                document.getElementById('notificationDropdown')?.classList.remove('active');
            }
        });

        function markAsRead(id, btn) {
            fetch('service.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'marquer_lu=1&notification_id=' + id + '&ajax=1'
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const item = btn.closest('.notification-item');
                    item.classList.remove('unread');
                    btn.remove();
                    
                    const count = document.querySelector('.notification-count');
                    if (count) {
                        let c = parseInt(count.textContent) - 1;
                        if (c > 0) count.textContent = c;
                        else count.remove();
                    }
                }
            });
        }

        document.getElementById('logoInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logoPreview');
                    preview.innerHTML = `<img src="${e.target.result}" style="max-width: 100px; max-height: 100px; margin-top: 0.5rem; border-radius: 10px; border: 1px solid #ddd; padding: 0.3rem;">`;
                }
                reader.readAsDataURL(file);
            }
        });

        const buttons = document.querySelectorAll('.btn, .btn-message, .btn-rdv, .top-clinique-rdv-btn');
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

        document.addEventListener('DOMContentLoaded', function() {
            const mainContent = document.querySelector('.main-content');
            mainContent.style.opacity = '0';
            setTimeout(() => {
                mainContent.style.transition = 'all 0.5s ease';
                mainContent.style.opacity = '1';
            }, 100);
        });

        function filterArticles(category) {
            document.querySelectorAll('.article-category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            const articles = document.querySelectorAll('.article-card-modern');
            articles.forEach(article => {
                if (category === 'all' || article.dataset.category === category) {
                    article.style.display = 'flex';
                } else {
                    article.style.display = 'none';
                }
            });
        }

        function searchArticles() {
            const searchTerm = document.getElementById('articleSearch').value.toLowerCase();
            const articles = document.querySelectorAll('.article-card-modern');
            
            articles.forEach(article => {
                const title = article.querySelector('.article-title-modern').textContent.toLowerCase();
                const excerpt = article.querySelector('.article-excerpt-modern').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                    article.style.display = 'flex';
                } else {
                    article.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>