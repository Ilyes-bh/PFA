<?php
include("../config/database.php");

$token = $_GET['token'] ?? '';
$message = "";

if (isset($_POST['reset_pwd'])) {
    $new_pwd = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = $cnx->prepare("SELECT email FROM password_resets WHERE token = ?");
    $check->execute([$token]);
    $row = $check->fetch();
    
    if ($row) {
        $email = $row['email'];
        
        $update = $cnx->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->execute([$new_pwd, $email]);
        
        $delete = $cnx->prepare("DELETE FROM password_resets WHERE token = ?");
        $delete->execute([$token]);
        
        $message = "Mot de passe modifié avec succès ! <a href='signup.php'>Se connecter</a>";
    } else {
        $message = "Token invalide ou expiré.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>TactiX - Reset Password</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2 class="gold text-center">Nouveau Mot de passe</h2>
            <?php if($message) echo "<p class='alert success'>$message</p>"; ?>
            <form method="POST">
                <input type="password" name="password" placeholder="Nouveau mot de passe" required>
                <button type="submit" name="reset_pwd">Changer le mot de passe</button>
            </form>
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>