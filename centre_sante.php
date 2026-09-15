<?php
// centre_sante.php - Version 2026 avec badges dynamiques et suppression AJAX des rendez-vous traités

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
        // Général
        'site_title' => 'Medeval 2026 - Espace Centre de Santé',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_aide' => 'Aide',
        'profile' => 'Profil',
        'logout' => 'Déconnexion',
        'messages' => 'Messages',
        'welcome' => 'Bienvenue',
        'centre_space' => 'Espace Centre de Santé',
        'manage_professionals' => 'Gérez vos professionnels, vos rendez-vous, publiez des articles, vérifiez vos patients et consultez vos avis',
        // Onglets
        'tab_professionals' => 'Professionnels',
        'tab_appointments' => 'Rendez-vous',
        'tab_verification' => 'Vérification',
        'tab_articles' => 'Articles',
        'tab_reviews' => 'Avis Clients',
        // Notifications (non utilisées)
        'notifications' => 'Notifications',
        'no_notifications' => 'Aucune notification',
        'mark_read' => 'Marquer comme lu',
        'new_appointment' => 'Nouvelle demande de rendez-vous de %s le %s',
        // Professionnels
        'add_professional' => 'Ajouter un Professionnel de Santé',
        'first_name' => 'Prénoms *',
        'last_name' => 'Nom *',
        'birth_date' => 'Date de naissance *',
        'years_experience' => 'Années d\'expérience *',
        'field' => 'Domaine *',
        'specialty' => 'Spécialité',
        'email' => 'Email *',
        'phone' => 'Téléphone',
        'password' => 'Mot de passe *',
        'photo' => 'Photo',
        'add_button' => 'Ajouter le Professionnel',
        'ranking_title' => '🏆 Classement des Professionnels par Notes des Patients',
        'average_global' => 'Moyenne générale',
        'excellent' => 'Excellents (≥4.5/5)',
        'total_active' => 'Total actifs',
        'rank' => 'Rang',
        'professional' => 'Professionnel',
        'note' => 'Note',
        'reviews_count' => 'Avis',
        'experience' => 'Expérience',
        'status' => 'Statut',
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'performance_by_field' => '📊 Performance par Domaine',
        'no_professionals' => 'Aucun professionnel',
        'add_first_professional' => 'Ajoutez votre premier professionnel de santé.',
        'edit_professional' => 'Modifier',
        'delete_professional' => 'Supprimer',
        'new_password' => 'Nouveau mot de passe',
        'account_active' => 'Compte actif',
        'save' => 'Enregistrer',
        'cancel' => 'Annuler',
        // Rendez-vous
        'no_appointments' => 'Aucun rendez-vous',
        'confirm' => 'Confirmé',
        'rejected' => 'Rejeté',
        'pending' => 'En attente',
        'code' => 'Code',
        'validate' => 'Valider',
        'reject' => 'Rejeter',
        'confirm_appointment' => 'Confirmer',
        'reject_appointment' => 'Rejeter',
        'reason' => 'Raison *',
        'select_professional' => '-- Sans professionnel --',
        'professional_password' => 'Mot de passe *',
        'delete_appointment' => 'Supprimer',
        'appointment_deleted' => 'Rendez-vous supprimé avec succès.',
        'cannot_delete_processed' => 'Impossible de supprimer un rendez-vous non traité. Veuillez d\'abord le valider ou le rejeter.',
        // Vérification
        'verify_patient' => 'Vérifier un Patient',
        'appointment_code' => 'Code du rendez-vous',
        'verify_button' => 'Vérifier',
        'patient_found' => '✅ Patient Trouvé',
        // Articles
        'publish_article' => 'Publier un Article',
        'title' => 'Titre *',
        'content' => 'Contenu *',
        'image' => 'Image',
        'publish_button' => 'Publier',
        'pending_articles' => 'En attente',
        'approved_articles' => 'Approuvés',
        'rejected_articles' => 'Rejetés',
        'no_articles' => 'Aucun article',
        'edit_article' => 'Modifier',
        'delete_article' => 'Supprimer',
        'new_image' => 'Nouvelle image',
        'published' => 'Publié',
        'waiting' => 'En attente',
        // Avis
        'no_reviews' => 'Aucun avis',
        'total_reviews' => 'Total avis',
        'average_rating' => 'Note moyenne',
        // Messages
        'add_success' => 'Professionnel ajouté avec succès!',
        'update_success' => 'Professionnel modifié avec succès!',
        'delete_success' => 'Professionnel supprimé avec succès!',
        'appointment_validated' => 'Rendez-vous validé avec succès! Code: ',
        'appointment_rejected' => 'Rendez-vous rejeté avec succès!',
        'patient_verified' => 'Patient trouvé avec succès!',
        'patient_not_found' => 'Code invalide ou rendez-vous non trouvé.',
        'article_submitted' => 'Article soumis avec succès! Il sera visible après validation par l\'administrateur.',
        'article_updated' => 'Article modifié avec succès! Il sera à nouveau examiné par l\'administrateur.',
        'article_deleted' => 'Article supprimé avec succès!',
        'password_incorrect' => 'Mot de passe professionnel incorrect.',
        'error' => 'Erreur',
        'fields_required' => 'Veuillez remplir tous les champs obligatoires.',
        'email_exists' => 'Un professionnel avec cet email existe déjà.',
        'cannot_delete_with_appointments' => 'Ce professionnel a des rendez-vous associés. Désactivez-le plutôt que de le supprimer.',
        'unauthorized' => 'Vous n\'êtes pas autorisé à modifier ce professionnel.',
        'cannot_edit_approved' => 'Impossible de modifier un article déjà approuvé. Contactez l\'administrateur.',
        // Footer
        'footer_about' => 'À propos',
        'footer_dashboard' => 'Tableau de bord',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'copyright' => '© 2026 Medeval - Version 2026.1.0',
        // Centre rating
        'centre_rating' => 'Note du centre',
        'no_reviews_yet' => 'Aucun avis pour le moment',
        'pending_appointments' => 'Rendez-vous en attente',
        'active_professionals' => 'Professionnels actifs',
    ],
    'en' => [
        'site_title' => 'Medeval 2026 - Health Center Space',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_aide' => 'Help',
        'profile' => 'Profile',
        'logout' => 'Logout',
        'messages' => 'Messages',
        'welcome' => 'Welcome',
        'centre_space' => 'Health Center Space',
        'manage_professionals' => 'Manage your professionals, appointments, publish articles, verify patients and view your reviews',
        'tab_professionals' => 'Professionals',
        'tab_appointments' => 'Appointments',
        'tab_verification' => 'Verification',
        'tab_articles' => 'Articles',
        'tab_reviews' => 'Client Reviews',
        'notifications' => 'Notifications',
        'no_notifications' => 'No notifications',
        'mark_read' => 'Mark as read',
        'new_appointment' => 'New appointment request from %s on %s',
        'add_professional' => 'Add a Healthcare Professional',
        'first_name' => 'First name *',
        'last_name' => 'Last name *',
        'birth_date' => 'Birth date *',
        'years_experience' => 'Years of experience *',
        'field' => 'Field *',
        'specialty' => 'Specialty',
        'email' => 'Email *',
        'phone' => 'Phone',
        'password' => 'Password *',
        'photo' => 'Photo',
        'add_button' => 'Add Professional',
        'ranking_title' => '🏆 Ranking of Professionals by Patient Ratings',
        'average_global' => 'Overall average',
        'excellent' => 'Excellent (≥4.5/5)',
        'total_active' => 'Total active',
        'rank' => 'Rank',
        'professional' => 'Professional',
        'note' => 'Rating',
        'reviews_count' => 'Reviews',
        'experience' => 'Experience',
        'status' => 'Status',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'performance_by_field' => '📊 Performance by Field',
        'no_professionals' => 'No professionals',
        'add_first_professional' => 'Add your first healthcare professional.',
        'edit_professional' => 'Edit',
        'delete_professional' => 'Delete',
        'new_password' => 'New password',
        'account_active' => 'Account active',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'no_appointments' => 'No appointments',
        'confirm' => 'Confirmed',
        'rejected' => 'Rejected',
        'pending' => 'Pending',
        'code' => 'Code',
        'validate' => 'Validate',
        'reject' => 'Reject',
        'confirm_appointment' => 'Confirm',
        'reject_appointment' => 'Reject',
        'reason' => 'Reason *',
        'select_professional' => '-- No professional --',
        'professional_password' => 'Password *',
        'delete_appointment' => 'Delete',
        'appointment_deleted' => 'Appointment deleted successfully.',
        'cannot_delete_processed' => 'Cannot delete an unprocessed appointment. Please validate or reject it first.',
        'verify_patient' => 'Verify a Patient',
        'appointment_code' => 'Appointment code',
        'verify_button' => 'Verify',
        'patient_found' => '✅ Patient Found',
        'publish_article' => 'Publish an Article',
        'title' => 'Title *',
        'content' => 'Content *',
        'image' => 'Image',
        'publish_button' => 'Publish',
        'pending_articles' => 'Pending',
        'approved_articles' => 'Approved',
        'rejected_articles' => 'Rejected',
        'no_articles' => 'No articles',
        'edit_article' => 'Edit',
        'delete_article' => 'Delete',
        'new_image' => 'New image',
        'published' => 'Published',
        'waiting' => 'Pending',
        'no_reviews' => 'No reviews',
        'total_reviews' => 'Total reviews',
        'average_rating' => 'Average rating',
        'add_success' => 'Professional added successfully!',
        'update_success' => 'Professional updated successfully!',
        'delete_success' => 'Professional deleted successfully!',
        'appointment_validated' => 'Appointment validated successfully! Code: ',
        'appointment_rejected' => 'Appointment rejected successfully!',
        'patient_verified' => 'Patient found successfully!',
        'patient_not_found' => 'Invalid code or appointment not found.',
        'article_submitted' => 'Article submitted successfully! It will be visible after administrator validation.',
        'article_updated' => 'Article updated successfully! It will be reviewed again by the administrator.',
        'article_deleted' => 'Article deleted successfully!',
        'password_incorrect' => 'Incorrect professional password.',
        'error' => 'Error',
        'fields_required' => 'Please fill in all required fields.',
        'email_exists' => 'A professional with this email already exists.',
        'cannot_delete_with_appointments' => 'This professional has associated appointments. Disable them instead of deleting.',
        'unauthorized' => 'You are not authorized to edit this professional.',
        'cannot_edit_approved' => 'Cannot edit an already approved article. Contact the administrator.',
        'footer_about' => 'About',
        'footer_dashboard' => 'Dashboard',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'copyright' => '© 2026 Medeval - Version 2026.1.0',
        'centre_rating' => 'Center rating',
        'no_reviews_yet' => 'No reviews yet',
        'pending_appointments' => 'Pending appointments',
        'active_professionals' => 'Active professionals',
    ],
    'ru' => [
        'site_title' => 'Medeval 2026 - Медицинский центр',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_aide' => 'Помощь',
        'profile' => 'Профиль',
        'logout' => 'Выход',
        'messages' => 'Сообщения',
        'welcome' => 'Добро пожаловать',
        'centre_space' => 'Медицинский центр',
        'manage_professionals' => 'Управляйте своими специалистами, записями, публикуйте статьи, проверяйте пациентов и просматривайте отзывы',
        'tab_professionals' => 'Специалисты',
        'tab_appointments' => 'Записи',
        'tab_verification' => 'Проверка',
        'tab_articles' => 'Статьи',
        'tab_reviews' => 'Отзывы клиентов',
        'notifications' => 'Уведомления',
        'no_notifications' => 'Нет уведомлений',
        'mark_read' => 'Отметить как прочитанное',
        'new_appointment' => 'Новая заявка на прием от %s на %s',
        'add_professional' => 'Добавить специалиста',
        'first_name' => 'Имя *',
        'last_name' => 'Фамилия *',
        'birth_date' => 'Дата рождения *',
        'years_experience' => 'Лет опыта *',
        'field' => 'Область *',
        'specialty' => 'Специализация',
        'email' => 'Email *',
        'phone' => 'Телефон',
        'password' => 'Пароль *',
        'photo' => 'Фото',
        'add_button' => 'Добавить специалиста',
        'ranking_title' => '🏆 Рейтинг специалистов по оценкам пациентов',
        'average_global' => 'Средняя оценка',
        'excellent' => 'Отлично (≥4.5/5)',
        'total_active' => 'Всего активных',
        'rank' => 'Место',
        'professional' => 'Специалист',
        'note' => 'Оценка',
        'reviews_count' => 'Отзывов',
        'experience' => 'Опыт',
        'status' => 'Статус',
        'active' => 'Активен',
        'inactive' => 'Неактивен',
        'performance_by_field' => '📊 Показатели по областям',
        'no_professionals' => 'Нет специалистов',
        'add_first_professional' => 'Добавьте первого специалиста.',
        'edit_professional' => 'Редактировать',
        'delete_professional' => 'Удалить',
        'new_password' => 'Новый пароль',
        'account_active' => 'Аккаунт активен',
        'save' => 'Сохранить',
        'cancel' => 'Отмена',
        'no_appointments' => 'Нет записей',
        'confirm' => 'Подтверждено',
        'rejected' => 'Отклонено',
        'pending' => 'В ожидании',
        'code' => 'Код',
        'validate' => 'Подтвердить',
        'reject' => 'Отклонить',
        'confirm_appointment' => 'Подтвердить',
        'reject_appointment' => 'Отклонить',
        'reason' => 'Причина *',
        'select_professional' => '-- Без специалиста --',
        'professional_password' => 'Пароль *',
        'delete_appointment' => 'Удалить',
        'appointment_deleted' => 'Запись успешно удалена.',
        'cannot_delete_processed' => 'Нельзя удалить необработанную запись. Сначала подтвердите или отклоните её.',
        'verify_patient' => 'Проверить пациента',
        'appointment_code' => 'Код записи',
        'verify_button' => 'Проверить',
        'patient_found' => '✅ Пациент найден',
        'publish_article' => 'Опубликовать статью',
        'title' => 'Заголовок *',
        'content' => 'Содержание *',
        'image' => 'Изображение',
        'publish_button' => 'Опубликовать',
        'pending_articles' => 'В ожидании',
        'approved_articles' => 'Одобрено',
        'rejected_articles' => 'Отклонено',
        'no_articles' => 'Нет статей',
        'edit_article' => 'Редактировать',
        'delete_article' => 'Удалить',
        'new_image' => 'Новое изображение',
        'published' => 'Опубликовано',
        'waiting' => 'В ожидании',
        'no_reviews' => 'Нет отзывов',
        'total_reviews' => 'Всего отзывов',
        'average_rating' => 'Средняя оценка',
        'add_success' => 'Специалист успешно добавлен!',
        'update_success' => 'Специалист успешно обновлен!',
        'delete_success' => 'Специалист успешно удален!',
        'appointment_validated' => 'Запись успешно подтверждена! Код: ',
        'appointment_rejected' => 'Запись успешно отклонена!',
        'patient_verified' => 'Пациент успешно найден!',
        'patient_not_found' => 'Неверный код или запись не найдена.',
        'article_submitted' => 'Статья успешно отправлена! Она будет видна после проверки администратором.',
        'article_updated' => 'Статья успешно обновлена! Она будет повторно проверена администратором.',
        'article_deleted' => 'Статья успешно удалена!',
        'password_incorrect' => 'Неверный пароль специалиста.',
        'error' => 'Ошибка',
        'fields_required' => 'Пожалуйста, заполните все обязательные поля.',
        'email_exists' => 'Специалист с таким email уже существует.',
        'cannot_delete_with_appointments' => 'У этого специалиста есть связанные записи. Отключите его, вместо удаления.',
        'unauthorized' => 'Вы не авторизованы для редактирования этого специалиста.',
        'cannot_edit_approved' => 'Нельзя редактировать уже одобренную статью. Свяжитесь с администратором.',
        'footer_about' => 'О нас',
        'footer_dashboard' => 'Панель управления',
        'footer_faq' => 'Часто задаваемые вопросы',
        'footer_contact' => 'Контакты',
        'copyright' => '© 2026 Medeval - Версия 2026.1.0',
        'centre_rating' => 'Рейтинг центра',
        'no_reviews_yet' => 'Пока нет отзывов',
        'pending_appointments' => 'Ожидающие записи',
        'active_professionals' => 'Активные специалисты',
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
    die("Erreur de connexion: " . $e->getMessage());
}

