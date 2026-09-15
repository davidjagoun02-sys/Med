<?php
// check_permissions.php - Gestion centrale des permissions pour Medeval 2026
// Version multilingue (FR/EN/RU)

// ==================== GESTION DE LA LANGUE ====================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$langues_disponibles = ['fr', 'en', 'ru'];
$langue_par_defaut = 'fr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $langues_disponibles)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$langue = $_SESSION['lang'] ?? $langue_par_defaut;

// ==================== TRADUCTIONS ====================
$traductions_permissions = [
    'fr' => [
        // Rôles
        'role_super_admin' => '👑 Super Administrateur',
        'role_admin' => '👤 Administrateur',
        'role_moderator' => '🛡️ Modérateur',
        // Permissions
        'perm_patients' => 'Gestion des patients',
        'perm_centres' => 'Gestion des centres de santé',
        'perm_rendezvous' => 'Gestion des rendez-vous',
        'perm_avis' => 'Gestion des avis',
        'perm_articles' => 'Gestion des articles',
        'perm_admins' => 'Gestion des administrateurs',
        // Messages d'erreur / succès
        'error_super_admin_only' => 'Seuls les Super Administrateurs peuvent effectuer cette action.',
        'error_no_permission' => 'Vous n\'avez pas la permission d\'accéder à cette page.',
        'error_self_modify' => 'Vous ne pouvez pas modifier vos propres habilitations.',
        'error_last_super_admin' => 'Impossible de rétrograder le dernier Super Administrateur.',
        'error_cannot_delete_self' => 'Vous ne pouvez pas supprimer votre propre compte.',
        'error_admin_not_found' => 'Administrateur non trouvé.',
        'error_cannot_delete_last_super' => 'Impossible de supprimer le dernier Super Administrateur.',
        'success_permissions_updated' => 'Habilitations mises à jour avec succès !',
        'error_permissions_update' => 'Erreur lors de la mise à jour.',
        'error_admin_exists' => 'Un administrateur avec cet email ou ce nom d\'utilisateur existe déjà.',
        'success_admin_created' => 'Administrateur créé avec succès !',
        'error_admin_creation' => 'Erreur lors de la création.',
        'success_admin_deleted' => 'Administrateur supprimé avec succès !',
        'error_admin_deletion' => 'Erreur lors de la suppression.',
        'error_technical' => 'Erreur technique : ',
    ],
    'en' => [
        'role_super_admin' => '👑 Super Administrator',
        'role_admin' => '👤 Administrator',
        'role_moderator' => '🛡️ Moderator',
        'perm_patients' => 'Patients management',
        'perm_centres' => 'Health centers management',
        'perm_rendezvous' => 'Appointments management',
        'perm_avis' => 'Reviews management',
        'perm_articles' => 'Articles management',
        'perm_admins' => 'Administrators management',
        'error_super_admin_only' => 'Only Super Administrators can perform this action.',
        'error_no_permission' => 'You do not have permission to access this page.',
        'error_self_modify' => 'You cannot modify your own permissions.',
        'error_last_super_admin' => 'Cannot demote the last Super Administrator.',
        'error_cannot_delete_self' => 'You cannot delete your own account.',
        'error_admin_not_found' => 'Administrator not found.',
        'error_cannot_delete_last_super' => 'Cannot delete the last Super Administrator.',
        'success_permissions_updated' => 'Permissions updated successfully!',
        'error_permissions_update' => 'Error while updating.',
        'error_admin_exists' => 'An administrator with this email or username already exists.',
        'success_admin_created' => 'Administrator created successfully!',
        'error_admin_creation' => 'Error while creating.',
        'success_admin_deleted' => 'Administrator deleted successfully!',
        'error_admin_deletion' => 'Error while deleting.',
        'error_technical' => 'Technical error: ',
    ],
    'ru' => [
        'role_super_admin' => '👑 Супер-администратор',
        'role_admin' => '👤 Администратор',
        'role_moderator' => '🛡️ Модератор',
        'perm_patients' => 'Управление пациентами',
        'perm_centres' => 'Управление медцентрами',
        'perm_rendezvous' => 'Управление записями',
        'perm_avis' => 'Управление отзывами',
        'perm_articles' => 'Управление статьями',
        'perm_admins' => 'Управление администраторами',
        'error_super_admin_only' => 'Только супер-администраторы могут выполнять это действие.',
        'error_no_permission' => 'У вас нет прав доступа к этой странице.',
        'error_self_modify' => 'Вы не можете изменять свои собственные права.',
        'error_last_super_admin' => 'Невозможно понизить последнего супер-администратора.',
        'error_cannot_delete_self' => 'Вы не можете удалить свою собственную учетную запись.',
        'error_admin_not_found' => 'Администратор не найден.',
        'error_cannot_delete_last_super' => 'Невозможно удалить последнего супер-администратора.',
        'success_permissions_updated' => 'Права успешно обновлены!',
        'error_permissions_update' => 'Ошибка при обновлении.',
        'error_admin_exists' => 'Администратор с таким email или именем пользователя уже существует.',
        'success_admin_created' => 'Администратор успешно создан!',
        'error_admin_creation' => 'Ошибка при создании.',
        'success_admin_deleted' => 'Администратор успешно удален!',
        'error_admin_deletion' => 'Ошибка при удалении.',
        'error_technical' => 'Техническая ошибка: ',
    ],
];

