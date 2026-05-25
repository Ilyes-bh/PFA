<?php
// view/add_nation.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/database.php");

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    die("<p style='color:red; padding:10px;'>Accès refusé</p>");
}

$message = "";

if (isset($_POST['add_nation'])) {
    $nom = $_POST['nom_nation'];
    $continent = $_POST['continent'];

    $check = $cnx->prepare("SELECT id_nation FROM nations WHERE nom_nation = ?");
    $check->execute([$nom]);
    
    if ($check->fetch()) {
        $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Cette nation existe déjà !</div>";
    } else {
        $sql = "INSERT INTO nations (nom_nation, continent) VALUES (?, ?)";
        $stmt = $cnx->prepare($sql);
        if ($stmt->execute([$nom, $continent])) {
            // Redirection JS clean bech tarja3 toul lil tab nations
            echo "<script>window.location.href='admin_dashboard.php?page=nations&success=added';</script>";
            exit;
        } else {
            $message = "<div class='alert error' style='margin-bottom: 15px; color: #ff4a4a;'>Erreur lors de l'insertion de la nation.</div>";
        }
    }
}
?>

<div style="padding: 10px;">
    <h2 class="gold" style="margin-bottom: 15px; color: #ffcc00;">🌍 Ajouter une Nouvelle Nation</h2>
    
    <?= $message ?>

    <form method="POST" action="add_nation.php">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Nom de la Nation</label>
            <input type="text" name="nom_nation" placeholder="Ex: Portugal" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; color:#8b949e;">Continent</label>
            <select name="continent" style="width:100%; padding:10px; background:#0a2f2a; border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                <option value="Afrique">Afrique</option>
                <option value="Europe">Europe</option>
                <option value="Asie">Asie</option>
                <option value="Amérique du Nord">Amérique du Nord</option>
                <option value="Amérique du Sud">Amérique du Sud</option>
                <option value="Océanie">Océanie</option>
            </select>
        </div>

        <button type="submit" name="add_nation" class="btn-action btn-add" style="width: 100%; padding: 12px; font-weight: bold; background: #ffcc00; color: #000; border: none; border-radius: 6px; cursor: pointer;">Créer la Nation ⚡</button>
    </form>
</div>