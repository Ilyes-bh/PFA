<?php
// view/edit_player.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("<p style='color:red; padding:10px;'>ID Joueur manquant.</p>");
}

// 1. Récupération des données du joueur
$stmt = $cnx->prepare("SELECT * FROM Joueurs WHERE id_joueur = ?");
$stmt->execute([$id]);
$player = $stmt->fetch();

if (!$player) {
    die("<p style='color:red; padding:10px;'>Joueur introuvable.</p>");
}

// Récupération des nations pour le sélecteur
$nations = $cnx->query("SELECT * FROM nations ORDER BY nom_nation ASC")->fetchAll();
$message = "";

// 2. Traitement de la mise à jour (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_player'])) {
    $nom = $_POST['nom'];
    $poste = $_POST['poste'];
    $note_attaque = intval($_POST['note_attaque']);
    $note_defense = intval($_POST['note_defense']);
    $note_equilibre = intval($_POST['note_equilibre']);
    $note_globale = intval($_POST['note_globale']);
    $id_nation = intval($_POST['id_nation']);

    $sql = "UPDATE Joueurs SET nom = ?, poste = ?, note_attaque = ?, note_defense = ?, note_equilibre = ?, note_globale = ?, id_nation = ? WHERE id_joueur = ?";
    $stmtUpdate = $cnx->prepare($sql);
    
    if ($stmtUpdate->execute([$nom, $poste, $note_attaque, $note_defense, $note_equilibre, $note_globale, $id_nation, $id])) {
        // Redirection en JS vers l'onglet des joueurs avec un indicateur de succès
        echo "<script>window.location.href='admin_dashboard.php?page=players&success=updated';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de la modification du joueur.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">🏃 Modifier le Joueur : <?= htmlspecialchars($player['nom']) ?></h2>
    
    <?= $message ?>

    <form method="POST" action="edit_player.php?id=<?= $id ?>">
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom du Joueur</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($player['nom']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Poste</label>
                <select name="poste" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    <option value="Gardien" <?= $player['poste'] == 'Gardien' ? 'selected' : '' ?>>Gardien</option>
                    <option value="Défenseur" <?= $player['poste'] == 'Défenseur' ? 'selected' : '' ?>>Défenseur</option>
                    <option value="Milieu" <?= $player['poste'] == 'Milieu' ? 'selected' : '' ?>>Milieu</option>
                    <option value="Attaquant" <?= $player['poste'] == 'Attaquant' ? 'selected' : '' ?>>Attaquant</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nation</label>
                <select name="id_nation" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    <?php foreach ($nations as $n): ?>
                        <option value="<?= $n['id_nation'] ?>" <?= $player['id_nation'] == $n['id_nation'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($n['nom_nation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Attaque</label>
                <input type="number" name="note_attaque" value="<?= $player['note_attaque'] ?>" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Défense</label>
                <input type="number" name="note_defense" value="<?= $player['note_defense'] ?>" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Équilibre</label>
                <input type="number" name="note_equilibre" value="<?= $player['note_equilibre'] ?>" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <button type="submit" name="update_player" class="btn-action btn-gold" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Enregistrer les modifications ⚡</button>
    </form>
</div>