function __perm($key) {
    global $traductions_permissions, $langue;
    return $traductions_permissions[$langue][$key] ?? $traductions_permissions['fr'][$key] ?? $key;
}

/**
 * Vérifie si un administrateur a une permission spécifique
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'administrateur
 * @param string $permission Permission à vérifier (patients, centres, avis, etc.)
 * @return bool True si l'admin a la permission, False sinon
 */
function check_permission($conn, $admin_id, $permission) {
    try {
        $stmt = $conn->prepare("SELECT role, permissions FROM admin WHERE id = :id");
        $stmt->bindParam(':id', $admin_id);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$admin) {
            error_log("check_permission: Admin $admin_id non trouvé");
            return false;
        }
        
        // Super admin a TOUTES les permissions
        if ($admin['role'] == 'super_admin') {
            return true;
        }
        
        // Décoder les permissions JSON
        $permissions = json_decode($admin['permissions'], true);
        
        // Si le JSON est invalide, retourner false
        if (!is_array($permissions)) {
            error_log("check_permission: Permissions invalides pour admin $admin_id");
            return false;
        }
        
        // Vérifier si la permission existe et est active
        return isset($permissions[$permission]) && $permissions[$permission] == 1;
        
    } catch(PDOException $e) {
        error_log("check_permission: Erreur SQL - " . $e->getMessage());
        return false;
    }
}

/**
 * Vérifie si l'utilisateur est un super admin
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'administrateur
 * @return bool True si super admin, False sinon
 */
function is_super_admin($conn, $admin_id) {
    try {
        $stmt = $conn->prepare("SELECT role FROM admin WHERE id = :id");
        $stmt->bindParam(':id', $admin_id);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return ($admin && $admin['role'] == 'super_admin');
        
    } catch(PDOException $e) {
        error_log("is_super_admin: Erreur SQL - " . $e->getMessage());
        return false;
    }
}

/**
 * Redirige si l'utilisateur n'est pas super admin
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'administrateur
 * @param string $redirect_page Page de redirection en cas d'échec
 */
function redirect_if_not_super_admin($conn, $admin_id, $redirect_page = 'service_admin.php') {
    if (!is_super_admin($conn, $admin_id)) {
        $_SESSION['error_message'] = __perm('error_super_admin_only');
        $_SESSION['error_type'] = "error";
        header("Location: " . $redirect_page);
        exit();
    }
}

/**
 * Redirige si l'utilisateur n'a pas la permission
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'administrateur
 * @param string $permission Permission requise
 * @param string $redirect_page Page de redirection en cas d'échec
 */
function redirect_if_no_permission($conn, $admin_id, $permission, $redirect_page = 'service_admin.php') {
    if (!check_permission($conn, $admin_id, $permission)) {
        $_SESSION['error_message'] = __perm('error_no_permission');
        $_SESSION['error_type'] = "error";
        header("Location: " . $redirect_page);
        exit();
    }
}

/**
 * Récupère les informations complètes d'un administrateur
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'administrateur
 * @return array|null Informations de l'admin ou null si non trouvé
 */
function get_admin_info($conn, $admin_id) {
    try {
        $stmt = $conn->prepare("SELECT id, nom_utilisateur, email, role, permissions, date_creation FROM admin WHERE id = :id");
        $stmt->bindParam(':id', $admin_id);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin) {
            // Ajouter le tableau des permissions décodé
            $admin['permissions_array'] = json_decode($admin['permissions'], true);
        }
        
        return $admin;
        
    } catch(PDOException $e) {
        error_log("get_admin_info: Erreur SQL - " . $e->getMessage());
        return null;
    }
}

/**
 * Retourne le libellé du rôle en français (traduit)
 * @param string $role Rôle de l'admin
 * @return string Libellé formaté
 */
function get_role_label($role) {
    switch($role) {
        case 'super_admin':
            return __perm('role_super_admin');
        case 'admin':
            return __perm('role_admin');
        case 'moderator':
            return __perm('role_moderator');
        default:
            return __perm('role_admin');
    }
}