$centre_id = $_SESSION['centre_id'];

// ============================================
// CRÉATION DES TABLES (si elles n'existent pas)
// ============================================
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS professionnels_sante (
        id INT AUTO_INCREMENT PRIMARY KEY,
        centre_sante_id INT NOT NULL,
        nom VARCHAR(100) NOT NULL,
        prenoms VARCHAR(200) NOT NULL,
        date_naissance DATE NOT NULL,
        annees_experience INT NOT NULL,
        domaine VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        mot_de_passe VARCHAR(255) NOT NULL,
        photo VARCHAR(255),
        telephone VARCHAR(20),
        specialite VARCHAR(100),
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        moyenne_notes DECIMAL(3,2) DEFAULT 0.00,
        nombre_avis INT DEFAULT 0,
        classement INT DEFAULT 0,
        derniere_note DECIMAL(3,2),
        derniere_mise_a_jour_classement TIMESTAMP NULL,
        FOREIGN KEY (centre_sante_id) REFERENCES centres_sante(id) ON DELETE CASCADE
    )");
    
    $stmt = $conn->query("SHOW COLUMNS FROM rendez_vous LIKE 'professionnel_id'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE rendez_vous ADD COLUMN professionnel_id INT AFTER centre_sante_id");
        $conn->exec("ALTER TABLE rendez_vous ADD FOREIGN KEY (professionnel_id) REFERENCES professionnels_sante(id) ON DELETE SET NULL");
    }
    
    $stmt = $conn->query("SHOW COLUMNS FROM rendez_vous LIKE 'mot_de_passe_valide'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE rendez_vous ADD COLUMN mot_de_passe_valide BOOLEAN DEFAULT FALSE");
    }
    
    $stmt = $conn->query("SHOW COLUMNS FROM avis LIKE 'professionnel_id'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE avis ADD COLUMN professionnel_id INT AFTER rendez_vous_id");
        $conn->exec("ALTER TABLE avis ADD FOREIGN KEY (professionnel_id) REFERENCES professionnels_sante(id) ON DELETE CASCADE");
    }
    
    $conn->exec("CREATE TABLE IF NOT EXISTS classement_professionnels (
        id INT AUTO_INCREMENT PRIMARY KEY,
        professionnel_id INT NOT NULL,
        classement INT NOT NULL,
        moyenne_notes DECIMAL(3,2) NOT NULL,
        nombre_avis INT NOT NULL,
        date_classement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        periode VARCHAR(20) DEFAULT 'mensuel',
        FOREIGN KEY (professionnel_id) REFERENCES professionnels_sante(id) ON DELETE CASCADE
    )");
    
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_classement_notes ON professionnels_sante(moyenne_notes DESC, nombre_avis DESC)");
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_professionnel_actif ON professionnels_sante(centre_sante_id, actif)");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS notifications_centre (
        id INT AUTO_INCREMENT PRIMARY KEY,
        centre_id INT NOT NULL,
        message TEXT NOT NULL,
        type VARCHAR(50) DEFAULT 'info',
        lien VARCHAR(255) DEFAULT NULL,
        lu BOOLEAN DEFAULT FALSE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (centre_id),
        INDEX (lu)
    )");
    
    $stmt = $conn->query("SHOW COLUMNS FROM notifications_centre LIKE 'lien'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE notifications_centre ADD COLUMN lien VARCHAR(255) DEFAULT NULL AFTER type");
    }
    
    $stmt = $conn->query("SHOW COLUMNS FROM rendez_vous LIKE 'notification_envoyee'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE rendez_vous ADD COLUMN notification_envoyee BOOLEAN DEFAULT FALSE");
    }
    
} catch(PDOException $e) {
    error_log("Erreur création tables: " . $e->getMessage());
}

try {
    $stmt = $conn->query("SHOW COLUMNS FROM articles_sante LIKE 'statut_approbation'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN statut_approbation VARCHAR(20) DEFAULT 'en_attente' AFTER contenu");
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN commentaire_rejet TEXT AFTER statut_approbation");
    }
} catch(PDOException $e) {
    error_log("Erreur création colonnes: " . $e->getMessage());
}

// ============================================
// FONCTIONS DE NOTIFICATIONS (non utilisées mais gardées pour compatibilité)
// ============================================
function get_centre_notifications($conn, $centre_id, $limit = 10) {
    try {
        $stmt = $conn->prepare("SELECT * FROM notifications_centre WHERE centre_id = :centre_id ORDER BY date_creation DESC LIMIT :limit");
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function count_unread_notifications($conn, $centre_id) {
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM notifications_centre WHERE centre_id = :centre_id AND lu = FALSE");
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    } catch(PDOException $e) {
        return 0;
    }
}

function mark_notification_read($conn, $notification_id, $centre_id) {
    try {
        $stmt = $conn->prepare("UPDATE notifications_centre SET lu = TRUE WHERE id = :id AND centre_id = :centre_id");
        $stmt->bindParam(':id', $notification_id);
        $stmt->bindParam(':centre_id', $centre_id);
        return $stmt->execute();
    } catch(PDOException $e) {
        return false;
    }
}

function create_pending_appointment_notifications($conn, $centre_id) {
    $stmt = $conn->prepare("
        SELECT id, patient_nom, date_heure 
        FROM rendez_vous 
        WHERE centre_sante_id = :centre_id 
          AND valide_par_centre = FALSE 
          AND statut != 'rejete'
          AND notification_envoyee = FALSE
    ");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $pending = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($pending as $rdv) {
        $message = sprintf(__('new_appointment'), htmlspecialchars($rdv['patient_nom']), date('d/m/Y H:i', strtotime($rdv['date_heure'])));
        $lien = "service.php#rendezvous";
        
        $ins = $conn->prepare("INSERT INTO notifications_centre (centre_id, message, type, lien) VALUES (:centre_id, :message, 'appointment', :lien)");
        $ins->bindParam(':centre_id', $centre_id);
        $ins->bindParam(':message', $message);
        $ins->bindParam(':lien', $lien);
        $ins->execute();
        
        $upd = $conn->prepare("UPDATE rendez_vous SET notification_envoyee = TRUE WHERE id = :id");
        $upd->bindParam(':id', $rdv['id']);
        $upd->execute();
    }
}

create_pending_appointment_notifications($conn, $centre_id);

// ==================== AJAX SUPPRESSION RENDEZ-VOUS ====================
if (isset($_POST['ajax']) && $_POST['ajax'] === 'delete_appointment') {
    header('Content-Type: application/json');
    
    $rdv_id = (int)$_POST['rdv_id'];
    
    // Vérifier que le rendez-vous existe et appartient au centre
    $stmt = $conn->prepare("SELECT id, valide_par_centre, statut FROM rendez_vous 
                            WHERE id = :id AND centre_sante_id = :centre_id");
    $stmt->bindParam(':id', $rdv_id);
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $rdv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$rdv) {
        echo json_encode(['success' => false, 'message' => __('unauthorized')]);
        exit();
    }
    
    // On autorise la suppression seulement si le rendez-vous a déjà été traité (confirmé ou rejeté)
    if ($rdv['valide_par_centre'] == FALSE && $rdv['statut'] != 'rejete') {
        echo json_encode(['success' => false, 'message' => __('cannot_delete_processed')]);
        exit();
    }
    
    try {
        $conn->beginTransaction();
        
        // Supprimer les avis liés
        $del_avis = $conn->prepare("DELETE FROM avis WHERE rendez_vous_id = :rdv_id");
        $del_avis->bindParam(':rdv_id', $rdv_id);
        $del_avis->execute();
        
        // Supprimer le rendez-vous
        $del_rdv = $conn->prepare("DELETE FROM rendez_vous WHERE id = :id AND centre_sante_id = :centre_id");
        $del_rdv->bindParam(':id', $rdv_id);
        $del_rdv->bindParam(':centre_id', $centre_id);
        $del_rdv->execute();
        
        $conn->commit();
        
        echo json_encode(['success' => true, 'message' => __('appointment_deleted')]);
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Erreur suppression RDV $rdv_id : " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => __('error') . ' : ' . $e->getMessage()]);
    }
    exit();
}

// ==================== AJAX MODIFICATION ARTICLE ====================
if (isset($_POST['ajax']) && $_POST['ajax'] === 'edit_article') {
    header('Content-Type: application/json');
    
    $article_id = (int)$_POST['article_id'];
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image_actuelle = $_POST['image_actuelle'] ?? '';
    $nouvelle_image = $image_actuelle;
    
    $check_stmt = $conn->prepare("SELECT id, statut_approbation, image FROM articles_sante WHERE id = :id AND centre_sante_id = :centre_id");
    $check_stmt->bindParam(':id', $article_id);
    $check_stmt->bindParam(':centre_id', $centre_id);
    $check_stmt->execute();
    $article = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        echo json_encode(['success' => false, 'message' => __('unauthorized')]);
        exit();
    }
    
    if ($article['statut_approbation'] == 'approuve') {
        echo json_encode(['success' => false, 'message' => __('cannot_edit_approved')]);
        exit();
    }
    
    if (empty($titre) || empty($contenu)) {
        echo json_encode(['success' => false, 'message' => __('fields_required')]);
        exit();
    }
    
    if (isset($_FILES['image_article']) && $_FILES['image_article']['error'] == 0) {
        $upload_dir = "uploads/articles/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_name = time() . '_' . basename($_FILES['image_article']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $max_file_size = 5 * 1024 * 1024;
        
        if ($_FILES['image_article']['size'] > $max_file_size) {
            echo json_encode(['success' => false, 'message' => "Le fichier est trop volumineux. Taille maximale: 5MB."]);
            exit();
        }
        
        if (!in_array($imageFileType, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés."]);
            exit();
        }
        
        if (move_uploaded_file($_FILES['image_article']['tmp_name'], $target_file)) {
            if (!empty($article['image']) && file_exists($article['image'])) {
                unlink($article['image']);
            }
            $nouvelle_image = $target_file;
        } else {
            echo json_encode(['success' => false, 'message' => "Erreur lors du téléchargement de l'image."]);
            exit();
        }
    }
    
    try {
        $stmt = $conn->prepare("UPDATE articles_sante SET titre = :titre, contenu = :contenu, image = :image, statut_approbation = 'en_attente' WHERE id = :id AND centre_sante_id = :centre_id");
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':contenu', $contenu);
        $stmt->bindParam(':image', $nouvelle_image);
        $stmt->bindParam(':id', $article_id);
        $stmt->bindParam(':centre_id', $centre_id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => __('article_updated'),
                'article' => [
                    'id' => $article_id,
                    'titre' => $titre,
                    'contenu' => $contenu,
                    'image' => $nouvelle_image,
                    'statut_approbation' => 'en_attente',
                    'date_publication' => date('d/m/Y', strtotime($article['date_publication'] ?? 'now'))
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => __('error')]);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => __('error') . ': ' . $e->getMessage()]);
    }
    exit();
}

