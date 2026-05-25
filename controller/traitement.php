<?php
include("../config/database.php");
include("../model/User.php");

// ========== UTILISATEURS ==========

function AddUser($cnx, $data) {
    // Vérifier si email existe déjà
    $check = $cnx->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$data['email']]);
    if ($check->fetch()) return false;

    $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (nom, email, password) VALUES (?, ?, ?)";
    $stmt = $cnx->prepare($sql);
    $ok = $stmt->execute([$data['user_name'], $data['email'], $hashed]);
    if ($ok) return $cnx->lastInsertId();
    return false;
}

function loginUser($cnx, $email, $password) {
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        
        $sql_log = "INSERT INTO login_logs (user_id, ip_address) VALUES (?, ?)";
        $stmt_log = $cnx->prepare($sql_log);
        $stmt_log->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);

        return $user; 
    }
    return false;
}

function getAllUsers($cnx) {
    $stmt = $cnx->query("SELECT * FROM users ORDER BY score DESC");
    $rows = $stmt->fetchAll();
    $users = [];
    foreach ($rows as $row) {
        $user = new User($row['nom'], $row['email'], $row['password'], $row['score'] ?? 0);
        $user->id = $row['id'];
        $users[] = $user;
    }
    return $users;
}

// ========== SCORE BASÉ SUR L'ÉQUIPE RÉELLE DE L'UTILISATEUR ==========

function calculateUserScore($cnx, $user_id) {
    // Moyenne des note_globale des joueurs titulaires (is_substitute = 0)
    $sql = "SELECT AVG(j.note_globale) as moyenne 
            FROM user_team ut
            JOIN Joueurs j ON ut.player_id = j.id_joueur
            WHERE ut.user_id = ? AND ut.is_substitute = 0";
    $stmt = $cnx->prepare($sql);
    $stmt->execute([$user_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $moyenne = $data['moyenne'] ?? 0;
    $new_score = round($moyenne * 10);
    
    $update = $cnx->prepare("UPDATE users SET score = ? WHERE id = ?");
    $update->execute([$new_score, $user_id]);
    return $new_score;
}

// ========== COACHES ==========

function AddCoach($cnx, $data) {
    try {
        // Préparation de la requête avec les colonnes exactes de ta structure SQL
        $sql = "INSERT INTO coaches (nom, nationalite, experience_ans, equipe_actuelle, photo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $cnx->prepare($sql);
        
        // On donne une photo par défaut par exemple 'default_coach.png'
        $default_photo = 'default_coach.png';
        
        return $stmt->execute([
            $data['nom'],
            $data['nationalite'],
            $data['experience_ans'],
            $data['equipe_actuelle'],
            $default_photo
        ]);
    } catch (Exception $e) {
        // En cas de souci, retourne false pour afficher l'alerte d'erreur
        return false;
    }
}

