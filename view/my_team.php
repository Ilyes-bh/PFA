<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: signup.php"); exit; }
include("../config/database.php");
$user_id = $_SESSION['user_id'];

// Récupérer la nation depuis users (table existante)
$stmt = $cnx->prepare("SELECT n.nom_nation 
                        FROM users u 
                        JOIN Nations n ON u.id_nation_preferee = n.id_nation 
                        WHERE u.id = ?");
$stmt->execute([$user_id]);
$nationName = $stmt->fetchColumn();

// Récupérer titulaires et remplaçants (inchangé)
$titulaires = $cnx->prepare("SELECT j.nom, j.poste, j.note_globale 
                             FROM user_team ut 
                             JOIN Joueurs j ON ut.player_id = j.id_joueur 
                             WHERE ut.user_id = ? AND ut.is_substitute = 0");
$titulaires->execute([$user_id]);

$remplacants = $cnx->prepare("SELECT j.nom, j.poste, j.note_globale 
                              FROM user_team ut 
                              JOIN Joueurs j ON ut.player_id = j.id_joueur 
                              WHERE ut.user_id = ? AND ut.is_substitute = 1");
$remplacants->execute([$user_id]);
?>
<!DOCTYPE html>
<html>
<head><title>Mon équipe - TactiX</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <header>
        <a href="index.php" class="logo-link">
            <div class="logo">⚽ TactiX <span>2026</span></div>
        </a>
        <nav>
            <a href="dashboard.php">Mon équipe</a>
            <a href="equipes.php">Les Équipes</a>
            <a href="ranking.php">Classement</a>
            <a href="profile.php">Mon Profil</a>
            <a href="logout.php">Déconnexion</a>
        </nav>
        <?php include("search_bar.php"); ?>
    </header>
    <main>
        <h2>Mon équipe</h2>
        <p>Nation : <?= htmlspecialchars($nationName ?: 'Aucune') ?></p>
        <h3>Titulaires</h3>
        <ul><?php while($j = $titulaires->fetch()) echo "<li>{$j['nom']} ({$j['poste']}) - note {$j['note_globale']}</li>"; ?></ul>
        <h3>Remplaçants</h3>
        <ul><?php while($j = $remplacants->fetch()) echo "<li>{$j['nom']} ({$j['poste']}) - note {$j['note_globale']}</li>"; ?></ul>
        <a href="dashboard.php">Retour</a>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>