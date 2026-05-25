<?php
session_start();
include("../config/database.php");
include("../controller/traitement.php");

$allowed_roles = ['admin','super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: index.php");
    exit;
}

$page = $_GET['page'] ?? 'stats';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TactiX Admin - World Cup Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="stadium-overlay"></div>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="logo">⚽ TactiX Admin</div>
            <ul>
                <li><a href="?page=stats" class="<?= $page=='stats'?'active':'' ?>">📊 Statistics</a></li>
                <li><a href="?page=users" class="<?= $page=='users'?'active':'' ?>">👥 Users</a></li>
                <li><a href="?page=players" class="<?= $page=='players'?'active':'' ?>">🏃 Players</a></li>
                <li><a href="?page=coaches" class="<?= $page=='coaches'?'active':'' ?>">👔 Coaches</a></li>
                <li><a href="?page=referees" class="<?= $page=='referees'?'active':'' ?>">🏁 Referees</a></li>
                <li><a href="?page=nations" class="<?= $page=='nations'?'active':'' ?>">🌍 Nations</a></li>
                <li style="margin-top: 20px;"><a href="logout.php" style="color: #ff4d4d;">🚪 Logout</a></li>
            </ul>
        </aside>

        <main class="content">
            <?php
            switch($page) {
                case 'coaches':
                    echo "<h1>Gestion des Coaches</h1>";
                    echo "<button onclick=\"openAddModal('coach')\" class='btn-action btn-add'>+ Add Coach</button>";
                    $coaches = $cnx->query("SELECT c.*, n.nom_nation FROM coaches c LEFT JOIN Nations n ON c.equipe_actuelle = n.id_nation")->fetchAll();
                    echo "<table class='admin-table'><tr><th>Name</th><th>Nationality</th><th>Team</th><th>Experience (years)</th><th>Action</th></tr>";
                    foreach($coaches as $c) {
                        echo "<tr>
                        <td>".htmlspecialchars($c['nom'])."</td>
                        <td>{$c['nationalite']}</td>
                        <td>".($c['nom_nation']??'Free')."</td>
                        <td>{$c['experience_ans']}</td>
                        <td>
                            <button onclick=\"openEditModal('coach', {$c['id_coach']})\" class='btn-action btn-gold'>Edit</button>
                            <a href='delete_coach.php?id={$c['id_coach']}' class='btn-action btn-delete' onclick='return confirm(\"Confirmer ?\")'>Delete</a>
                        </td></tr>";
                    }
                    echo "</table>";
                break;

                case 'referees':
                    echo "<h1>Gestion des Arbitres</h1>";
                    echo "<button onclick=\"openAddModal('referee')\" class='btn-action btn-add'>+ Add Referee</button>";
                    $referees = $cnx->query("SELECT * FROM referees ORDER BY id ASC")->fetchAll();
                    echo "<table class='admin-table'><tr><th>ID</th><th>Name</th><th>Nationality</th><th>Level</th><th>Action</th></tr>";
                    foreach($referees as $r) {
                        echo "<tr>
                        <td>{$r['id']}</td>
                        <td>" . htmlspecialchars($r['full_name']) . "</td>
                        <td>{$r['nationality']}</td>
                        <td>{$r['experience_level']}</td>
                        <td>
                            <button onclick=\"openEditModal('referee', {$r['id']})\" class='btn-action btn-gold'>Edit</button>
                            <a href='delete_referee.php?id={$r['id']}' class='btn-action btn-delete'>Delete</a>
                        </td></tr>";
                    }
                    echo "</table>";
                break;
                    
                case 'users':
    echo "<h1>Gestion des Utilisateurs</h1>";
    echo "<button onclick=\"openAddModal('user')\" class='btn-action btn-add'>+ Add User</button>";
    
    $users = $cnx->query("SELECT * FROM users ORDER BY score DESC")->fetchAll();
    echo "<table class='admin-table'><tr><th>Nom</th><th>Email</th><th>Role</th><th>Score</th><th>Action</th></tr>";
    
    foreach($users as $u) {
        echo "<tr>
        <td>" . htmlspecialchars($u['nom']) . "</td>
        <td>" . htmlspecialchars($u['email']) . "</td>
        <td><span class='role-badge role-{$u['role']}'>" . htmlspecialchars($u['role']) . "</span></td>
        <td>{$u['score']} pts</td>
        <td>";

        // Logic de sécurité 
        $can_edit = false;
        if ($_SESSION['role'] === 'super_admin') {
            if ($u['id'] != $_SESSION['user_id']) {
                $can_edit = true; // Super admin modifie tout le monde sauf lui-même
            }
        } elseif ($_SESSION['role'] === 'admin') {
            if ($u['role'] === 'user') {
                $can_edit = true; // Admin modifie uniquement les 'user'
            }
        }

        if ($can_edit) {
            echo "<button onclick=\"openEditModal('user', {$u['id']})\" class='btn-action btn-gold'>Edit</button>
                <a href='delete_user.php?id={$u['id']}' class='btn-action btn-delete' onclick='return confirm(\"Supprimer définitivement ?\")'>Delete</a>";
        } else {
            echo "<span class='performance-badge' style='background: rgba(255,255,255,0.05); color: #8b949e;'>Restreint 🔒</span>";
        }
        
        echo "</td></tr>";
    }
    echo "</table>";
break;

                case 'players':
                    echo "<h1>Base de Joueurs</h1>";
                    echo "<button onclick=\"openAddModal('player')\" class='btn-action btn-add'>+ Add Player</button>";
                    $players = $cnx->query("SELECT j.*, n.nom_nation FROM Joueurs j LEFT JOIN Nations n ON j.id_nation = n.id_nation")->fetchAll();
                    echo "<table class='admin-table'><tr><th>Name</th><th>Position</th><th>Rating</th><th>Nation</th><th>Action</th></tr>";
                    foreach($players as $p) {
                        echo "<tr>
                                <td>" . htmlspecialchars($p['nom']) . "</td>
                                <td>{$p['poste']}</td>
                                <td><strong>{$p['note_globale']}</strong></td>
                                <td>{$p['nom_nation']}</td>
                                <td>
                                    <button onclick=\"openEditModal('player', {$p['id_joueur']})\" class='btn-action btn-gold'>Edit</button>
                                    <a href='delete_player.php?id={$p['id_joueur']}' class='btn-action btn-delete'>Delete</a>
                                </td></tr>";
                    }
                    echo "</table>";
                break;

                case 'nations':
                    echo "<h1>Gestion des Nations</h1>";
                    echo "<button onclick=\"openAddModal('nation')\" class='btn-action btn-add'>+ Add Nation</button>";
                    $nations = $cnx->query("SELECT * FROM Nations ORDER BY id_nation ASC")->fetchAll();
                    echo "<table class='admin-table'><tr><th>ID</th><th>Nation</th><th>Continent</th><th>Action</th></tr>";
                    foreach($nations as $n) {
                        echo "<tr>
                                <td>{$n['id_nation']}</td>
                                <td>{$n['nom_nation']}</td>
                                <td>{$n['continent']}</td>
                                <td><a href='delete_nation.php?id={$n['id_nation']}' class='btn-action btn-delete'>Delete</a></td>
                            </tr>";
                    }
                    echo "</table>";
                break;

               default: // Summary Analytics
                    // Basic Counts
                    $countUsers = $cnx->query("SELECT COUNT(*) FROM users")->fetchColumn();
                    $countCoaches = $cnx->query("SELECT COUNT(*) FROM coaches")->fetchColumn();
                    $countRefs = $cnx->query("SELECT COUNT(*) FROM referees")->fetchColumn();
                    $countPlayers = $cnx->query("SELECT COUNT(*) FROM Joueurs")->fetchColumn();
                    $countNations = $cnx->query("SELECT COUNT(*) FROM Nations")->fetchColumn();
                    $totalAttendance = $cnx->query("SELECT SUM(attendance) FROM matches")->fetchColumn() ?? 0;
                    $avgAttendance = $cnx->query("SELECT AVG(attendance) FROM matches")->fetchColumn() ?? 0;
                    $totalGoals = $cnx->query("SELECT SUM(score_p1 + score_p2) FROM matches")->fetchColumn() ?? 0;
                    $allGoals = 2720 + $totalGoals; 
                    
                    // Data lel "Most Successful Nations" Chart
                    $successLabels = json_encode(['Brésil', 'Allemagne', 'Italie', 'Argentine', 'France', 'Uruguay', 'Angleterre', 'Espagne']);
                    $successData = json_encode([5, 4, 4, 3, 2, 2, 1, 1]);

                    // 2. Palmarès (Static)
                    $winners = ["1994" => "Brazil", "1998" => "France", "2002" => "Brazil", "2006" => "Italy", "2010" => "Spain", "2014" => "Germany", "2018" => "France", "2022" => "Argentina"];

                    // 3. Stadiums 2026 (Static)
                    $stadiums = [
                        ["name" => "Azteca Stadium", "city" => "Mexico City", "cap" => "87,523"],
                        ["name" => "MetLife Stadium", "city" => "New York", "cap" => "82,500"],
                        ["name" => "Arrowhead Stadium", "city" => "Kansas City", "cap" => "76,416"],
                        ["name" => "BC Place", "city" => "Vancouver", "cap" => "54,500"]
                    ];
                    // 4. Data static mta3 el World Cup Hosts
                    $hosts = [
                        "2026" => "USA, Canada, Mexico",
                        "2022" => "Qatar",
                        "2018" => "Russia",
                        "2014" => "Brazil",
                        "2010" => "South Africa",
                        "2006" => "Germany",
                        "2002" => "Korea & Japan",
                        "1998" => "France"
                    ];
                    // 5. Array fih el intervals mta3 el match minutes
                    $intervals = [
                        '1-15\''   => 0,
                        '16-30\''  => 0,
                        '31-45\''  => 0,
                        '46-60\''  => 0,
                        '61-75\''  => 0,
                        '76-90\''  => 0
                    ];
                    foreach ($intervals as $key => $value) {
                        $intervals[$key] = rand(10, 45); // Kifma t7eb el kobr mta3 el buts
                    }

                    $goalsTimelineLabels = json_encode(array_keys($intervals));
                    $goalsTimelineData   = json_encode(array_values($intervals));
                    
                    // 6. Data mta3 el Top Scorers de l'histoire de la Coupe du Monde
                    $topScorers = [
                        ["name" => "Miroslav Klose", "goals" => 16],
                        ["name" => "Ronaldo Da Lima", "goals" => 15],
                        ["name" => "Gerd Müller", "goals" => 14],
                        ["name" => "Just Fontaine", "goals" => 13],
                        ["name" => "Lionel Messi", "goals" => 13],
                        ["name" => "Kylian Mbappé", "goals" => 12],
                        ["name" => "Pelé", "goals" => 12]
                    ];
                    echo "<h1>Statistiques</h1>
                        <div class='stats-grid'>
                            <div class='card stat-card'><h3>Users</h3><p class='stat-number'>$countUsers</p></div>
                            <div class='card stat-card'><h3>Coaches</h3><p class='stat-number'>$countCoaches</p></div>
                            <div class='card stat-card'><h3>Referees</h3><p class='stat-number'>$countRefs</p></div>
                            <div class='card stat-card'><h3>Players</h3><p class='stat-number'>$countPlayers</p></div>
                            <div class='card stat-card'><h3>Nations</h3><p class='stat-number'>$countNations</p></div>
                            <div class='card stat-card'><h3>Total Attendance this Year</h3><p class='stat-number'>" . number_format($totalAttendance) . "</p></div>
                            <div class='card stat-card'><h3>Average Attendance/Match</h3><p class='stat-number'>" . number_format($avgAttendance) . "</p></div>
                            <div class='card stat-card'><h3>Total Goals this Year</h3><p class='stat-number'>" . number_format($totalGoals) . "</p></div>
                            <div class='card stat-card'><h3>All-Time WC Goals</h3><p class='stat-number' style='color: #00ff88; font-size: 2.1rem;'>$allGoals</p></div>
                        </div>

                        <div class='charts-container' style='display:grid; grid-template-columns: 1.5fr 1fr; gap:20px; margin-top:30px;'>
                            <div class='card' style='padding:20px; background:#1a1a1a;'>
                                <h3 class='gold'>Most Successful (Titles)</h3>
                                <canvas id='successChart'></canvas>
                            </div>

                            <div class='card' style='padding:20px; background:#1a1a1a;'>
                                <h3 class='gold'>WC Winners (1994-2022)</h3>
                                <ul style='list-style:none; padding:0; color:white; font-size:1.1em;'>";
                                foreach($winners as $year => $team) {
                                    echo "<li style='padding:10px 0; border-bottom:1px solid #333;'><strong>$year:</strong> $team</li>";
                                }
                        echo "      </ul>
                            </div>
                            <div class='card' style='padding:20px; background:#1a1a1a;'>
                                <h3 class='gold'>WC Hosts (1998-2026)</h3>
                                <ul style='list-style:none; padding:0; color:white; font-size:1.1em;'>";
                                foreach($hosts as $year => $country) {
                                    echo "<li style='padding:10px 0; border-bottom:1px solid #333;'><strong>$year:</strong> $country</li>";
                                }
                                echo "  </ul>
                            </div>
                            <div class='card' style='margin-top:20px; padding:20px; background:#1a1a1a;'>
                            <h3 class='gold'>Stades Coupe du Monde 2026</h3>
                            <table class='admin-table'>
                                <tr><th>Nom du Stade</th><th>Ville</th><th>Capacité</th></tr>";
                                foreach($stadiums as $s) {
                                    echo "<tr><td>{$s['name']}</td><td>{$s['city']}</td><td>{$s['cap']}</td></tr>";
                                }
                    echo "  </table>
                            </div>
                        
                        <div class='card' style='padding:20px; background:#1a1a1a;'>
                                <h3 class='gold'>All-Time Top Scorers</h3>
                                <ul style='list-style:none; padding:0; color:white; font-size:1.1em;'>";
                                foreach($topScorers as $scorer) {
                                    echo "<li style='padding:10px 0; border-bottom:1px solid #333; display:flex; justify-content:between; align-items:center;'>
                                    <span>{$scorer['name']}</span>
                                    <strong style='color:#00ff88; margin-left:auto;'>{$scorer['goals']} Buts</strong>
                                </li>";
                                }
                                echo "  </ul>
                            </div>
                        <div class='card' style='padding:20px; background:#1a1a1a;'>
                            <h3 class='gold'>Goals Distribution by Minute</h3>
                            <canvas id='goalsTimelineChart'></canvas>
                        </div>
                        
                        </div>";
                break;
            }
            ?>
        </main>
    </div>
