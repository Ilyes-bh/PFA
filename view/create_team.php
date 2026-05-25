<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit;
}
include("../config/database.php");
// On n'inclut traitement.php que si calculateUserScore y est défini sans utiliser user_team
include("../controller/traitement.php");

$user_id = $_SESSION['user_id'];
$message = '';

// 1. Récupérer la nation actuelle de l'utilisateur
$stmtCurrent = $cnx->prepare("SELECT id_nation_preferee FROM users WHERE id = ?");
$stmtCurrent->execute([$user_id]);
$current_nation = $stmtCurrent->fetchColumn(); 

$selected_nation = $current_nation;

// 2. Traitement du changement de nation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_nation'])) {
    $nation_id = $_POST['id_nation'];

    try {
        $cnx->beginTransaction();

        // ÉTAPE CLÉ : On met à jour uniquement la table 'users'
        $stmt = $cnx->prepare("UPDATE users SET id_nation_preferee = ? WHERE id = ?");
        $stmt->execute([$nation_id, $user_id]);
        
        // Mise à jour de la session pour l'affichage immédiat
        $_SESSION['id_nation_preferee'] = $nation_id;

        // Vérification si la nation choisie a des joueurs dans la table 'joueurs'
        $stmtCheck = $cnx->prepare("SELECT COUNT(*) FROM joueurs WHERE id_nation = ?");
        $stmtCheck->execute([$nation_id]);
        
        if ($stmtCheck->fetchColumn() == 0) {
            throw new Exception("Attention : Cette nation n'a pas encore de joueurs dans la base de données.");
        }

        // Si ta fonction calculateUserScore utilise la table 'user_team', commente cette ligne
        // car elle causera la même erreur 1146.
        if (function_exists('calculateUserScore')) {
            // calculateUserScore($cnx, $user_id); 
        }

        $cnx->commit();
        header("Location: dashboard.php?success=1");
        exit;

    } catch (Exception $e) {
        if ($cnx->inTransaction()) {
            $cnx->rollBack();
        }
        $message = "<div class='alert error' style='color: #ff4d4d; border: 1px solid #ff4d4d; padding: 10px; margin-bottom: 20px; background: rgba(255,0,0,0.1);'>
                        ❌ Erreur : " . htmlspecialchars($e->getMessage()) . "
                    </div>";
    }
}

// 3. Récupération des nations pour le menu
$nations = $cnx->query("SELECT id_nation, nom_nation FROM nations ORDER BY nom_nation ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sélectionner votre Équipe | TactiX 2026</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="stadium-overlay"></div>
    <div class="selection-container">
        <div class="selection-card" style="max-width: 500px; margin: 50px auto; background: rgba(0,0,0,0.8); padding: 30px; border-radius: 15px; border: 1px solid #d4af37;">
            <h2 class="gold" style="color: #d4af37; text-align: center;">Choisir votre Nation</h2>
            <p style="color: #ccc; text-align: center;">Sélectionnez le pays que vous souhaitez manager.</p>
            
            <?= $message ?>

            <form method="POST" style="margin-top: 20px;">
                <div class="form-group">
                    <select name="id_nation" required style="width: 100%; padding: 12px; background: #1a1d21; color: white; border: 1px solid #d4af37; border-radius: 5px;">
                        <option value=\"\">-- Sélectionner --</option>
                        <?php foreach ($nations as $n): ?>
                            <option value="<?= $n['id_nation'] ?>" <?= ($selected_nation == $n['id_nation']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($n['nom_nation']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-glow" style="width: 100%; margin-top: 20px; padding: 12px; background: #d4af37; color: black; font-weight: bold; border: none; cursor: pointer; border-radius: 5px;">
                    CONFIRMER LA SÉLECTION
                </button>
                <a href="dashboard.php" style="display: block; margin-top: 15px; text-align: center; color: #aaa; text-decoration: none;">Retour</a>
            </form>
        </div>
    </div>
</body>
</html>