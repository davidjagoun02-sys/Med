<?php
// service_admin.php - Version 2026 avec analyse IA automatique et traduction multilingue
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
        'page_title' => 'Medeval Admin 2026 - Tableau de bord',
        'admin_panel' => 'ADMIN PANEL',
        'profile' => 'Profil',
        'logout' => 'Déconnexion',
        'messages' => 'Messages',
        'your_permissions' => 'Vos permissions :',
        'perm_patients' => '👥 Patients',
        'perm_centres' => '🏥 Centres',
        'perm_rendezvous' => '📅 RDV',
        'perm_avis' => '⭐ Avis',
        'perm_articles' => '📝 Articles',
        'stats_patients' => 'Patients',
        'stats_agents' => 'Agents de santé',
        'stats_centres' => 'Centres',
        'stats_rdv' => 'Rendez-vous',
        'stats_avis' => 'Avis',
        'stats_articles' => 'Articles',
        'ia_title' => "IA d'analyse de sentiment",
        'ia_active' => '🟢 Active',
        'ia_inactive' => '🔴 Indisponible',
        'ia_avg_rating' => 'Note moyenne:',
        'ia_confidence' => 'Confiance:',
        'tab_centres' => 'Centres',
        'tab_agents' => 'Agents de santé',
        'tab_avis' => 'Avis',
        'tab_articles' => 'Articles',
        'tab_patients' => 'Patients',
        'tab_notifications' => 'Notifications',
        'centers_pending' => 'Centres en attente',
        'all_centers' => 'Tous les centres',
        'center_name' => 'Nom',
        'center_email' => 'Email',
        'center_specialty' => 'Spécialité',
        'center_status' => 'Statut',
        'status_validated' => 'Validé',
        'status_rejected' => 'Rejeté',
        'status_pending' => 'En attente',
        'actions' => 'Actions',
        'btn_validate' => '✅ Valider',
        'btn_reject' => '❌ Rejeter',
        'btn_delete' => '🗑️',
        'no_agents' => 'Aucun agent de santé',
        'total_agents' => 'Total agents',
        'avg_rating' => 'Note moyenne',
        'top3_global' => '🏆 TOP 3 MONDIAL',
        'global_rank' => 'Classement global:',
        'performance_by_domain' => '📊 Performance par domaine',
        'agents_list' => 'Liste complète des agents',
        'rank' => 'Rang',
        'agent' => 'Agent',
        'domain' => 'Domaine',
        'rating' => 'Note',
        'reviews' => 'Avis',
        'btn_delete_agent' => '🗑️',
        'no_pending_reviews' => 'Aucun avis en attente',
        'analyze_ia' => '🤖 Analyser par IA',
        'analysis_loading' => '🔄 Analyse en cours...',
        'analysis_error' => '❌ Erreur :',
        'network_error' => '❌ Erreur réseau :',
        'ia_sentiment' => 'Sentiment :',
        'ia_confidence_label' => 'Confiance :',
        'ia_note' => 'Note :',
        'ia_positive' => '😊 Positif',
        'ia_negative' => '😞 Négatif',
        'ia_neutral' => '😐 Neutre',
        'btn_approve' => '✅ Approuver',
        'btn_reject_review' => '❌ Rejeter',
        'no_pending_articles' => 'Aucun article en attente',
        'articles_pending' => 'Articles en attente',
        'articles_approved' => 'Articles approuvés',
        'articles_rejected' => 'Articles rejetés',
        'btn_read' => '📖 Lire',
        'btn_edit' => '✏️ Modifier',
        'btn_delete_article' => '🗑️ Supprimer',
        'reject_reason' => 'Raison :',
        'no_patients' => 'Aucun patient',
        'patient_name' => 'Nom',
        'patient_email' => 'Email',
        'patient_phone' => 'Téléphone',
        'patient_registration' => 'Inscription',
        'no_notifications' => 'Aucune notification',
        'mark_read' => '✓ Lu',
        'modal_approve_title' => '✅ Approuver l\'article',
        'modal_confirm_approve' => 'Confirmer l\'approbation de',
        'btn_confirm' => 'Confirmer',
        'btn_cancel' => 'Annuler',
        'modal_reject_title' => '❌ Rejeter l\'article',
        'modal_reject_reason' => 'Raison du rejet',
        'modal_edit_title' => '✏️ Modifier l\'article',
        'label_title' => 'Titre',
        'label_content' => 'Contenu',
        'btn_save' => 'Enregistrer',
        'footer_copyright' => '© 2026 Medeval - Admin Panel',
        'loading' => 'Chargement...',
    ],
    'en' => [
        'page_title' => 'Medeval Admin 2026 - Dashboard',
        'admin_panel' => 'ADMIN PANEL',
        'profile' => 'Profile',
        'logout' => 'Logout',
        'messages' => 'Messages',
        'your_permissions' => 'Your permissions:',
        'perm_patients' => '👥 Patients',
        'perm_centres' => '🏥 Centers',
        'perm_rendezvous' => '📅 Appointments',
        'perm_avis' => '⭐ Reviews',
        'perm_articles' => '📝 Articles',
        'stats_patients' => 'Patients',
        'stats_agents' => 'Health agents',
        'stats_centres' => 'Centers',
        'stats_rdv' => 'Appointments',
        'stats_avis' => 'Reviews',
        'stats_articles' => 'Articles',
        'ia_title' => 'AI Sentiment Analysis',
        'ia_active' => '🟢 Active',
        'ia_inactive' => '🔴 Unavailable',
        'ia_avg_rating' => 'Average rating:',
        'ia_confidence' => 'Confidence:',
        'tab_centres' => 'Centers',
        'tab_agents' => 'Health agents',
        'tab_avis' => 'Reviews',
        'tab_articles' => 'Articles',
        'tab_patients' => 'Patients',
        'tab_notifications' => 'Notifications',
        'centers_pending' => 'Pending centers',
        'all_centers' => 'All centers',
        'center_name' => 'Name',
        'center_email' => 'Email',
        'center_specialty' => 'Specialty',
        'center_status' => 'Status',
        'status_validated' => 'Validated',
        'status_rejected' => 'Rejected',
        'status_pending' => 'Pending',
        'actions' => 'Actions',
        'btn_validate' => '✅ Validate',
        'btn_reject' => '❌ Reject',
        'btn_delete' => '🗑️',
        'no_agents' => 'No health agents',
        'total_agents' => 'Total agents',
        'avg_rating' => 'Average rating',
        'top3_global' => '🏆 TOP 3 GLOBAL',
        'global_rank' => 'Global rank:',
        'performance_by_domain' => '📊 Performance by domain',
        'agents_list' => 'Complete agents list',
        'rank' => 'Rank',
        'agent' => 'Agent',
        'domain' => 'Domain',
        'rating' => 'Rating',
        'reviews' => 'Reviews',
        'btn_delete_agent' => '🗑️',
        'no_pending_reviews' => 'No pending reviews',
        'analyze_ia' => '🤖 Analyze by AI',
        'analysis_loading' => '🔄 Analysis in progress...',
        'analysis_error' => '❌ Error:',
        'network_error' => '❌ Network error:',
        'ia_sentiment' => 'Sentiment:',
        'ia_confidence_label' => 'Confidence:',
        'ia_note' => 'Rating:',
        'ia_positive' => '😊 Positive',
        'ia_negative' => '😞 Negative',
        'ia_neutral' => '😐 Neutral',
        'btn_approve' => '✅ Approve',
        'btn_reject_review' => '❌ Reject',
        'no_pending_articles' => 'No pending articles',
        'articles_pending' => 'Pending articles',
        'articles_approved' => 'Approved articles',
        'articles_rejected' => 'Rejected articles',
        'btn_read' => '📖 Read',
        'btn_edit' => '✏️ Edit',
        'btn_delete_article' => '🗑️ Delete',
        'reject_reason' => 'Reason:',
        'no_patients' => 'No patients',
        'patient_name' => 'Name',
        'patient_email' => 'Email',
        'patient_phone' => 'Phone',
        'patient_registration' => 'Registration',
        'no_notifications' => 'No notifications',
        'mark_read' => '✓ Mark read',
        'modal_approve_title' => '✅ Approve article',
        'modal_confirm_approve' => 'Confirm approval of',
        'btn_confirm' => 'Confirm',
        'btn_cancel' => 'Cancel',
        'modal_reject_title' => '❌ Reject article',
        'modal_reject_reason' => 'Reason for rejection',
        'modal_edit_title' => '✏️ Edit article',
        'label_title' => 'Title',
        'label_content' => 'Content',
        'btn_save' => 'Save',
        'footer_copyright' => '© 2026 Medeval - Admin Panel',
        'loading' => 'Loading...',
    ],
    'ru' => [
        'page_title' => 'Medeval Admin 2026 - Панель управления',
        'admin_panel' => 'ПАНЕЛЬ АДМИНА',
        'profile' => 'Профиль',
        'logout' => 'Выход',
        'messages' => 'Сообщения',
        'your_permissions' => 'Ваши права:',
        'perm_patients' => '👥 Пациенты',
        'perm_centres' => '🏥 Центры',
        'perm_rendezvous' => '📅 Записи',
        'perm_avis' => '⭐ Отзывы',
        'perm_articles' => '📝 Статьи',
        'stats_patients' => 'Пациенты',
        'stats_agents' => 'Специалисты',
        'stats_centres' => 'Центры',
        'stats_rdv' => 'Записи',
        'stats_avis' => 'Отзывы',
        'stats_articles' => 'Статьи',
        'ia_title' => 'Анализ тональности ИИ',
        'ia_active' => '🟢 Активна',
        'ia_inactive' => '🔴 Недоступна',
        'ia_avg_rating' => 'Средняя оценка:',
        'ia_confidence' => 'Достоверность:',
        'tab_centres' => 'Центры',
        'tab_agents' => 'Специалисты',
        'tab_avis' => 'Отзывы',
        'tab_articles' => 'Статьи',
        'tab_patients' => 'Пациенты',
        'tab_notifications' => 'Уведомления',
        'centers_pending' => 'Ожидающие центры',
        'all_centers' => 'Все центры',
        'center_name' => 'Название',
        'center_email' => 'Email',
        'center_specialty' => 'Специализация',
        'center_status' => 'Статус',
        'status_validated' => 'Подтвержден',
        'status_rejected' => 'Отклонен',
        'status_pending' => 'В ожидании',
        'actions' => 'Действия',
        'btn_validate' => '✅ Подтвердить',
        'btn_reject' => '❌ Отклонить',
        'btn_delete' => '🗑️',
        'no_agents' => 'Нет специалистов',
        'total_agents' => 'Всего специалистов',
        'avg_rating' => 'Средняя оценка',
        'top3_global' => '🏆 ТОП-3 МИРОВОЙ',
        'global_rank' => 'Мировой рейтинг:',
        'performance_by_domain' => '📊 Показатели по областям',
        'agents_list' => 'Полный список специалистов',
        'rank' => 'Место',
        'agent' => 'Специалист',
        'domain' => 'Область',
        'rating' => 'Оценка',
        'reviews' => 'Отзывов',
        'btn_delete_agent' => '🗑️',
        'no_pending_reviews' => 'Нет отзывов в ожидании',
        'analyze_ia' => '🤖 Анализ ИИ',
        'analysis_loading' => '🔄 Анализ...',
        'analysis_error' => '❌ Ошибка:',
        'network_error' => '❌ Сетевая ошибка:',
        'ia_sentiment' => 'Тональность:',
        'ia_confidence_label' => 'Достоверность:',
        'ia_note' => 'Оценка:',
        'ia_positive' => '😊 Положительный',
        'ia_negative' => '😞 Отрицательный',
        'ia_neutral' => '😐 Нейтральный',
        'btn_approve' => '✅ Одобрить',
        'btn_reject_review' => '❌ Отклонить',
        'no_pending_articles' => 'Нет статей в ожидании',
        'articles_pending' => 'Статьи в ожидании',
        'articles_approved' => 'Одобренные статьи',
        'articles_rejected' => 'Отклоненные статьи',
        'btn_read' => '📖 Читать',
        'btn_edit' => '✏️ Редактировать',
        'btn_delete_article' => '🗑️ Удалить',
        'reject_reason' => 'Причина:',
        'no_patients' => 'Нет пациентов',
        'patient_name' => 'Имя',
        'patient_email' => 'Email',
        'patient_phone' => 'Телефон',
        'patient_registration' => 'Регистрация',
        'no_notifications' => 'Нет уведомлений',
        'mark_read' => '✓ Прочитано',
        'modal_approve_title' => '✅ Одобрить статью',
        'modal_confirm_approve' => 'Подтвердить одобрение',
        'btn_confirm' => 'Подтвердить',
        'btn_cancel' => 'Отмена',
        'modal_reject_title' => '❌ Отклонить статью',
        'modal_reject_reason' => 'Причина отклонения',
        'modal_edit_title' => '✏️ Редактировать статью',
        'label_title' => 'Заголовок',
        'label_content' => 'Содержание',
        'btn_save' => 'Сохранить',
        'footer_copyright' => '© 2026 Medeval - Панель администратора',
        'loading' => 'Загрузка...',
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
$admin_info = get_admin_info($conn, $admin_id);
$est_super_admin = is_super_admin($conn, $admin_id);

// ============================================
// CRÉATION DE LA TABLE POUR LES ARTICLES EN ATTENTE
// ============================================
try {
    $stmt = $conn->query("SHOW COLUMNS FROM articles_sante LIKE 'statut_approbation'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN statut_approbation VARCHAR(20) DEFAULT 'en_attente' AFTER contenu");
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN approuve_par INT DEFAULT NULL AFTER statut_approbation");
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN date_approbation DATETIME DEFAULT NULL AFTER approuve_par");
        $conn->exec("ALTER TABLE articles_sante ADD COLUMN commentaire_rejet TEXT AFTER date_approbation");
    }
} catch(PDOException $e) {
    error_log("Erreur création colonnes articles: " . $e->getMessage());
}

