<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit;
}
include("../config/database.php");

$user_id = $_SESSION['user_id'];

// Récupération du score et de l'id_nation_preferee
$stmt = $cnx->prepare("SELECT score, id_nation_preferee FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$userScore = $user['score'] ?? 0;
$userTeamId = $user['id_nation_preferee'] ?? null;

$myTeam = null;
if ($userTeamId) {
    // Récupération des détails de la nation
    $stmtTeam = $cnx->prepare("SELECT * FROM Nations WHERE id_nation = ?");
    $stmtTeam->execute([$userTeamId]);
    $myTeam = $stmtTeam->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mon Dashboard - TactiX</title>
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
            <a href="dashboard.php" class="active">Mon équipe</a>
            <a href="profile.php">Mon Profil</a>
            <a href="equipes.php">Les Équipes</a>
            <a href="ranking.php">Classement</a>
            <a href="logout.php">Déconnexion</a>
        </nav>
        <?php include("search_bar.php"); ?>
    </header>
    <main>
        <section class="hero dashboard-section">
            <div class="hero-content">
                <h1>Bienvenue, <span class="gold"><?= htmlspecialchars($_SESSION['username'] ?? 'Joueur') ?></span> !</h1>
                
                <?php if ($myTeam): ?>
                    <div class="team-display">
                        <h2 class="gold">⭐ Équipe Sélectionnée : <?= htmlspecialchars($myTeam['nom_nation']) ?></h2>
                        <p>Continent : <?= htmlspecialchars($myTeam['continent']) ?></p>
                    </div>
                <?php else: ?>
                    <p class="text-muted my-4">Vous n'avez pas encore choisi d'équipe.</p>
                <?php endif; ?>

                <div class="worldcup-badge">
    <span>🏆 Votre score : </span>
    <p id="user-score-display"><?= $userScore ?> points</p>
</div>
                
                <div class="dashboard-actions">
                <?php if ($myTeam): ?>
                    <a href="edit_team.php" class="btn-glow">🎮 Modifier mon équipe</a>
                    <a href="create_team.php" class="btn-glow">🔄 Changer de Nation</a>
                <?php else: ?>
                    <a href="create_team.php" class="btn-glow">📋 Sélectionner mon équipe</a>
                <?php endif; ?>
                <a href="ranking.php" class="btn-glow">🌍 Voir le classement mondial</a>
                </div>

                <div class="matchmaking-section" style="margin-top: 30px; text-align: center;">
                    <button id="findMatchBtn" class="btn-glow" style="background: var(--neon-green); color: black;">⚡ TROUVER UN MATCH ⚡</button>
                    <div id="searchingStatus" style="display: none; margin-top: 20px;">
                        <div class="loader"></div> <p class="gold">Recherche d'un adversaire</p>
                    </div>

                    <div id="matchResult" style="display: none; margin-top: 20px; padding: 20px; border: 2px solid var(--gold); border-radius: 15px; background: rgba(0,0,0,0.5);">
                        <h3 class="gold">MATCH TROUVÉ !</h3>
                        <p id="oppInfo" style="font-size: 1.2rem;"></p>
                        <button class="btn-glow">JOUER LE MATCH</button>
                    </div>
                </div>

                <script>
    document.getElementById('findMatchBtn').onclick = function() {
        this.style.display = 'none';
        document.getElementById('searchingStatus').style.display = 'block';
        document.getElementById('matchResult').style.display = 'none';

        // Simulation d'attente de recherche de 3 secondes
        setTimeout(() => {
            fetch('matchmaking.php')
            .then(res => res.json())
            .then(data => {
                document.getElementById('searchingStatus').style.display = 'none';
                
                if(data.success && data.match_found) {
                    document.getElementById('matchResult').style.display = 'block';
                    
                    // 1. Informations de l'adversaire
                    let htmlContent = `
                        <div style="margin-bottom: 15px; padding: 10px; background: rgba(255,255,255,0.05); border-radius: 8px;">
                            ⚔️ Adversaire : <b>${data.opponent.nom}</b><br>
                            🌍 Nation : ${data.opponent.nation}<br>
                            💪 Force : ${data.opponent.power} OVR
                        </div>
                    `;

                    // 2. Affichage du Score de la simulation avec couleur selon le résultat
                    let sim = data.simulation;
                    let badgeColor = '#ffcc00'; // Nul (Gold)
                    let textResultat = 'MATCH NUL 🤝';

                    if(sim.resultat === 'victoire') {
                        badgeColor = '#00ff88'; // Vert
                        textResultat = 'VICTOIRE ! 🥳 🎉';
                    } else if(sim.resultat === 'defaite') {
                        badgeColor = '#ff4444'; // Rouge
                        textResultat = 'DÉFAITE 😞';
                    }

                    htmlContent += `
                        <div style="text-align:center; margin-top:20px; padding:15px; border: 2px dashed ${badgeColor}; border-radius:10px;">
                            <h4 style="color:${badgeColor}; margin-top:0; font-size:1.2rem;">${textResultat}</h4>
                            <p style="font-size:2.5rem; font-weight:bold; margin:10px 0; letter-spacing: 5px;">
                                ${sim.score_p1} - ${sim.score_p2}
                            </p>
                            <p style="font-size:0.9rem; color:#8b949e;">
                                Points obtenus : <span style="color:${badgeColor}; font-weight:bold;">${sim.points_won > 0 ? '+' + sim.points_won : sim.points_won} pts</span>
                            </p>
                        </div>
                    `;

                    document.getElementById('oppInfo').innerHTML = htmlContent;

                    // ===================================================
                    // 💥 3. UPDATE LIVE SANS REFRESH M RIGLA PERF !!
                    // ===================================================
                    let pointsElement = document.getElementById('user-score-display');
                    if(pointsElement) {
                        // Salla7na el format hna bech to93od dima "X points" kima fil design mte3ek
                        pointsElement.innerHTML = `${data.simulation.new_user_score} points`;
                    }

                    // Réafficher le bouton si on souhaite rejouer
                    document.getElementById('findMatchBtn').style.display = 'inline-block';
                    document.getElementById('findMatchBtn').innerText = 'Rejouer un Match ⚡';

                } else {
                    alert(data.message || "Aucun adversaire trouvé pour le moment.");
                    document.getElementById('findMatchBtn').style.display = 'inline-block';
                }
            })
            .catch(err => {
                console.error(err);
                alert("Une erreur est survenue lors de la simulation.");
                document.getElementById('findMatchBtn').style.display = 'inline-block';
            });
        }, 3000);
    };
</script>
            </div>
        </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>