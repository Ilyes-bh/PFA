<?php
session_start();
include("../config/database.php");

$stmt = $cnx->query("SELECT nom, score FROM users WHERE role NOT IN('admin','super_admin') ORDER BY score DESC LIMIT 10");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $cnx->query("SELECT nom, score FROM users WHERE role = 'user' ORDER BY score DESC LIMIT 10");$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Classement - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="stadium-overlay"></div>
    <header>
        <a href="index.php" class="logo-link">
            <div class="logo">⚽ TactiX <span>2026</span></div>
        </a>
        <nav>
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin')): ?>
                <a href="admin_dashboard.php">⚙️ Admin Panel</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php">Mon Profil</a>
            <a href="dashboard.php">Mon Equipe</a>
            <?php else: ?>
            <a href="index.php">Accueil</a>
            <a href="signup.php">Se Connecter</a>
            <?php endif; ?>
            <a href="ranking.php" class="active">Classement</a>
            <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Déconnexion</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <section class="ranking-container">
            <h1 class="gold">Classement Mondial</h1>
            <table class="ranking-table">
                <thead>
                    <tr><th>Rang</th><th>Manager</th><th>Score</th><th>Performance</th></tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach ($users as $row): ?>
                        <tr>
                            <td><?= $rank++ ?></td>
                            <td><?= htmlspecialchars($row['nom']) ?></td>
                            <td><strong><?= $row['score'] ?></strong> pts</td>
                            <td>
    <?php if ($row['score'] > 1000): ?>
        <span class="performance-badge badge-pro">⭐ Pro</span>
    <?php else: ?>
        <span class="performance-badge badge-amateur">⚽ Amateur</span>
    <?php endif; ?>
</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>