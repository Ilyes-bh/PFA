<?php
// view/delete_nation.php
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
    header("Location: admin_dashboard.php?page=nations&error=invalid");
    exit;
}

// Confirmation de suppression (POST)
if (isset($_POST['confirm_delete'])) {
    try {
        $stmt = $cnx->prepare("DELETE FROM nations WHERE id_nation = ?");
        $stmt->execute([$id]);
        header("Location: admin_dashboard.php?page=nations&success=deleted");
        exit;
    } catch (PDOException $e) {
        // Erreur de contrainte SQL (Foreign key) si la nation contient des joueurs ou des coachs
        header("Location: admin_dashboard.php?page=nations&error=has_dependencies");
        exit;
    }
}

// Récupération du nom de la nation pour l'affichage
$stmt = $cnx->prepare("SELECT nom_nation FROM nations WHERE id_nation = ?");
$stmt->execute([$id]);
$nation_name = $stmt->fetchColumn();

if (!$nation_name) {
    header("Location: admin_dashboard.php?page=nations&error=not_found");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression de la Nation - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="flex-center" style="height: 100vh; background: #0b0e11; display: flex; justify-content: center; align-items: center; font-family: sans-serif;">
    <div class="stadium-overlay"></div>
    
    <div class="auth-box text-center" style="border: 2px solid #ffcc00; background: #0a2f2a; padding: 30px; border-radius: 12px; text-align: center; max-width: 400px; width: 100%; z-index: 10;">
        <h2 class="gold" style="color: #ffcc00; margin-bottom: 15px;">⚠️ Confirmation de Suppression</h2>
        <p style="margin: 20px 0; color: #fff; line-height: 1.6;">
            Êtes-vous sûr de vouloir supprimer définitivement la nation <br>
            <strong style="color: #00ff88; font-size: 1.2rem;"><?= htmlspecialchars($nation_name) ?></strong> ?
            <br><span style="color: #ff4a4a; font-size: 0.85rem; display:block; margin-top:5px;">(Note: Cela échouera si des joueurs y sont liés)</span>
        </p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="btn-action btn-delete" style="width: 100%; margin-bottom: 12px; padding: 12px; background: #ff4a4a; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Oui, Supprimer la Nation 🗑️
            </button>
            <a href="admin_dashboard.php?page=nations" style="display: block; color: #8b949e; text-decoration: none; font-size: 0.9rem;">
                Annuler et Retourner
            </a>
        </form>
    </div>
</body>
</html>