// ============================================
// SYSTÈME DE CLASSEMENT DES PROFESSIONNELS
// ============================================
function mettre_a_jour_moyennes_professionnels($conn, $professionnel_id = null) {
    try {
        if ($professionnel_id) {
            $sql = "UPDATE professionnels_sante p
                    SET 
                        moyenne_notes = (
                            SELECT COALESCE(AVG(a.note_ia), 0)
                            FROM avis a
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                            WHERE rv.professionnel_id = p.id
                            AND a.statut_validation = 'valide'
                        ),
                        nombre_avis = (
                            SELECT COUNT(*)
                            FROM avis a
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                            WHERE rv.professionnel_id = p.id
                            AND a.statut_validation = 'valide'
                        ),
                        derniere_note = (
                            SELECT a.note_ia
                            FROM avis a
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                            WHERE rv.professionnel_id = p.id
                            AND a.statut_validation = 'valide'
                            ORDER BY a.date_creation DESC
                            LIMIT 1
                        ),
                        derniere_mise_a_jour_classement = NOW()
                    WHERE p.id = :id";
            
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $professionnel_id);
            $stmt->execute();
        } else {
            $sql = "UPDATE professionnels_sante p
                    SET 
                        moyenne_notes = (
                            SELECT COALESCE(AVG(a.note_ia), 0)
                            FROM avis a
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                            WHERE rv.professionnel_id = p.id
                            AND a.statut_validation = 'valide'
                        ),
                        nombre_avis = (
                            SELECT COUNT(*)
                            FROM avis a
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                            WHERE rv.professionnel_id = p.id
                            AND a.statut_validation = 'valide'
                        ),
                        derniere_mise_a_jour_classement = NOW()";
            $conn->exec($sql);
        }
        return true;
    } catch(PDOException $e) {
        error_log("Erreur mise à jour moyennes: " . $e->getMessage());
        return false;
    }
}

function calculer_classement_professionnels($conn, $centre_id = null, $periode = 'global') {
    try {
        $date_debut = '';
        switch($periode) {
            case 'mensuel':
                $date_debut = date('Y-m-01');
                break;
            case 'trimestriel':
                $date_debut = date('Y-m-01', strtotime('-3 months'));
                break;
            case 'annuel':
                $date_debut = date('Y-01-01');
                break;
            default:
                $date_debut = '1970-01-01';
        }

        $sql_where = "WHERE a.statut_validation = 'valide'";
        if ($centre_id) {
            $sql_where .= " AND p.centre_sante_id = :centre_id";
        }
        if ($periode != 'global') {
            $sql_where .= " AND a.date_creation >= :date_debut";
        }

        $sql = "UPDATE professionnels_sante p
                SET 
                    moyenne_notes = (
                        SELECT COALESCE(AVG(a.note_ia), 0)
                        FROM avis a
                        JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                        WHERE rv.professionnel_id = p.id
                        AND a.statut_validation = 'valide'
                        " . ($periode != 'global' ? "AND a.date_creation >= :date_debut" : "") . "
                    ),
                    nombre_avis = (
                        SELECT COUNT(*)
                        FROM avis a
                        JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
                        WHERE rv.professionnel_id = p.id
                        AND a.statut_validation = 'valide'
                        " . ($periode != 'global' ? "AND a.date_creation >= :date_debut" : "") . "
                    )
                WHERE p.actif = 1";
        
        if ($centre_id) {
            $sql .= " AND p.centre_sante_id = :centre_id";
        }

        $stmt = $conn->prepare($sql);
        
        if ($centre_id) {
            $stmt->bindParam(':centre_id', $centre_id);
        }
        if ($periode != 'global' && isset($date_debut)) {
            $stmt->bindParam(':date_debut', $date_debut);
        }
        
        $stmt->execute();

        $conn->exec("SET @rank = 0");
        
        $sql_update_rank = "UPDATE professionnels_sante p
                           SET classement = (@rank := @rank + 1)
                           WHERE p.actif = 1
                           " . ($centre_id ? "AND p.centre_sante_id = :centre_id" : "") . "
                           ORDER BY p.moyenne_notes DESC, p.nombre_avis DESC, p.annees_experience DESC";
        
        $stmt_rank = $conn->prepare($sql_update_rank);
        if ($centre_id) {
            $stmt_rank->bindParam(':centre_id', $centre_id);
        }
        $stmt_rank->execute();

        $sql_history = "INSERT INTO classement_professionnels (professionnel_id, classement, moyenne_notes, nombre_avis, periode)
                        SELECT id, classement, moyenne_notes, nombre_avis, :periode
                        FROM professionnels_sante
                        WHERE actif = 1
                        " . ($centre_id ? "AND centre_sante_id = :centre_id" : "");
        
        $stmt_history = $conn->prepare($sql_history);
        $stmt_history->bindParam(':periode', $periode);
        if ($centre_id) {
            $stmt_history->bindParam(':centre_id', $centre_id);
        }
        $stmt_history->execute();

        return true;
    } catch(PDOException $e) {
        error_log("Erreur calcul classement: " . $e->getMessage());
        return false;
    }
}