// ============================================
// FONCTIONS DE CLASSEMENT DES PROFESSIONNELS
// ============================================
function calculer_classement_global($conn) {
    try {
        $sql_update = "UPDATE professionnels_sante p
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
                          )";
        $conn->exec($sql_update);
        
        $conn->exec("SET @rank = 0");
        $sql_rank = "UPDATE professionnels_sante p
                    SET classement_global = (@rank := @rank + 1)
                    ORDER BY p.moyenne_notes DESC, p.nombre_avis DESC, p.annees_experience DESC";
        $conn->exec($sql_rank);
        
        $conn->exec("SET @rank = 0");
        $conn->exec("SET @current_centre = 0");
        $sql_rank_centre = "UPDATE professionnels_sante p
                           SET classement_centre = 
                               CASE 
                                   WHEN @current_centre = centre_sante_id THEN @rank := @rank + 1
                                   ELSE @rank := 1
                               END,
                               @current_centre = centre_sante_id
                           ORDER BY centre_sante_id, moyenne_notes DESC, nombre_avis DESC";
        $conn->exec($sql_rank_centre);
        
        return true;
    } catch(PDOException $e) {
        error_log("Erreur calcul classement: " . $e->getMessage());
        return false;
    }
}

calculer_classement_global($conn);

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

$nombre_messages_non_lus = get_non_lus_messages($conn, 'admin', $admin_id);

// ============================================
// FONCTIONS D'INTÉGRATION DE L'IA
// ============================================

function analyser_avis_avec_ia($texte_avis) {
    $url = "http://localhost:8000/analyser";
    $data = array('textes' => array($texte_avis));
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    if ($http_code == 200 && $response) {
        $resultat = json_decode($response, true);
        if (isset($resultat['resultats'][0])) {
            $analyse = $resultat['resultats'][0];
            return array(
                'succes' => true,
                'note' => intval($analyse['note']),
                'label' => $analyse['label'],
                'confiance' => floatval($analyse['confiance'])
            );
        }
    }
    
    error_log("Erreur API IA (port 8000): HTTP $http_code - $curl_error");
    
    return array(
        'succes' => false,
        'note' => null,
        'confiance' => null,
        'erreur' => $curl_error
    );
}

function verifier_api_ia() {
    $ch = curl_init("http://localhost:8000/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
    curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($http_code == 200);
}

$api_ia_disponible = verifier_api_ia();

// ============================================
// TRAITEMENT DES FORMULAIRES
// ============================================

// Validation des centres
$message_centre = "";
$message_type_centre = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['valider_centre'])) {
    if (!check_permission($conn, $admin_id, 'centres')) {
        $message_centre = "Vous n'avez pas la permission de valider des centres.";
        $message_type_centre = "error";
    } else {
        $centre_id = $_POST['centre_id'];
        $action = $_POST['action'];
        try {
            $stmt = $conn->prepare("UPDATE centres_sante SET statut = :statut WHERE id = :id");
            $stmt->bindParam(':statut', $action);
            $stmt->bindParam(':id', $centre_id);
            if ($stmt->execute()) {
                $message_centre = "Centre de santé " . ($action == 'valide' ? 'validé' : 'rejeté') . " avec succès!";
                $message_type_centre = "success";
                log_admin_action($conn, $admin_id, 'valider_centre', "Centre #$centre_id " . $action);
            }
        } catch(PDOException $e) {
            $message_centre = "Erreur: " . $e->getMessage();
            $message_type_centre = "error";
        }
    }
}

// Validation des avis avec IA
$message_avis = "";
$message_type_avis = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['valider_avis'])) {
    if (!check_permission($conn, $admin_id, 'avis')) {
        $message_avis = "Vous n'avez pas la permission de valider des avis.";
        $message_type_avis = "error";
    } else {
        $avis_id = $_POST['avis_id'];
        $action = $_POST['action'];
        $note_ia = null;
        $confiance_ia = null;
        try {
            $stmt = $conn->prepare("SELECT commentaire FROM avis WHERE id = :id");
            $stmt->bindParam(':id', $avis_id);
            $stmt->execute();
            $avis = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($action == 'valide' && $api_ia_disponible && !empty($avis['commentaire'])) {
                $analyse = analyser_avis_avec_ia($avis['commentaire']);
                if ($analyse['succes']) {
                    $note_ia = $analyse['note'];
                    $confiance_ia = $analyse['confiance'];
                }
            }
            
            if ($note_ia !== null) {
                $stmt = $conn->prepare("UPDATE avis SET statut_validation = :statut, note_ia = :note_ia, confiance_ia = :confiance_ia WHERE id = :id");
                $stmt->bindParam(':note_ia', $note_ia);
                $stmt->bindParam(':confiance_ia', $confiance_ia);
            } else {
                $stmt = $conn->prepare("UPDATE avis SET statut_validation = :statut WHERE id = :id");
            }
            $stmt->bindParam(':statut', $action);
            $stmt->bindParam(':id', $avis_id);
            
            if ($stmt->execute()) {
                $message_avis = "Avis " . ($action == 'valide' ? 'validé' : 'rejeté') . " avec succès!";
                if ($note_ia) {
                    $message_avis .= " Note IA attribuée : $note_ia/5 (confiance: " . round($confiance_ia * 100) . "%)";
                }
                $message_type_avis = "success";
                log_admin_action($conn, $admin_id, 'valider_avis', "Avis #$avis_id " . $action);
                calculer_classement_global($conn);
            }
        } catch(PDOException $e) {
            $message_avis = "Erreur: " . $e->getMessage();
            $message_type_avis = "error";
        }
    }
}

