<?php
session_start();
header('Content-Type: application/json');
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Récupérer les infos de l'utilisateur (Score actuel et Nation)
    $stmtMe = $cnx->prepare("SELECT score, id_nation_preferee FROM users WHERE id = ?");
    $stmtMe->execute([$user_id]);
    $me = $stmtMe->fetch();

    if (!$me['id_nation_preferee']) {
        echo json_encode(['success' => false, 'message' => 'Veuillez choisir une équipe d\'abord']);
        exit;
    }

    // 2. Calculer la puissance de MON équipe (Moyenne des titulaires)
    $stmtPower = $cnx->prepare("
        SELECT AVG(note_globale) as power
        FROM joueurs 
        WHERE id_nation = ? AND est_titulaire = 1
    ");
    $stmtPower->execute([$me['id_nation_preferee']]);
    $my_power = $stmtPower->fetchColumn() ?: 60; // 60 par défaut si vide

    // 3. Chercher un adversaire (force similaire)
    $query = "
        SELECT u.id, u.nom, u.score, n.nom_nation,
               (SELECT AVG(j.note_globale) FROM joueurs j WHERE j.id_nation = u.id_nation_preferee AND j.est_titulaire = 1) as opp_power
        FROM users u
        JOIN nations n ON u.id_nation_preferee = n.id_nation
        WHERE u.id != ?
        AND u.role = 'user'
        AND u.id_nation_preferee IS NOT NULL
        HAVING opp_power BETWEEN (? - 15) AND (? + 15)
        ORDER BY ABS(u.score - ?) ASC
        LIMIT 1
    ";

    $stmtOpp = $cnx->prepare($query);
    $stmtOpp->execute([$user_id, $my_power, $my_power, $me['score']]);
    $opponent = $stmtOpp->fetch();

    if ($opponent) {
        $opp_power = $opponent['opp_power'] ?: 60;

        // ==========================================
        // SIMULATION DU MATCH BASÉE SUR LA PUISSANCE
        // ==========================================
        $my_luck = rand(0, 20);
        $opp_luck = rand(0, 20);

        $my_total = $my_power + $my_luck;
        $opp_total = $opp_power + $opp_luck;

        // Simulation des buts (uniquement pour l'affichage visuel sur le Dashboard)
        if ($my_total > $opp_total + 5) {
            $score_p1 = rand(2, 5);
            $score_p2 = rand(0, $score_p1 - 1);
            $resultat = 'victoire';
            $points_won = 30; 
        } elseif ($opp_total > $my_total + 5) {
            $score_p2 = rand(2, 5);
            $score_p1 = rand(0, $score_p2 - 1);
            $resultat = 'defaite';
            $points_won = -20;
        } else {
            $score_p1 = rand(0, 3);
            $score_p2 = $score_p1;
            $resultat = 'nul';
            $points_won = 10;
        }

        // Empêcher le score global de descendre en dessous de 0
        $new_score = max(0, $me['score'] + $points_won);

        // 4. Mettre à jour le score global de l'utilisateur dans la table 'users'
        $stmtUpdateScore = $cnx->prepare("UPDATE users SET score = ? WHERE id = ?");
        $stmtUpdateScore->execute([$new_score, $user_id]);

        // 5. Générer une Attendance réaliste
        $random_attendance = rand(40000, 85000);

        // 6. Insérer le match avec les vrais scores simulés fil BASE DE DONNÉES !
        $stmtMatch = $cnx->prepare("
            INSERT INTO matches (player1, player2, score_p1, score_p2, attendance) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtMatch->execute([$user_id, $opponent['id'], $score_p1, $score_p2, $random_attendance]);

        // Envoyer la réponse JSON au Dashboard
        echo json_encode([
            'success' => true,
            'match_found' => true,
            'opponent' => [
                'nom' => $opponent['nom'],
                'nation' => $opponent['nom_nation'],
                'power' => round($opp_power, 1)
            ],
            'simulation' => [
                'score_p1' => $score_p1, // Envoyé au JS pour l'affichage à l'écran
                'score_p2' => $score_p2,
                'resultat' => $resultat,
                'points_won' => $points_won,
                'new_user_score' => $new_score
            ]
        ]);
    } else {
        echo json_encode(['success' => true, 'match_found' => false, 'message' => "Aucun adversaire trouvé pour le moment."]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur technique: ' . $e->getMessage()]);
}