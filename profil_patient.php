<?php
// profil_patient.php - Version 2026 Ultra Moderne
session_start();

// Vérifier si le patient est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: service.php");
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

$patient_id = $_SESSION['utilisateur_id'];

// Récupérer les informations du patient
$patient_info = [];
try {
    $stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
    $stmt->bindParam(':id', $patient_id);
    $stmt->execute();
    $patient_info = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Gérer l'erreur silencieusement
}

// Traitement de la modification du profil
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_profil'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $date_naissance = $_POST['date_naissance'];
    
    // Gestion de l'upload de l'avatar
    $avatar = $patient_info['avatar'];
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $upload_dir = "uploads/avatars/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['avatar']['name']);
        $target_file = $upload_dir . $file_name;
        
        // Vérifier le type de fichier
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                // Supprimer l'ancien avatar s'il existe
                if (!empty($patient_info['avatar']) && file_exists($patient_info['avatar'])) {
                    unlink($patient_info['avatar']);
                }
                $avatar = $target_file;
            }
        }
    }
    
    // Validation
    if (empty($nom) || empty($email) || empty($telephone)) {
        $message = "Tous les champs obligatoires doivent être remplis.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "L'adresse email n'est pas valide.";
        $message_type = "error";
    } else {
        // Vérifier si l'email existe déjà pour un autre patient
        try {
            $stmt = $conn->prepare("SELECT id FROM patients WHERE email = :email AND id != :id");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $patient_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $message = "Cette adresse email est déjà utilisée par un autre patient.";
                $message_type = "error";
            } else {
                // Mise à jour
                $stmt = $conn->prepare("UPDATE patients SET nom = :nom, email = :email, telephone = :telephone, date_naissance = :date_naissance, avatar = :avatar WHERE id = :id");
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':telephone', $telephone);
                $stmt->bindParam(':date_naissance', $date_naissance);
                $stmt->bindParam(':avatar', $avatar);
                $stmt->bindParam(':id', $patient_id);
                
                if ($stmt->execute()) {
                    // Mettre à jour la session
                    $_SESSION['utilisateur_nom'] = $nom;
                    $_SESSION['utilisateur_email'] = $email;
                    
                    $message = "Profil mis à jour avec succès!";
                    $message_type = "success";
                    
                    // Recharger les informations du patient
                    $stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
                    $stmt->bindParam(':id', $patient_id);
                    $stmt->execute();
                    $patient_info = $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $message = "Une erreur s'est produite. Veuillez réessayer.";
                    $message_type = "error";
                }
            }
        } catch(PDOException $e) {
            $message = "Erreur: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Traitement du changement de mot de passe
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['changer_mdp'])) {
    $mot_de_passe_actuel = $_POST['mot_de_passe_actuel'];
    $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $confirmation_mdp = $_POST['confirmation_mdp'];
    
    // Validation
    if (empty($mot_de_passe_actuel) || empty($nouveau_mot_de_passe) || empty($confirmation_mdp)) {
        $message = "Tous les champs du mot de passe doivent être remplis.";
        $message_type = "error";
    } elseif ($nouveau_mot_de_passe !== $confirmation_mdp) {
        $message = "Les nouveaux mots de passe ne correspondent pas.";
        $message_type = "error";
    } else {
        // Vérifier le mot de passe actuel
        try {
            $stmt = $conn->prepare("SELECT mot_de_passe FROM patients WHERE id = :id");
            $stmt->bindParam(':id', $patient_id);
            $stmt->execute();
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($mot_de_passe_actuel, $patient['mot_de_passe'])) {
                // Hachage du nouveau mot de passe
                $nouveau_mot_de_passe_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
                
                // Mise à jour
                $stmt = $conn->prepare("UPDATE patients SET mot_de_passe = :mot_de_passe WHERE id = :id");
                $stmt->bindParam(':mot_de_passe', $nouveau_mot_de_passe_hash);
                $stmt->bindParam(':id', $patient_id);
                
                if ($stmt->execute()) {
                    $message = "Mot de passe changé avec succès!";
                    $message_type = "success";
                } else {
                    $message = "Une erreur s'est produite. Veuillez réessayer.";
                    $message_type = "error";
                }
            } else {
                $message = "Le mot de passe actuel est incorrect.";
                $message_type = "error";
            }
        } catch(PDOException $e) {
            $message = "Erreur: " . $e->getMessage();
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medeval 2026 - Mon Profil Patient</title>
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

        /* ===== RESET & BASE ===== */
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
            width: 500px;
            height: 500px;
            top: -200px;
            left: -200px;
            background: rgba(124, 58, 237, 0.03);
            animation-delay: 0s;
        }

        .bg-circle:nth-child(2) {
            width: 400px;
            height: 400px;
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

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-greeting {
            color: var(--gray-600);
            font-weight: 500;
        }

        .user-greeting strong {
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
            background: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1200px;
            margin: 3rem auto;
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

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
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

        /* ===== CARDS ===== */
        .glass-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            transition: var(--transition-bounce);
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
        }

        /* ===== AVATAR ===== */
        .avatar-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
        }

        .avatar-wrapper {
            position: relative;
            margin-bottom: 1rem;
        }

        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid transparent;
            background: linear-gradient(white, white) padding-box,
                        var(--gradient-primary) border-box;
            box-shadow: var(--shadow-xl);
            transition: var(--transition-bounce);
        }

        .avatar-preview:hover {
            transform: scale(1.05);
        }

        .avatar-preview.default {
            background: var(--gradient-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--primary);
        }

        .avatar-upload-btn {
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

        .avatar-upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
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

        /* ===== INFO CARD ===== */
        .info-card {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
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
        }

        .info-value.active {
            color: var(--secondary);
            background: rgba(16, 185, 129, 0.1);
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .user-menu {
                flex-direction: column;
                width: 100%;
            }

            .main-content {
                padding: 0 1rem;
            }

            .page-header h1 {
                font-size: 2rem;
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
                <span class="logo-text">Medeval</span>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="service.php" class="nav-link">Services</a>
                
                <div class="user-menu">
                    <span class="user-greeting">
                        Bonjour, <strong><?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?></strong>
                    </span>
                    <a href="service.php" class="btn btn-secondary">
                        <span>←</span> Retour
                    </a>
                    <a href="?deconnexion=1" class="btn btn-danger">
                        <span>🚪</span> Déconnexion
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="page-header">
            <h1>Mon Profil Patient</h1>
            <p>Gérez vos informations personnelles et la sécurité de votre compte</p>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-grid">
            <!-- Informations personnelles -->
            <div class="glass-card">
                <h3 class="card-title">
                    <span>👤</span> Informations personnelles
                </h3>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="modifier_profil" value="1">
                    
                    <div class="avatar-section">
                        <div class="avatar-wrapper">
                            <?php if (!empty($patient_info['avatar'])): ?>
                                <img src="<?php echo htmlspecialchars($patient_info['avatar']); ?>" alt="Avatar" class="avatar-preview" id="avatarPreview">
                            <?php else: ?>
                                <div class="avatar-preview default" id="avatarPreview">
                                    👤
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <input type="file" id="avatar" name="avatar" accept="image/*" style="display: none;">
                        <button type="button" class="avatar-upload-btn" onclick="document.getElementById('avatar').click()">
                            <span>📸</span> Changer la photo
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" id="nom" name="nom" class="form-control" 
                                   value="<?php echo htmlspecialchars($patient_info['nom']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <div class="input-wrapper">
                            <span class="input-icon">✉️</span>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($patient_info['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone">Téléphone *</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📞</span>
                            <input type="tel" id="telephone" name="telephone" class="form-control" 
                                   value="<?php echo htmlspecialchars($patient_info['telephone']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_naissance">Date de naissance</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🎂</span>
                            <input type="date" id="date_naissance" name="date_naissance" class="form-control" 
                                   value="<?php echo $patient_info['date_naissance']; ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <span>💾</span> Mettre à jour le profil
                    </button>
                </form>
            </div>
            
            <!-- Informations du compte & Mot de passe -->
            <div>
                <div class="info-card">
                    <h3 class="card-title">
                        <span>🔐</span> Informations du compte
                    </h3>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <span>📅</span> Date d'inscription:
                        </span>
                        <span class="info-value">
                            <?php echo date('d/m/Y', strtotime($patient_info['date_inscription'])); ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <span>⚡</span> Statut:
                        </span>
                        <span class="info-value active">
                            ✅ Actif
                        </span>
                    </div>
                </div>
                
                <!-- Changement de mot de passe -->
                <div class="glass-card">
                    <h3 class="card-title">
                        <span>🔒</span> Changer le mot de passe
                    </h3>
                    
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <input type="hidden" name="changer_mdp" value="1">
                        
                        <div class="form-group">
                            <label for="mot_de_passe_actuel">Mot de passe actuel *</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔑</span>
                                <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="nouveau_mot_de_passe">Nouveau mot de passe *</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmation_mdp">Confirmation *</label>
                            <div class="input-wrapper">
                                <span class="input-icon">✓</span>
                                <input type="password" id="confirmation_mdp" name="confirmation_mdp" class="form-control" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <span>🔄</span> Changer le mot de passe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>Medeval</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li><a href="#">À propos</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Compte</h3>
                <ul class="footer-links">
                    <li><a href="profil_patient.php">Mon Profil</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li><a href="?deconnexion=1">Déconnexion</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Aide</h3>
                <ul class="footer-links">
                    <li><a href="help.php">Centre d'aide</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <ul class="footer-links">
                    <li>📞 01 23 45 67 89</li>
                    <li>✉️ contact@medeval.fr</li>
                    <li>📍 Paris</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Medeval - Version 2026.1.0 | Tous droits réservés</p>
        </div>
    </footer>

    <script>
        // Prévisualisation de l'avatar
        document.getElementById('avatar').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatarPreview = document.getElementById('avatarPreview');
                    if (avatarPreview.tagName === 'IMG') {
                        avatarPreview.src = e.target.result;
                    } else {
                        // Remplacer le div par une image
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Avatar';
                        img.className = 'avatar-preview';
                        img.id = 'avatarPreview';
                        avatarPreview.parentNode.replaceChild(img, avatarPreview);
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
                if (existingRipple) {
                    existingRipple.remove();
                }
                
                button.style.position = 'relative';
                button.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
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

        // Gestion du focus sur les champs
        const formGroups = document.querySelectorAll('.form-group');
        formGroups.forEach(group => {
            const input = group.querySelector('input');
            
            input.addEventListener('focus', () => {
                group.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                if (!input.value) {
                    group.classList.remove('focused');
                }
            });
            
            if (input.value) {
                group.classList.add('focused');
            }
        });
    </script>
</body>
</html>