<?php
// view/add_user.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$allowed_roles = ['admin', 'super_admin'];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("HTTP/1.1 403 Forbidden");
    die("Accès refusé");
}

include("../config/database.php");
include("../controller/traitement.php");

$message = "";

if (isset($_POST['create_user'])) {
    $data = [
        'user_name' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => $_POST['password']
    ];

    $res = AddUser($cnx, $data);

    if ($res) {
        echo "<script>window.location.href='admin_dashboard.php?page=users';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom:15px;'>Erreur : L'email existe déjà !</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px;">Nouveau Manager</h2>
    
    <?= $message ?>

    <form method="POST" action="add_user.php">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom du Manager</label>
            <input type="text" name="username" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Adresse Email</label>
            <input type="email" name="email" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <button type="submit" name="create_user" class="btn-action btn-add" style="width: 100%; padding: 12px; font-weight: bold;">Créer l'utilisateur ⚡</button>
    </form>
</div>