<?php
// view/add_coach.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

include("../config/database.php");
include("../controller/traitement.php");

$message = "";

// 1. Récupération des nations depuis ta vraie table 'nations' (id_nation, nom_nation)
try {
    $nations = $cnx->query("SELECT id_nation, nom_nation FROM nations ORDER BY nom_nation ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $nations = [];
}

// 2. Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_coach'])) {
    $data = [
        'nom'             => $_POST['nom'],
        'nationalite'     => $_POST['nationalite'],
        'experience_ans'  => !empty($_POST['experience_ans']) ? intval($_POST['experience_ans']) : 0,
        'equipe_actuelle' => !empty($_POST['equipe_actuelle']) ? intval($_POST['equipe_actuelle']) : null
    ];

    $res = AddCoach($cnx, $data); 

    if ($res) {
        // Redirection vers l'onglet coaches avec un indicateur de succès
        echo "<script>window.location.href='admin_dashboard.php?page=coaches&success=added';</script>";
        exit;
    } else {
        $message = "<div class='alert error' style='margin-bottom:15px; color: #ff4a4a;'>Erreur lors de l'ajout du coach dans la base.</div>";
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">👔 Ajouter un Nouveau Coach</h2>
    
    <?= $message ?>

    <form method="POST" action="add_coach.php">
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom Complet du Coach</label>
            <input type="text" name="nom" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>
        
        <div style="margin-bottom: 12px; display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Nationalité</label>
                <input type="text" name="nationalite" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; color:#8b949e;">Années d'expérience</label>
                <input type="number" name="experience_ans" min="0" max="60" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Équipe Nationale Entraînée</label>
            <select name="equipe_actuelle" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;">
                <option value="">-- Aucune (Agent libre) --</option>
                <?php foreach ($nations as $nation): ?>
                    <option value="<?= $nation['id_nation'] ?>"><?= htmlspecialchars($nation['nom_nation']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="create_coach" class="btn-action btn-add" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Créer le profil Coach ⚡</button>
    </form>
</div>