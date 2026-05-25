<?php
session_start();
include("../config/database.php"); 
include("../controller/traitement.php");

$error = '';

if (isset($_POST['register'])) {
    $data = [
        'user_name' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => $_POST['password']
    ];
    $newUserId = AddUser($cnx, $data);
    if ($newUserId) {
        $_SESSION['user_id'] = $newUserId;
        $_SESSION['username'] = $_POST['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email déjà utilisé ou erreur.";
    }
}

if (isset($_POST['login'])) {
    $user = loginUser($cnx, $_POST['email'], $_POST['password']);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['nom'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] === 'admin' || $user['role'] === 'super_admin' ) {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>TactiX - Connexion / Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-container">
        <div class="auth-box">
            <?php if ($error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="tabs">
                <button class="tab-btn active" data-tab="login">Connexion</button>
                <button class="tab-btn" data-tab="signup">Inscription</button>
            </div>

            <div id="login" class="tab-content active">
                <form method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Mot de passe" required>
                    <button type="submit" name="login">Se connecter</button>
                    
                    <p class="text-center mt-3">
                        <a href="forgot_password.php" class="inline-link-gold">Mot de passe oublié ?</a>
                    </p>
                </form>
            </div>

            <div id="signup" class="tab-content">
                <form method="POST">
                    <input type="text" name="username" placeholder="Nom d'utilisateur" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Mot de passe" required>
                    <button type="submit" name="register">S'inscrire</button>
                </form>
            </div>
        </div>
    </main>
    <script>
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                document.getElementById(btn.dataset.tab).classList.add('active');
            });
        });
    </script>
    <?php include("footer.php"); ?>
</body>
</html>