// ============================================
// ENDPOINT AJAX : Analyser un avis sans le valider
// ============================================
if (isset($_GET['ajax']) && $_GET['ajax'] === 'analyser_avis' && isset($_GET['avis_id']) && check_permission($conn, $admin_id, 'avis')) {
    header('Content-Type: application/json');
    $avis_id = (int)$_GET['avis_id'];
    try {
        $stmt = $conn->prepare("SELECT commentaire FROM avis WHERE id = ?");
        $stmt->execute([$avis_id]);
        $avis = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$avis || empty($avis['commentaire'])) {
            echo json_encode(['succes' => false, 'erreur' => 'Avis introuvable ou vide']);
            exit();
        }
        $analyse = analyser_avis_avec_ia($avis['commentaire']);
        if ($analyse['succes']) {
            echo json_encode([
                'succes' => true,
                'note' => $analyse['note'],
                'label' => $analyse['label'],
                'confiance' => $analyse['confiance']
            ]);
        } else {
            echo json_encode(['succes' => false, 'erreur' => $analyse['erreur'] ?? 'Échec de l\'analyse']);
        }
    } catch(PDOException $e) {
        echo json_encode(['succes' => false, 'erreur' => $e->getMessage()]);
    }
    exit();
}

// ============================================
// GESTION DES ARTICLES AVEC APPROBATION
// ============================================
$message_article = "";
$message_type_article = "";

// Approuver un article
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approuver_article'])) {
    if (!check_permission($conn, $admin_id, 'articles')) {
        $message_article = "Vous n'avez pas la permission d'approuver des articles.";
        $message_type_article = "error";
    } else {
        $article_id = $_POST['article_id'];
        try {
            $stmt = $conn->prepare("UPDATE articles_sante SET statut_approbation = 'approuve', approuve_par = :admin_id, date_approbation = NOW() WHERE id = :id");
            $stmt->bindParam(':admin_id', $admin_id);
            $stmt->bindParam(':id', $article_id);
            if ($stmt->execute()) {
                $message_article = "Article approuvé avec succès! Il est maintenant visible publiquement.";
                $message_type_article = "success";
                $stmt_info = $conn->prepare("SELECT a.*, cs.nom as centre_nom FROM articles_sante a JOIN centres_sante cs ON a.centre_sante_id = cs.id WHERE a.id = :id");
                $stmt_info->bindParam(':id', $article_id);
                $stmt_info->execute();
                $article_info = $stmt_info->fetch(PDO::FETCH_ASSOC);
                try {
                    $conn->exec("
                        CREATE TABLE IF NOT EXISTS notifications_centre (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            centre_id INT NOT NULL,
                            message TEXT NOT NULL,
                            type VARCHAR(50),
                            lu BOOLEAN DEFAULT FALSE,
                            date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            INDEX (centre_id),
                            INDEX (lu)
                        )
                    ");
                    $notif_msg = "Félicitations! Votre article \"" . $article_info['titre'] . "\" a été approuvé par l'administration et est maintenant publié.";
                    $stmt_notif = $conn->prepare("INSERT INTO notifications_centre (centre_id, message, type) VALUES (:centre_id, :message, 'article_approuve')");
                    $stmt_notif->bindParam(':centre_id', $article_info['centre_sante_id']);
                    $stmt_notif->bindParam(':message', $notif_msg);
                    $stmt_notif->execute();
                } catch(PDOException $e) {}
                log_admin_action($conn, $admin_id, 'approuver_article', "Article #$article_id approuvé");
            }
        } catch(PDOException $e) {
            $message_article = "Erreur: " . $e->getMessage();
            $message_type_article = "error";
        }
    }
}

// Rejeter un article
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rejeter_article'])) {
    if (!check_permission($conn, $admin_id, 'articles')) {
        $message_article = "Vous n'avez pas la permission de rejeter des articles.";
        $message_type_article = "error";
    } else {
        $article_id = $_POST['article_id'];
        $commentaire_rejet = trim($_POST['commentaire_rejet'] ?? '');
        if (empty($commentaire_rejet)) {
            $message_article = "Veuillez fournir une raison pour le rejet.";
            $message_type_article = "error";
        } else {
            try {
                $stmt = $conn->prepare("UPDATE articles_sante SET statut_approbation = 'rejete', approuve_par = :admin_id, date_approbation = NOW(), commentaire_rejet = :commentaire WHERE id = :id");
                $stmt->bindParam(':admin_id', $admin_id);
                $stmt->bindParam(':commentaire', $commentaire_rejet);
                $stmt->bindParam(':id', $article_id);
                if ($stmt->execute()) {
                    $message_article = "Article rejeté avec succès!";
                    $message_type_article = "success";
                    $stmt_info = $conn->prepare("SELECT a.*, cs.nom as centre_nom FROM articles_sante a JOIN centres_sante cs ON a.centre_sante_id = cs.id WHERE a.id = :id");
                    $stmt_info->bindParam(':id', $article_id);
                    $stmt_info->execute();
                    $article_info = $stmt_info->fetch(PDO::FETCH_ASSOC);
                    try {
                        $notif_msg = "Votre article \"" . $article_info['titre'] . "\" a été rejeté. Raison : " . $commentaire_rejet;
                        $stmt_notif = $conn->prepare("INSERT INTO notifications_centre (centre_id, message, type) VALUES (:centre_id, :message, 'article_rejete')");
                        $stmt_notif->bindParam(':centre_id', $article_info['centre_sante_id']);
                        $stmt_notif->bindParam(':message', $notif_msg);
                        $stmt_notif->execute();
                    } catch(PDOException $e) {}
                    log_admin_action($conn, $admin_id, 'rejeter_article', "Article #$article_id rejeté: $commentaire_rejet");
                }
            } catch(PDOException $e) {
                $message_article = "Erreur: " . $e->getMessage();
                $message_type_article = "error";
            }
        }
    }
}

// Modifier un article
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_article'])) {
    if (!check_permission($conn, $admin_id, 'articles')) {
        $message_article = "Vous n'avez pas la permission de modifier des articles.";
        $message_type_article = "error";
    } else {
        $article_id = $_POST['article_id'];
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);
        if (empty($titre) || empty($contenu)) {
            $message_article = "Tous les champs sont obligatoires.";
            $message_type_article = "error";
        } else {
            try {
                $stmt = $conn->prepare("UPDATE articles_sante SET titre = :titre, contenu = :contenu WHERE id = :id");
                $stmt->bindParam(':titre', $titre);
                $stmt->bindParam(':contenu', $contenu);
                $stmt->bindParam(':id', $article_id);
                if ($stmt->execute()) {
                    $message_article = "Article modifié avec succès!";
                    $message_type_article = "success";
                    log_admin_action($conn, $admin_id, 'modifier_article', "Article #$article_id modifié");
                }
            } catch(PDOException $e) {
                $message_article = "Erreur: " . $e->getMessage();
                $message_type_article = "error";
            }
        }
    }
}

// Supprimer un article
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_article'])) {
    if (!check_permission($conn, $admin_id, 'articles')) {
        $message_article = "Vous n'avez pas la permission de supprimer des articles.";
        $message_type_article = "error";
    } else {
        $article_id = $_POST['article_id'];
        try {
            $stmt_img = $conn->prepare("SELECT image FROM articles_sante WHERE id = :id");
            $stmt_img->bindParam(':id', $article_id);
            $stmt_img->execute();
            $article = $stmt_img->fetch(PDO::FETCH_ASSOC);
            if (!empty($article['image']) && file_exists($article['image'])) {
                unlink($article['image']);
            }
            $stmt = $conn->prepare("DELETE FROM articles_sante WHERE id = :id");
            $stmt->bindParam(':id', $article_id);
            if ($stmt->execute()) {
                $message_article = "Article supprimé avec succès!";
                $message_type_article = "success";
                log_admin_action($conn, $admin_id, 'supprimer_article', "Article #$article_id supprimé");
            }
        } catch(PDOException $e) {
            $message_article = "Erreur: " . $e->getMessage();
            $message_type_article = "error";
        }
    }
}

