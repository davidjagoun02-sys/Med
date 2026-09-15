<?php
// includes/functions.php
require_once 'db_connect.php';

function get_user_name($conn, $user_type, $user_id) {
    switch($user_type) {
        case 'patient':
            $stmt = $conn->prepare("SELECT nom FROM patients WHERE id = ?");
            break;
        case 'clinique':
            $stmt = $conn->prepare("SELECT nom FROM centres_sante WHERE id = ?");
            break;
        case 'admin':
            $stmt = $conn->prepare("SELECT nom_utilisateur as nom FROM admin WHERE id = ?");
            break;
        default:
            return 'Inconnu';
    }
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    return $result ? $result['nom'] : 'Inconnu';
}

function create_conversation($conn, $sujet, $type, $participants) {
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("INSERT INTO conversations (sujet, type_conversation) VALUES (?, ?)");
        $stmt->execute([$sujet, $type]);
        $conversation_id = $conn->lastInsertId();
        
        $stmt = $conn->prepare("INSERT INTO conversation_participants (conversation_id, user_type, user_id) VALUES (?, ?, ?)");
        foreach ($participants as $participant) {
            $stmt->execute([$conversation_id, $participant['type'], $participant['id']]);
        }
        
        $conn->commit();
        return $conversation_id;
    } catch(Exception $e) {
        $conn->rollBack();
        return false;
    }
}

function send_message($conn, $conversation_id, $sender_type, $sender_id, $message, $files = []) {
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_type, sender_id, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$conversation_id, $sender_type, $sender_id, $message]);
        $message_id = $conn->lastInsertId();
        
        if (!empty($files) && !empty($files['tmp_name'][0])) {
            $upload_dir = "../uploads/messages/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $stmt = $conn->prepare("INSERT INTO message_attachments (message_id, file_name, file_path, file_size, file_type) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($files['tmp_name'] as $key => $tmp_name) {
                if ($files['error'][$key] == 0 && !empty($tmp_name)) {
                    $file_name = $files['name'][$key];
                    $file_size = $files['size'][$key];
                    $file_type = $files['type'][$key];
                    
                    $unique_name = uniqid() . '_' . $file_name;
                    $file_path = $upload_dir . $unique_name;
                    
                    if (move_uploaded_file($tmp_name, $file_path)) {
                        $stmt->execute([$message_id, $file_name, $file_path, $file_size, $file_type]);
                    }
                }
            }
        }
        
        $conn->commit();
        return $message_id;
    } catch(Exception $e) {
        $conn->rollBack();
        return false;
    }
}

function get_user_conversations($conn, $user_type, $user_id) {
    $sql = "SELECT c.*, 
                   (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id AND vu = FALSE 
                    AND sender_type != ? AND sender_id != ?) as non_lus,
                   (SELECT message FROM messages WHERE conversation_id = c.id 
                    ORDER BY created_at DESC LIMIT 1) as dernier_message,
                   (SELECT created_at FROM messages WHERE conversation_id = c.id 
                    ORDER BY created_at DESC LIMIT 1) as derniere_activite
            FROM conversations c
            JOIN conversation_participants cp ON c.id = cp.conversation_id
            WHERE cp.user_type = ? AND cp.user_id = ?
            ORDER BY derniere_activite DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_type, $user_id, $user_type, $user_id]);
    return $stmt->fetchAll();
}

function get_conversation_messages($conn, $conversation_id, $user_type, $user_id) {
    $stmt = $conn->prepare("UPDATE messages SET vu = TRUE, vu_at = NOW() 
                            WHERE conversation_id = ? AND sender_type != ? AND sender_id != ? AND vu = FALSE");
    $stmt->execute([$conversation_id, $user_type, $user_id]);
    
    $stmt = $conn->prepare("SELECT m.*, 
                                   (SELECT nom FROM patients WHERE id = m.sender_id AND m.sender_type = 'patient') as patient_nom,
                                   (SELECT nom FROM centres_sante WHERE id = m.sender_id AND m.sender_type = 'clinique') as clinique_nom,
                                   (SELECT nom_utilisateur FROM admin WHERE id = m.sender_id AND m.sender_type = 'admin') as admin_nom
                            FROM messages m
                            WHERE m.conversation_id = ?
                            ORDER BY m.created_at ASC");
    $stmt->execute([$conversation_id]);
    return $stmt->fetchAll();
}

function can_access_conversation($conn, $conversation_id, $user_type, $user_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM conversation_participants 
                            WHERE conversation_id = ? AND user_type = ? AND user_id = ?");
    $stmt->execute([$conversation_id, $user_type, $user_id]);
    $result = $stmt->fetch();
    return $result['count'] > 0;
}
?>