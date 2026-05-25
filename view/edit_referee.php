<?php
// view/edit_referee.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

// 1. Na9rou l-ID primary mta3 l-arbitre ('id')
$id = $_GET['id'] ?? null;
if (!$id) {
    die("<p style='color:red; padding:10px;'>ID Arbitre manquant.</p>");
}

// Njibou data mta3 l-arbitre mel base 
$stmt = $cnx->prepare("SELECT * FROM referees WHERE id = ?");
$stmt->execute([$id]);
$referee = $stmt->fetch();

if (!$referee) {
    die("<p style='color:red; padding:10px;'>Arbitre introuvable.</p>");
}

$message = "";

// 2. Modification Traitement (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_referee'])) {
    $full_name = $_POST['full_name'];
    $nationality = $_POST['nationality'];
    $experience_level = intval($_POST['experience_level']); // Format int(11) kima fil base mte3ek

    $sql = "UPDATE referees SET full_name = ?, nationality = ?, experience_level = ? WHERE id = ?";
    $stmtUpdate = $cnx->prepare($sql);
    
    if ($stmtUpdate->execute([$full_name, $nationality, $experience_level, $id])) {
        // Redirection dynamic JS toul lil tab referees mta3 el dashboard
        echo "<script>window.location.href='admin_dashboard.php?page=referees&success=updated';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de la mise à jour de l'arbitre.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">🟨 Modifier l'Arbitre : <?= htmlspecialchars($referee['full_name']) ?></h2>
    
    <?= $message ?>

    <form method="POST" action="edit_referee.php?id=<?= $id ?>">
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom Complet de l'Arbitre</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($referee['full_name']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nationalité</label>
                <input type="text" name="nationality" value="<?= htmlspecialchars($referee['nationality']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nombre de Matchs Arbitrés (Expérience)</label>
                <input type="number" name="experience_level" value="<?= intval($referee['experience_level']) ?>" min="0" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <button type="submit" name="update_referee" class="btn-action btn-gold" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Enregistrer les modifications ⚡</button>
    </form>
</div>