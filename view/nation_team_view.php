<?php
session_start();
include("../config/database.php");

$id_nation = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id_nation) { header("Location: search.php"); exit; }

$stmt = $cnx->prepare("SELECT * FROM Nations WHERE id_nation = ?");
$stmt->execute([$id_nation]);
$nation = $stmt->fetch();
if (!$nation) { echo "Nation introuvable"; exit; }

// Get all players of this nation
$stmt = $cnx->prepare("SELECT * FROM Joueurs WHERE id_nation = ? ORDER BY note_globale DESC");
$stmt->execute([$id_nation]);
$allPlayers = $stmt->fetchAll();

// Build starting 11 (best OVR respecting position limits)
$positions = ['Gardien' => 1, 'Défenseur' => 4, 'Milieu' => 4, 'Attaquant' => 2];
$titulaires = [];
foreach ($positions as $pos => $limit) {
    $posPlayers = array_filter($allPlayers, fn($p) => $p['poste'] == $pos);
    usort($posPlayers, fn($a, $b) => $b['note_globale'] <=> $a['note_globale']);
    $titulaires = array_merge($titulaires, array_slice($posPlayers, 0, $limit));
}
$titulaireIds = array_column($titulaires, 'id_joueur');
$remplacants = array_filter($allPlayers, fn($p) => !in_array($p['id_joueur'], $titulaireIds));

// Group for display
$gk = array_filter($titulaires, fn($p) => $p['poste'] == 'Gardien');
$def = array_filter($titulaires, fn($p) => $p['poste'] == 'Défenseur');
$mid = array_filter($titulaires, fn($p) => $p['poste'] == 'Milieu');
$att = array_filter($titulaires, fn($p) => $p['poste'] == 'Attaquant');

// Team power (average of all players)
$team_power = count($allPlayers) ? round(array_sum(array_column($allPlayers, 'note_globale')) / count($allPlayers)) : 0;

// Coach
$stmtCoach = $cnx->prepare("SELECT * FROM coaches WHERE equipe_actuelle = ?");
$stmtCoach->execute([$id_nation]);
$coach = $stmtCoach->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($nation['nom_nation']) ?> - Composition</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .pitch-static { background: #1a472a; border-radius: 15px; padding: 20px; margin-top: 20px; }
        .formation-line { display: flex; justify-content: center; gap: 20px; margin: 20px 0; flex-wrap: wrap; }
        .player-card-static { background: #111; border: 1px solid #444; border-radius: 10px; padding: 10px; text-align: center; width: 120px; }
        .player-card-static img { width: 70px; height: 70px; object-fit: cover; border-radius: 50%; }
        .bench-grid-static { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; margin-top: 20px; }
        .ovr { background: gold; color: black; display: inline-block; padding: 2px 6px; border-radius: 10px; font-weight: bold; }
    </style>
</head>
<body>
<div class="stadium-overlay"></div>
<header>
    <a href="index.php" class="logo-link"><div class="logo">⚽ TactiX <span>2026</span></div></a>
    <nav><a href="search.php">← Retour à la recherche</a></nav>
    <?php include("search_bar.php"); ?>
</header>
<main style="max-width: 1200px; margin: 40px auto; padding: 20px;">
    <h1 class="gold"><?= htmlspecialchars($nation['nom_nation']) ?></h1>
    <p>Continent : <?= htmlspecialchars($nation['continent']) ?></p>
    <?php if ($coach): ?>
        <p>Coach : <?= htmlspecialchars($coach['nom']) ?> (<?= $coach['experience_ans'] ?> ans d'expérience)</p>
    <?php endif; ?>
    <div style="background: gold; color: black; display: inline-block; padding: 8px 16px; border-radius: 10px;">
        Puissance équipe : <?= $team_power ?>
    </div>

    <div class="pitch-static">
        <!-- Attaquants -->
        <div class="formation-line">
            <?php foreach ($att as $p): ?>
                <div class="player-card-static">
                    <div class="ovr"><?= $p['note_globale'] ?></div>
                    <img src="../assets/players/<?= !empty($p['photo']) ? $p['photo'] : 'default.png' ?>">
                    <div class="player-name"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="player-poste"><?= $p['poste'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Milieux -->
        <div class="formation-line">
            <?php foreach ($mid as $p): ?>
                <div class="player-card-static">
                    <div class="ovr"><?= $p['note_globale'] ?></div>
                    <img src="../assets/players/<?= !empty($p['photo']) ? $p['photo'] : 'default.png' ?>">
                    <div class="player-name"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="player-poste"><?= $p['poste'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Défenseurs -->
        <div class="formation-line">
            <?php foreach ($def as $p): ?>
                <div class="player-card-static">
                    <div class="ovr"><?= $p['note_globale'] ?></div>
                    <img src="../assets/players/<?= !empty($p['photo']) ? $p['photo'] : 'default.png' ?>">
                    <div class="player-name"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="player-poste"><?= $p['poste'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Gardien -->
        <div class="formation-line">
            <?php foreach ($gk as $p): ?>
                <div class="player-card-static">
                    <div class="ovr"><?= $p['note_globale'] ?></div>
                    <img src="../assets/players/<?= !empty($p['photo']) ? $p['photo'] : 'default.png' ?>">
                    <div class="player-name"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="player-poste"><?= $p['poste'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <h2 class="gold" style="margin-top: 40px;">Remplaçants</h2>
    <div class="bench-grid-static">
        <?php foreach ($remplacants as $p): ?>
            <div class="player-card-static">
                <div class="ovr"><?= $p['note_globale'] ?></div>
                <img src="../assets/players/<?= !empty($p['photo']) ? $p['photo'] : 'default.png' ?>">
                <div class="player-name"><?= htmlspecialchars($p['nom']) ?></div>
                <div class="player-poste"><?= $p['poste'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include("footer.php"); ?>
</body>
</html>