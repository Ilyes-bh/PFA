<?php
// view/delete_player.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: index.php");
    exit;
}

include("../config/database.php");

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: admin_dashboard.php?page=players&error=invalid");
    exit;
}

// Si la suppression est confirmée
if (isset($_POST['confirm_delete'])) {
    try {
        $stmt = $cnx->prepare("DELETE FROM Joueurs WHERE id_joueur = ?");
        $stmt->execute([$id]);

        header("Location: admin_dashboard.php?page=players&success=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: admin_dashboard.php?page=players&error=db_error");
        exit;
    }
}

// Récupérer le nom du joueur pour l'affichage de confirmation
$stmt = $cnx->prepare("SELECT nom FROM Joueurs WHERE id_joueur = ?");
$stmt->execute([$id]);
$player_name = $stmt->fetchColumn();

if (!$player_name) {
    header("Location: admin_dashboard.php?page=players&error=not_found");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression du Joueur - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="flex-center" style="height: 100vh; background: #0b0e11; display: flex; justify-content: center; align-items: center; font-family: sans-serif;">
    <div class="stadium-overlay"></div>
    
    <div class="auth-box text-center" style="border: 2px solid #ffcc00; background: #0a2f2a; padding: 30px; border-radius: 12px; text-align: center; max-width: 400px; width: 100%; z-index: 10;">
        <h2 class="gold" style="color: #ffcc00; margin-bottom: 15px;">⚠️ Confirmation de Suppression</h2>
        <p style="margin: 20px 0; color: #fff; line-height: 1.6;">
            Êtes-vous sûr de vouloir supprimer le joueur <br>
            <strong style="color: #00ff88; font-size: 1.2rem;"><?= htmlspecialchars($player_name) ?></strong> ?
        </p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="btn-action btn-delete" style="width: 100%; margin-bottom: 12px; padding: 12px; background: #ff4a4a; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Oui, Supprimer définitivement 🗑️
            </button>
            <a href="admin_dashboard.php?page=players" style="display: block; color: #8b949e; text-decoration: none; font-size: 0.9rem;">
                Annuler et Retourner
            </a>
        </form>
    </div>
</body>
</html>