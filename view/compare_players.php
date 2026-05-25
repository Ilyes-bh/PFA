<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

if (!isset($_POST['player1_id']) || !isset($_POST['player2_id'])) {
    echo json_encode(['error' => 'Missing player IDs']);
    exit;
}

include("../config/database.php");

$player1_id = intval($_POST['player1_id']);
$player2_id = intval($_POST['player2_id']);

// Fetch both players' names and OVR
$stmt = $cnx->prepare("SELECT id_joueur, nom, note_globale FROM Joueurs WHERE id_joueur IN (?, ?)");
$stmt->execute([$player1_id, $player2_id]);
$players = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($players) != 2) {
    echo json_encode(['error' => 'Player not found']);
    exit;
}

// Map id => data
$playerMap = [];
foreach ($players as $p) {
    $playerMap[$p['id_joueur']] = $p;
}

$player1 = $playerMap[$player1_id];
$player2 = $playerMap[$player2_id];

$message = null;
if ($player2['note_globale'] < $player1['note_globale']) {
    $diff = $player1['note_globale'] - $player2['note_globale'];
    $message = "⚠️ Vous avez remplacé {$player1['nom']} (OVR {$player1['note_globale']}) par {$player2['nom']} (OVR {$player2['note_globale']}) – perte de {$diff} points.";
} elseif ($player2['note_globale'] > $player1['note_globale']) {
    $diff = $player2['note_globale'] - $player1['note_globale'];
    $message = "✅ Bon remplacement ! {$player2['nom']} (OVR {$player2['note_globale']}) est plus fort que {$player1['nom']} (+{$diff}).";
} else {
    $message = "↔️ Remplacement neutre : {$player1['nom']} et {$player2['nom']} ont la même OVR.";
}

echo json_encode(['success' => true, 'message' => $message]);
?>