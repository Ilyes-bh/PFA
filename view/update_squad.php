<?php
session_start();
header('Content-Type: application/json');
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Récupérer l'id_nation de l'utilisateur
$stmt = $cnx->prepare("SELECT id_nation_preferee FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$nation_id = $stmt->fetchColumn();

if (!$nation_id) {
    echo json_encode(['success' => false, 'message' => 'Aucune équipe sélectionnée']);
    exit;
}

// 2. Lecture des données JSON envoyées
$data = json_decode(file_get_contents('php://input'), true);

if ($data && isset($data['titulaires'])) {
    try {
        $cnx->beginTransaction();

        // A. Reset : Tous les joueurs de CETTE NATION deviennent remplaçants (0)
        $stmtReset = $cnx->prepare("UPDATE joueurs SET est_titulaire = 0 WHERE id_nation = ?");
        $stmtReset->execute([$nation_id]);

        // B. Update : Mettre à 1 ceux qui ont été placés sur le terrain
        $titulairesIds = $data['titulaires'];
        if (!empty($titulairesIds)) {
            $placeholders = implode(',', array_fill(0, count($titulairesIds), '?'));
            // On vérifie aussi l'id_nation pour plus de sécurité
            $query = "UPDATE joueurs SET est_titulaire = 1 WHERE id_joueur IN ($placeholders) AND id_nation = ?";
            $stmtUpdate = $cnx->prepare($query);
            
            $params = array_merge($titulairesIds, [$nation_id]);
            $stmtUpdate->execute($params);
        }

        $cnx->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        if ($cnx->inTransaction()) $cnx->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
}