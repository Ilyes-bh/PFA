<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// 1. Fetch data actuel de l'utilisateur
$stmt = $cnx->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Traitement du Formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $photo_url = $user['photo']; // Par défaut, on garde la photo actuelle

    try {
        // Vérification email unique
        $checkEmail = $cnx->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkEmail->execute([$email, $user_id]);
        
        if ($checkEmail->fetch()) {
            $message = "<div class='alert error' style='color:#ff4a4a; margin-bottom:15px;'>Cet email est déjà utilisé !</div>";
        } else {
            
            // ---- PARTIE UPLOAD PHOTO ----
            if (isset($_FILES['photo_avatar']) && $_FILES['photo_avatar']['error'] === 0) {
                $fileTmpPath = $_FILES['photo_avatar']['tmp_name'];
                $fileName = $_FILES['photo_avatar']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    // N-creeou dossier uploads ken mesh mawjoud
                    $uploadFileDir = './uploads/avatars/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    // Ism jdid unique lil photo basé sur l'ID de l'user
                    $newFileName = 'user_' . $user_id . '_' . time() . '.' . $fileExtension;
                    $dest_path = $uploadFileDir . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        // Ken 3ando photo 9dima, nfaskhoha bech ma n3abbich el serveur
                        if (!empty($user['photo']) && file_exists($user['photo'])) {
                            unlink($user['photo']);
                        }
                        $photo_url = $dest_path; // On sauvegarde le nouveau chemin
                    }
                } else {
                    $message = "<div class='alert error' style='color:#ff4a4a; margin-bottom:15px;'>Format de photo invalide (JPG, PNG, GIF uniquement).</div>";
                }
            }

            // ---- PARTIE PASSWORD ----
            if (!empty($old_password) || !empty($new_password)) {
                if (empty($old_password) || empty($new_password)) {
                    $message = "<div class='alert error' style='color:#ff4a4a; margin-bottom:15px;'>Veuillez remplir l'ancien ET le nouveau mot de passe !</div>";
                } elseif (!password_verify($old_password, $user['password'])) {
                    $message = "<div class='alert error' style='color:#ff4a4a; margin-bottom:15px;'>L'ancien mot de passe est incorrect !</div>";
                } else {
                    // Password jdid hashed
                    $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                    $update = $cnx->prepare("UPDATE users SET nom = ?, email = ?, password = ?, photo = ? WHERE id = ?");
                    $update->execute([$nom, $email, $new_hashed, $photo_url, $user_id]);
                    $message = "<div class='alert success' style='color:#00ff88; margin-bottom:15px;'>Profil, mot de passe et avatar mis à jour !</div>";
                }
            } else {
                // Modification standard juste text + photo
                $update = $cnx->prepare("UPDATE users SET nom = ?, email = ?, photo = ? WHERE id = ?");
                $update->execute([$nom, $email, $photo_url, $user_id]);
                $message = "<div class='alert success' style='color:#00ff88; margin-bottom:15px;'>Profil mis à jour avec succès !</div>";
            }
            
            // Refresh local data
            $stmt = $cnx->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['user_name'] = $user['nom'];
        }
    } catch (Exception $e) {
        $message = "<div class='alert error' style='color:#ff4a4a; margin-bottom:15px;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

// Calcul du rang global
$rankStmt = $cnx->query("SELECT id, score FROM users ORDER BY score DESC");
$all_users = $rankStmt->fetchAll(PDO::FETCH_ASSOC);
$rank = 0;
foreach ($all_users as $key => $u) {
    if ($u['id'] == $user_id) { $rank = $key + 1; break; }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="stadium-overlay"></div>
    
    <header style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
        <a href="index.php" class="logo-link">
            <div class="logo">⚽ TactiX <span>2026</span></div>
        </a>
        <nav>
            <a href="dashboard.php">Mon équipe</a>
            <a href="profile.php" class="active">Mon Profil</a>
            <a href="equipes.php">Les Équipes</a>
            <a href="ranking.php">Classement</a>
            <a href="logout.php">Déconnexion</a>
        </nav>
    </header>

    <main class="flex-center" style="display:flex; justify-content:center; align-items:center; min-height: 80vh; font-family:sans-serif;">
        <div class="auth-box" style="background:#0a2f2a; border:2px solid #ffcc00; padding:30px; border-radius:12px; width:100%; max-width:450px; color:#fff;">
            
            <div class="text-center" style="text-align:center; margin-bottom:20px;">
                <div style="margin-bottom: 15px;">
                    <?php if (!empty($user['photo']) && file_exists($user['photo'])): ?>
                        <img src="<?= htmlspecialchars($user['photo']) ?>" alt="Avatar" style="width:110px; height:110px; border-radius:50%; object-fit:cover; border:3px solid #ffcc00;">
                    <?php else: ?>
                        <div style="width:110px; height:110px; border-radius:50%; background:#11403a; display:inline-flex; justify-content:center; align-items:center; font-size:2.5rem; border:3px solid #ffcc00;">👤</div>
                    <?php endif; ?>
                </div>

                <h1 id="display-name" class="gold" style="color:#ffcc00; margin-bottom:5px;"><?= htmlspecialchars($user['nom']) ?></h1>
                <p style="color:#8b949e; margin:0;">Rang Global: <span style="color:#00ff88; font-weight:bold;">#<?= $rank ?></span> | Score: <span style="color:#00ff88; font-weight:bold;"><?= $user['score'] ?? 0 ?> pts</span></p>
            </div>

            <?= $message ?>

            <div id="edit-form" style="display: none; margin-top:20px;">
                <form method="POST" action="profile.php" enctype="multipart/form-data">
                    
                    <div style="margin-bottom:12px;">
                        <label style="display:block; margin-bottom:5px; color:#8b949e; font-size:0.9rem;">Photo de profil (Avatar)</label>
                        <input type="file" name="photo_avatar" accept="image/*" style="font-size:0.85rem; color:#ccc;">
                    </div>

                    <div style="margin-bottom:12px;">
                        <label style="display:block; margin-bottom:5px; color:#8b949e; font-size:0.9rem;">Nom d'utilisateur</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    </div>
                    
                    <div style="margin-bottom:12px;">
                        <label style="display:block; margin-bottom:5px; color:#8b949e; font-size:0.9rem;">Adresse Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;" required>
                    </div>

                    <hr style="border:0; border-top:1px solid rgba(255,255,255,0.1); margin:20px 0;">
                    <p style="color:#ffcc00; font-size:0.85rem; margin-bottom:10px;">🔒 Changer le mot de passe (laisser vide si inchangé) :</p>

                    <div style="margin-bottom:12px;">
                        <label style="display:block; margin-bottom:5px; color:#8b949e; font-size:0.9rem;">Ancien mot de passe</label>
                        <input type="password" name="old_password" placeholder="••••••••" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;">
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; margin-bottom:5px; color:#8b949e; font-size:0.9rem;">Nouveau mot de passe</label>
                        <input type="password" name="new_password" placeholder="Minimum 6 caractères" style="width:100%; padding:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:6px; color:#fff;">
                    </div>
                    
                    <button type="submit" style="width:100%; padding:12px; background:#ffcc00; color:#000; font-weight:bold; border:none; border-radius:6px; cursor:pointer; margin-bottom:10px;">Sauvegarder les changements ⚡</button>
                    <button type="button" onclick="toggleEdit()" style="width:100%; background:none; border:none; color:#8b949e; cursor:pointer; font-size:0.9rem;">Annuler</button>
                </form>
            </div>

            <div id="profile-actions" style="display: flex; flex-direction: column; gap: 10px; margin-top:20px;">
                <button onclick="toggleEdit()" style="width:100%; padding:12px; background:transparent; border:2px solid #ffcc00; color:#ffcc00; font-weight:bold; border-radius:6px; cursor:pointer; transition: 0.2s;" onmouseover="this.style.background='#ffcc00'; this.style.color='#000';" onmouseout="this.style.background='transparent'; this.style.color='#ffcc00';">⚙️ MODIFIER MON PROFIL / FOTOS</button>
                <a href="edit_team.php" style="display:block; text-align:center; padding:12px; background:rgba(255,255,255,0.05); color:#fff; border-radius:6px; text-decoration:none; font-weight:bold; border:1px solid rgba(255,255,255,0.1);;">Gérer mon Équipe</a>
                <a href="logout.php" style="color: #ff4d4d; text-decoration: none; text-align: center; font-size: 0.9rem; margin-top: 10px; font-weight:bold;">Déconnexion</a>
            </div>
        </div>
    </main>

    <script>
    function toggleEdit() {
        const form = document.getElementById('edit-form');
        const actions = document.getElementById('profile-actions');
        if (form.style.display === 'none') {
            form.style.display = 'block';
            actions.style.display = 'none';
        } else {
            form.style.display = 'none';
            actions.style.display = 'flex';
        }
    }
    </script>
</body>
</html>