function get_classement_professionnels($conn, $centre_id, $limite = null) {
    try {
        $sql = "SELECT 
                    p.*,
                    CASE 
                        WHEN p.classement <= 3 THEN '🏆 Top 3'
                        WHEN p.classement <= 10 THEN '⭐ Excellent'
                        WHEN p.classement <= 20 THEN '🌟 Très bon'
                        ELSE '👍 Bon'
                    END as categorie,
                    ROUND(p.moyenne_notes, 1) as note_arrondie
                FROM professionnels_sante p
                WHERE p.centre_sante_id = :centre_id 
                AND p.actif = 1
                ORDER BY p.classement ASC";
        
        if ($limite) {
            $sql .= " LIMIT :limite";
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':centre_id', $centre_id);
        if ($limite) {
            $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Erreur récupération classement: " . $e->getMessage());
        return [];
    }
}

function get_stats_classement($conn, $centre_id) {
    try {
        $stats = [];
        
        $stmt = $conn->prepare("SELECT 
                                    AVG(moyenne_notes) as moyenne_globale,
                                    COUNT(*) as total_professionnels,
                                    SUM(CASE WHEN moyenne_notes >= 4.5 THEN 1 ELSE 0 END) as excellents,
                                    SUM(CASE WHEN moyenne_notes BETWEEN 4.0 AND 4.49 THEN 1 ELSE 0 END) as tres_bons,
                                    SUM(CASE WHEN moyenne_notes BETWEEN 3.0 AND 3.99 THEN 1 ELSE 0 END) as bons,
                                    SUM(CASE WHEN moyenne_notes < 3.0 THEN 1 ELSE 0 END) as a_ameliorer
                                FROM professionnels_sante
                                WHERE centre_sante_id = :centre_id AND actif = 1");
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->execute();
        $stats['global'] = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("SELECT nom, prenoms, moyenne_notes, classement
                                FROM professionnels_sante
                                WHERE centre_sante_id = :centre_id AND actif = 1
                                ORDER BY classement ASC
                                LIMIT 5");
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->execute();
        $stats['top5'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("SELECT 
                                    domaine,
                                    COUNT(*) as nombre,
                                    AVG(moyenne_notes) as moyenne_domaine
                                FROM professionnels_sante
                                WHERE centre_sante_id = :centre_id AND actif = 1
                                GROUP BY domaine
                                ORDER BY moyenne_domaine DESC");
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->execute();
        $stats['par_domaine'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $stats;
    } catch(PDOException $e) {
        error_log("Erreur stats classement: " . $e->getMessage());
        return [];
    }
}

// Initialiser le classement
if (!isset($_SESSION['classement_initialise']) || $_SESSION['classement_initialise'] !== true) {
    calculer_classement_professionnels($conn, $centre_id, 'global');
    $_SESSION['classement_initialise'] = true;
}

$classement_professionnels = get_classement_professionnels($conn, $centre_id);
$stats_classement = get_stats_classement($conn, $centre_id);

// ============================================
// FONCTIONS DE MESSAGERIE
// ============================================
function get_non_lus_messages($conn, $user_type, $user_id) {
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM messages m 
                                JOIN conversation_participants cp ON m.conversation_id = cp.conversation_id 
                                WHERE cp.user_type = ? AND cp.user_id = ? 
                                AND m.sender_type != ? AND m.vu = 0");
        $stmt->execute([$user_type, $user_id, $user_type]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    } catch(PDOException $e) {
        return 0;
    }
}

$nombre_messages_non_lus = get_non_lus_messages($conn, 'clinique', $centre_id);

// Récupérer les avis du centre
$avis_centre = [];
try {
    $stmt = $conn->prepare("
        SELECT a.*, rv.patient_nom, rv.date_heure, rv.professionnel_id,
               CONCAT(ps.prenoms, ' ', ps.nom) as professionnel_nom
        FROM avis a 
        JOIN rendez_vous rv ON a.rendez_vous_id = rv.id 
        LEFT JOIN professionnels_sante ps ON rv.professionnel_id = ps.id
        WHERE rv.centre_sante_id = :centre_id 
        ORDER BY a.date_creation DESC
    ");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $avis_centre = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

$stats_avis = [
    'total' => count($avis_centre),
    'moyenne' => 0,
    'repartition' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0]
];

if (!empty($avis_centre)) {
    $somme_notes = 0;
    foreach ($avis_centre as $avis) {
        if (!is_null($avis['note_ia'])) {
            $note = (int)$avis['note_ia'];
            $somme_notes += $note;
            $stats_avis['repartition'][$note]++;
        }
    }
    $stats_avis['moyenne'] = $somme_notes > 0 ? round($somme_notes / count($avis_centre), 1) : 0;
}

// ==================== NOTE MOYENNE DU CENTRE ====================
$note_moyenne_centre = 0;
$total_avis_centre = 0;
try {
    $stmt = $conn->prepare("SELECT AVG(a.note_ia) as moyenne, COUNT(*) as total 
                            FROM avis a 
                            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id 
                            WHERE rv.centre_sante_id = :centre_id AND a.statut_validation = 'valide'");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $note_moyenne_centre = round($result['moyenne'] ?? 0, 1);
    $total_avis_centre = (int)$result['total'];
} catch(PDOException $e) {
    $note_moyenne_centre = 0;
    $total_avis_centre = 0;
}

// ============================================
// GESTION DES PROFESSIONNELS (CRUD)
// ============================================
$message_professionnel = "";
$message_type_professionnel = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter_professionnel'])) {
    $nom = trim($_POST['nom']);
    $prenoms = trim($_POST['prenoms']);
    $date_naissance = $_POST['date_naissance'];
    $annees_experience = intval($_POST['annees_experience']);
    $domaine = trim($_POST['domaine']);
    $email = trim($_POST['email']);
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $telephone = trim($_POST['telephone'] ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $photo = '';
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = "uploads/professionnels/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $upload_dir . $file_name;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo = $target_file;
            }
        }
    }
    
    if (empty($nom) || empty($prenoms) || empty($date_naissance) || empty($annees_experience) || empty($domaine) || empty($email) || empty($_POST['mot_de_passe'])) {
        $message_professionnel = __('fields_required');
        $message_type_professionnel = "error";
    } else {
        try {
            $check_stmt = $conn->prepare("SELECT id FROM professionnels_sante WHERE email = :email");
            $check_stmt->bindParam(':email', $email);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() > 0) {
                $message_professionnel = __('email_exists');
                $message_type_professionnel = "error";
            } else {
                $stmt = $conn->prepare("INSERT INTO professionnels_sante 
                    (centre_sante_id, nom, prenoms, date_naissance, annees_experience, domaine, email, mot_de_passe, telephone, specialite, photo) 
                    VALUES (:centre_id, :nom, :prenoms, :date_naissance, :annees_experience, :domaine, :email, :mot_de_passe, :telephone, :specialite, :photo)");
                
                $stmt->bindParam(':centre_id', $centre_id);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':prenoms', $prenoms);
                $stmt->bindParam(':date_naissance', $date_naissance);
                $stmt->bindParam(':annees_experience', $annees_experience);
                $stmt->bindParam(':domaine', $domaine);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':mot_de_passe', $mot_de_passe);
                $stmt->bindParam(':telephone', $telephone);
                $stmt->bindParam(':specialite', $specialite);
                $stmt->bindParam(':photo', $photo);
                
                if ($stmt->execute()) {
                    $message_professionnel = __('add_success');
                    $message_type_professionnel = "success";
                    calculer_classement_professionnels($conn, $centre_id, 'global');
                } else {
                    $message_professionnel = __('error');
                    $message_type_professionnel = "error";
                }
            }
        } catch(PDOException $e) {
            $message_professionnel = __('error') . ": " . $e->getMessage();
            $message_type_professionnel = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_professionnel'])) {
    $professionnel_id = $_POST['professionnel_id'];
    $nom = trim($_POST['nom']);
    $prenoms = trim($_POST['prenoms']);
    $date_naissance = $_POST['date_naissance'];
    $annees_experience = intval($_POST['annees_experience']);
    $domaine = trim($_POST['domaine']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone'] ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $actif = isset($_POST['actif']) ? 1 : 0;
    $photo = $_POST['photo_actuelle'] ?? '';
    
    $check_stmt = $conn->prepare("SELECT id FROM professionnels_sante WHERE id = :id AND centre_sante_id = :centre_id");
    $check_stmt->bindParam(':id', $professionnel_id);
    $check_stmt->bindParam(':centre_id', $centre_id);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() == 0) {
        $message_professionnel = __('unauthorized');
        $message_type_professionnel = "error";
    } else {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $upload_dir = "uploads/professionnels/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['photo']['name']);
            $target_file = $upload_dir . $file_name;
            
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
            
            if (in_array($imageFileType, $allowed_types)) {
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                    if (!empty($photo) && file_exists($photo)) {
                        unlink($photo);
                    }
                    $photo = $target_file;
                }
            }
        }
        
        $sql = "UPDATE professionnels_sante SET 
                nom = :nom, prenoms = :prenoms, date_naissance = :date_naissance, 
                annees_experience = :annees_experience, domaine = :domaine, email = :email,
                telephone = :telephone, specialite = :specialite, actif = :actif, photo = :photo";
        
        if (!empty($_POST['nouveau_mot_de_passe'])) {
            $mot_de_passe = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);
            $sql .= ", mot_de_passe = :mot_de_passe";
        }
        
        $sql .= " WHERE id = :id AND centre_sante_id = :centre_id";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenoms', $prenoms);
            $stmt->bindParam(':date_naissance', $date_naissance);
            $stmt->bindParam(':annees_experience', $annees_experience);
            $stmt->bindParam(':domaine', $domaine);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
            $stmt->bindParam(':specialite', $specialite);
            $stmt->bindParam(':actif', $actif);
            $stmt->bindParam(':photo', $photo);
            $stmt->bindParam(':id', $professionnel_id);
            $stmt->bindParam(':centre_id', $centre_id);
            
            if (!empty($_POST['nouveau_mot_de_passe'])) {
                $stmt->bindParam(':mot_de_passe', $mot_de_passe);
            }
            
            if ($stmt->execute()) {
                $message_professionnel = __('update_success');
                $message_type_professionnel = "success";
                calculer_classement_professionnels($conn, $centre_id, 'global');
            } else {
                $message_professionnel = __('error');
                $message_type_professionnel = "error";
            }
        } catch(PDOException $e) {
            $message_professionnel = __('error') . ": " . $e->getMessage();
            $message_type_professionnel = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_professionnel'])) {
    $professionnel_id = $_POST['professionnel_id'];
    
    try {
        $check_rdv = $conn->prepare("SELECT COUNT(*) as total FROM rendez_vous WHERE professionnel_id = :id");
        $check_rdv->bindParam(':id', $professionnel_id);
        $check_rdv->execute();
        $nb_rdv = $check_rdv->fetch(PDO::FETCH_ASSOC)['total'];
        
        if ($nb_rdv > 0) {
            $message_professionnel = __('cannot_delete_with_appointments');
            $message_type_professionnel = "error";
        } else {
            $photo_stmt = $conn->prepare("SELECT photo FROM professionnels_sante WHERE id = :id AND centre_sante_id = :centre_id");
            $photo_stmt->bindParam(':id', $professionnel_id);
            $photo_stmt->bindParam(':centre_id', $centre_id);
            $photo_stmt->execute();
            $professionnel = $photo_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($professionnel && !empty($professionnel['photo']) && file_exists($professionnel['photo'])) {
                unlink($professionnel['photo']);
            }
            
            $stmt = $conn->prepare("DELETE FROM professionnels_sante WHERE id = :id AND centre_sante_id = :centre_id");
            $stmt->bindParam(':id', $professionnel_id);
            $stmt->bindParam(':centre_id', $centre_id);
            
            if ($stmt->execute()) {
                $message_professionnel = __('delete_success');
                $message_type_professionnel = "success";
                calculer_classement_professionnels($conn, $centre_id, 'global');
            } else {
                $message_professionnel = __('error');
                $message_type_professionnel = "error";
            }
        }
    } catch(PDOException $e) {
        $message_professionnel = __('error') . ": " . $e->getMessage();
        $message_type_professionnel = "error";
    }
}

// Récupérer les professionnels
$professionnels = [];
try {
    $stmt = $conn->prepare("SELECT * FROM professionnels_sante WHERE centre_sante_id = :centre_id ORDER BY classement ASC, nom, prenoms");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $professionnels = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// ============================================
// TRAITEMENT DES RENDEZ-VOUS
// ============================================
$message_rdv = "";
$message_type_rdv = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['valider_rdv'])) {
    $rdv_id = $_POST['rdv_id'];
    $professionnel_id = $_POST['professionnel_id'] ?? null;
    $mot_de_passe_professionnel = $_POST['mot_de_passe_professionnel'] ?? '';
    
    $mot_de_passe_valide = false;
    $professionnel_info = null;
    
    if ($professionnel_id) {
        try {
            $stmt_prof = $conn->prepare("SELECT * FROM professionnels_sante WHERE id = :id AND centre_sante_id = :centre_id AND actif = 1");
            $stmt_prof->bindParam(':id', $professionnel_id);
            $stmt_prof->bindParam(':centre_id', $centre_id);
            $stmt_prof->execute();
            $professionnel_info = $stmt_prof->fetch(PDO::FETCH_ASSOC);
            
            if ($professionnel_info && password_verify($mot_de_passe_professionnel, $professionnel_info['mot_de_passe'])) {
                $mot_de_passe_valide = true;
            }
        } catch(PDOException $e) {}
    } else {
        $mot_de_passe_valide = true;
    }
    
    if (!$mot_de_passe_valide && $professionnel_id) {
        $message_rdv = __('password_incorrect');
        $message_type_rdv = "error";
    } else {
        $code_rdv = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);
        
        try {
            $stmt = $conn->prepare("UPDATE rendez_vous SET 
                                    valide_par_centre = TRUE, 
                                    code_rdv = :code, 
                                    statut = 'confirme',
                                    professionnel_id = :professionnel_id,
                                    mot_de_passe_valide = :mot_de_passe_valide
                                    WHERE id = :id AND centre_sante_id = :centre_id");
            
            $stmt->bindParam(':code', $code_rdv);
            $stmt->bindParam(':id', $rdv_id);
            $stmt->bindParam(':centre_id', $centre_id);
            $stmt->bindParam(':professionnel_id', $professionnel_id);
            $stmt->bindParam(':mot_de_passe_valide', $mot_de_passe_valide, PDO::PARAM_BOOL);
            
            if ($stmt->execute()) {
                $stmt_rdv = $conn->prepare("SELECT patient_id, patient_nom FROM rendez_vous WHERE id = :id");
                $stmt_rdv->bindParam(':id', $rdv_id);
                $stmt_rdv->execute();
                $rdv_info = $stmt_rdv->fetch(PDO::FETCH_ASSOC);
                
                if ($rdv_info && $rdv_info['patient_id']) {
                    $message_patient = __("Votre rendez-vous a été confirmé. ");
                    
                    if ($professionnel_info) {
                        $nom_complet = $professionnel_info['prenoms'] . ' ' . $professionnel_info['nom'];
                        $message_patient .= "Vous serez reçu par " . $nom_complet . " (" . $professionnel_info['domaine'] . "). ";
                    }
                    
                    $message_patient .= "Votre code de rendez-vous est : " . $code_rdv;
                    
                    $stmt_notif = $conn->prepare("INSERT INTO notifications (patient_id, message, type) VALUES (:patient_id, :message, 'rdv_confirme')");
                    $stmt_notif->bindParam(':patient_id', $rdv_info['patient_id']);
                    $stmt_notif->bindParam(':message', $message_patient);
                    $stmt_notif->execute();
                }
                
                $message_rdv = __('appointment_validated') . $code_rdv;
                $message_type_rdv = "success";
            }
        } catch(PDOException $e) {
            $message_rdv = __('error') . ": " . $e->getMessage();
            $message_type_rdv = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rejeter_rdv'])) {
    $rdv_id = $_POST['rdv_id'];
    $raison_rejet = trim($_POST['raison_rejet']);
    
    try {
        $stmt = $conn->prepare("UPDATE rendez_vous SET valide_par_centre = FALSE, statut = 'rejete', raison_rejet = :raison WHERE id = :id AND centre_sante_id = :centre_id");
        $stmt->bindParam(':raison', $raison_rejet);
        $stmt->bindParam(':id', $rdv_id);
        $stmt->bindParam(':centre_id', $centre_id);
        
        if ($stmt->execute()) {
            $stmt_rdv = $conn->prepare("SELECT patient_id, patient_nom FROM rendez_vous WHERE id = :id");
            $stmt_rdv->bindParam(':id', $rdv_id);
            $stmt_rdv->execute();
            $rdv_info = $stmt_rdv->fetch(PDO::FETCH_ASSOC);
            
            if ($rdv_info && $rdv_info['patient_id']) {
                $stmt_notif = $conn->prepare("INSERT INTO notifications (patient_id, message, type) VALUES (:patient_id, :message, 'rdv_rejete')");
                $message = "Votre rendez-vous a été rejeté. Raison: " . $raison_rejet;
                $stmt_notif->bindParam(':patient_id', $rdv_info['patient_id']);
                $stmt_notif->bindParam(':message', $message);
                $stmt_notif->execute();
            }
            
            $message_rdv = __('appointment_rejected');
            $message_type_rdv = "success";
        }
    } catch(PDOException $e) {
        $message_rdv = __('error') . ": " . $e->getMessage();
        $message_type_rdv = "error";
    }
}

// ============================================
// GESTION DES ARTICLES
// ============================================
$stats_articles = [
    'en_attente' => 0,
    'approuve' => 0,
    'rejete' => 0
];

$message_article = "";
$message_type_article = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['publier_article'])) {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image_article = '';
    
    if (isset($_FILES['image_article']) && $_FILES['image_article']['error'] == 0) {
        $upload_dir = "uploads/articles/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['image_article']['name']);
        $target_file = $upload_dir . $file_name;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        $max_file_size = 5 * 1024 * 1024;
        
        if ($_FILES['image_article']['size'] > $max_file_size) {
            $message_article = "Le fichier est trop volumineux. Taille maximale: 5MB.";
            $message_type_article = "error";
        } elseif (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['image_article']['tmp_name'], $target_file)) {
                $image_article = $target_file;
            } else {
                $message_article = "Erreur lors du téléchargement de l'image.";
                $message_type_article = "error";
            }
        } else {
            $message_article = "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.";
            $message_type_article = "error";
        }
    }
    
    if (empty($titre) || empty($contenu)) {
        $message_article = __('fields_required');
        $message_type_article = "error";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO articles_sante (centre_sante_id, titre, contenu, image, statut_approbation) VALUES (:centre_id, :titre, :contenu, :image, 'en_attente')");
            $stmt->bindParam(':centre_id', $centre_id);
            $stmt->bindParam(':titre', $titre);
            $stmt->bindParam(':contenu', $contenu);
            $stmt->bindParam(':image', $image_article);
            
            if ($stmt->execute()) {
                $message_article = __('article_submitted');
                $message_type_article = "success";
                $_POST['titre'] = '';
                $_POST['contenu'] = '';
            } else {
                $message_article = __('error');
                $message_type_article = "error";
            }
        } catch(PDOException $e) {
            $message_article = __('error') . ": " . $e->getMessage();
            $message_type_article = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_article'])) {
    $article_id = $_POST['article_id'];
    
    $check_stmt = $conn->prepare("SELECT id, image FROM articles_sante WHERE id = :id AND centre_sante_id = :centre_id");
    $check_stmt->bindParam(':id', $article_id);
    $check_stmt->bindParam(':centre_id', $centre_id);
    $check_stmt->execute();
    $article = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        $message_article = __('unauthorized');
        $message_type_article = "error";
    } else {
        try {
            if (!empty($article['image']) && file_exists($article['image'])) {
                unlink($article['image']);
            }
            
            $stmt = $conn->prepare("DELETE FROM articles_sante WHERE id = :id AND centre_sante_id = :centre_id");
            $stmt->bindParam(':id', $article_id);
            $stmt->bindParam(':centre_id', $centre_id);
            
            if ($stmt->execute()) {
                $message_article = __('article_deleted');
                $message_type_article = "success";
            } else {
                $message_article = __('error');
                $message_type_article = "error";
            }
        } catch(PDOException $e) {
            $message_article = __('error') . ": " . $e->getMessage();
            $message_type_article = "error";
        }
    }
}

