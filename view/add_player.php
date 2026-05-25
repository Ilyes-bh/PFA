<?php
// view/add_player.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

// Récupération des nations pour le sélecteur
$nations = $cnx->query("SELECT * FROM nations ORDER BY nom_nation ASC")->fetchAll();
$message = "";

if (isset($_POST['add_player'])) {
    $nom = $_POST['nom'];
    $poste = $_POST['poste'];
    $note_attaque = intval($_POST['note_attaque']);
    $note_defense = intval($_POST['note_defense']);
    $note_equilibre = intval($_POST['note_equilibre']);
    $note_globale = intval($_POST['note_globale']);
    $id_nation = intval($_POST['id_nation']);
    
    $sql = "INSERT INTO Joueurs (nom, poste, note_attaque, note_defense, note_equilibre, note_globale, id_nation) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $cnx->prepare($sql);
    
    if ($stmt->execute([$nom, $poste, $note_attaque, $note_defense, $note_equilibre, $note_globale, $id_nation])) {
        // Redirection propre vers la liste des joueurs
        echo "<script>window.location.href='admin_dashboard.php?page=players&success=added';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de l'insertion du joueur.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">🏃 Ajouter un Nouveau Joueur</h2>
    
    <?= $message ?>

    <form method="POST" action="add_player.php">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom du Joueur</label>
            <input type="text" name="nom" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Poste</label>
                <select name="poste" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    <option value="Gardien">Gardien</option>
                    <option value="Défenseur">Défenseur</option>
                    <option value="Milieu">Milieu</option>
                    <option value="Attaquant">Attaquant</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nation</label>
                <select name="id_nation" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    <option value="">-- Choisir une nation --</option>
                    <?php foreach ($nations as $n): ?>
                        <option value="<?= $n['id_nation'] ?>"><?= htmlspecialchars($n['nom_nation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Note d'Attaque</label>
                <input type="number" name="note_attaque" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Note de Défense</label>
                <input type="number" name="note_defense" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Note d'Équilibre</label>
                <input type="number" name="note_equilibre" min="1" max="99" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <button type="submit" name="add_player" class="btn-action btn-add" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Ajouter le Joueur ⚡</button>
    </form>
</div>