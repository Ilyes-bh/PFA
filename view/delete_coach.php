<?php
// view/delete_coach.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: index.php");
    exit;
}

include("../config/database.php");

// 1. Na9rou el id_coach mel URL (matches structural pfa.sql)
$id_coach = $_GET['id'] ?? null;

if (!$id_coach) {
    header("Location: admin_dashboard.php?page=coaches&error=invalid");
    exit;
}

// 2. Ki enzel 3al bouton confirm_delete
if (isset($_POST['confirm_delete'])) {
    try {
        // Suppression mta3 el coach direct mel base
        $stmt = $cnx->prepare("DELETE FROM coaches WHERE id_coach = ?");
        $stmt->execute([$id_coach]);

        header("Location: admin_dashboard.php?page=coaches&success=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: admin_dashboard.php?page=coaches&error=db_error");
        exit;
    }
}

// 3. Njibou esm el coach juste bech nwarrouh f-wost confirmation box
$stmt = $cnx->prepare("SELECT nom FROM coaches WHERE id_coach = ?");
$stmt->execute([$id_coach]);
$coach_name = $stmt->fetchColumn();

if (!$coach_name) {
    header("Location: admin_dashboard.php?page=coaches&error=not_found");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression du Coach - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="flex-center" style="height: 100vh; background: #0b0e11; display: flex; justify-content: center; align-items: center; font-family: sans-serif;">
    <div class="stadium-overlay"></div>
    
    <div class="auth-box text-center" style="border: 2px solid #ffcc00; background: #0a2f2a; padding: 30px; border-radius: 12px; text-align: center; max-width: 400px; width: 100%; z-index: 10;">
        <h2 class="gold" style="color: #ffcc00; margin-bottom: 15px;">⚠️ Confirmation de Suppression</h2>
        <p style="margin: 20px 0; color: #fff; line-height: 1.6;">
            Êtes-vous sûr de vouloir supprimer le profil du coach <br>
            <strong style="color: #00ff88; font-size: 1.2rem;"><?= htmlspecialchars($coach_name) ?></strong> ?
        </p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="btn-action btn-delete" style="width: 100%; margin-bottom: 12px; padding: 12px; background: #ff4a4a; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Oui, Supprimer définitivement 🗑️
            </button>
            <a href="admin_dashboard.php?page=coaches" style="display: block; color: #8b949e; text-decoration: none; font-size: 0.9rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#8b949e'">
                Annuler et Retourner
            </a>
        </form>
    </div>
</body>
</html>