// Vérification patient
$message_verification = "";
$message_type_verification = "";
$patient_info = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verifier_patient'])) {
    $code_rdv = trim($_POST['code_rdv']);
    
    try {
        $stmt = $conn->prepare("SELECT rv.*, cs.nom as centre_nom, 
                                       ps.nom as professionnel_nom, 
                                       ps.prenoms as professionnel_prenoms, 
                                       ps.domaine as professionnel_domaine,
                                       ps.moyenne_notes as professionnel_note
                               FROM rendez_vous rv 
                               JOIN centres_sante cs ON rv.centre_sante_id = cs.id 
                               LEFT JOIN professionnels_sante ps ON rv.professionnel_id = ps.id
                               WHERE rv.code_rdv = :code AND rv.centre_sante_id = :centre_id AND rv.valide_par_centre = TRUE");
        $stmt->bindParam(':code', $code_rdv);
        $stmt->bindParam(':centre_id', $centre_id);
        $stmt->execute();
        
        $patient_info = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($patient_info) {
            $message_verification = __('patient_verified');
            $message_type_verification = "success";
        } else {
            $message_verification = __('patient_not_found');
            $message_type_verification = "error";
        }
    } catch(PDOException $e) {
        $message_verification = __('error') . ": " . $e->getMessage();
        $message_type_verification = "error";
    }
}