<div id="adminModal" class="modal" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.75); overflow-y: auto;">
    <div class="modal-content" style="background: #0a2f2a; margin: 5% auto; padding: 25px; border: 2px solid var(--gold); width: 45%; border-radius: 12px; position: relative; box-shadow: 0 0 20px rgba(255, 204, 0, 0.2);">
        
        <span class="close-btn" onclick="closeModal()" style="position: absolute; right: 20px; top: 15px; color: #8b949e; font-size: 30px; font-weight: bold; cursor: pointer; transition: color 0.2s;">&times;</span>
        
        <div id="modalBody"></div>
    </div>
</div>

   <script>
    // 1. MODAL LEL AJOUT (+ Ajouter)
    function openAddModal(type) {
        console.log("Bouton Ajouter cliqué pour le type :", type); // Debug text fil console
        
        const modal = document.getElementById('adminModal');
        const modalBody = document.getElementById('modalBody');
        
        // Faza smart: na37o el "s" mta3 el plural (users -> user, players -> player)
        let singularType = type;
        if (type && type.endsWith('s')) {
            singularType = type.slice(0, -1);
        }
        
        let url = `add_${singularType}.php`;
        console.log("Appel fetch vers :", url);

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Erreur HTTP, statut = " + response.status);
                }
                return response.text();
            })
            .then(data => {
                modalBody.innerHTML = data;
                modal.style.display = "block";
                console.log("Modal affichée avec succès !");
            })
            .catch(err => {
                console.error("Erreur Fetch détaillée :", err);
                modalBody.innerHTML = `<p style='color:red; padding:20px;'>Erreur: Impossible de charger add_${singularType}.php (Vérifiez le fichier ou la console).</p>`;
                modal.style.display = "block";
            });
    }

    // 2. MODAL LEL MODIFICATION (Modifier)
    function openEditModal(type, id) {
        console.log("Bouton Modifier cliqué pour:", type, "avec ID:", id);
        
        const modal = document.getElementById('adminModal');
        const modalBody = document.getElementById('modalBody');
        
        let singularType = type;
        if (type && type.endsWith('s')) {
            singularType = type.slice(0, -1);
        }
        
        fetch(`edit_${singularType}.php?id=${id}`)
            .then(r => {
                if(!r.ok) throw new Error("Fichier introuvable");
                return r.text();
            })
            .then(data => {
                modalBody.innerHTML = data;
                modal.style.display = "block";
            })
            .catch(err => {
                console.error(err);
                modalBody.innerHTML = `<p style='color:red; padding:20px;'>Erreur de chargement de la modification.</p>`;
                modal.style.display = "block";
            });
    }

    function closeModal() { 
        document.getElementById('adminModal').style.display = "none"; 
    }
    
    window.onclick = function(e) { 
        if(e.target == document.getElementById('adminModal')) closeModal(); 
    }
