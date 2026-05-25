<?php
session_start();
include("../config/database.php");

if (!isset($_GET['id'])) {
    header("Location: equipes.php");
    exit;
}

$id_nation = $_GET['id'];

$query = "SELECT n.*, c.nom AS nom_coach, c.experience_ans, c.nationalite AS coach_nat 
          FROM Nations n 
          LEFT JOIN coaches c ON n.id_nation = c.equipe_actuelle 
          WHERE n.id_nation = ?";
$stmt = $cnx->prepare($query);
$stmt->execute([$id_nation]);
$nation = $stmt->fetch();

if (!$nation) { echo "Nation introuvable"; exit; }

$query_players = "SELECT * FROM Joueurs WHERE id_nation = ? ORDER BY note_globale DESC";
$stmt_players = $cnx->prepare($query_players);
$stmt_players->execute([$id_nation]);
$joueurs = $stmt_players->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($nation['nom_nation']) ?> - Détails</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="stadium-overlay"></div>
    <header>
        <div class="logo">⚽ TactiX <span>2026</span></div>
        <nav><a href="equipes.php">⬅ Retour aux Équipes</a></nav>
        <?php include("search_bar.php"); ?>
    </header>

    <div class="details-container">
        <div class="hero-nation">
            <h1 class="gold"><?= htmlspecialchars($nation['nom_nation']) ?></h1>
            <p>📍 Continent : <?= htmlspecialchars($nation['continent']) ?></p>
            <div class="coach-box coach-highlight">
                <strong>Coach :</strong> <?= htmlspecialchars($nation['nom_coach'] ?? 'Non défini') ?> 
                (<?= $nation['experience_ans'] ?? '0' ?> ans d'expérience)
            </div>
        </div>

        <h2 class="gold">🏃 Liste des Joueurs</h2>
        <table class="player-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Poste</th>
                    <th>Note Globale</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($joueurs as $j): ?>
                <tr>
                    <td><?= htmlspecialchars($j['nom']) ?></td>
                    <td><?= htmlspecialchars($j['poste']) ?></td>
                    <td><span class="note-circle"><?= $j['note_globale'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>