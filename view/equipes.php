<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit;
}
include("../config/database.php");

$query = "SELECT n.*, c.nom AS nom_coach, c.experience_ans, c.nationalite AS coach_nat,
          (SELECT AVG(note_globale) FROM Joueurs WHERE id_nation = n.id_nation) as note_moyenne,
          (SELECT COUNT(*) FROM Joueurs WHERE id_nation = n.id_nation) as nb_joueurs
          FROM Nations n
          LEFT JOIN coaches c ON n.id_nation = c.equipe_actuelle 
          ORDER BY note_moyenne DESC";

$stmt = $cnx->query($query);
$nations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Les Équipes - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="stadium-overlay"></div>
    <header>
        <a href="index.php" class="logo-link">
            <div class="logo">⚽ TactiX <span>2026</span></div>
        </a>
        <nav>
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin')): ?>
                <a href="admin_dashboard.php">⚙️ Admin Panel</a>
            <?php endif; ?>
            <a href="dashboard.php">Mon équipe</a>
            <a href="equipes.php" class="active">Les Équipes</a>
            <a href="ranking.php">Classement</a>
            <a href="profile.php">Mon Profil</a>
        </nav>
        <?php include("search_bar.php"); ?>
    </header>

    <main>
        <h1 class="gold text-center mt-3">🌍 Nations de la Compétition</h1>
        <div class="nations-grid">
            <?php foreach ($nations as $nation): ?>
                <div class="nation-card">
                    <div class="nation-header">
                        <h2><?= htmlspecialchars($nation['nom_nation']) ?></h2>
                        <div class="rating-badge">
                            <?= $nation['note_moyenne'] ? round($nation['note_moyenne']) : '--' ?>
                        </div>
                    </div>
                    
                    <div class="coach-info">
                        <strong>👨‍🏫 Coach :</strong> 
                        <span class="gold">
                            <?= htmlspecialchars($nation['nom_coach'] ?? 'Poste vacant') ?>
                        </span>
                    </div>

                    <p>🏟 Continent : <?= htmlspecialchars($nation['continent']) ?></p>

                    <div class="player-list">
                        <strong>⭐ Top Joueurs :</strong><br>
                        <?php
                        $id_n = $nation['id_nation'];
                        $stmtPlayers = $cnx->prepare("SELECT nom FROM Joueurs WHERE id_nation = ? ORDER BY note_globale DESC LIMIT 5");
                        $stmtPlayers->execute([$id_n]);
                        $players = $stmtPlayers->fetchAll();
                        foreach($players as $p) {       
                            echo "<span class='player-tag'>".htmlspecialchars($p['nom'])."</span>";
                        }
                        if(empty($players)) echo "<small>Aucun joueur</small>";
                        ?>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="details_equipe.php?id=<?= $nation['id_nation'] ?>" class="btn-glow btn-small">🔍 Voir Détails</a>
                    </div>
                </div> 
            <?php endforeach; ?>
        </div>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>