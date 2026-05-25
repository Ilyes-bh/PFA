<?php
include("../config/database.php");

$message = "";
if (isset($_POST['send_link'])) {
    $email = $_POST['email'];

    $req = $cnx->prepare("SELECT * FROM users WHERE email = ?");
    $req->execute([$email]);
    
    if ($req->rowCount() > 0) {
        $token = bin2hex(random_bytes(32));
        
        $insert = $cnx->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
        $insert->execute([$email, $token]);
        
        $link = "http://localhost/PFA/view/reset_password.php?token=" . $token;
       $message = "Lien de réinitialisation: <a href='$link' class='inline-link-gold'>Cliquer ici</a>";
    } else {
        $message = "Email non trouvé.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>TactiX - Mot de passe oublié</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2 class="gold text-center">Récupération</h2>
            <?php if($message) echo "<p class='alert success'>$message</p>"; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Entrez votre email" required>
                <button type="submit" name="send_link">Envoyer le lien</button>
            </form>
            <p class="text-center mt-3"><a href="signup.php" class="inline-link">Retour</a></p>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>