</script>
<script>
<?php if($page == 'stats'): ?>
    const ctxGoals = document.getElementById('goalsTimelineChart').getContext('2d');
new Chart(ctxGoals, {
    type: 'line', // Line chart yji a7sen 7aja lel timeline mta3 el match minutes
    data: {
        labels: <?= $goalsTimelineLabels ?>,
        datasets: [{
            label: 'Nombre de Buts',
            data: <?= $goalsTimelineData ?>,
            borderColor: '#ffcc00',      // El couleur var(--gold) mta3ek
            backgroundColor: 'rgba(255, 204, 0, 0.1)', // Gold glow khafif
            borderWidth: 3,
            tension: 0.4,                // Smoothed line courbe mezyena
            fill: true,
            pointBackgroundColor: '#00ff88' // Point color neon green kima l-UI mte3ek
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { 
                beginAtZero: true,
                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                ticks: { color: '#8b949e' }
            },
            x: { 
                grid: { display: false },
                ticks: { color: '#8b949e' }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
    const ctx = document.getElementById('successChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $successLabels ?>,
            datasets: [{
                label: 'Titres Remportés',
                data: <?= $successData ?>,
                backgroundColor: '#c19b52',
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: { 
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
    <?php endif; ?>
    </script>
</body>
</html>