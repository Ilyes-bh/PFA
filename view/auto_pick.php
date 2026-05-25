<?php
session_start();
header('Content-Type: application/json');
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Récupérer la nation préférée
$stmt = $cnx->prepare("SELECT id_nation_preferee FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$nation_id = $stmt->fetchColumn();

if (!$nation_id) {
    echo json_encode(['success' => false, 'message' => 'Aucune équipe sélectionnée']);
    exit;
}

try {
    $cnx->beginTransaction();

    // 2. Reset : Tous les joueurs de la nation deviennent remplaçants
    $stmtReset = $cnx->prepare("UPDATE joueurs SET est_titulaire = 0 WHERE id_nation = ?");
    $stmtReset->execute([$nation_id]);

    // 3. Définir une formation standard (4-5-1 par exemple)
    $formation = [
        'Gardien' => 1,
        'Défenseur' => 4,
        'Milieu' => 5,
        'Attaquant' => 1
    ];

    $selected_ids = [];

    foreach ($formation as $poste => $limit) {
        // On prend les meilleurs par poste
        $stmt = $cnx->prepare("
            SELECT id_joueur 
            FROM joueurs 
            WHERE id_nation = ? AND poste = ? 
            ORDER BY note_globale DESC 
            LIMIT $limit
        ");
        $stmt->execute([$nation_id, $poste]);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $selected_ids = array_merge($selected_ids, $ids);
    }

    // 4. Mettre à jour les élus comme titulaires
    if (!empty($selected_ids)) {
        $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
        $stmtUpdate = $cnx->prepare("UPDATE joueurs SET est_titulaire = 1 WHERE id_joueur IN ($placeholders)");
        $stmtUpdate->execute($selected_ids);
    }

    $cnx->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    if ($cnx->inTransaction()) $cnx->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}