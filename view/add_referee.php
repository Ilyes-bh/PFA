<?php
// view/add_referee.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

$message = "";

// Traitement mta3 el Formulaire submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_referee'])) {
    $nom = $_POST['nom'];
    $nationalite = $_POST['nationalite'];
    $experience_matchs = intval($_POST['experience_matchs']);
    
    try {
        $sql = "INSERT INTO referees (full_name, nationality, experience_level) VALUES (?, ?, ?)";
        $stmt = $cnx->prepare($sql);
        
        if ($stmt->execute([$nom, $nationalite, $experience_matchs])) {
            // Redirection JS clean bech tarja3 toul lil page mta3 l-arbitres
            echo "<script>window.location.href='admin_dashboard.php?page=referees&success=added';</script>";
            exit;
        } else {
            $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de l'insertion de l'arbitre.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur Base de données : " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">🟨 Ajouter un Nouvel Arbitre</h2>
    
    <?= $message ?>

    <form method="POST" action="add_referee.php">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom Complet de l'Arbitre</label>
            <input type="text" name="nom" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nationalité</label>
                <input type="text" name="nationalite" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Matchs Arbitrés (Expérience)</label>
                <input type="number" name="experience_matchs" min="0" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <button type="submit" name="add_referee" class="btn-action btn-add" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Créer le profil Arbitre ⚡</button>
    </form>
</div>