// ============================================
// SUPPRESSION PATIENT/CENTRE/AGENT
// ============================================
$message_admin = "";
$message_type_admin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_agent'])) {
    if (!check_permission($conn, $admin_id, 'centres')) {
        $message_admin = "Vous n'avez pas la permission de supprimer des agents.";
        $message_type_admin = "error";
    } else {
        $agent_id = $_POST['agent_id'];
        try {
            $photo_stmt = $conn->prepare("SELECT photo FROM professionnels_sante WHERE id = :id");
            $photo_stmt->bindParam(':id', $agent_id);
            $photo_stmt->execute();
            $agent = $photo_stmt->fetch(PDO::FETCH_ASSOC);
            if ($agent && !empty($agent['photo']) && file_exists($agent['photo'])) {
                unlink($agent['photo']);
            }
            $stmt = $conn->prepare("DELETE FROM professionnels_sante WHERE id = :id");
            $stmt->bindParam(':id', $agent_id);
            if ($stmt->execute()) {
                $message_admin = "Agent de santé supprimé avec succès!";
                $message_type_admin = "success";
                log_admin_action($conn, $admin_id, 'supprimer_agent', "Agent #$agent_id supprimé");
                calculer_classement_global($conn);
            }
        } catch(PDOException $e) {
            $message_admin = "Erreur: " . $e->getMessage();
            $message_type_admin = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_patient'])) {
    if (!check_permission($conn, $admin_id, 'patients')) {
        $message_admin = "Vous n'avez pas la permission de supprimer des patients.";
        $message_type_admin = "error";
    } else {
        $patient_id = $_POST['patient_id'];
        try {
            $stmt = $conn->prepare("DELETE FROM notifications WHERE patient_id = :patient_id");
            $stmt->bindParam(':patient_id', $patient_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE a FROM avis a JOIN rendez_vous rv ON a.rendez_vous_id = rv.id WHERE rv.patient_id = :patient_id");
            $stmt->bindParam(':patient_id', $patient_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE FROM rendez_vous WHERE patient_id = :patient_id");
            $stmt->bindParam(':patient_id', $patient_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE FROM patients WHERE id = :patient_id");
            $stmt->bindParam(':patient_id', $patient_id);
            if ($stmt->execute()) {
                $message_admin = "Patient supprimé avec succès!";
                $message_type_admin = "success";
                log_admin_action($conn, $admin_id, 'supprimer_patient', "Patient #$patient_id supprimé");
            }
        } catch(PDOException $e) {
            $message_admin = "Erreur: " . $e->getMessage();
            $message_type_admin = "error";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['supprimer_centre'])) {
    if (!check_permission($conn, $admin_id, 'centres')) {
        $message_admin = "Vous n'avez pas la permission de supprimer des centres.";
        $message_type_admin = "error";
    } else {
        $centre_id = $_POST['centre_id'];
        try {
            $stmt = $conn->prepare("DELETE FROM articles_sante WHERE centre_sante_id = :centre_id");
            $stmt->bindParam(':centre_id', $centre_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE a FROM avis a JOIN rendez_vous rv ON a.rendez_vous_id = rv.id WHERE rv.centre_sante_id = :centre_id");
            $stmt->bindParam(':centre_id', $centre_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE FROM rendez_vous WHERE centre_sante_id = :centre_id");
            $stmt->bindParam(':centre_id', $centre_id);
            $stmt->execute();
            $stmt = $conn->prepare("DELETE FROM centres_sante WHERE id = :centre_id");
            $stmt->bindParam(':centre_id', $centre_id);
            if ($stmt->execute()) {
                $message_admin = "Centre de santé supprimé avec succès!";
                $message_type_admin = "success";
                log_admin_action($conn, $admin_id, 'supprimer_centre', "Centre #$centre_id supprimé");
            }
        } catch(PDOException $e) {
            $message_admin = "Erreur: " . $e->getMessage();
            $message_type_admin = "error";
        }
    }
}

// ============================================
// RÉCUPÉRATION DES DONNÉES
// ============================================

// Centres en attente
$centres_attente = [];
if (check_permission($conn, $admin_id, 'centres')) {
    try {
        $stmt = $conn->prepare("SELECT * FROM centres_sante WHERE statut = 'en_attente' ORDER BY date_inscription DESC");
        $stmt->execute();
        $centres_attente = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// Avis en attente
$avis_attente = [];
if (check_permission($conn, $admin_id, 'avis')) {
    try {
        $stmt = $conn->prepare("
            SELECT a.*, rv.patient_nom, rv.date_heure, cs.nom as centre_nom, cs.id as centre_id
            FROM avis a 
            JOIN rendez_vous rv ON a.rendez_vous_id = rv.id 
            JOIN centres_sante cs ON rv.centre_sante_id = cs.id 
            WHERE a.statut_validation = 'en_attente'
            ORDER BY a.date_creation DESC
        ");
        $stmt->execute();
        $avis_attente = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// Tous les patients
$patients = [];
if (check_permission($conn, $admin_id, 'patients')) {
    try {
        $stmt = $conn->prepare("SELECT * FROM patients ORDER BY date_inscription DESC");
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// Tous les centres
$centres = [];
if (check_permission($conn, $admin_id, 'centres')) {
    try {
        $stmt = $conn->prepare("SELECT * FROM centres_sante ORDER BY date_inscription DESC");
        $stmt->execute();
        $centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {}
}

// Tous les agents de santé (professionnels)
$agents_sante = [];
if (check_permission($conn, $admin_id, 'centres')) {
    try {
        $stmt = $conn->prepare("
            SELECT p.*, cs.nom as centre_nom, cs.email as centre_email 
            FROM professionnels_sante p 
            JOIN centres_sante cs ON p.centre_sante_id = cs.id 
            ORDER BY p.classement_global ASC
        ");
        $stmt->execute();
        $agents_sante = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Erreur récupération agents: " . $e->getMessage());
    }
}

// Statistiques des agents
$stats_agents = [
    'total' => count($agents_sante),
    'moyenne_globale' => 0,
    'top_3' => [],
    'par_domaine' => []
];

if (!empty($agents_sante)) {
    $somme_notes = 0;
    foreach ($agents_sante as $agent) {
        $somme_notes += $agent['moyenne_notes'];
    }
    $stats_agents['moyenne_globale'] = round($somme_notes / count($agents_sante), 1);
    $stats_agents['top_3'] = array_slice($agents_sante, 0, 3);
    $domaines = [];
    foreach ($agents_sante as $agent) {
        $domaine = $agent['domaine'];
        if (!isset($domaines[$domaine])) {
            $domaines[$domaine] = ['total' => 0, 'somme_notes' => 0];
        }
        $domaines[$domaine]['total']++;
        $domaines[$domaine]['somme_notes'] += $agent['moyenne_notes'];
    }
    foreach ($domaines as $domaine => $data) {
        $stats_agents['par_domaine'][$domaine] = [
            'total' => $data['total'],
            'moyenne' => round($data['somme_notes'] / $data['total'], 1)
        ];
    }
}

// ============================================
// RÉCUPÉRATION DES ARTICLES AVEC STATUTS
// ============================================
$articles_en_attente = [];
$articles_approuves = [];
$articles_rejetes = [];

if (check_permission($conn, $admin_id, 'articles')) {
    try {
        $stmt = $conn->prepare("
            SELECT a.*, cs.nom as centre_nom, cs.email as centre_email, cs.logo as centre_logo
            FROM articles_sante a 
            JOIN centres_sante cs ON a.centre_sante_id = cs.id 
            WHERE a.statut_approbation = 'en_attente'
            ORDER BY a.date_publication DESC
        ");
        $stmt->execute();
        $articles_en_attente = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("
            SELECT a.*, cs.nom as centre_nom, cs.email as centre_email, cs.logo as centre_logo, adm.nom_utilisateur as approuve_par_nom
            FROM articles_sante a 
            JOIN centres_sante cs ON a.centre_sante_id = cs.id 
            LEFT JOIN admin adm ON a.approuve_par = adm.id
            WHERE a.statut_approbation = 'approuve'
            ORDER BY a.date_approbation DESC
        ");
        $stmt->execute();
        $articles_approuves = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("
            SELECT a.*, cs.nom as centre_nom, cs.email as centre_email, cs.logo as centre_logo, adm.nom_utilisateur as approuve_par_nom
            FROM articles_sante a 
            JOIN centres_sante cs ON a.centre_sante_id = cs.id 
            LEFT JOIN admin adm ON a.approuve_par = adm.id
            WHERE a.statut_approbation = 'rejete'
            ORDER BY a.date_approbation DESC
        ");
        $stmt->execute();
        $articles_rejetes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Erreur récupération articles: " . $e->getMessage());
    }
}

// Notifications
$notifications = [];
try {
    $stmt = $conn->prepare("
        SELECT n.*, p.nom as patient_nom
        FROM notifications n
        LEFT JOIN patients p ON n.patient_id = p.id
        ORDER BY n.date_creation DESC
        LIMIT 50
    ");
    $stmt->execute();
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// ============================================
// STATISTIQUES GLOBALES
// ============================================
$stats = [];
try {
    if (check_permission($conn, $admin_id, 'patients')) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total_patients FROM patients");
        $stmt->execute();
        $stats['total_patients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_patients'];
    }
    if (check_permission($conn, $admin_id, 'centres')) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total_centres FROM centres_sante");
        $stmt->execute();
        $stats['total_centres'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_centres'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_centres_valides FROM centres_sante WHERE statut = 'valide'");
        $stmt->execute();
        $stats['total_centres_valides'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_centres_valides'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_centres_attente FROM centres_sante WHERE statut = 'en_attente'");
        $stmt->execute();
        $stats['total_centres_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_centres_attente'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_agents FROM professionnels_sante");
        $stmt->execute();
        $stats['total_agents'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_agents'];
    }
    if (check_permission($conn, $admin_id, 'rendezvous')) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total_rdv FROM rendez_vous");
        $stmt->execute();
        $stats['total_rdv'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_rdv'];
    }
    if (check_permission($conn, $admin_id, 'avis')) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total_avis FROM avis");
        $stmt->execute();
        $stats['total_avis'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_avis'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_avis_attente FROM avis WHERE statut_validation = 'en_attente'");
        $stmt->execute();
        $stats['total_avis_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_avis_attente'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_avis_ia FROM avis WHERE note_ia IS NOT NULL");
        $stmt->execute();
        $stats['total_avis_ia'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_avis_ia'];
        $stmt = $conn->prepare("SELECT AVG(confiance_ia) as confiance_moyenne FROM avis WHERE confiance_ia IS NOT NULL");
        $stmt->execute();
        $confiance = $stmt->fetch(PDO::FETCH_ASSOC)['confiance_moyenne'];
        $stats['confiance_moyenne'] = $confiance ? round($confiance * 100, 1) : 0;
        $stmt = $conn->prepare("SELECT AVG(note_ia) as note_moyenne_ia FROM avis WHERE note_ia IS NOT NULL");
        $stmt->execute();
        $stats['note_moyenne_ia'] = round($stmt->fetch(PDO::FETCH_ASSOC)['note_moyenne_ia'] ?? 0, 1);
    }
    if (check_permission($conn, $admin_id, 'articles')) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total_articles FROM articles_sante");
        $stmt->execute();
        $stats['total_articles'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_articles'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_articles_attente FROM articles_sante WHERE statut_approbation = 'en_attente'");
        $stmt->execute();
        $stats['articles_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_articles_attente'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total_articles_approuves FROM articles_sante WHERE statut_approbation = 'approuve'");
        $stmt->execute();
        $stats['articles_approuves'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_articles_approuves'];
    }
    $stmt = $conn->prepare("SELECT COUNT(*) as total_notifications FROM notifications");
    $stmt->execute();
    $stats['total_notifications'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_notifications'];
} catch(PDOException $e) {
    error_log("Erreur stats: " . $e->getMessage());
}

$notifications_non_lues = array_filter($notifications, function($n) { return !$n['lu']; });
$nombre_notifications_non_lues = count($notifications_non_lues);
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
            --ai-purple: #8B5CF6;
            --agent-blue: #3B82F6;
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
            --gradient-ai: linear-gradient(135deg, var(--ai-purple) 0%, var(--primary) 100%);
            --gradient-agent: linear-gradient(135deg, var(--agent-blue) 0%, var(--primary) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            --gradient-success: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
            --gradient-warning: linear-gradient(135deg, var(--warning) 0%, #FBBF24 100%);
            --blur: blur(10px);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
            --transition-fast: 0.2s ease;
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
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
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

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            opacity: 0.5;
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

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-badge {
            background: var(--gradient-ai);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            border: 1px solid var(--glass-border);
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .role-badge {
            padding: 0.2rem 0.6rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .role-super {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #1F2937;
        }

        .role-admin {
            background: var(--gradient-primary);
            color: white;
        }

        .role-mod {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
        }

        /* ===== BOUTONS ===== */
        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            font-size: 0.9rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-success {
            background: var(--gradient-success);
            color: white;
        }

        .btn-danger {
            background: var(--gradient-danger);
            color: white;
        }

        .btn-warning {
            background: var(--gradient-warning);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-sm {
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
        }

        .btn-message {
            background: var(--gradient-primary);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius-full);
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
            width: 18px;
            height: 18px;
            font-size: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* ===== MAIN ===== */
        .main-container {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 0 2rem;
            animation: slideUp 0.8s ease;
        }

        .permission-info {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            padding: 1rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .permission-tag {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            background: var(--gray-100);
            color: var(--gray-600);
            margin-right: 0.5rem;
        }

        .permission-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--secondary-dark);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            padding: 1.2rem;
            border: 1px solid var(--glass-border);
            transition: var(--transition-normal);
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .stat-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: var(--warning);
            color: var(--gray-800);
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
        }

        .ia-status {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            padding: 1rem;
            margin-bottom: 2rem;
            border: 2px solid var(--ai-purple);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .ia-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .ia-badge {
            width: 50px;
            height: 50px;
            border-radius: var(--border-radius-md);
            background: var(--gradient-ai);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .tabs-container {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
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
            padding: 0.8rem 1.5rem;
            background: transparent;
            border: none;
            color: var(--gray-600);
            font-weight: 600;
            cursor: pointer;
            border-radius: var(--border-radius-full);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-btn:hover {
            background: rgba(124, 58, 237, 0.05);
            color: var(--primary);
        }

        .tab-btn.active {
            background: var(--gradient-primary);
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .tab-badge {
            background: var(--danger);
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            transition: var(--transition-normal);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-2xl);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .card-badge {
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--secondary-dark);
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .badge-info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--agent-blue);
        }

        .card-footer {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .article-image-thumb {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: var(--border-radius-md);
            margin-bottom: 1rem;
        }

        .reject-comment {
            background: rgba(239, 68, 68, 0.05);
            padding: 0.8rem;
            border-radius: var(--border-radius-md);
            margin-top: 0.5rem;
            font-size: 0.85rem;
            border-left: 3px solid var(--danger);
        }

        .table-container {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 1rem;
            background: var(--gray-100);
        }

        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .status-badge {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: var(--border-radius-full);
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-confirmed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--secondary-dark);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-rejected {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .ranking-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            font-weight: 600;
        }

        .ranking-1 {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #1F2937;
        }

        .ranking-2 {
            background: linear-gradient(135deg, #C0C0C0, #A0A0A0);
            color: #1F2937;
        }

        .ranking-3 {
            background: linear-gradient(135deg, #CD7F32, #B87333);
            color: white;
        }

        .ranking-top10 {
            background: rgba(59, 130, 246, 0.2);
            color: var(--agent-blue);
        }

        .notifications-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            background: var(--light);
            border-radius: var(--border-radius-md);
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-left: 4px solid transparent;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-item.unread {
            border-left-color: var(--primary);
            background: linear-gradient(90deg, rgba(124, 58, 237, 0.05), var(--light));
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background: var(--glass);
            border-radius: var(--border-radius-2xl);
            color: var(--gray-500);
        }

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
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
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
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
        }

        .footer {
            background: var(--gray-900);
            color: white;
            padding: 2rem;
            margin-top: 3rem;
        }

        .footer-content {
            max-width: 1600px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-800);
        }

        /* ===== NOUVEAUX STYLES POUR L'ANALYSE IA ===== */
        .ia-analysis {
            margin-top: 1rem;
            padding: 0.8rem;
            background: rgba(139, 92, 246, 0.1);
            border-radius: 12px;
        }
        .ia-result {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .ia-note-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .progress-bar-container {
            flex: 1;
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.5s ease;
        }
        .ia-label {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .label-positif { background: rgba(16,185,129,0.2); color: var(--secondary-dark); }
        .label-negatif { background: rgba(239,68,68,0.2); color: var(--danger); }
        .label-neutre  { background: rgba(245,158,11,0.2); color: var(--warning); }
        .confiance-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--glass);
            font-size: 0.7rem;
            font-weight: bold;
        }
        .loader {
            text-align: center;
            color: var(--gray-500);
            animation: pulse 1s infinite;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            .user-info {
                flex-direction: column;
                width: 100%;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
            .tabs-header {
                flex-direction: column;
            }
            .tab-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Language switcher */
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
        @media (max-width: 768px) {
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
    <div class="bg-animation"></div>

    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text">Medeval</span>
                <span class="logo-badge"><?php echo __('admin_panel'); ?></span>
            </div>
            <div class="user-info">
                <div class="admin-card">
                    <div class="admin-avatar">
                        <?php echo strtoupper(substr($_SESSION['admin_nom'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div>
                        <strong><?php echo $_SESSION['admin_nom'] ?? 'Admin'; ?></strong>
                        <span class="role-badge <?php 
                            if ($est_super_admin) echo 'role-super';
                            elseif ($admin_info['role'] == 'moderator') echo 'role-mod';
                            else echo 'role-admin';
                        ?>">
                            <?php 
                                if ($est_super_admin) echo 'Super';
                                elseif ($admin_info['role'] == 'moderator') echo 'Mod';
                                else echo 'Admin';
                            ?>
                        </span>
                    </div>
                </div>
                <a href="<?php echo add_lang_param('messages/inbox.php'); ?>" class="btn-message">
                    <span>📬</span> <?php echo __('messages'); ?>
                    <?php if ($nombre_messages_non_lus > 0): ?>
                        <span class="badge-message"><?php echo $nombre_messages_non_lus; ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo add_lang_param('profil_admin.php'); ?>" class="btn btn-outline"><?php echo __('profile'); ?></a>
                <a href="<?php echo add_lang_param('logout_admin.php'); ?>" class="btn btn-danger"><?php echo __('logout'); ?></a>

                <!-- Language switcher -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-container">
        <?php if (!empty($message_centre)) { ?>
            <div class="message <?php echo $message_type_centre; ?>"><?php echo $message_centre; ?></div>
        <?php } ?>
        <?php if (!empty($message_avis)) { ?>
            <div class="message <?php echo $message_type_avis; ?>"><?php echo $message_avis; ?></div>
        <?php } ?>
        <?php if (!empty($message_article)) { ?>
            <div class="message <?php echo $message_type_article; ?>"><?php echo $message_article; ?></div>
        <?php } ?>
        <?php if (!empty($message_admin)) { ?>
            <div class="message <?php echo $message_type_admin; ?>"><?php echo $message_admin; ?></div>
        <?php } ?>

        <div class="permission-info">
            <div>
                <strong><?php echo __('your_permissions'); ?></strong>
                <?php if (check_permission($conn, $admin_id, 'patients')): ?>
                    <span class="permission-tag permission-active"><?php echo __('perm_patients'); ?></span>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'centres')): ?>
                    <span class="permission-tag permission-active"><?php echo __('perm_centres'); ?></span>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'rendezvous')): ?>
                    <span class="permission-tag permission-active"><?php echo __('perm_rendezvous'); ?></span>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'avis')): ?>
                    <span class="permission-tag permission-active"><?php echo __('perm_avis'); ?></span>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'articles')): ?>
                    <span class="permission-tag permission-active"><?php echo __('perm_articles'); ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="stats-grid">
            <?php if (isset($stats['total_patients'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_patients']; ?></div>
                <div class="stat-label"><?php echo __('stats_patients'); ?></div>
            </div>
            <?php endif; ?>
            <?php if (isset($stats['total_agents'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_agents']; ?></div>
                <div class="stat-label"><?php echo __('stats_agents'); ?></div>
            </div>
            <?php endif; ?>
            <?php if (isset($stats['total_centres'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_centres']; ?></div>
                <div class="stat-label"><?php echo __('stats_centres'); ?></div>
                <?php if (($stats['total_centres_attente'] ?? 0) > 0): ?>
                    <span class="stat-badge"><?php echo $stats['total_centres_attente']; ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php if (isset($stats['total_rdv'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_rdv']; ?></div>
                <div class="stat-label"><?php echo __('stats_rdv'); ?></div>
            </div>
            <?php endif; ?>
            <?php if (isset($stats['total_avis'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_avis']; ?></div>
                <div class="stat-label"><?php echo __('stats_avis'); ?></div>
                <?php if (($stats['total_avis_attente'] ?? 0) > 0): ?>
                    <span class="stat-badge"><?php echo $stats['total_avis_attente']; ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php if (isset($stats['total_articles'])): ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_articles']; ?></div>
                <div class="stat-label"><?php echo __('stats_articles'); ?></div>
                <?php if (($stats['articles_attente'] ?? 0) > 0): ?>
                    <span class="stat-badge" style="background: var(--warning);"><?php echo $stats['articles_attente']; ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if (check_permission($conn, $admin_id, 'avis')): ?>
        <div class="ia-status">
            <div class="ia-info">
                <div class="ia-badge">🤖</div>
                <div>
                    <h3><?php echo __('ia_title'); ?></h3>
                    <p><?php echo $api_ia_disponible ? __('ia_active') : __('ia_inactive'); ?></p>
                </div>
            </div>
            <?php if ($api_ia_disponible && isset($stats['note_moyenne_ia'])): ?>
            <div>
                <strong><?php echo __('ia_avg_rating'); ?> <?php echo $stats['note_moyenne_ia']; ?>★</strong>
                <span><?php echo __('ia_confidence'); ?> <?php echo $stats['confiance_moyenne']; ?>%</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="tabs-container">
            <div class="tabs-header">
                <?php if (check_permission($conn, $admin_id, 'centres')): ?>
                <button class="tab-btn <?php echo !empty($centres_attente) ? 'active' : ''; ?>" data-tab="centres">
                    <span>🏥</span> <?php echo __('tab_centres'); ?>
                    <?php if (!empty($centres_attente)): ?>
                        <span class="tab-badge"><?php echo count($centres_attente); ?></span>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'centres')): ?>
                <button class="tab-btn" data-tab="agents">
                    <span>👨‍⚕️</span> <?php echo __('tab_agents'); ?>
                    <?php if (!empty($agents_sante)): ?>
                        <span class="tab-badge" style="background: var(--agent-blue);"><?php echo count($agents_sante); ?></span>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'avis')): ?>
                <button class="tab-btn" data-tab="avis">
                    <span>⭐</span> <?php echo __('tab_avis'); ?>
                    <?php if (!empty($avis_attente)): ?>
                        <span class="tab-badge"><?php echo count($avis_attente); ?></span>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'articles')): ?>
                <button class="tab-btn <?php echo empty($centres_attente) && empty($avis_attente) && !empty($articles_en_attente) ? 'active' : ''; ?>" data-tab="articles">
                    <span>📝</span> <?php echo __('tab_articles'); ?>
                    <?php if (!empty($articles_en_attente)): ?>
                        <span class="tab-badge"><?php echo count($articles_en_attente); ?></span>
                    <?php endif; ?>
                </button>
                <?php endif; ?>
                <?php if (check_permission($conn, $admin_id, 'patients')): ?>
                <button class="tab-btn" data-tab="patients">
                    <span>👥</span> <?php echo __('tab_patients'); ?>
                </button>
                <?php endif; ?>
                <button class="tab-btn" data-tab="notifications">
                    <span>🔔</span> <?php echo __('tab_notifications'); ?>
                    <?php if (!empty($notifications_non_lues)): ?>
                        <span class="tab-badge"><?php echo count($notifications_non_lues); ?></span>
                    <?php endif; ?>
                </button>
            </div>

            <!-- Tab Centres -->
            <?php if (check_permission($conn, $admin_id, 'centres')): ?>
            <div class="tab-content <?php echo !empty($centres_attente) ? 'active' : ''; ?>" id="centres">
                <?php if (!empty($centres_attente)): ?>
                <h3><?php echo __('centers_pending'); ?></h3>
                <div class="cards-grid">
                    <?php foreach ($centres_attente as $centre): ?>
                    <div class="glass-card">
                        <div class="card-header">
                            <span class="card-title"><?php echo htmlspecialchars($centre['nom']); ?></span>
                            <span class="card-badge badge-warning"><?php echo __('status_pending'); ?></span>
                        </div>
                        <div class="card-body">
                            <p>📍 <?php echo htmlspecialchars($centre['adresse']); ?></p>
                            <p>📞 <?php echo htmlspecialchars($centre['telephone']); ?></p>
                            <p>✉️ <?php echo htmlspecialchars($centre['email']); ?></p>
                            <p>🎯 <?php echo htmlspecialchars($centre['specialite']); ?></p>
                        </div>
                        <div class="card-footer">
                            <form method="POST">
                                <input type="hidden" name="valider_centre" value="1">
                                <input type="hidden" name="centre_id" value="<?php echo $centre['id']; ?>">
                                <input type="hidden" name="action" value="valide">
                                <button type="submit" class="btn btn-success btn-sm"><?php echo __('btn_validate'); ?></button>
                            </form>
                            <form method="POST">
                                <input type="hidden" name="valider_centre" value="1">
                                <input type="hidden" name="centre_id" value="<?php echo $centre['id']; ?>">
                                <input type="hidden" name="action" value="rejete">
                                <button type="submit" class="btn btn-danger btn-sm"><?php echo __('btn_reject'); ?></button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($centres)): ?>
                <h3><?php echo __('all_centers'); ?></h3>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr><th><?php echo __('center_name'); ?></th><th><?php echo __('center_email'); ?></th><th><?php echo __('center_specialty'); ?></th><th><?php echo __('center_status'); ?></th><th><?php echo __('actions'); ?></th> </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($centres as $centre): ?>
                             <tr>
                                 <td><?php echo htmlspecialchars($centre['nom']); ?></td>
                                 <td><?php echo htmlspecialchars($centre['email']); ?></td>
                                 <td><?php echo htmlspecialchars($centre['specialite']); ?></td>
                                 <td><?php if ($centre['statut'] == 'valide'): ?><span class="status-badge status-confirmed"><?php echo __('status_validated'); ?></span><?php elseif ($centre['statut'] == 'rejete'): ?><span class="status-badge status-rejected"><?php echo __('status_rejected'); ?></span><?php else: ?><span class="status-badge status-pending"><?php echo __('status_pending'); ?></span><?php endif; ?></td>
                                 <td><form method="POST"><input type="hidden" name="supprimer_centre" value="1"><input type="hidden" name="centre_id" value="<?php echo $centre['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __('btn_delete'); ?>')"><?php echo __('btn_delete'); ?></button></form></td>
                             </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tab Agents -->
            <?php if (check_permission($conn, $admin_id, 'centres')): ?>
            <div class="tab-content" id="agents">
                <?php if (empty($agents_sante)): ?>
                <div class="empty-state"><div class="empty-icon">👨‍⚕️</div><h3><?php echo __('no_agents'); ?></h3></div>
                <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                    <div class="stat-card"><div class="stat-number"><?php echo $stats_agents['total']; ?></div><div class="stat-label"><?php echo __('total_agents'); ?></div></div>
                    <div class="stat-card"><div class="stat-number"><?php echo $stats_agents['moyenne_globale']; ?>/5</div><div class="stat-label"><?php echo __('avg_rating'); ?></div></div>
                </div>
                <?php if (!empty($stats_agents['top_3'])): ?>
                <h3 style="margin: 2rem 0 1rem;"><?php echo __('top3_global'); ?></h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
                    <?php foreach ($stats_agents['top_3'] as $index => $agent): 
                        $medal = $index == 0 ? '🥇' : ($index == 1 ? '🥈' : '🥉');
                    ?>
                    <div style="background: linear-gradient(135deg, var(--primary) 0%, var(--agent-blue) 100%); color: white; border-radius: 15px; padding: 1.5rem; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $medal; ?></div>
                        <?php if (!empty($agent['photo'])): ?><img src="<?php echo $agent['photo']; ?>" style="width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; border: 3px solid white;"><?php else: ?><div style="width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 1rem; background: white; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 2rem;"><?php echo strtoupper(substr($agent['prenoms'],0,1).substr($agent['nom'],0,1)); ?></div><?php endif; ?>
                        <h4><?php echo htmlspecialchars($agent['prenoms'].' '.$agent['nom']); ?></h4>
                        <p>🏥 <?php echo htmlspecialchars($agent['centre_nom']); ?></p>
                        <p>⭐ <?php echo number_format($agent['moyenne_notes'],1); ?>/5 (<?php echo $agent['nombre_avis']; ?> <?php echo __('reviews'); ?>)</p>
                        <p><?php echo __('global_rank'); ?> #<?php echo $agent['classement_global']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($stats_agents['par_domaine'])): ?>
                <h3 style="margin: 2rem 0 1rem;"><?php echo __('performance_by_domain'); ?></h3>
                <div style="background: var(--glass); padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem;">
                    <?php foreach ($stats_agents['par_domaine'] as $domaine => $data): ?>
                    <div style="margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.3rem;"><span><strong><?php echo htmlspecialchars($domaine); ?></strong></span><span>⭐ <?php echo $data['moyenne']; ?>/5 (<?php echo $data['total']; ?> <?php echo __('agents_list'); ?>)</span></div>
                        <div style="height: 8px; background: var(--gray-200); border-radius: 10px;"><div style="height: 100%; width: <?php echo ($data['moyenne']/5)*100; ?>%; background: var(--gradient-agent); border-radius: 10px;"></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <h3 style="margin: 2rem 0 1rem;"><?php echo __('agents_list'); ?> (<?php echo count($agents_sante); ?>)</h3>
                <div class="table-container">
                    <table class="data-table">
                        <thead> <tr><th><?php echo __('rank'); ?></th><th><?php echo __('agent'); ?></th><th><?php echo __('center_name'); ?></th><th><?php echo __('domain'); ?></th><th><?php echo __('rating'); ?></th><th><?php echo __('reviews'); ?></th><th><?php echo __('actions'); ?></th></tr> </thead>
                        <tbody>
                            <?php foreach ($agents_sante as $agent): 
                                $rank_badge = '';
                                if ($agent['classement_global'] == 1) $rank_badge = 'ranking-1';
                                elseif ($agent['classement_global'] == 2) $rank_badge = 'ranking-2';
                                elseif ($agent['classement_global'] == 3) $rank_badge = 'ranking-3';
                                elseif ($agent['classement_global'] <= 10) $rank_badge = 'ranking-top10';
                            ?>
                            <tr>
                                <td><span class="ranking-badge <?php echo $rank_badge; ?>">#<?php echo $agent['classement_global']; ?></span></td>
                                <td><div style="display: flex; align-items: center; gap: 0.5rem;"><?php if (!empty($agent['photo'])): ?><img src="<?php echo $agent['photo']; ?>" style="width:30px;height:30px;border-radius:50%;"><?php else: ?><div style="width:30px;height:30px;border-radius:50%;background:var(--gradient-agent);display:flex;align-items:center;justify-content:center;color:white;"><?php echo strtoupper(substr($agent['prenoms'],0,1).substr($agent['nom'],0,1)); ?></div><?php endif; ?><strong><?php echo htmlspecialchars($agent['prenoms'].' '.$agent['nom']); ?></strong></div></td>
                                <td><?php echo htmlspecialchars($agent['centre_nom']); ?></td>
                                <td><?php echo htmlspecialchars($agent['domaine']); ?></td>
                                <td>⭐ <?php echo number_format($agent['moyenne_notes'],1); ?></td>
                                <td><?php echo $agent['nombre_avis']; ?></td>
                                <td><form method="POST"><input type="hidden" name="supprimer_agent" value="1"><input type="hidden" name="agent_id" value="<?php echo $agent['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __('btn_delete_agent'); ?>')"><?php echo __('btn_delete_agent'); ?></button></form></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tab Avis avec analyse IA automatique -->
            <?php if (check_permission($conn, $admin_id, 'avis')): ?>
            <div class="tab-content" id="avis">
                <?php if (empty($avis_attente)): ?>
                <div class="empty-state"><div class="empty-icon">✅</div><h3><?php echo __('no_pending_reviews'); ?></h3></div>
                <?php else: ?>
                <div class="cards-grid">
                    <?php foreach ($avis_attente as $avis): ?>
                    <div class="glass-card" id="avis-card-<?php echo $avis['id']; ?>">
                        <div class="card-header">
                            <span class="card-title">👤 <?php echo htmlspecialchars($avis['patient_nom']); ?></span>
                            <span class="card-badge badge-warning"><?php echo __('status_pending'); ?></span>
                        </div>
                        <div class="card-body">
                            <p>🏥 <?php echo htmlspecialchars($avis['centre_nom']); ?></p>
                            <p>📝 <?php echo nl2br(htmlspecialchars($avis['commentaire'])); ?></p>
                            <div id="ia-analysis-<?php echo $avis['id']; ?>" class="ia-analysis" style="display: none;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                    <strong>🤖 <?php echo __('ia_title'); ?></strong>
                                    <button class="btn btn-sm btn-outline" onclick="hideAnalysis(<?php echo $avis['id']; ?>)">✖</button>
                                </div>
                                <div id="ia-result-<?php echo $avis['id']; ?>" class="ia-result"></div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-info btn-sm" onclick="analyzeAvis(<?php echo $avis['id']; ?>)"><?php echo __('analyze_ia'); ?></button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="valider_avis" value="1">
                                <input type="hidden" name="avis_id" value="<?php echo $avis['id']; ?>">
                                <input type="hidden" name="action" value="valide">
                                <button type="submit" class="btn btn-success btn-sm"><?php echo __('btn_validate'); ?></button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="valider_avis" value="1">
                                <input type="hidden" name="avis_id" value="<?php echo $avis['id']; ?>">
                                <input type="hidden" name="action" value="rejete">
                                <button type="submit" class="btn btn-danger btn-sm"><?php echo __('btn_reject_review'); ?></button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tab Articles -->
            <?php if (check_permission($conn, $admin_id, 'articles')): ?>
            <div class="tab-content <?php echo empty($centres_attente) && empty($avis_attente) && !empty($articles_en_attente) ? 'active' : ''; ?>" id="articles">
                <?php if (!empty($articles_en_attente)): ?>
                <h3><?php echo __('articles_pending'); ?> (<?php echo count($articles_en_attente); ?>)</h3>
                <div class="cards-grid">
                    <?php foreach ($articles_en_attente as $article): ?>
                    <div class="glass-card">
                        <div class="card-header"><span class="card-title"><?php echo htmlspecialchars($article['titre']); ?></span><span class="card-badge badge-warning"><?php echo __('status_pending'); ?></span></div>
                        <div class="card-body"><?php if (!empty($article['image'])): ?><img src="<?php echo $article['image']; ?>" class="article-image-thumb"><?php endif; ?><p>🏥 <?php echo htmlspecialchars($article['centre_nom']); ?></p><p><?php echo substr(strip_tags($article['contenu']),0,100); ?>...</p></div>
                        <div class="card-footer"><a href="<?php echo add_lang_param('article.php?id='.$article['id']); ?>" target="_blank" class="btn btn-outline btn-sm"><?php echo __('btn_read'); ?></a><button class="btn btn-success btn-sm" onclick="openApproveModal(<?php echo $article['id']; ?>, '<?php echo addslashes($article['titre']); ?>')"><?php echo __('btn_approve'); ?></button><button class="btn btn-danger btn-sm" onclick="openRejectArticleModal(<?php echo $article['id']; ?>, '<?php echo addslashes($article['titre']); ?>')"><?php echo __('btn_reject'); ?></button><button class="btn btn-warning btn-sm" onclick="openEditArticleModal(<?php echo $article['id']; ?>, '<?php echo addslashes($article['titre']); ?>', `<?php echo addslashes($article['contenu']); ?>`)"><?php echo __('btn_edit'); ?></button></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($articles_approuves)): ?>
                <h3><?php echo __('articles_approved'); ?> (<?php echo count($articles_approuves); ?>)</h3>
                <div class="cards-grid">
                    <?php foreach ($articles_approuves as $article): ?>
                    <div class="glass-card">
                        <div class="card-header"><span class="card-title"><?php echo htmlspecialchars($article['titre']); ?></span><span class="card-badge badge-success"><?php echo __('status_validated'); ?></span></div>
                        <div class="card-body"><?php if (!empty($article['image'])): ?><img src="<?php echo $article['image']; ?>" class="article-image-thumb"><?php endif; ?><p>🏥 <?php echo htmlspecialchars($article['centre_nom']); ?></p></div>
                        <div class="card-footer"><a href="<?php echo add_lang_param('article.php?id='.$article['id']); ?>" target="_blank" class="btn btn-outline btn-sm"><?php echo __('btn_read'); ?></a><form method="POST"><input type="hidden" name="supprimer_article" value="1"><input type="hidden" name="article_id" value="<?php echo $article['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __('btn_delete_article'); ?>')"><?php echo __('btn_delete_article'); ?></button></form></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($articles_rejetes)): ?>
                <h3><?php echo __('articles_rejected'); ?> (<?php echo count($articles_rejetes); ?>)</h3>
                <div class="cards-grid">
                    <?php foreach ($articles_rejetes as $article): ?>
                    <div class="glass-card">
                        <div class="card-header"><span class="card-title"><?php echo htmlspecialchars($article['titre']); ?></span><span class="card-badge badge-danger"><?php echo __('status_rejected'); ?></span></div>
                        <div class="card-body"><?php if (!empty($article['image'])): ?><img src="<?php echo $article['image']; ?>" class="article-image-thumb"><?php endif; ?><p>🏥 <?php echo htmlspecialchars($article['centre_nom']); ?></p><?php if (!empty($article['commentaire_rejet'])): ?><div class="reject-comment"><strong><?php echo __('reject_reason'); ?></strong> <?php echo nl2br(htmlspecialchars($article['commentaire_rejet'])); ?></div><?php endif; ?></div>
                        <div class="card-footer"><a href="<?php echo add_lang_param('article.php?id='.$article['id']); ?>" target="_blank" class="btn btn-outline btn-sm"><?php echo __('btn_read'); ?></a><form method="POST"><input type="hidden" name="supprimer_article" value="1"><input type="hidden" name="article_id" value="<?php echo $article['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __('btn_delete_article'); ?>')"><?php echo __('btn_delete_article'); ?></button></form></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tab Patients -->
            <?php if (check_permission($conn, $admin_id, 'patients')): ?>
            <div class="tab-content" id="patients">
                <?php if (empty($patients)): ?>
                <div class="empty-state"><div class="empty-icon">👥</div><h3><?php echo __('no_patients'); ?></h3></div>
                <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead> <tr><th><?php echo __('patient_name'); ?></th><th><?php echo __('patient_email'); ?></th><th><?php echo __('patient_phone'); ?></th><th><?php echo __('patient_registration'); ?></th><th><?php echo __('actions'); ?></th></tr> </thead>
                        <tbody>
                            <?php foreach ($patients as $patient): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($patient['nom']); ?></td>
                                <td><?php echo htmlspecialchars($patient['email']); ?></td>
                                <td><?php echo htmlspecialchars($patient['telephone']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($patient['date_inscription'])); ?></td>
                                <td><form method="POST"><input type="hidden" name="supprimer_patient" value="1"><input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('<?php echo __('btn_delete'); ?>')"><?php echo __('btn_delete'); ?></button></form></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Tab Notifications -->
            <div class="tab-content" id="notifications">
                <?php if (empty($notifications)): ?>
                <div class="empty-state"><div class="empty-icon">🔔</div><h3><?php echo __('no_notifications'); ?></h3></div>
                <?php else: ?>
                <div class="notifications-list">
                    <?php foreach ($notifications as $notif): ?>
                    <div class="notification-item <?php echo !$notif['lu'] ? 'unread' : ''; ?>">
                        <div><div><?php echo htmlspecialchars($notif['message']); ?></div><small><?php echo date('d/m/Y H:i', strtotime($notif['date_creation'])); ?></small></div>
                        <?php if (!$notif['lu']): ?><form method="POST"><input type="hidden" name="marquer_lu" value="1"><input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>"><button type="submit" class="btn btn-success btn-sm"><?php echo __('mark_read'); ?></button></form><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modals -->
    <div class="modal" id="approveArticleModal">
        <div class="modal-content">
            <div class="modal-header"><h3><?php echo __('modal_approve_title'); ?></h3><button class="close-btn" onclick="closeApproveModal()">&times;</button></div>
            <form method="POST"><input type="hidden" name="approuver_article" value="1"><input type="hidden" name="article_id" id="approve_article_id"><p><?php echo __('modal_confirm_approve'); ?> <strong id="approve_article_title"></strong> ?</p><div class="card-footer"><button type="submit" class="btn btn-success"><?php echo __('btn_confirm'); ?></button><button type="button" class="btn btn-outline" onclick="closeApproveModal()"><?php echo __('btn_cancel'); ?></button></div></form>
        </div>
    </div>
    <div class="modal" id="rejectArticleModal">
        <div class="modal-content">
            <div class="modal-header"><h3><?php echo __('modal_reject_title'); ?></h3><button class="close-btn" onclick="closeRejectArticleModal()">&times;</button></div>
            <form method="POST"><input type="hidden" name="rejeter_article" value="1"><input type="hidden" name="article_id" id="reject_article_id"><p><?php echo __('modal_reject_title'); ?> <strong id="reject_article_title"></strong></p><div class="form-group"><label><?php echo __('modal_reject_reason'); ?></label><textarea name="commentaire_rejet" class="form-control" required></textarea></div><div class="card-footer"><button type="submit" class="btn btn-danger"><?php echo __('btn_reject'); ?></button><button type="button" class="btn btn-outline" onclick="closeRejectArticleModal()"><?php echo __('btn_cancel'); ?></button></div></form>
        </div>
    </div>
    <div class="modal" id="editArticleModal">
        <div class="modal-content">
            <div class="modal-header"><h3><?php echo __('modal_edit_title'); ?></h3><button class="close-btn" onclick="closeEditArticleModal()">&times;</button></div>
            <form method="POST"><input type="hidden" name="modifier_article" value="1"><input type="hidden" name="article_id" id="edit_article_id"><div class="form-group"><label><?php echo __('label_title'); ?></label><input type="text" name="titre" id="edit_titre" class="form-control" required></div><div class="form-group"><label><?php echo __('label_content'); ?></label><textarea name="contenu" id="edit_contenu" class="form-control" required rows="6"></textarea></div><div class="card-footer"><button type="submit" class="btn btn-success"><?php echo __('btn_save'); ?></button><button type="button" class="btn btn-outline" onclick="closeEditArticleModal()"><?php echo __('btn_cancel'); ?></button></div></form>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column"><h3>Medeval</h3><ul class="footer-links"><li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('nav_accueil'); ?></a></li><li><a href="<?php echo add_lang_param('service.php'); ?>"><?php echo __('nav_services'); ?></a></li></ul></div>
            <div class="footer-column"><h3><?php echo __('profile'); ?></h3><ul class="footer-links"><li><a href="<?php echo add_lang_param('profil_admin.php'); ?>"><?php echo __('profile'); ?></a></li><li><a href="<?php echo add_lang_param('messages/inbox.php'); ?>"><?php echo __('messages'); ?></a></li></ul></div>
        </div>
        <div class="footer-bottom"><p><?php echo __('footer_copyright'); ?></p></div>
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

        // Fonction d'analyse IA
        async function analyzeAvis(avisId) {
            const resultDiv = document.getElementById('ia-result-' + avisId);
            const analysisDiv = document.getElementById('ia-analysis-' + avisId);
            if (analysisDiv.style.display !== 'none') return;
            analysisDiv.style.display = 'block';
            resultDiv.innerHTML = '<div class="loader">🔄 <?php echo __('analysis_loading'); ?></div>';
            try {
                const response = await fetch(`service_admin.php?ajax=analyser_avis&avis_id=${avisId}&lang=<?php echo $langue; ?>`);
                const data = await response.json();
                if (data.succes) {
                    const note = data.note;
                    const label = data.label;
                    const confiance = data.confiance;
                    let barColor = '#10B981';
                    if (note <= 2) barColor = '#EF4444';
                    else if (note <= 3.5) barColor = '#F59E0B';
                    let labelClass = '', labelText = '';
                    if (label === 'positif') { labelClass = 'label-positif'; labelText = '<?php echo __('ia_positive'); ?>'; }
                    else if (label === 'negatif') { labelClass = 'label-negatif'; labelText = '<?php echo __('ia_negative'); ?>'; }
                    else { labelClass = 'label-neutre'; labelText = '<?php echo __('ia_neutral'); ?>'; }
                    resultDiv.innerHTML = `
                        <div class="ia-note-bar">
                            <span style="font-weight:600;"><?php echo __('ia_note'); ?></span>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: ${(note/5)*100}%; background: ${barColor};"></div>
                            </div>
                            <span>${note}/5</span>
                        </div>
                        <div>
                            <span style="font-weight:600;"><?php echo __('ia_sentiment'); ?></span>
                            <span class="ia-label ${labelClass}">${labelText}</span>
                        </div>
                        <div>
                            <span style="font-weight:600;"><?php echo __('ia_confidence_label'); ?></span>
                            <span class="confiance-circle" style="background: rgba(139,92,246,0.2); color: var(--primary);">${Math.round(confiance*100)}%</span>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `<div style="color: red;">❌ <?php echo __('analysis_error'); ?> ${data.erreur}</div>`;
                }
            } catch (error) {
                resultDiv.innerHTML = `<div style="color: red;">❌ <?php echo __('network_error'); ?> ${error.message}</div>`;
            }
        }

        function hideAnalysis(avisId) {
            document.getElementById('ia-analysis-' + avisId).style.display = 'none';
        }

        // Analyse automatique des avis en attente
        async function autoAnalyzeAvis() {
            const avisIds = [];
            document.querySelectorAll('#avis .glass-card').forEach(card => {
                const match = card.id.match(/avis-card-(\d+)/);
                if (match) avisIds.push(match[1]);
            });
            for (let avisId of avisIds) {
                await analyzeAvis(avisId);
                await new Promise(resolve => setTimeout(resolve, 500));
            }
        }

        // Lancer l'analyse automatique lors de l'affichage de l'onglet "Avis"
        const avisTab = document.querySelector('.tab-btn[data-tab="avis"]');
        if (avisTab) {
            avisTab.addEventListener('click', () => {
                if (!window.avisAutoAnalyzed) {
                    autoAnalyzeAvis();
                    window.avisAutoAnalyzed = true;
                }
            });
            if (avisTab.classList.contains('active')) {
                autoAnalyzeAvis();
                window.avisAutoAnalyzed = true;
            }
        }

        // Modals
        function openApproveModal(id, titre) {
            document.getElementById('approve_article_id').value = id;
            document.getElementById('approve_article_title').textContent = titre;
            document.getElementById('approveArticleModal').style.display = 'flex';
        }
        function closeApproveModal() { document.getElementById('approveArticleModal').style.display = 'none'; }
        function openRejectArticleModal(id, titre) {
            document.getElementById('reject_article_id').value = id;
            document.getElementById('reject_article_title').textContent = titre;
            document.getElementById('rejectArticleModal').style.display = 'flex';
        }
        function closeRejectArticleModal() { document.getElementById('rejectArticleModal').style.display = 'none'; }
        function openEditArticleModal(id, titre, contenu) {
            document.getElementById('edit_article_id').value = id;
            document.getElementById('edit_titre').value = titre;
            document.getElementById('edit_contenu').value = contenu;
            document.getElementById('editArticleModal').style.display = 'flex';
        }
        function closeEditArticleModal() { document.getElementById('editArticleModal').style.display = 'none'; }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeApproveModal();
                closeRejectArticleModal();
                closeEditArticleModal();
            }
        });
        setInterval(() => window.location.reload(), 60000);
    </script>
</body>
</html>