// Récupérer les rendez-vous
$rendez_vous = [];
try {
    $stmt = $conn->prepare("SELECT rv.*, 
                                   CONCAT(ps.prenoms, ' ', ps.nom) as professionnel_nom_complet,
                                   ps.domaine as professionnel_domaine,
                                   ps.moyenne_notes as professionnel_note
                            FROM rendez_vous rv 
                            LEFT JOIN professionnels_sante ps ON rv.professionnel_id = ps.id
                            WHERE rv.centre_sante_id = :centre_id 
                            ORDER BY rv.date_heure DESC");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $rendez_vous = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// Récupérer les articles
$articles = [];
try {
    $stmt = $conn->prepare("SELECT * FROM articles_sante WHERE centre_sante_id = :centre_id ORDER BY date_publication DESC");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

foreach ($articles as $article) {
    $statut = $article['statut_approbation'] ?? 'en_attente';
    if (isset($stats_articles[$statut])) {
        $stats_articles[$statut]++;
    }
}

// Récupérer les informations du centre
$centre_info = [];
try {
    $stmt = $conn->prepare("SELECT * FROM centres_sante WHERE id = :centre_id");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $centre_info = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// ========== COMPTER LES RENDEZ-VOUS EN ATTENTE ==========
$pending_appointments_count = 0;
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as pending FROM rendez_vous 
                            WHERE centre_sante_id = :centre_id 
                            AND valide_par_centre = FALSE 
                            AND statut != 'rejete'");
    $stmt->bindParam(':centre_id', $centre_id);
    $stmt->execute();
    $pending_appointments_count = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];
} catch(PDOException $e) {}

// ========== COMPTER LES PROFESSIONNELS ACTIFS ==========
$active_professionnels_count = 0;
foreach ($professionnels as $prof) {
    if ($prof['actif']) $active_professionnels_count++;
}

// ========== BADGES POUR ARTICLES ==========
$articles_en_attente = $stats_articles['en_attente'] ?? 0;
$articles_publies = $stats_articles['approuve'] ?? 0;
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
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
            --transition-bounce: 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            --transition-normal: 0.3s ease;
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--lighter);
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
        }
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
        .bg-circle:nth-child(1) { width:600px; height:600px; top:-200px; left:-200px; background:rgba(124,58,237,0.03); }
        .bg-circle:nth-child(2) { width:500px; height:500px; bottom:-150px; right:-150px; background:rgba(16,185,129,0.03); animation-delay:5s; }
        @keyframes float { 0%,100%{transform:translate(0,0) rotate(0deg);} 33%{transform:translate(30px,-30px) rotate(120deg);} 66%{transform:translate(-30px,30px) rotate(240deg);} }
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        @keyframes pulse { 0%,100%{transform:scale(1) rotate(-5deg);} 50%{transform:scale(1.1) rotate(-5deg);} }
        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .centre-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1.5rem 0.5rem 0.5rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--glass-border);
            transition: var(--transition-normal);
        }
        .centre-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: rgba(124, 58, 237, 0.05);
        }
        .centre-logo {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius-full);
            object-fit: cover;
            border: 2px solid var(--primary);
        }
        .centre-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray-600);
        }
        .stars {
            color: var(--accent);
            letter-spacing: 2px;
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
            justify-content: center;
            gap: 0.5rem;
            border: none;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        .btn:hover::before { left: 100%; }
        .btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }
        .btn-primary { background: var(--gradient-primary); color: white; }
        .btn-success { background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%); color: white; }
        .btn-danger { background: var(--gradient-danger); color: white; }
        .btn-warning { background: linear-gradient(135deg, var(--warning) 0%, #FBBF24 100%); color: white; }
        .btn-message {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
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
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            animation: fadeInUp 0.8s ease;
        }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        .page-header { text-align:center; margin-bottom:2rem; }
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        .header-badge {
            display: inline-block;
            background: rgba(124,58,237,0.1);
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .tabs-container {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-2xl);
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
        }
        .tabs-header {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 1rem;
        }
        .tab-btn {
            padding: 1rem 2rem;
            background: transparent;
            border: none;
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
            background: rgba(124,58,237,0.05);
        }
        .tab-btn.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }
        .pending-badge {
            background: var(--warning);
            color: white;
            border-radius: var(--border-radius-full);
            padding: 0.2rem 0.6rem;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }
        .pending-badge.published {
            background: var(--secondary);
        }
        .tab-content { display: none; animation: fadeIn 0.5s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
        .message {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 500;
            backdrop-filter: blur(10px);
            border-left: 4px solid;
        }
        .message.success { background: rgba(16,185,129,0.1); border-left-color: var(--secondary); color: var(--secondary-dark); }
        .message.error { background: rgba(239,68,68,0.1); border-left-color: var(--danger); color: var(--danger); }
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-bounce);
            margin-bottom: 2rem;
        }
        .glass-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-2xl); }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 1rem;
        }
        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .status-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-confirmed { background: rgba(16,185,129,0.1); color: var(--secondary-dark); border: 1px solid rgba(16,185,129,0.2); }
        .status-pending { background: rgba(245,158,11,0.1); color: var(--warning); border: 1px solid rgba(245,158,11,0.2); }
        .status-rejected { background: rgba(239,68,68,0.1); color: var(--danger); border: 1px solid rgba(239,68,68,0.2); }
        .code-badge {
            background: var(--gradient-primary);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
            display: inline-block;
            box-shadow: var(--shadow-md);
        }
        .professionnel-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            transition: var(--transition-normal);
            height: 100%;
        }
        .professionnel-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-xl); }
        .professionnel-photo {
            width: 80px;
            height: 80px;
            border-radius: var(--border-radius-full);
            object-fit: cover;
            border: 3px solid var(--primary);
            margin-bottom: 1rem;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-success { background: rgba(16,185,129,0.1); color: var(--secondary-dark); }
        .badge-warning { background: rgba(245,158,11,0.1); color: var(--accent-dark); }
        .badge-info { background: rgba(59,130,246,0.1); color: var(--info); }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .form-container {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-2xl);
            padding: 2.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }
        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: var(--gray-700); font-weight: 600; font-size: 0.95rem; }
        .input-wrapper { position: relative; }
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
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124,58,237,0.1);
            transform: scale(1.01);
        }
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--glass);
            border-radius: var(--border-radius-2xl);
            color: var(--gray-500);
            box-shadow: var(--shadow-lg);
        }
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            animation: float 3s infinite;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-2xl);
            padding: 2.5rem;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-2xl);
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }
        .modal-title { font-size: 1.5rem; font-weight: 700; color: var(--primary); }
        .close-btn {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: var(--gray-400);
            transition: var(--transition-normal);
            line-height: 1;
        }
        .close-btn:hover { color: var(--danger); transform: scale(1.1); }
        .table-container { overflow-x: auto; margin-top: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 1rem; background: rgba(124,58,237,0.05); color: var(--gray-700); font-weight: 600; }
        td { padding: 1rem; border-bottom: 1px solid var(--gray-200); }
        .rating-stars { color: var(--accent); font-size: 1.1rem; }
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
            .nav-container { flex-direction: column; gap: 1rem; }
            .user-info { flex-direction: column; width: 100%; }
            .tabs-header { flex-direction: column; }
            .tab-btn { width: 100%; justify-content: center; }
            .footer-content { grid-template-columns: 1fr; text-align: center; }
        }
        .delete-appointment-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.3s;
            margin-left: 0.5rem;
        }
        .delete-appointment-btn:hover { background: #dc2626; }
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
            <div class="user-info">
                <div class="centre-card">
                    <?php if (!empty($centre_info['logo'])): ?>
                        <img src="<?php echo htmlspecialchars($centre_info['logo']); ?>" alt="Logo" class="centre-logo">
                    <?php else: ?>
                        <div class="centre-logo" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white;">🏥</div>
                    <?php endif; ?>
                    <div class="centre-info">
                        <h4><?php echo htmlspecialchars($_SESSION['centre_nom']); ?></h4>
                        <div class="centre-rating">
                            <?php if ($total_avis_centre > 0): ?>
                                <span class="stars">
                                    <?php 
                                    $full = floor($note_moyenne_centre);
                                    $half = ($note_moyenne_centre - $full) >= 0.5 ? 1 : 0;
                                    for ($i = 0; $i < $full; $i++) echo '★';
                                    if ($half) echo '½';
                                    for ($i = 0; $i < (5 - $full - $half); $i++) echo '☆';
                                    ?>
                                </span>
                                <span><?php echo $note_moyenne_centre; ?>/5 (<?php echo $total_avis_centre; ?> <?php echo __('reviews_count'); ?>)</span>
                            <?php else: ?>
                                <span><?php echo __('no_reviews_yet'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <a href="<?php echo add_lang_param('messages/inbox.php'); ?>" class="btn-message">
                    <span>📬</span> <?php echo __('messages'); ?>
                    <?php if ($nombre_messages_non_lus > 0): ?>
                        <span class="badge-message"><?php echo $nombre_messages_non_lus; ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo add_lang_param('profil_centre.php'); ?>" class="btn btn-primary"><?php echo __('profile'); ?></a>
                <a href="<?php echo add_lang_param('logout_centre.php'); ?>" class="btn btn-danger"><?php echo __('logout'); ?></a>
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
            <div class="header-badge">🏥 <?php echo __('centre_space'); ?></div>
            <h1><?php echo __('centre_space'); ?></h1>
            <p><?php echo __('manage_professionals'); ?></p>
        </div>

        <div class="tabs-container">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="professionnels">
                    <span>👨‍⚕️</span> <?php echo __('tab_professionals'); ?>
                    <?php if ($active_professionnels_count > 0): ?>
                        <span class="pending-badge"><?php echo $active_professionnels_count; ?></span>
                    <?php endif; ?>
                </button>
                <button class="tab-btn" data-tab="rendezvous">
                    <span>📅</span> <?php echo __('tab_appointments'); ?>
                    <?php if ($pending_appointments_count > 0): ?>
                        <span class="pending-badge"><?php echo $pending_appointments_count; ?></span>
                    <?php endif; ?>
                </button>
                <button class="tab-btn" data-tab="verification">
                    <span>🔍</span> <?php echo __('tab_verification'); ?>
                </button>
                <button class="tab-btn" data-tab="articles">
                    <span>📝</span> <?php echo __('tab_articles'); ?>
                    <?php if ($articles_en_attente > 0): ?>
                        <span class="pending-badge"><?php echo $articles_en_attente; ?></span>
                    <?php endif; ?>
                    <?php if ($articles_publies > 0): ?>
                        <span class="pending-badge published"><?php echo $articles_publies; ?></span>
                    <?php endif; ?>
                </button>
                <button class="tab-btn" data-tab="avis">
                    <span>⭐</span> <?php echo __('tab_reviews'); ?>
                    <?php if (!empty($avis_centre)): ?>
                        <span class="status-badge status-confirmed" style="margin-left: 0.5rem;"><?php echo count($avis_centre); ?></span>
                    <?php endif; ?>
                </button>
            </div>

            <!-- Tab Professionnels -->
            <div class="tab-content active" id="professionnels">
                <?php if (isset($message_professionnel) && !empty($message_professionnel)): ?>
                    <div class="message <?php echo $message_type_professionnel; ?>"><?php echo $message_professionnel; ?></div>
                <?php endif; ?>

                <div class="form-container">
                    <h3 class="form-title"><span>👨‍⚕️</span> <?php echo __('add_professional'); ?></h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="ajouter_professionnel" value="1">
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="form-group"><label>👤 <?php echo __('last_name'); ?></label><div class="input-wrapper"><span class="input-icon">👤</span><input type="text" name="nom" class="form-control" required></div></div>
                            <div class="form-group"><label>👥 <?php echo __('first_name'); ?></label><div class="input-wrapper"><span class="input-icon">👥</span><input type="text" name="prenoms" class="form-control" required></div></div>
                        </div>
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="form-group"><label>🎂 <?php echo __('birth_date'); ?></label><div class="input-wrapper"><span class="input-icon">🎂</span><input type="date" name="date_naissance" class="form-control" required></div></div>
                            <div class="form-group"><label>⏳ <?php echo __('years_experience'); ?></label><div class="input-wrapper"><span class="input-icon">⏳</span><input type="number" name="annees_experience" class="form-control" min="0" max="70" required></div></div>
                        </div>
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="form-group"><label>🏥 <?php echo __('field'); ?></label><div class="input-wrapper"><span class="input-icon">🏥</span><select name="domaine" class="form-control" required>
                                <option value=""><?php echo __('field'); ?></option>
                                <option value="Médecine générale">Médecine générale</option>
                                <option value="Cardiologie">Cardiologie</option>
                                <option value="Pédiatrie">Pédiatrie</option>
                                <option value="Gynécologie">Gynécologie</option>
                                <option value="Dermatologie">Dermatologie</option>
                                <option value="Ophtalmologie">Ophtalmologie</option>
                                <option value="ORL">ORL</option>
                                <option value="Dentiste">Dentiste</option>
                                <option value="Kinésithérapie">Kinésithérapie</option>
                                <option value="Psychologie">Psychologie</option>
                                <option value="Sage-femme">Sage-femme</option>
                                <option value="Infirmier(ère)">Infirmier(ère)</option>
                                <option value="Autre">Autre</option>
                            </select></div></div>
                            <div class="form-group"><label>🔬 <?php echo __('specialty'); ?></label><div class="input-wrapper"><span class="input-icon">🔬</span><input type="text" name="specialite" class="form-control"></div></div>
                        </div>
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="form-group"><label>✉️ <?php echo __('email'); ?></label><div class="input-wrapper"><span class="input-icon">✉️</span><input type="email" name="email" class="form-control" required></div></div>
                            <div class="form-group"><label>📞 <?php echo __('phone'); ?></label><div class="input-wrapper"><span class="input-icon">📞</span><input type="tel" name="telephone" class="form-control"></div></div>
                        </div>
                        <div class="grid" style="grid-template-columns: repeat(2, 1fr);">
                            <div class="form-group"><label>🔑 <?php echo __('password'); ?></label><div class="input-wrapper"><span class="input-icon">🔑</span><input type="password" name="mot_de_passe" class="form-control" required></div></div>
                            <div class="form-group"><label>📸 <?php echo __('photo'); ?></label><div class="input-wrapper"><span class="input-icon">📸</span><input type="file" name="photo" class="form-control" accept="image/*"></div></div>
                        </div>
                        <button type="submit" class="btn btn-success" style="width:100%;">➕ <?php echo __('add_button'); ?></button>
                    </form>
                </div>

                <!-- Section Classement -->
                <div style="margin-top:3rem;">
                    <h3 style="color:var(--primary); text-align:center; margin-bottom:2rem;">🏆 <?php echo __('ranking_title'); ?></h3>
                    <?php if (!empty($stats_classement)): ?>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; margin-bottom:2rem;">
                        <div style="background:var(--glass); backdrop-filter:blur(10px); border-radius:var(--border-radius-lg); padding:1.5rem; text-align:center;">
                            <div style="font-size:2rem; font-weight:700; color:var(--primary);"><?php echo round($stats_classement['global']['moyenne_globale'] ?? 0,1); ?>/5</div>
                            <div style="color:var(--gray-600);"><?php echo __('average_global'); ?></div>
                        </div>
                        <div style="background:var(--glass); backdrop-filter:blur(10px); border-radius:var(--border-radius-lg); padding:1.5rem; text-align:center;">
                            <div style="font-size:2rem; font-weight:700; color:var(--primary);"><?php echo $stats_classement['global']['excellents'] ?? 0; ?></div>
                            <div style="color:var(--gray-600);">⭐ <?php echo __('excellent'); ?></div>
                        </div>
                        <div style="background:var(--glass); backdrop-filter:blur(10px); border-radius:var(--border-radius-lg); padding:1.5rem; text-align:center;">
                            <div style="font-size:2rem; font-weight:700; color:var(--primary);"><?php echo $stats_classement['global']['total_professionnels'] ?? 0; ?></div>
                            <div style="color:var(--gray-600);"><?php echo __('total_active'); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($classement_professionnels)): ?>
                    <div style="background:var(--glass); backdrop-filter:blur(10px); border-radius:var(--border-radius-2xl); padding:2rem;">
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr><th><?php echo __('rank'); ?></th><th><?php echo __('professional'); ?></th><th><?php echo __('field'); ?></th><th><?php echo __('note'); ?></th><th><?php echo __('reviews_count'); ?></th><th><?php echo __('experience'); ?></th><th><?php echo __('status'); ?></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($classement_professionnels as $index => $prof): 
                                        $medal = '';
                                        if ($index == 0) $medal = '🥇';
                                        elseif ($index == 1) $medal = '🥈';
                                        elseif ($index == 2) $medal = '🥉';
                                        $note_color = '';
                                        if ($prof['moyenne_notes'] >= 4.5) $note_color = '#10B981';
                                        elseif ($prof['moyenne_notes'] >= 4.0) $note_color = '#3B82F6';
                                        elseif ($prof['moyenne_notes'] >= 3.0) $note_color = '#F59E0B';
                                        else $note_color = '#EF4444';
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; font-size:1.2rem;"><?php echo $medal ?: '#' . ($index+1); ?></td>
                                        <td><div style="display:flex; align-items:center; gap:0.5rem;"><?php if(!empty($prof['photo'])): ?><img src="<?php echo htmlspecialchars($prof['photo']); ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;"><?php else: ?><div style="width:40px;height:40px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;"><?php echo strtoupper(substr($prof['prenoms'],0,1)).strtoupper(substr($prof['nom'],0,1)); ?></div><?php endif; ?><div><strong><?php echo htmlspecialchars($prof['prenoms'].' '.$prof['nom']); ?></strong><div style="font-size:0.8rem;color:var(--gray-500);"><?php echo htmlspecialchars($prof['categorie']); ?></div></div></div></td>
                                        <td><?php echo htmlspecialchars($prof['domaine']); ?></td>
                                        <td><div style="display:flex; align-items:center; gap:0.3rem;"><span style="color:<?php echo $note_color; ?>; font-weight:700; font-size:1.2rem;"><?php echo number_format($prof['moyenne_notes'],1); ?></span><span class="rating-stars">★</span></div></td>
                                        <td><span class="badge badge-info"><?php echo $prof['nombre_avis']; ?> <?php echo __('reviews_count'); ?></span></td>
                                        <td><?php echo $prof['annees_experience']; ?> <?php echo __('experience'); ?></td>
                                        <td><span class="badge <?php echo $prof['actif'] ? 'badge-success' : 'badge-secondary'; ?>"><?php echo $prof['actif'] ? __('active') : __('inactive'); ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($stats_classement['par_domaine'])): ?>
                    <div style="margin-top:2rem; background:var(--glass); backdrop-filter:blur(10px); border-radius:var(--border-radius-2xl); padding:2rem;">
                        <h4 style="margin-bottom:1.5rem; color:var(--primary);"><?php echo __('performance_by_field'); ?></h4>
                        <?php foreach ($stats_classement['par_domaine'] as $domaine): ?>
                        <div style="margin-bottom:1rem;"><div style="display:flex; justify-content:space-between; margin-bottom:0.3rem;"><span><strong><?php echo htmlspecialchars($domaine['domaine']); ?></strong></span><span><?php echo round($domaine['moyenne_domaine'],1); ?>/5 (<?php echo $domaine['nombre']; ?> <?php echo __('reviews_count'); ?>)</span></div><div style="height:8px; background:var(--gray-200); border-radius:var(--border-radius-full); overflow:hidden;"><div style="height:100%; width:<?php echo ($domaine['moyenne_domaine']/5)*100; ?>%; background:var(--gradient-primary);"></div></div></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <h3 style="margin:3rem 0 2rem; color:var(--primary); text-align:center;"><?php echo __('tab_professionals'); ?> (<?php echo count($professionnels); ?>)</h3>
                <?php if (empty($professionnels)): ?>
                    <div class="empty-state"><div class="empty-icon">👨‍⚕️</div><h3><?php echo __('no_professionals'); ?></h3><p><?php echo __('add_first_professional'); ?></p></div>
                <?php else: ?>
                    <div class="grid">
                        <?php foreach ($professionnels as $prof): ?>
                            <div class="professionnel-card">
                                <?php if (!empty($prof['photo'])): ?><img src="<?php echo htmlspecialchars($prof['photo']); ?>" alt="Photo" class="professionnel-photo"><?php else: ?><div class="professionnel-photo" style="background:var(--gradient-primary); display:flex; align-items:center; justify-content:center; color:white; font-size:2rem;"><?php echo strtoupper(substr($prof['prenoms'],0,1)).strtoupper(substr($prof['nom'],0,1)); ?></div><?php endif; ?>
                                <div><h4><?php echo htmlspecialchars($prof['prenoms'].' '.$prof['nom']); ?></h4><p><span>🏥</span> <?php echo htmlspecialchars($prof['domaine']); ?></p><?php if(!empty($prof['specialite'])): ?><p><span>🔬</span> <?php echo htmlspecialchars($prof['specialite']); ?></p><?php endif; ?><p><span>⏳</span> <?php echo $prof['annees_experience']; ?> <?php echo __('experience'); ?></p><p><span>⭐</span> <?php echo __('note'); ?>: <?php echo number_format($prof['moyenne_notes'],1); ?>/5 (<?php echo $prof['nombre_avis']; ?> <?php echo __('reviews_count'); ?>)</p><p><span>🏆</span> <?php echo __('rank'); ?>: #<?php echo $prof['classement']; ?></p><p style="margin-top:0.5rem;"><span class="badge <?php echo $prof['actif'] ? 'badge-success' : 'badge-secondary'; ?>"><?php echo $prof['actif'] ? __('active') : __('inactive'); ?></span></p></div>
                                <div style="margin-top:1.5rem; display:flex; gap:0.5rem;">
                                    <button type="button" class="btn btn-primary" style="flex:1; padding:0.4rem;" onclick="openEditProfModal(<?php echo $prof['id']; ?>,'<?php echo addslashes($prof['nom']); ?>','<?php echo addslashes($prof['prenoms']); ?>','<?php echo $prof['date_naissance']; ?>',<?php echo $prof['annees_experience']; ?>,'<?php echo addslashes($prof['domaine']); ?>','<?php echo addslashes($prof['specialite']); ?>','<?php echo addslashes($prof['email']); ?>','<?php echo addslashes($prof['telephone']); ?>','<?php echo addslashes($prof['photo']); ?>',<?php echo $prof['actif'] ? 'true' : 'false'; ?>)">✏️ <?php echo __('edit_professional'); ?></button>
                                    <form method="POST" style="flex:1;" onsubmit="return confirm('<?php echo __('delete_professional'); ?> ?')"><input type="hidden" name="supprimer_professionnel" value="1"><input type="hidden" name="professionnel_id" value="<?php echo $prof['id']; ?>"><button type="submit" class="btn btn-danger" style="width:100%; padding:0.4rem;">🗑️ <?php echo __('delete_professional'); ?></button></form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab Rendez-vous -->
            <div class="tab-content" id="rendezvous">
                <?php if (isset($message_rdv) && !empty($message_rdv)): ?>
                    <div class="message <?php echo $message_type_rdv; ?>"><?php echo $message_rdv; ?></div>
                <?php endif; ?>
                <?php if (empty($rendez_vous)): ?>
                    <div class="empty-state"><div class="empty-icon">📅</div><h3><?php echo __('no_appointments'); ?></h3></div>
                <?php else: ?>
                    <?php foreach ($rendez_vous as $rdv): ?>
                        <div class="glass-card" data-rdv-id="<?php echo $rdv['id']; ?>">
                            <div class="card-header">
                                <h4 class="card-title"><span>👤</span> <?php echo htmlspecialchars($rdv['patient_nom']); ?></h4>
                                <div>
                                    <?php if ($rdv['valide_par_centre'] && $rdv['statut'] != 'rejete'): ?>
                                        <span class="status-badge status-confirmed">✅ <?php echo __('confirm'); ?></span>
                                    <?php elseif ($rdv['statut'] == 'rejete'): ?>
                                        <span class="status-badge status-rejected">❌ <?php echo __('rejected'); ?></span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">⏳ <?php echo __('pending'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <p><span>✉️</span> <?php echo htmlspecialchars($rdv['patient_email']); ?></p>
                                <p><span>📞</span> <?php echo htmlspecialchars($rdv['patient_telephone']); ?></p>
                                <p><span>📅</span> <?php echo date('d/m/Y à H:i', strtotime($rdv['date_heure'])); ?></p>
                                <p><span>📋</span> <?php echo nl2br(htmlspecialchars($rdv['motif'])); ?></p>
                                <?php if (!empty($rdv['professionnel_nom_complet'])): ?>
                                    <p style="margin-top:0.5rem; background:rgba(124,58,237,0.05); padding:0.5rem; border-radius:var(--border-radius-md);"><span>👨‍⚕️ <?php echo __('professional'); ?>:</span> <strong><?php echo htmlspecialchars($rdv['professionnel_nom_complet']); ?></strong> (<?php echo htmlspecialchars($rdv['professionnel_domaine']); ?>) <?php if ($rdv['professionnel_note'] > 0): ?><span class="badge badge-warning">⭐ <?php echo number_format($rdv['professionnel_note'],1); ?>/5</span><?php endif; ?></p>
                                <?php endif; ?>
                                <?php if ($rdv['valide_par_centre'] && !empty($rdv['code_rdv'])): ?>
                                    <p style="margin-top:1rem;"><span>🔑 <?php echo __('code'); ?>:</span> <span class="code-badge"><?php echo $rdv['code_rdv']; ?></span></p>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer">
                                <?php if (!$rdv['valide_par_centre'] && $rdv['statut'] != 'rejete'): ?>
                                    <button type="button" class="btn btn-success" onclick="openValidateModal(<?php echo $rdv['id']; ?>)">✅ <?php echo __('validate'); ?></button>
                                    <button type="button" class="btn btn-warning" onclick="openRejectModal(<?php echo $rdv['id']; ?>)">❌ <?php echo __('reject'); ?></button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-danger delete-appointment-btn" data-rdv-id="<?php echo $rdv['id']; ?>">🗑️ <?php echo __('delete_appointment'); ?></button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Tab Vérification -->
            <div class="tab-content" id="verification">
                <?php if (isset($message_verification) && !empty($message_verification)): ?>
                    <div class="message <?php echo $message_type_verification; ?>"><?php echo $message_verification; ?></div>
                <?php endif; ?>
                <div class="form-container">
                    <h3 class="form-title"><span>🔍</span> <?php echo __('verify_patient'); ?></h3>
                    <form method="POST"><input type="hidden" name="verifier_patient" value="1"><div class="form-group"><label for="code_rdv">🔑 <?php echo __('appointment_code'); ?></label><div class="input-wrapper"><span class="input-icon">🔑</span><input type="text" id="code_rdv" name="code_rdv" class="form-control" placeholder="ABC123" required pattern="[A-Z0-9]{6}"></div></div><button type="submit" class="btn btn-primary" style="width:100%;">🔍 <?php echo __('verify_button'); ?></button></form>
                    <?php if (isset($patient_info) && $patient_info): ?>
                        <div style="margin-top:2rem; background:rgba(124,58,237,0.05); border-radius:var(--border-radius-lg); padding:2rem;"><h4 style="color:var(--primary); margin-bottom:1rem;"><?php echo __('patient_found'); ?></h4><p><span>👤</span> <?php echo htmlspecialchars($patient_info['patient_nom']); ?></p><p><span>✉️</span> <?php echo htmlspecialchars($patient_info['patient_email']); ?></p><p><span>📞</span> <?php echo htmlspecialchars($patient_info['patient_telephone']); ?></p><p><span>📅</span> <?php echo date('d/m/Y H:i', strtotime($patient_info['date_heure'])); ?></p><?php if (!empty($patient_info['professionnel_nom'])): ?><p><span>👨‍⚕️</span> <?php echo htmlspecialchars($patient_info['professionnel_prenoms'].' '.$patient_info['professionnel_nom']); ?></p><?php if ($patient_info['professionnel_note'] > 0): ?><p><span>⭐</span> <?php echo __('note'); ?>: <?php echo number_format($patient_info['professionnel_note'],1); ?>/5</p><?php endif; ?><?php endif; ?><p style="margin-top:1rem;"><span>🔑 <?php echo __('code'); ?>:</span> <span class="code-badge"><?php echo $patient_info['code_rdv']; ?></span></p></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab Articles -->
            <div class="tab-content" id="articles">
                <?php if (isset($message_article) && !empty($message_article)): ?>
                    <div class="message <?php echo $message_type_article; ?>"><?php echo $message_article; ?></div>
                <?php endif; ?>
                <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:2rem;">
                    <div style="background:var(--glass); padding:1rem; text-align:center; border-radius:var(--border-radius-lg);"><div style="font-size:1.5rem; color:var(--primary);"><?php echo $stats_articles['en_attente']; ?></div><div><?php echo __('pending_articles'); ?></div></div>
                    <div style="background:var(--glass); padding:1rem; text-align:center; border-radius:var(--border-radius-lg);"><div style="font-size:1.5rem; color:var(--primary);"><?php echo $stats_articles['approuve']; ?></div><div><?php echo __('approved_articles'); ?></div></div>
                    <div style="background:var(--glass); padding:1rem; text-align:center; border-radius:var(--border-radius-lg);"><div style="font-size:1.5rem; color:var(--primary);"><?php echo $stats_articles['rejete']; ?></div><div><?php echo __('rejected_articles'); ?></div></div>
                </div>
                <div class="form-container">
                    <h3 class="form-title"><span>📝</span> <?php echo __('publish_article'); ?></h3>
                    <form method="POST" enctype="multipart/form-data"><input type="hidden" name="publier_article" value="1"><div class="form-group"><label for="titre">📌 <?php echo __('title'); ?></label><input type="text" id="titre" name="titre" class="form-control" required></div><div class="form-group"><label for="contenu">📄 <?php echo __('content'); ?></label><textarea id="contenu" name="contenu" class="form-control" required></textarea></div><div class="form-group"><label for="image_article">🖼️ <?php echo __('image'); ?></label><input type="file" id="image_article" name="image_article" class="form-control" accept="image/*"></div><button type="submit" class="btn btn-success" style="width:100%;">📤 <?php echo __('publish_button'); ?></button></form>
                </div>
                <?php if (empty($articles)): ?>
                    <div class="empty-state"><div class="empty-icon">📝</div><h3><?php echo __('no_articles'); ?></h3></div>
                <?php else: ?>
                    <?php foreach ($articles as $article): 
                        $statut = $article['statut_approbation'] ?? 'en_attente';
                        $statut_class = $statut == 'approuve' ? 'status-confirmed' : ($statut == 'rejete' ? 'status-rejected' : 'status-pending');
                        $statut_label = $statut == 'approuve' ? __('published') : ($statut == 'rejete' ? __('rejected') : __('waiting'));
                    ?>
                        <div class="glass-card" data-article-id="<?php echo $article['id']; ?>">
                            <div class="card-header"><h4 class="card-title"><?php echo htmlspecialchars($article['titre']); ?></h4><span class="status-badge <?php echo $statut_class; ?>"><?php echo $statut_label; ?></span></div>
                            <div class="card-body"><?php if (!empty($article['image'])): ?><img src="<?php echo $article['image']; ?>" alt="Image" style="max-width:100%; max-height:200px; border-radius:var(--border-radius-lg); margin-bottom:1rem;"><?php endif; ?><p><?php echo nl2br(htmlspecialchars(substr($article['contenu'],0,200))); ?>...</p><p><span>📅</span> <?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></p></div>
                            <div class="card-footer"><?php if ($statut != 'approuve'): ?><button type="button" class="btn btn-primary" onclick="openEditModal(<?php echo $article['id']; ?>,'<?php echo addslashes($article['titre']); ?>','<?php echo addslashes($article['contenu']); ?>','<?php echo $article['image']; ?>')">✏️ <?php echo __('edit_article'); ?></button><?php endif; ?><form method="POST" style="display:inline;"><input type="hidden" name="supprimer_article" value="1"><input type="hidden" name="article_id" value="<?php echo $article['id']; ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo __('delete_article'); ?> ?')">🗑️ <?php echo __('delete_article'); ?></button></form></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Tab Avis -->
            <div class="tab-content" id="avis">
                <?php if (empty($avis_centre)): ?>
                    <div class="empty-state"><div class="empty-icon">⭐</div><h3><?php echo __('no_reviews'); ?></h3></div>
                <?php else: ?>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; margin-bottom:2rem;"><div style="background:var(--glass); padding:1.5rem; text-align:center; border-radius:var(--border-radius-lg);"><div style="font-size:2rem; color:var(--primary);"><?php echo $stats_avis['total']; ?></div><div><?php echo __('total_reviews'); ?></div></div><div style="background:var(--glass); padding:1.5rem; text-align:center; border-radius:var(--border-radius-lg);"><div style="font-size:2rem; color:var(--primary);"><?php echo $stats_avis['moyenne']; ?>/5</div><div><?php echo __('average_rating'); ?></div></div></div>
                    <?php foreach ($avis_centre as $avis): ?>
                        <div class="glass-card"><div class="card-header"><h4 class="card-title"><?php echo htmlspecialchars($avis['patient_nom']); ?></h4><div style="display:flex; gap:0.5rem; align-items:center;"><?php if (!is_null($avis['note_ia'])): ?><span class="badge badge-warning"><?php echo $avis['note_ia']; ?>/5 ★</span><?php endif; ?><?php if (!empty($avis['professionnel_nom'])): ?><span class="badge badge-info">👨‍⚕️ <?php echo htmlspecialchars($avis['professionnel_nom']); ?></span><?php endif; ?></div></div><div class="card-body"><p><?php echo nl2br(htmlspecialchars($avis['commentaire'] ?? '')); ?></p><p><span>📅</span> <?php echo date('d/m/Y', strtotime($avis['date_creation'])); ?></p></div></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modals -->
    <div class="modal" id="validateModal"><div class="modal-content"><div class="modal-header"><h3 class="modal-title">✅ <?php echo __('validate'); ?></h3><button class="close-btn" onclick="closeValidateModal()">&times;</button></div><form method="POST"><input type="hidden" name="valider_rdv" value="1"><input type="hidden" id="validate_rdv_id" name="rdv_id" value=""><?php if (!empty($professionnels)): ?><div class="form-group"><label for="professionnel_id">👨‍⚕️ <?php echo __('professional'); ?></label><select id="professionnel_id" name="professionnel_id" class="form-control"><option value=""><?php echo __('select_professional'); ?></option><?php foreach ($professionnels as $prof): if ($prof['actif']): ?><option value="<?php echo $prof['id']; ?>" data-note="<?php echo $prof['moyenne_notes']; ?>"><?php echo htmlspecialchars($prof['prenoms'].' '.$prof['nom']); ?> - <?php echo htmlspecialchars($prof['domaine']); ?> (⭐ <?php echo number_format($prof['moyenne_notes'],1); ?>/5)</option><?php endif; endforeach; ?></select></div><div class="form-group"><label for="mot_de_passe_professionnel">🔑 <?php echo __('professional_password'); ?></label><input type="password" id="mot_de_passe_professionnel" name="mot_de_passe_professionnel" class="form-control" required></div><?php else: ?><div class="message error">⚠️ <?php echo __('no_professionals'); ?></div><?php endif; ?><div style="display:flex; gap:1rem; margin-top:2rem;"><button type="submit" class="btn btn-success" style="flex:1;"><?php echo __('confirm_appointment'); ?></button><button type="button" class="btn btn-primary" style="flex:1;" onclick="closeValidateModal()"><?php echo __('cancel'); ?></button></div></form></div></div>
    <div class="modal" id="rejectModal"><div class="modal-content"><div class="modal-header"><h3 class="modal-title">❌ <?php echo __('reject_appointment'); ?></h3><button class="close-btn" onclick="closeRejectModal()">&times;</button></div><form method="POST"><input type="hidden" name="rejeter_rdv" value="1"><input type="hidden" id="reject_rdv_id" name="rdv_id" value=""><div class="form-group"><label for="raison_rejet">📝 <?php echo __('reason'); ?></label><textarea id="raison_rejet" name="raison_rejet" class="form-control" required rows="4"></textarea></div><div style="display:flex; gap:1rem; margin-top:2rem;"><button type="submit" class="btn btn-danger" style="flex:1;"><?php echo __('confirm_appointment'); ?></button><button type="button" class="btn btn-primary" style="flex:1;" onclick="closeRejectModal()"><?php echo __('cancel'); ?></button></div></form></div></div>
    <div class="modal" id="editArticleModal"><div class="modal-content"><div class="modal-header"><h3 class="modal-title">✏️ <?php echo __('edit_article'); ?></h3><button class="close-btn" onclick="closeEditModal()">&times;</button></div><form id="editArticleForm" method="POST" enctype="multipart/form-data" onsubmit="submitEditArticle(event)"><input type="hidden" name="modifier_article" value="1"><input type="hidden" id="edit_article_id" name="article_id" value=""><input type="hidden" id="edit_image_actuelle" name="image_actuelle" value=""><input type="hidden" name="ajax" value="edit_article"><div class="form-group"><label for="edit_titre"><?php echo __('title'); ?></label><input type="text" id="edit_titre" name="titre" class="form-control" required></div><div class="form-group"><label for="edit_contenu"><?php echo __('content'); ?></label><textarea id="edit_contenu" name="contenu" class="form-control" required></textarea></div><div class="form-group"><label for="edit_image_article"><?php echo __('new_image'); ?></label><input type="file" id="edit_image_article" name="image_article" class="form-control" accept="image/*"><div id="editImagePreview" style="margin-top:1rem;"></div></div><div style="display:flex; gap:1rem;"><button type="submit" class="btn btn-success" style="flex:1;"><?php echo __('save'); ?></button><button type="button" class="btn btn-primary" style="flex:1;" onclick="closeEditModal()"><?php echo __('cancel'); ?></button></div></form></div></div>
    <div class="modal" id="editProfModal"><div class="modal-content"><div class="modal-header"><h3 class="modal-title">✏️ <?php echo __('edit_professional'); ?></h3><button class="close-btn" onclick="closeEditProfModal()">&times;</button></div><form method="POST" enctype="multipart/form-data"><input type="hidden" name="modifier_professionnel" value="1"><input type="hidden" id="edit_prof_id" name="professionnel_id" value=""><input type="hidden" id="edit_prof_photo_actuelle" name="photo_actuelle" value=""><div class="grid" style="grid-template-columns:repeat(2,1fr);"><div class="form-group"><label><?php echo __('last_name'); ?></label><input type="text" id="edit_prof_nom" name="nom" class="form-control" required></div><div class="form-group"><label><?php echo __('first_name'); ?></label><input type="text" id="edit_prof_prenoms" name="prenoms" class="form-control" required></div></div><div class="grid" style="grid-template-columns:repeat(2,1fr);"><div class="form-group"><label><?php echo __('birth_date'); ?></label><input type="date" id="edit_prof_date_naissance" name="date_naissance" class="form-control" required></div><div class="form-group"><label><?php echo __('years_experience'); ?></label><input type="number" id="edit_prof_annees_experience" name="annees_experience" class="form-control" required></div></div><div class="grid" style="grid-template-columns:repeat(2,1fr);"><div class="form-group"><label><?php echo __('field'); ?></label><select id="edit_prof_domaine" name="domaine" class="form-control" required><option value="Médecine générale">Médecine générale</option><option value="Cardiologie">Cardiologie</option><option value="Pédiatrie">Pédiatrie</option><option value="Sage-femme">Sage-femme</option><option value="Infirmier(ère)">Infirmier(ère)</option></select></div><div class="form-group"><label><?php echo __('specialty'); ?></label><input type="text" id="edit_prof_specialite" name="specialite" class="form-control"></div></div><div class="grid" style="grid-template-columns:repeat(2,1fr);"><div class="form-group"><label><?php echo __('email'); ?></label><input type="email" id="edit_prof_email" name="email" class="form-control" required></div><div class="form-group"><label><?php echo __('phone'); ?></label><input type="tel" id="edit_prof_telephone" name="telephone" class="form-control"></div></div><div class="form-group"><label><?php echo __('new_password'); ?></label><input type="password" id="edit_prof_nouveau_mot_de_passe" name="nouveau_mot_de_passe" class="form-control"></div><div class="form-group"><label><?php echo __('photo'); ?></label><input type="file" id="edit_prof_photo" name="photo" class="form-control" accept="image/*"><div id="editProfPhotoPreview" style="margin-top:1rem;"></div></div><div class="form-group"><label style="display:flex; align-items:center; gap:0.5rem;"><input type="checkbox" id="edit_prof_actif" name="actif" value="1" checked> <span><?php echo __('account_active'); ?></span></label></div><div style="display:flex; gap:1rem;"><button type="submit" class="btn btn-success" style="flex:1;"><?php echo __('save'); ?></button><button type="button" class="btn btn-primary" style="flex:1;" onclick="closeEditProfModal()"><?php echo __('cancel'); ?></button></div></form></div></div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column"><h3>Medeval</h3><ul class="footer-links"><li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('nav_accueil'); ?></a></li><li><a href="#"><?php echo __('footer_about'); ?></a></li></ul></div>
            <div class="footer-column"><h3><?php echo __('centre_space'); ?></h3><ul class="footer-links"><li><a href="<?php echo add_lang_param('centre_sante.php'); ?>"><?php echo __('footer_dashboard'); ?></a></li><li><a href="<?php echo add_lang_param('profil_centre.php'); ?>"><?php echo __('profile'); ?></a></li></ul></div>
            <div class="footer-column"><h3><?php echo __('footer_aide'); ?></h3><ul class="footer-links"><li><a href="#"><?php echo __('footer_faq'); ?></a></li><li><a href="#"><?php echo __('footer_contact'); ?></a></li></ul></div>
        </div>
        <div class="footer-bottom"><p><?php echo __('copyright'); ?></p></div>
    </footer>

    <script>
        // Gestion des onglets
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                button.classList.add('active');
                document.getElementById(button.dataset.tab).classList.add('active');
            });
        });

        // ========== MODIFICATION ARTICLE AJAX ==========
        function submitEditArticle(event) {
            event.preventDefault();
            const form = document.getElementById('editArticleForm');
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '⏳ Enregistrement...';
            submitBtn.disabled = true;
            fetch('<?php echo add_lang_param('centre_sante.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const articleCard = document.querySelector(`.glass-card[data-article-id="${data.article.id}"]`);
                    if (articleCard) {
                        articleCard.querySelector('.card-title').innerHTML = escapeHtml(data.article.titre);
                        const contentDiv = articleCard.querySelector('.card-body p');
                        if (contentDiv) contentDiv.innerHTML = nl2br(escapeHtml(data.article.contenu.substring(0,200))) + '...';
                        const imgElement = articleCard.querySelector('.card-body img');
                        if (imgElement && data.article.image) imgElement.src = data.article.image;
                        else if (!data.article.image && imgElement) imgElement.remove();
                        else if (data.article.image && !imgElement) {
                            const newImg = document.createElement('img');
                            newImg.src = data.article.image;
                            newImg.style.maxWidth = '100%';
                            newImg.style.maxHeight = '200px';
                            newImg.style.borderRadius = 'var(--border-radius-lg)';
                            newImg.style.marginBottom = '1rem';
                            articleCard.querySelector('.card-body').prepend(newImg);
                        }
                        const statusSpan = articleCard.querySelector('.status-badge');
                        if (statusSpan) {
                            statusSpan.textContent = '<?php echo __('waiting'); ?>';
                            statusSpan.className = 'status-badge status-pending';
                        }
                    }
                    showTemporaryMessage(data.message, 'success');
                    closeEditModal();
                    // Simple reload pour rafraîchir les badges
                    location.reload();
                } else {
                    showTemporaryMessage(data.message, 'error');
                }
            })
            .catch(err => {
                console.error('Erreur:', err);
                showTemporaryMessage('Erreur réseau', 'error');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }

        function showTemporaryMessage(message, type) {
            const container = document.querySelector('.tabs-container');
            const msgDiv = document.createElement('div');
            msgDiv.className = `message ${type}`;
            msgDiv.textContent = message;
            container.insertBefore(msgDiv, container.firstChild);
            setTimeout(() => msgDiv.remove(), 5000);
        }

        function nl2br(str) {
            if (!str) return '';
            return str.replace(/\n/g, '<br>');
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // ========== SUPPRESSION RENDEZ-VOUS AJAX ==========
        function deleteAppointment(rdvId, element) {
            if (!confirm('<?php echo __('delete_appointment'); ?> ?')) return;
            const formData = new FormData();
            formData.append('ajax', 'delete_appointment');
            formData.append('rdv_id', rdvId);
            fetch('<?php echo add_lang_param('centre_sante.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const card = document.querySelector(`.glass-card[data-rdv-id="${rdvId}"]`);
                    if (card) card.remove();
                    showTemporaryMessage(data.message, 'success');
                    // Mettre à jour le badge des RDV en attente
                    const pendingBadge = document.querySelector('.tab-btn[data-tab="rendezvous"] .pending-badge');
                    if (pendingBadge) {
                        let current = parseInt(pendingBadge.textContent);
                        pendingBadge.textContent = current - 1;
                        if (current - 1 <= 0) pendingBadge.remove();
                    }
                } else {
                    showTemporaryMessage(data.message, 'error');
                }
            })
            .catch(err => {
                console.error('Erreur:', err);
                showTemporaryMessage('Erreur réseau', 'error');
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-appointment-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const rdvId = this.getAttribute('data-rdv-id');
                    deleteAppointment(rdvId, this);
                });
            });
        });

        // ========== AUTRES FONCTIONS MODALS ==========
        function openValidateModal(rdvId) { document.getElementById('validate_rdv_id').value = rdvId; document.getElementById('validateModal').style.display = 'flex'; }
        function closeValidateModal() { document.getElementById('validateModal').style.display = 'none'; }
        function openRejectModal(rdvId) { document.getElementById('reject_rdv_id').value = rdvId; document.getElementById('rejectModal').style.display = 'flex'; }
        function closeRejectModal() { document.getElementById('rejectModal').style.display = 'none'; }
        function openEditModal(id, titre, contenu, image) {
            document.getElementById('edit_article_id').value = id;
            document.getElementById('edit_titre').value = titre;
            document.getElementById('edit_contenu').value = contenu;
            document.getElementById('edit_image_actuelle').value = image;
            document.getElementById('editImagePreview').innerHTML = image ? `<img src="${image}" style="max-width:100px; border-radius:0.5rem;">` : '';
            document.getElementById('editArticleModal').style.display = 'flex';
        }
        function closeEditModal() { document.getElementById('editArticleModal').style.display = 'none'; }
        function openEditProfModal(id, nom, prenoms, dateNaissance, exp, domaine, specialite, email, telephone, photo, actif) {
            document.getElementById('edit_prof_id').value = id;
            document.getElementById('edit_prof_nom').value = nom;
            document.getElementById('edit_prof_prenoms').value = prenoms;
            document.getElementById('edit_prof_date_naissance').value = dateNaissance;
            document.getElementById('edit_prof_annees_experience').value = exp;
            document.getElementById('edit_prof_domaine').value = domaine;
            document.getElementById('edit_prof_specialite').value = specialite || '';
            document.getElementById('edit_prof_email').value = email;
            document.getElementById('edit_prof_telephone').value = telephone || '';
            document.getElementById('edit_prof_photo_actuelle').value = photo || '';
            document.getElementById('edit_prof_actif').checked = actif;
            document.getElementById('editProfPhotoPreview').innerHTML = photo ? `<img src="${photo}" style="width:80px; height:80px; border-radius:50%;">` : '';
            document.getElementById('editProfModal').style.display = 'flex';
        }
        function closeEditProfModal() { document.getElementById('editProfModal').style.display = 'none'; }

        document.getElementById('edit_image_article')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { document.getElementById('editImagePreview').innerHTML = `<img src="${e.target.result}" style="max-width:100px; border-radius:0.5rem;">`; };
                reader.readAsDataURL(file);
            }
        });
        document.getElementById('edit_prof_photo')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { document.getElementById('editProfPhotoPreview').innerHTML = `<img src="${e.target.result}" style="width:80px; height:80px; border-radius:50%;">`; };
                reader.readAsDataURL(file);
            }
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeValidateModal(); closeRejectModal(); closeEditModal(); closeEditProfModal(); } });
        window.onclick = e => { if (e.target.classList.contains('modal')) { closeValidateModal(); closeRejectModal(); closeEditModal(); closeEditProfModal(); } };
        document.getElementById('code_rdv')?.addEventListener('input', function(e) { this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, ''); });
    </script>
</body>
</html>