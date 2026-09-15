<?php
session_start();

// ==================== GESTION DE LA LANGUE ====================
$langues_disponibles = ['fr', 'en', 'ru'];
$langue_par_defaut = 'fr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $langues_disponibles)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$langue = $_SESSION['lang'] ?? $langue_par_defaut;

// ==================== TRADUCTIONS (non utilisées ici mais incluses pour cohérence) ====================
$traductions = [
    'fr' => [],
    'en' => [],
    'ru' => [],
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

require 'db_connection.php'; // Inclure la connexion à la base

$data = json_decode(file_get_contents('php://input'), true);
$patient_id = $data['patient_id'];

// Mettre à jour les notifications du patient comme lues
$stmt = $conn->prepare("UPDATE notifications SET lu = TRUE WHERE patient_id = :patient_id");
$stmt->bindParam(':patient_id', $patient_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}