<?php
// view/delete_referee.php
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
    header("Location: admin_dashboard.php?page=referees&error=invalid");
    exit;
}

// Confirmation mta3 el post submit
if (isset($_POST['confirm_delete'])) {
    try {
        $stmt = $cnx->prepare("DELETE FROM referees WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: admin_dashboard.php?page=referees&success=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: admin_dashboard.php?page=referees&error=db_error");
        exit;
    }
}

// Njibou esm l-arbitre 
$stmt = $cnx->prepare("SELECT full_name FROM referees WHERE id = ?");
$stmt->execute([$id]);
$referee_name = $stmt->fetchColumn();

if (!$referee_name) {
    header("Location: admin_dashboard.php?page=referees&error=not_found");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression de l'Arbitre - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="flex-center" style="height: 100vh; background: #0b0e11; display: flex; justify-content: center; align-items: center; font-family: sans-serif;">
    <div class="stadium-overlay"></div>
    
    <div class="auth-box text-center" style="border: 2px solid #ffcc00; background: #0a2f2a; padding: 30px; border-radius: 12px; text-align: center; max-width: 400px; width: 100%; z-index: 10;">
        <h2 class="gold" style="color: #ffcc00; margin-bottom: 15px;">⚠️ Confirmation de Suppression</h2>
        <p style="margin: 20px 0; color: #fff; line-height: 1.6;">
            Êtes-vous sûr de vouloir supprimer définitivement l'arbitre <br>
            <strong style="color: #ff4a4a; font-size: 1.2rem;"><?= htmlspecialchars($referee_name) ?></strong> ?
        </p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="btn-action btn-delete" style="width: 100%; margin-bottom: 12px; padding: 12px; background: #ff4a4a; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Oui, Supprimer 🗑️
            </button>
            <a href="admin_dashboard.php?page=referees" style="display: block; color: #8b949e; text-decoration: none; font-size: 0.9rem;">
                Annuler et Retourner
            </a>
        </form>
    </div>
</body>
</html>