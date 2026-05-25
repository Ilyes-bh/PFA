<?php
session_start();
include("../config/database.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header("Location: search.php"); exit; }

$stmt = $cnx->prepare("
    SELECT j.*, n.nom_nation
    FROM Joueurs j
    JOIN Nations n ON j.id_nation = n.id_nation
    WHERE j.id_joueur = ?
");
$stmt->execute([$id]);
$player = $stmt->fetch();
if (!$player) { echo "Joueur non trouvé"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($player['nom']) ?> - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="stadium-overlay"></div>
<header>
    <a href="index.php" class="logo-link"><div class="logo">⚽ TactiX <span>2026</span></div></a>
    <nav><a href="search.php">← Retour à la recherche</a></nav>
    <?php include("search_bar.php"); ?>
</header>
<main style="max-width: 800px; margin: 50px auto; background: rgba(0,0,0,0.7); border-radius: 30px; padding: 30px;">
    <div style="text-align: center;">
        <?php 
        $photo = !empty($player['photo']) ? "../assets/players/" . $player['photo'] : "../assets/players/default.png";
        ?>
        <img src="<?= $photo ?>" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 3px solid gold;">
        <h1 class="gold"><?= htmlspecialchars($player['nom']) ?></h1>
        <p><strong>Poste :</strong> <?= $player['poste'] ?></p>
        <p><strong>Nation :</strong> <?= htmlspecialchars($player['nom_nation']) ?></p>
        <p><strong>Note attaque :</strong> <?= $player['note_attaque'] ?></p>
        <p><strong>Note défense :</strong> <?= $player['note_defense'] ?></p>
        <p><strong>Note équilibre :</strong> <?= $player['note_equilibre'] ?></p>
        <p><strong>Note globale :</strong> <span style="font-size: 2rem; color: gold;"><?= $player['note_globale'] ?></span></p>
    </div>
</main>
<?php include("footer.php"); ?>
</body>
</html>