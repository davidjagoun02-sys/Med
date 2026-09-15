<?php
// diagnostic_avis.php - Outil de diagnostic des avis (multilingue)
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
        'page_title' => 'Diagnostic Avis',
        'header_title' => '🔍 DIAGNOSTIC COMPLET DES AVIS',
        'db_connection_success' => '✅ Connexion à la base de données réussie',
        'db_connection_error' => '❌ Erreur de connexion: ',
        'table_structure_title' => '1. Structure de la table "avis"',
        'col_field' => 'Champ',
        'col_type' => 'Type',
        'col_null' => 'Null',
        'col_key' => 'Clé',
        'col_default' => 'Défaut',
        'all_columns_present' => '✅ Toutes les colonnes requises sont présentes',
        'missing_columns' => '❌ Colonnes manquantes : ',
        'stats_title' => '2. Statistiques des avis',
        'total_reviews' => '📊 Total des avis dans la base : ',
        'status' => 'Statut',
        'count' => 'Nombre',
        'pending' => 'en_attente',
        'valid' => 'valide',
        'rejected' => 'rejete',
        'latest_reviews_title' => '3. Derniers avis enregistrés (max 10)',
        'no_reviews' => '⚠️ Aucun avis trouvé dans la base de données',
        'id' => 'ID',
        'patient' => 'Patient',
        'center' => 'Centre',
        'comment' => 'Commentaire',
        'ia_rating' => 'Note IA',
        'date' => 'Date',
        'unknown' => 'Inconnu',
        'admin_query_title' => '4. Simulation de la requête admin',
        'pending_reviews_admin' => '📋 Avis en attente trouvés par la requête admin : ',
        'no_pending_reviews' => '⚠️ Aucun avis en attente trouvé par la requête admin',
        'admin_query_error' => '❌ Erreur dans la requête admin : ',
        'insert_test_title' => '5. Test d\'insertion d\'un avis',
        'insert_test_success' => '✅ Test d\'insertion réussi ! ID de test : ',
        'insert_test_comment' => 'Commentaire : "',
        'insert_test_failure' => '❌ Échec du test d\'insertion : ',
        'no_appointment_for_test' => '⚠️ Aucun rendez-vous trouvé pour le test d\'insertion',
        'ia_api_title' => '6. Vérification de l\'API IA',
        'ia_api_accessible' => '✅ API IA accessible sur http://localhost:8001/',
        'ia_api_inaccessible' => '❌ API IA non accessible (code ',
        'ia_api_error' => ') - ',
        'ia_api_instruction' => '💡 Pour lancer l\'API : <code>cd C:\Users\User\iA && python api_auto_port.py</code>',
        'recommendations_title' => '7. Recommandations',
        'no_reviews_recommend' => '⚠️ Aucun avis dans la base de données.',
        'no_reviews_action' => '👉 <strong>Action :</strong> Vérifiez que les patients peuvent bien soumettre des avis dans service.php',
        'pending_reviews_none' => '⚠️ Des avis existent mais aucun n\'est en attente.',
        'pending_reviews_action' => '👉 <strong>Action :</strong> Vérifiez que le champ "statut_validation" est bien "en_attente" pour les nouveaux avis',
        'pending_reviews_ok' => '✅ Des avis en attente existent et devraient apparaître dans l\'admin.',
        'pending_reviews_check' => '👉 Vérifiez que service_admin.php est bien à jour avec la dernière version.',
        // Language
        'lang_fr' => 'Français',
        'lang_en' => 'English',
        'lang_ru' => 'Русский',
        'back_to_admin' => '← Retour à l\'administration',
    ],
    'en' => [
        'page_title' => 'Review Diagnostic',
        'header_title' => '🔍 COMPLETE REVIEW DIAGNOSTIC',
        'db_connection_success' => '✅ Database connection successful',
        'db_connection_error' => '❌ Database connection error: ',
        'table_structure_title' => '1. Structure of table "avis"',
        'col_field' => 'Field',
        'col_type' => 'Type',
        'col_null' => 'Null',
        'col_key' => 'Key',
        'col_default' => 'Default',
        'all_columns_present' => '✅ All required columns are present',
        'missing_columns' => '❌ Missing columns: ',
        'stats_title' => '2. Review statistics',
        'total_reviews' => '📊 Total reviews in database: ',
        'status' => 'Status',
        'count' => 'Count',
        'pending' => 'pending',
        'valid' => 'valid',
        'rejected' => 'rejected',
        'latest_reviews_title' => '3. Latest recorded reviews (max 10)',
        'no_reviews' => '⚠️ No reviews found in the database',
        'id' => 'ID',
        'patient' => 'Patient',
        'center' => 'Center',
        'comment' => 'Comment',
        'ia_rating' => 'AI Rating',
        'date' => 'Date',
        'unknown' => 'Unknown',
        'admin_query_title' => '4. Admin query simulation',
        'pending_reviews_admin' => '📋 Pending reviews found by admin query: ',
        'no_pending_reviews' => '⚠️ No pending reviews found by admin query',
        'admin_query_error' => '❌ Error in admin query: ',
        'insert_test_title' => '5. Review insertion test',
        'insert_test_success' => '✅ Insertion test successful! Test ID: ',
        'insert_test_comment' => 'Comment: "',
        'insert_test_failure' => '❌ Insertion test failed: ',
        'no_appointment_for_test' => '⚠️ No appointment found for insertion test',
        'ia_api_title' => '6. AI API check',
        'ia_api_accessible' => '✅ AI API accessible at http://localhost:8001/',
        'ia_api_inaccessible' => '❌ AI API not accessible (code ',
        'ia_api_error' => ') - ',
        'ia_api_instruction' => '💡 To start the API: <code>cd C:\Users\User\iA && python api_auto_port.py</code>',
        'recommendations_title' => '7. Recommendations',
        'no_reviews_recommend' => '⚠️ No reviews in the database.',
        'no_reviews_action' => '👉 <strong>Action:</strong> Check that patients can submit reviews in service.php',
        'pending_reviews_none' => '⚠️ Reviews exist but none are pending.',
        'pending_reviews_action' => '👉 <strong>Action:</strong> Check that the "statut_validation" field is "en_attente" for new reviews',
        'pending_reviews_ok' => '✅ Pending reviews exist and should appear in the admin panel.',
        'pending_reviews_check' => '👉 Make sure service_admin.php is up to date with the latest version.',
        'lang_fr' => 'French',
        'lang_en' => 'English',
        'lang_ru' => 'Russian',
        'back_to_admin' => '← Back to admin panel',
    ],
    'ru' => [
        'page_title' => 'Диагностика отзывов',
        'header_title' => '🔍 ПОЛНАЯ ДИАГНОСТИКА ОТЗЫВОВ',
        'db_connection_success' => '✅ Подключение к базе данных успешно',
        'db_connection_error' => '❌ Ошибка подключения к базе данных: ',
        'table_structure_title' => '1. Структура таблицы "avis"',
        'col_field' => 'Поле',
        'col_type' => 'Тип',
        'col_null' => 'Null',
        'col_key' => 'Ключ',
        'col_default' => 'По умолчанию',
        'all_columns_present' => '✅ Все обязательные поля присутствуют',
        'missing_columns' => '❌ Отсутствующие поля: ',
        'stats_title' => '2. Статистика отзывов',
        'total_reviews' => '📊 Всего отзывов в базе: ',
        'status' => 'Статус',
        'count' => 'Количество',
        'pending' => 'в ожидании',
        'valid' => 'одобрено',
        'rejected' => 'отклонено',
        'latest_reviews_title' => '3. Последние добавленные отзывы (макс. 10)',
        'no_reviews' => '⚠️ Отзывы не найдены в базе данных',
        'id' => 'ID',
        'patient' => 'Пациент',
        'center' => 'Центр',
        'comment' => 'Комментарий',
        'ia_rating' => 'Оценка ИИ',
        'date' => 'Дата',
        'unknown' => 'Неизвестно',
        'admin_query_title' => '4. Симуляция запроса администратора',
        'pending_reviews_admin' => '📋 Ожидающие отзывы, найденные запросом администратора: ',
        'no_pending_reviews' => '⚠️ Ожидающие отзывы не найдены запросом администратора',
        'admin_query_error' => '❌ Ошибка в запросе администратора: ',
        'insert_test_title' => '5. Тест вставки отзыва',
        'insert_test_success' => '✅ Тест вставки успешен! ID теста: ',
        'insert_test_comment' => 'Комментарий: "',
        'insert_test_failure' => '❌ Ошибка вставки теста: ',
        'no_appointment_for_test' => '⚠️ Запись не найдена для теста вставки',
        'ia_api_title' => '6. Проверка API ИИ',
        'ia_api_accessible' => '✅ API ИИ доступен по адресу http://localhost:8001/',
        'ia_api_inaccessible' => '❌ API ИИ недоступен (код ',
        'ia_api_error' => ') - ',
        'ia_api_instruction' => '💡 Для запуска API: <code>cd C:\Users\User\iA && python api_auto_port.py</code>',
        'recommendations_title' => '7. Рекомендации',
        'no_reviews_recommend' => '⚠️ В базе данных нет отзывов.',
        'no_reviews_action' => '👉 <strong>Действие:</strong> Проверьте, могут ли пациенты оставлять отзывы в service.php',
        'pending_reviews_none' => '⚠️ Отзывы существуют, но ни один не ожидает проверки.',
        'pending_reviews_action' => '👉 <strong>Действие:</strong> Проверьте, что поле "statut_validation" установлено в "en_attente" для новых отзывов',
        'pending_reviews_ok' => '✅ Ожидающие отзывы существуют и должны отображаться в панели администратора.',
        'pending_reviews_check' => '👉 Убедитесь, что service_admin.php обновлен до последней версии.',
        'lang_fr' => 'Французский',
        'lang_en' => 'Английский',
        'lang_ru' => 'Русский',
        'back_to_admin' => '← Назад в панель администратора',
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

echo "<!DOCTYPE html>
<html lang='{$langue}'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>" . __('page_title') . "</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #007bff; color: white; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .lang-switcher { margin-bottom: 20px; text-align: right; }
        .lang-link { text-decoration: none; padding: 5px 10px; margin: 0 3px; border-radius: 5px; background: #eee; color: #333; }
        .lang-link.active { background: #007bff; color: white; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>";

// Sélecteur de langue
echo "<div class='lang-switcher'>
        <a href='?lang=fr' class='lang-link " . ($langue === 'fr' ? 'active' : '') . "'>FR</a>
        <a href='?lang=en' class='lang-link " . ($langue === 'en' ? 'active' : '') . "'>EN</a>
        <a href='?lang=ru' class='lang-link " . ($langue === 'ru' ? 'active' : '') . "'>RU</a>
      </div>";

// Lien retour à l'administration
echo "<a href='" . add_lang_param('service_admin.php') . "' class='back-link'>" . __('back_to_admin') . "</a>";

echo "<h1>" . __('header_title') . "</h1>";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='card'><span class='success'>" . __('db_connection_success') . "</span></div>";
} catch(PDOException $e) {
    die("<div class='card'><span class='error'>" . __('db_connection_error') . $e->getMessage() . "</span></div>");
}

// 1. STRUCTURE DE LA TABLE avis
echo "<div class='card'>";
echo "<h2>" . __('table_structure_title') . "</h2>";
$stmt = $conn->query("DESCRIBE avis");
$colonnes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "处wa";
echo "处<th>" . __('col_field') . "</th><th>" . __('col_type') . "</th><th>" . __('col_null') . "</th><th>" . __('col_key') . "</th><th>" . __('col_default') . "</th></tr>";
$colonnes_requises = ['id', 'rendez_vous_id', 'commentaire', 'note_ia', 'confiance_ia', 'statut_validation', 'date_creation'];
$colonnes_trouvees = [];

foreach ($colonnes as $col) {
    echo "处";
    echo "<td><strong>" . $col['Field'] . "</strong></td>";
    echo "<td>" . $col['Type'] . "</td>";
    echo "<td>" . $col['Null'] . "</td>";
    echo "<td>" . $col['Key'] . "</td>";
    echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
    $colonnes_trouvees[] = $col['Field'];
}
echo "</table>";

$colonnes_manquantes = array_diff($colonnes_requises, $colonnes_trouvees);
if (empty($colonnes_manquantes)) {
    echo "<p class='success'>" . __('all_columns_present') . "</p>";
} else {
    echo "<p class='error'>" . __('missing_columns') . implode(', ', $colonnes_manquantes) . "</p>";
}
echo "</div>";

// 2. COMPTER LES AVIS
echo "<div class='card'>";
echo "<h2>" . __('stats_title') . "</h2>";

$stmt = $conn->query("SELECT COUNT(*) as total FROM avis");
$total_avis = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "<p>" . __('total_reviews') . "<strong>" . $total_avis . "</strong></p>";

$stmt = $conn->query("SELECT statut_validation, COUNT(*) as count FROM avis GROUP BY statut_validation");
echo "<table>";
echo "<tr><th>" . __('status') . "</th><th>" . __('count') . "</th></tr>";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $statut = $row['statut_validation'] ?? 'NULL';
    $count = $row['count'];
    $color = $statut == 'en_attente' ? 'orange' : ($statut == 'valide' ? 'green' : 'red');
    $label = $statut == 'en_attente' ? __('pending') : ($statut == 'valide' ? __('valid') : __('rejected'));
    echo "<tr><td><span style='color: $color; font-weight: bold;'>$label</span></td><td>$count</td></tr>";
}
echo "</table>";
echo "</div>";

// 3. DERNIERS AVIS ENREGISTRÉS
echo "<div class='card'>";
echo "<h2>" . __('latest_reviews_title') . "</h2>";

$stmt = $conn->query("
    SELECT a.*, rv.patient_nom, rv.patient_id, cs.nom as centre_nom 
    FROM avis a
    LEFT JOIN rendez_vous rv ON a.rendez_vous_id = rv.id
    LEFT JOIN centres_sante cs ON rv.centre_sante_id = cs.id
    ORDER BY a.date_creation DESC
    LIMIT 10
");

$avis = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($avis)) {
    echo "<p class='warning'>" . __('no_reviews') . "</p>";
} else {
    echo "<table>";
    echo "<tr><th>" . __('id') . "</th><th>" . __('patient') . "</th><th>" . __('center') . "</th><th>" . __('comment') . "</th><th>" . __('ia_rating') . "</th><th>" . __('status') . "</th><th>" . __('date') . "</th></tr>";
    foreach ($avis as $a) {
        $statut_color = $a['statut_validation'] == 'en_attente' ? 'orange' : ($a['statut_validation'] == 'valide' ? 'green' : 'red');
        $label = $a['statut_validation'] == 'en_attente' ? __('pending') : ($a['statut_validation'] == 'valide' ? __('valid') : __('rejected'));
        echo "<tr>";
        echo "<td>" . $a['id'] . "</td>";
        echo "<td>" . ($a['patient_nom'] ?? __('unknown')) . "</td>";
        echo "<td>" . ($a['centre_nom'] ?? __('unknown')) . "</td>";
        echo "<td>" . (strlen($a['commentaire'] ?? '') > 50 ? substr($a['commentaire'], 0, 50) . '...' : ($a['commentaire'] ?? 'NULL')) . "</td>";
        echo "<td>" . ($a['note_ia'] ?? 'NULL') . "</td>";
        echo "<td><span style='color: $statut_color; font-weight: bold;'>$label</span></td>";
        echo "<td>" . ($a['date_creation'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
echo "</div>";

// 4. VÉRIFIER LA REQUÊTE DE service_admin.php
echo "<div class='card'>";
echo "<h2>" . __('admin_query_title') . "</h2>";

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
    
    echo "<p>" . __('pending_reviews_admin') . "<strong>" . count($avis_attente) . "</strong></p>";
    
    if (empty($avis_attente)) {
        echo "<p class='warning'>" . __('no_pending_reviews') . "</p>";
    } else {
        echo "<table>";
        echo "<tr><th>" . __('id') . "</th><th>" . __('patient') . "</th><th>" . __('center') . "</th><th>" . __('comment') . "</th><th>" . __('date') . "</th></tr>";
        foreach ($avis_attente as $a) {
            echo "<tr>";
            echo "<td>" . $a['id'] . "</td>";
            echo "<td>" . $a['patient_nom'] . "</td>";
            echo "<td>" . $a['centre_nom'] . "</td>";
            echo "<td>" . (strlen($a['commentaire'] ?? '') > 50 ? substr($a['commentaire'], 0, 50) . '...' : ($a['commentaire'] ?? 'NULL')) . "</td>";
            echo "<td>" . $a['date_creation'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch(PDOException $e) {
    echo "<p class='error'>" . __('admin_query_error') . $e->getMessage() . "</p>";
}
echo "</div>";

// 5. TEST D'INSERTION
echo "<div class='card'>";
echo "<h2>" . __('insert_test_title') . "</h2>";

$stmt = $conn->query("SELECT id FROM rendez_vous LIMIT 1");
$rdv_test = $stmt->fetch(PDO::FETCH_ASSOC);

if ($rdv_test) {
    try {
        $test_commentaire = "Test diagnostic " . date('Y-m-d H:i:s');
        $stmt = $conn->prepare("
            INSERT INTO avis (rendez_vous_id, commentaire, statut_validation, date_creation) 
            VALUES (:rdv_id, :commentaire, 'en_attente', NOW())
        ");
        $stmt->bindParam(':rdv_id', $rdv_test['id']);
        $stmt->bindParam(':commentaire', $test_commentaire);
        $stmt->execute();
        $test_id = $conn->lastInsertId();
        echo "<p class='success'>" . __('insert_test_success') . "$test_id</p>";
        echo "<p>" . __('insert_test_comment') . htmlspecialchars($test_commentaire) . "\"</p>";
    } catch(PDOException $e) {
        echo "<p class='error'>" . __('insert_test_failure') . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='warning'>" . __('no_appointment_for_test') . "</p>";
}
echo "</div>";

// 6. VÉRIFICATION DE L'API IA
echo "<div class='card'>";
echo "<h2>" . __('ia_api_title') . "</h2>";

$api_url = "http://localhost:8001/";
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($http_code == 200) {
    echo "<p class='success'>" . __('ia_api_accessible') . "</p>";
} else {
    echo "<p class='error'>" . __('ia_api_inaccessible') . "$http_code" . __('ia_api_error') . "$curl_error</p>";
    echo "<p>" . __('ia_api_instruction') . "</p>";
}
echo "</div>";

// 7. RECOMMANDATIONS
echo "<div class='card'>";
echo "<h2>" . __('recommendations_title') . "</h2>";

if (empty($avis)) {
    echo "<p class='warning'>" . __('no_reviews_recommend') . "</p>";
    echo "<p>" . __('no_reviews_action') . "</p>";
} elseif (count($avis_attente) == 0) {
    echo "<p class='warning'>" . __('pending_reviews_none') . "</p>";
    echo "<p>" . __('pending_reviews_action') . "</p>";
} else {
    echo "<p class='success'>" . __('pending_reviews_ok') . "</p>";
    echo "<p>" . __('pending_reviews_check') . "</p>";
}

echo "</div>";

echo "</body></html>";
?>