/**
 * Retourne la classe CSS du badge de rôle
 * @param string $role Rôle de l'admin
 * @return string Classe CSS
 */
function get_role_badge_class($role) {
    switch($role) {
        case 'super_admin':
            return 'role-super';
        case 'admin':
            return 'role-admin';
        case 'moderator':
            return 'role-mod';
        default:
            return 'role-admin';
    }
}

/**
 * Retourne la couleur du rôle pour les dégradés
 * @param string $role Rôle de l'admin
 * @return string Dégradé CSS
 */
function get_role_color($role) {
    switch($role) {
        case 'super_admin':
            return 'linear-gradient(135deg, #FFD700, #FFA500)';
        case 'admin':
            return 'linear-gradient(135deg, #7C3AED, #10B981)';
        case 'moderator':
            return 'linear-gradient(135deg, #3B82F6, #60A5FA)';
        default:
            return 'linear-gradient(135deg, #7C3AED, #10B981)';
    }
}

/**
 * Retourne la liste de toutes les permissions disponibles avec leurs libellés traduits
 * @return array Liste des permissions avec leurs libellés
 */
function get_all_permissions() {
    return [
        'patients' => __perm('perm_patients'),
        'centres' => __perm('perm_centres'),
        'rendezvous' => __perm('perm_rendezvous'),
        'avis' => __perm('perm_avis'),
        'articles' => __perm('perm_articles'),
        'admins' => __perm('perm_admins')
    ];
}

/**
 * Met à jour les permissions d'un administrateur (réservé aux super admins)
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'admin à modifier
 * @param string $role Nouveau rôle
 * @param array $permissions Tableau des permissions
 * @param int $current_admin_id ID de l'admin qui fait la modification
 * @return array ['success' => bool, 'message' => string]
 */
function update_admin_permissions($conn, $admin_id, $role, $permissions, $current_admin_id) {
    try {
        // Vérifier que l'admin actuel est super admin
        if (!is_super_admin($conn, $current_admin_id)) {
            return [
                'success' => false,
                'message' => __perm('error_super_admin_only')
            ];
        }
        
        // Empêcher la modification de ses propres permissions
        if ($admin_id == $current_admin_id) {
            return [
                'success' => false,
                'message' => __perm('error_self_modify')
            ];
        }
        
        // Empêcher de rétrograder un super admin (sauf si c'est le dernier)
        $target_admin = get_admin_info($conn, $admin_id);
        if ($target_admin && $target_admin['role'] == 'super_admin' && $role != 'super_admin') {
            // Vérifier si c'est le dernier super admin
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM admin WHERE role = 'super_admin'");
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            if ($count <= 1) {
                return [
                    'success' => false,
                    'message' => __perm('error_last_super_admin')
                ];
            }
        }
        
        $permissions_json = json_encode($permissions);
        
        $stmt = $conn->prepare("UPDATE admin SET role = :role, permissions = :permissions WHERE id = :id");
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':permissions', $permissions_json);
        $stmt->bindParam(':id', $admin_id);
        
        if ($stmt->execute()) {
            // Journaliser l'action
            log_admin_action($conn, $current_admin_id, 'update_permissions', "Modification des permissions de l'admin #$admin_id");
            
            return [
                'success' => true,
                'message' => __perm('success_permissions_updated')
            ];
        } else {
            return [
                'success' => false,
                'message' => __perm('error_permissions_update')
            ];
        }
        
    } catch(PDOException $e) {
        error_log("update_admin_permissions: Erreur SQL - " . $e->getMessage());
        return [
            'success' => false,
            'message' => __perm('error_technical') . $e->getMessage()
        ];
    }
}

/**
 * Crée un nouvel administrateur (réservé aux super admins)
 * @param PDO $conn Connexion à la base de données
 * @param string $nom_utilisateur Nom d'utilisateur
 * @param string $email Email
 * @param string $mot_de_passe Mot de passe (en clair)
 * @param string $role Rôle
 * @param array $permissions Tableau des permissions
 * @param int $current_admin_id ID de l'admin qui crée
 * @return array ['success' => bool, 'message' => string, 'id' => int|null]
 */
