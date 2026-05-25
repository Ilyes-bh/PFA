<?php
// view/edit_user.php

// On vérifie si la session n'est pas déjà ouverte par le dashboard
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé : Session non valide.</p>");
}

$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    die("<p style='color:red; padding:10px;'>ID utilisateur manquant.</p>");
}

// 1. Fetch data mta3 el user cible
$stmt = $cnx->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("<p style='color:red; padding:10px;'>Utilisateur introuvable.</p>");
}

// 👑 SYSTEME DE DROITS EN BÉTON
$target_role = $user['role'];

if ($_SESSION['role'] === 'admin' && $target_role !== 'user') {
    die("<p style='color:red; padding:10px;'>Erreur : Un admin simple ne peut modifier qu'un rôle 'user'.</p>");
}
// Un super_admin peut TOUT faire, sauf s'auto-modifier son propre rôle vers le bas
if ($_SESSION['user_id'] == $user_id && $_SESSION['role'] === 'super_admin' && isset($_POST['role']) && $_POST['role'] !== 'super_admin') {
    die("<p style='color:red; padding:10px;'>Erreur : Vous ne pouvez pas rétrograder votre propre rôle super_admin.</p>");
}

$message = "";

// 2. Traitement mta3 el formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $nom = $_POST['username'];
    $email = $_POST['email'];
    $score = $_POST['score'];
    $role = $_POST['role'] ?? $user['role']; 

    // SQL UPDATE (SET nom = ? pour matcher ta base de données)
    $stmtUpdate = $cnx->prepare("UPDATE users SET nom = ?, email = ?, score = ?, role = ? WHERE id = ?");
    
    if ($stmtUpdate->execute([$nom, $email, $score, $role, $user_id])) {
        echo "<script>window.location.href='admin_dashboard.php?page=users&success=updated';</script>";
        exit;
    } else {
        $message = "<div class='alert error'>Erreur lors de la mise à jour fil base.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px;">Modifier le Manager (<?= htmlspecialchars($user['role']) ?>)</h2>
    <?= $message ?>

    <form method="POST" action="edit_user.php?id=<?= $user_id ?>">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom du Manager</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['nom']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Adresse Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Score Actuel</label>
            <input type="number" name="score" value="<?= $user['score'] ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Rôle de l'utilisateur</label>
            <?php if ($_SESSION['role'] === 'super_admin'): ?>
                <select name="role" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;">
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Utilisateur Simple</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                    <option value="super_admin" <?= $user['role'] === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                </select>
            <?php else: ?>
                <input type="text" value="<?= htmlspecialchars($user['role']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05); border-radius:6px; color:#8b949e;" disabled>
                <input type="hidden" name="role" value="<?= htmlspecialchars($user['role']) ?>">
            <?php endif; ?>
        </div>

        <button type="submit" name="update_user" class="btn-action btn-gold" style="width: 100%; padding: 12px; font-weight: bold;">Enregistrer les modifications ⚡</button>
    </form>
</div>