<?php
session_start();
header('Content-Type: application/json');
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session expirée']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Récupérer le dernier match créé pour cet utilisateur
    $stmtMatch = $cnx->prepare("SELECT id_match, id_player1, id_player2 FROM matches 
                                WHERE (id_player1 = ? OR id_player2 = ?) 
                                ORDER BY id_match DESC LIMIT 1");
    $stmtMatch->execute([$user_id, $user_id]);
    $match = $stmtMatch->fetch();

    if (!$match) {
        throw new Exception("Match non trouvé");
    }

    $opponent_id = ($match['id_player1'] == $user_id) ? $match['id_player2'] : $match['id_player1'];

    // 2. Calculer la force (Power) des deux joueurs
    function getPower($cnx, $uid) {
        $stmt = $cnx->prepare("SELECT AVG(note_globale) FROM Joueurs j 
                               JOIN users u ON j.id_nation = u.id_nation_preferee 
                               WHERE u.id = ? AND j.est_titulaire = 1");
        $stmt->execute([$uid]);
        return $stmt->fetchColumn() ?: 0;
    }

    $my_power = getPower($cnx, $user_id);
    $opp_power = getPower($cnx, $opponent_id);

    // 3. Logique de simulation simple
    // On ajoute un facteur aléatoire pour que le plus fort ne gagne pas à 100%
    $my_chance = $my_power + rand(0, 10);
    $opp_chance = $opp_power + rand(0, 10);

    $resultat = "";
    $points = 0;

    if ($my_chance > $opp_chance) {
        $resultat = "victoire";
        $points = 25;
        $winner_id = $user_id;
    } elseif ($my_chance < $opp_chance) {
        $resultat = "defaite";
        $points = -15;
        $winner_id = $opponent_id;
    } else {
        $resultat = "nul";
        $points = 5;
        $winner_id = null;
    }

    // 4. Mise à jour du score du joueur et du match
    $stmtUpdate = $cnx->prepare("UPDATE users SET score = score + ? WHERE id = ?");
    $stmtUpdate->execute([$points, $user_id]);

    $stmtFinalize = $cnx->prepare("UPDATE matches SET score_p1 = ?, score_p2 = ? WHERE id_match = ?");
    // Simulation de score de buts (ex: 2-1)
    $g1 = rand(0, 4); $g2 = rand(0, 4);
    $stmtFinalize->execute([$g1, $g2, $match['id_match']]);

    echo json_encode([
        'success' => true,
        'resultat' => $resultat,
        'score_change' => $points,
        'final_score' => "$g1 - $g2"
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}