function create_admin($conn, $nom_utilisateur, $email, $mot_de_passe, $role, $permissions, $current_admin_id) {
    try {
        // Vérifier que l'admin actuel est super admin
        if (!is_super_admin($conn, $current_admin_id)) {
            return [
                'success' => false,
                'message' => __perm('error_super_admin_only'),
                'id' => null
            ];
        }
        
        // Vérifier si l'email ou le nom d'utilisateur existe déjà
        $check = $conn->prepare("SELECT id FROM admin WHERE email = :email OR nom_utilisateur = :nom_utilisateur");
        $check->bindParam(':email', $email);
        $check->bindParam(':nom_utilisateur', $nom_utilisateur);
        $check->execute();
        
        if ($check->rowCount() > 0) {
            return [
                'success' => false,
                'message' => __perm('error_admin_exists'),
                'id' => null
            ];
        }
        
        // Hacher le mot de passe
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $permissions_json = json_encode($permissions);
        
        // Insérer le nouvel admin
        $stmt = $conn->prepare("INSERT INTO admin (nom_utilisateur, email, mot_de_passe, role, permissions, date_creation) 
                               VALUES (:nom_utilisateur, :email, :mot_de_passe, :role, :permissions, NOW())");
        $stmt->bindParam(':nom_utilisateur', $nom_utilisateur);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $mot_de_passe_hash);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':permissions', $permissions_json);
        
        if ($stmt->execute()) {
            $new_id = $conn->lastInsertId();
            
            // Journaliser l'action
            log_admin_action($conn, $current_admin_id, 'create_admin', "Création de l'admin #$new_id - $nom_utilisateur");
            
            return [
                'success' => true,
                'message' => __perm('success_admin_created'),
                'id' => $new_id
            ];
        } else {
            return [
                'success' => false,
                'message' => __perm('error_admin_creation'),
                'id' => null
            ];
        }
        
    } catch(PDOException $e) {
        error_log("create_admin: Erreur SQL - " . $e->getMessage());
        return [
            'success' => false,
            'message' => __perm('error_technical') . $e->getMessage(),
            'id' => null
        ];
    }
}

/**
 * Supprime un administrateur (réservé aux super admins)
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'admin à supprimer
 * @param int $current_admin_id ID de l'admin qui fait la suppression
 * @return array ['success' => bool, 'message' => string]
 */
function delete_admin($conn, $admin_id, $current_admin_id) {
    try {
        // Vérifier que l'admin actuel est super admin
        if (!is_super_admin($conn, $current_admin_id)) {
            return [
                'success' => false,
                'message' => __perm('error_super_admin_only')
            ];
        }
        
        // Empêcher la suppression de soi-même
        if ($admin_id == $current_admin_id) {
            return [
                'success' => false,
                'message' => __perm('error_cannot_delete_self')
            ];
        }
        
        // Vérifier que l'admin existe
        $target_admin = get_admin_info($conn, $admin_id);
        if (!$target_admin) {
            return [
                'success' => false,
                'message' => __perm('error_admin_not_found')
            ];
        }
        
        // Empêcher la suppression du dernier super admin
        if ($target_admin['role'] == 'super_admin') {
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM admin WHERE role = 'super_admin'");
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            if ($count <= 1) {
                return [
                    'success' => false,
                    'message' => __perm('error_cannot_delete_last_super')
                ];
            }
        }
        
        // Supprimer l'admin
        $stmt = $conn->prepare("DELETE FROM admin WHERE id = :id");
        $stmt->bindParam(':id', $admin_id);
        
        if ($stmt->execute()) {
            // Journaliser l'action
            log_admin_action($conn, $current_admin_id, 'delete_admin', "Suppression de l'admin #$admin_id - " . $target_admin['nom_utilisateur']);
            
            return [
                'success' => true,
                'message' => __perm('success_admin_deleted')
            ];
        } else {
            return [
                'success' => false,
                'message' => __perm('error_admin_deletion')
            ];
        }
        
    } catch(PDOException $e) {
        error_log("delete_admin: Erreur SQL - " . $e->getMessage());
        return [
            'success' => false,
            'message' => __perm('error_technical') . $e->getMessage()
        ];
    }
}

/**
 * Journalise les actions des admins
 * @param PDO $conn Connexion à la base de données
 * @param int $admin_id ID de l'admin
 * @param string $action Type d'action
 * @param string $details Détails
 */
function log_admin_action($conn, $admin_id, $action, $details) {
    try {
        // Créer la table si elle n'existe pas
        $conn->exec("
            CREATE TABLE IF NOT EXISTS admin_actions_log (
                id INT AUTO_INCREMENT PRIMARY KEY,
                admin_id INT NOT NULL,
                action VARCHAR(100) NOT NULL,
                details TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX (admin_id),
                INDEX (action),
                INDEX (date_action)
            )
        ");
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        $stmt = $conn->prepare("INSERT INTO admin_actions_log (admin_id, action, details, ip_address, user_agent) 
                               VALUES (:admin_id, :action, :details, :ip, :ua)");
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':ua', $ua);
        $stmt->execute();
    } catch(PDOException $e) {
        // Ignorer les erreurs de log
        error_log("Erreur log_admin_action: " . $e->getMessage());
    }
}

/**
 * Vérifie si le fichier check_permissions.php est inclus correctement
 */
function verify_permissions_system() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    return true;
}

// Initialisation
verify_permissions_system();
?>