<?php
// view/edit_coach.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

// 1. Na9rou l-ID primary mta3 el coach (id_coach)
$id = $_GET['id'] ?? null;
if (!$id) {
    die("<p style='color:red; padding:10px;'>ID Coach manquant.</p>");
}

// Njibou data mta3 el coach mel base mte3ek
$stmt = $cnx->prepare("SELECT * FROM coaches WHERE id_coach = ?");
$stmt->execute([$id]);
$coach = $stmt->fetch();

if (!$coach) {
    die("<p style='color:red; padding:10px;'>Coach introuvable.</p>");
}

// Récupération des nations depuis ta vraie table 'nations' pour le select selector
$nations = $cnx->query("SELECT id_nation, nom_nation FROM nations ORDER BY nom_nation ASC")->fetchAll();
$message = "";

// 2. Traitement de la Modification (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_coach'])) {
    $nom = $_POST['nom'];
    $nationalite = $_POST['nationalite'];
    $experience_ans = intval($_POST['experience_ans']);
    $equipe_actuelle = !empty($_POST['equipe_actuelle']) ? intval($_POST['equipe_actuelle']) : null;

    $sql = "UPDATE coaches SET nom = ?, nationalite = ?, experience_ans = ?, equipe_actuelle = ? WHERE id_coach = ?";
    $stmtUpdate = $cnx->prepare($sql);
    
    if ($stmtUpdate->execute([$nom, $nationalite, $experience_ans, $equipe_actuelle, $id])) {
        // Redirection dynamic JS toul lil tab coaches mta3 el dashboard
        echo "<script>window.location.href='admin_dashboard.php?page=coaches&success=updated';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de la mise à jour du coach.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">👔 Modifier le Coach : <?= htmlspecialchars($coach['nom']) ?></h2>
    
    <?= $message ?>

    <form method="POST" action="edit_coach.php?id=<?= $id ?>">
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom Complet du Coach</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($coach['nom']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nationalité</label>
                <input type="text" name="nationalite" value="<?= htmlspecialchars($coach['nationalite']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Années d'expérience</label>
                <input type="number" name="experience_ans" value="<?= intval($coach['experience_ans']) ?>" min="0" max="60" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Équipe Nationale Entraînée</label>
            <select name="equipe_actuelle" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;">
                <option value="">-- Aucune (Agent libre) --</option>
                <?php foreach ($nations as $n): ?>
                    <option value="<?= $n['id_nation'] ?>" <?= $coach['equipe_actuelle'] == $n['id_nation'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($n['nom_nation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="update_coach" class="btn-action btn-gold" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Enregistrer les modifications ⚡</button>
    </form>
</div>