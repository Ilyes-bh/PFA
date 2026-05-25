<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: signup.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $cnx->prepare("SELECT id_nation_preferee FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$id_nation = $stmt->fetchColumn();

if (!$id_nation) {
    header("Location: create_team.php");
    exit;
}

$_SESSION['user_team_id'] = $id_nation;

// 1. Fetch all players from the nation, best first
$stmt = $cnx->prepare("SELECT * FROM joueurs WHERE id_nation = ? ORDER BY note_globale DESC");
$stmt->execute([$id_nation]);
$joueurs = $stmt->fetchAll();

// 2. Select 11 starters: 1 Gardien, 4 Défenseurs, 4 Milieux, 2 Attaquants (best by note_globale)
$quota  = ['Gardien' => 1, 'Défenseur' => 4, 'Milieu' => 4, 'Attaquant' => 2];
$counts = ['Gardien' => 0, 'Défenseur' => 0, 'Milieu'  => 0, 'Attaquant' => 0];
$titulaires  = [];
$starterIds  = [];

foreach ($joueurs as $p) {
    $pos = $p['poste'];
    if (isset($counts[$pos]) && $counts[$pos] < $quota[$pos]) {
        $titulaires[] = $p;
        $starterIds[] = $p['id_joueur'];
        $counts[$pos]++;
    }
    if (count($titulaires) == 11) break;
}

// 3. Next 7 best players (not starters) become substitutes
$remplacants = [];
foreach ($joueurs as $p) {
    if (!in_array($p['id_joueur'], $starterIds)) {
        $remplacants[] = $p;
    }
    if (count($remplacants) == 7) break;
}

// 4. Group by position for pitch display
$gk = array_filter($titulaires, fn($j) => $j['poste'] == 'Gardien');
$def = array_filter($titulaires, fn($j) => $j['poste'] == 'Défenseur');
$mid = array_filter($titulaires, fn($j) => $j['poste'] == 'Milieu');
$att = array_filter($titulaires, fn($j) => $j['poste'] == 'Attaquant');

// 5. Team power (average of all players in nation)
$team_power = 0;
if (count($joueurs) > 0) {
    $total_ovr = array_sum(array_column($joueurs, 'note_globale'));
    $team_power = round($total_ovr / count($joueurs));
}

// 6. Coach
$query_coach = "SELECT * FROM coaches WHERE equipe_actuelle = ?";
$stmt_coach = $cnx->prepare($query_coach);
$stmt_coach->execute([$id_nation]);
$coach = $stmt_coach->fetch();

// ========== AI ADVICE (initial) ==========
$advice_messages = [];

$gk_players = array_filter($titulaires, fn($p) => $p['poste'] == 'Gardien');
if (count($gk_players) != 1) {
    $advice_messages[] = "🧤 Vous devez avoir exactement 1 gardien titulaire.";
} else {
    $gk_player = reset($gk_players);
    if ($gk_player['note_globale'] < 75) {
        $better_gk = array_filter($remplacants, fn($p) => $p['poste'] == 'Gardien' && $p['note_globale'] > $gk_player['note_globale']);
        if ($better_gk) {
            $best = reset($better_gk);
            $advice_messages[] = "⚠️ Remplacez {$gk_player['nom']} (OVR {$gk_player['note_globale']}) par {$best['nom']} (OVR {$best['note_globale']}) dans les buts.";
        } else {
            $advice_messages[] = "⚠️ Votre gardien {$gk_player['nom']} a une note faible ({$gk_player['note_globale']}). Pensez à le renforcer.";
        }
    }
}

$defenders = array_filter($titulaires, fn($p) => $p['poste'] == 'Défenseur');
if (count($defenders) < 4) {
    $advice_messages[] = "🛡️ Vous avez moins de 4 défenseurs titulaires (" . count($defenders) . "). Ajoutez-en un.";
} else {
    $def_avg = array_sum(array_column($defenders, 'note_globale')) / count($defenders);
    if ($def_avg < 80) {
        $advice_messages[] = "🔒 Votre défense est faible (moyenne " . round($def_avg) . "). Faites entrer un meilleur défenseur.";
    }
}

$mids = array_filter($titulaires, fn($p) => $p['poste'] == 'Milieu');
if (count($mids) < 4) {
    $advice_messages[] = "⚙️ Votre milieu est trop léger (" . count($mids) . "). Un 4-4-2 ou 4-5-1 serait plus équilibré.";
} else {
    $mid_avg = array_sum(array_column($mids, 'note_globale')) / count($mids);
    if ($mid_avg < 75) {
        $advice_messages[] = "🎯 Améliorez votre entrejeu (moyenne " . round($mid_avg) . ").";
    }
}

$attackers = array_filter($titulaires, fn($p) => $p['poste'] == 'Attaquant');
if (count($attackers) == 0) {
    $advice_messages[] = "⚽ Vous n'avez aucun attaquant titulaire !";
} elseif (count($attackers) > 3) {
    $advice_messages[] = "📊 Trop d'attaquants (" . count($attackers) . "). Passez à 2 ou 3.";
} else {
    $att_avg = array_sum(array_column($attackers, 'note_globale')) / count($attackers);
    if ($att_avg < 80) {
        $advice_messages[] = "🎯 Votre attaque est peu efficace (moyenne " . round($att_avg) . ").";
    }
}

$all_players = array_merge($titulaires, $remplacants);
if (count($all_players) > 0) {
    $global_avg = array_sum(array_column($all_players, 'note_globale')) / count($all_players);
    if ($global_avg < 75) {
        $advice_messages[] = "📉 Niveau général faible (" . round($global_avg) . "). Entraînez ou changez de nation.";
    } elseif ($global_avg > 85) {
        $advice_messages[] = "🔥 Votre équipe est redoutable (moyenne " . round($global_avg) . ") ! Prêt pour la compétition.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>TactiX 2026 | Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- AI Floating Toast (permanent) -->
<?php
// Always output a toast (neutral if no warnings)
if (empty($advice_messages)) {
    $output = '<div id="aiToast" class="ai-auto-card">
        <span class="close-ai-toast" onclick="closeAiToast()">✕</span>
        <h3>🤖 Analyse IA</h3>
        <ul><li>✅ Équipe bien équilibrée, rien à signaler.</li></ul>
    </div>';
} else {
    $output = '<div id="aiToast" class="ai-auto-card">
        <span class="close-ai-toast" onclick="closeAiToast()">✕</span>
        <h3>🤖 Analyse IA</h3>
        <ul>';
    foreach ($advice_messages as $msg) {
        $output .= '<li>' . htmlspecialchars($msg) . '</li>';
    }
    $output .= '</ul></div>';
}
echo $output;
?>

<!-- Main management grid -->
<div class="management-container">
    <!-- LEFT: Pitch -->
    <div class="pitch">
        <?php 
        $lines = ['line-att' => $att, 'line-mid' => $mid, 'line-def' => $def, 'line-gk' => $gk];
        foreach ($lines as $id => $players): ?>
            <div class="formation-line" id="<?= $id ?>">
                <?php foreach ($players as $p): ?>
                    <div class="player-card" draggable="true" id="p-<?= $p['id_joueur'] ?>" data-id="<?= $p['id_joueur'] ?>">
                        <div class="ovr"><?= $p['note_globale'] ?></div>
                        <img src="../assets/players/<?= !empty($p['photo']) ? htmlspecialchars($p['photo']) : 'player_placeholder.png' ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                        <span class="player-name"><?= htmlspecialchars($p['nom']) ?></span>
                        <span class="player-poste"><?= htmlspecialchars($p['poste']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- RIGHT: Bench + controls -->
    <div class="bench-container">
        <div class="team-power-box">
            <span class="team-power-label">Puissance Totale</span>
            <div class="team-power-value" id="team-power-val"><?= $team_power ?></div>
        </div>

        <?php if ($coach): ?>
            <div class="coach-section coach-section-highlight">
                <div class="coach-photo">
                    <?php if (!empty($coach['photo'])): ?>
                        <img src="../assets/players/<?= htmlspecialchars($coach['photo']) ?>" class="coach-avatar-img" alt="<?= htmlspecialchars($coach['nom']) ?>">
                    <?php else: ?>
                        <div class="coach-icon-circle"><?= strtoupper(substr($coach['nom'], 0, 1)) ?></div>
                    <?php endif; ?>
                </div>
                <div class="coach-info">
                    <small class="coach-label">Manager</small>
                    <span class="coach-name"><?= htmlspecialchars($coach['nom']) ?></span>
                    <small class="coach-detail"><?= htmlspecialchars($coach['nationalite']) ?> | <?= $coach['experience_ans'] ?> ans</small>
                </div>
            </div>
        <?php endif; ?>

        <h3 class="gold text-center bench-title">REMPLAÇANTS</h3>
        
        <div class="bench-grid" id="bench-zone">
            <?php if (count($remplacants) > 0): ?>
                <?php foreach ($remplacants as $p): ?>
                    <div class="player-card bench-player-card" draggable="true" id="p-<?= $p['id_joueur'] ?>" data-id="<?= $p['id_joueur'] ?>">
                        <div class="ovr"><?= $p['note_globale'] ?></div>
                        <img src="../assets/players/<?= !empty($p['photo']) ? htmlspecialchars($p['photo']) : 'player_placeholder.png' ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                        <span class="player-name"><?= htmlspecialchars($p['nom']) ?></span>
                        <span class="player-poste"><?= htmlspecialchars($p['poste']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-players">Aucun remplaçant</p>
            <?php endif; ?>
        </div>

        <button onclick="autoPickBest()" class="btn-glow" style="background: var(--gold); color: black; margin-bottom: 15px; width: 100%;">Auto-Pick Players</button>
        <button onclick="saveSquad()" class="btn-save">💾 ENREGISTRER</button>
    </div>
</div>

<script>
    // ------------------------------------------------------------
    // DRAG & DROP
    // ------------------------------------------------------------
    function allowDrop(ev) {
        ev.preventDefault();
        ev.dataTransfer.dropEffect = "move";
    }

    function drag(ev) {
        let target = ev.target;
        while (target && !target.classList.contains('player-card')) {
            target = target.parentNode;
        }
        if (target) {
            ev.dataTransfer.setData("text/plain", target.id);
            ev.dataTransfer.effectAllowed = "move";
            target.style.opacity = "0.5";
        }
    }

    function dragEnd(ev) {
        let target = ev.target;
        while (target && !target.classList.contains('player-card')) {
            target = target.parentNode;
        }
        if (target) target.style.opacity = "";
    }

    function drop(ev) {
        ev.preventDefault();
        const draggedId = ev.dataTransfer.getData("text/plain");
        const draggedElement = document.getElementById(draggedId);
        if (!draggedElement) return;
        draggedElement.style.opacity = "";

        let dropZone = ev.target;
        while (dropZone && !dropZone.classList.contains('formation-line') && dropZone.id !== 'bench-zone') {
            dropZone = dropZone.parentNode;
        }
        if (!dropZone) return;

        let targetCard = ev.target;
        while (targetCard && !targetCard.classList.contains('player-card')) {
            targetCard = targetCard.parentNode;
        }

        // SWAP case
        if (targetCard && targetCard !== draggedElement) {
            const parentDragged = draggedElement.parentNode;
            const parentTarget  = targetCard.parentNode;
            const placeholder = document.createComment('swap');
            parentDragged.insertBefore(placeholder, draggedElement);
            parentTarget.insertBefore(draggedElement, targetCard);
            parentDragged.insertBefore(targetCard, placeholder);
            placeholder.parentNode.removeChild(placeholder);

            // Player comparison
            const player1Id = targetCard.dataset.id;
            const player2Id = draggedElement.dataset.id;
            if (player1Id && player2Id) {
                const formData = new FormData();
                formData.append('player1_id', player1Id);
                formData.append('player2_id', player2Id);
                fetch('compare_players.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.message) {
                        showComparisonToast(data.message);
                    }
                })
                .catch(err => console.warn('Comparison error', err));
            }
            return;
        }

        // Move without swap
        if (dropZone.classList.contains('formation-line')) {
            const totalOnPitch = document.querySelectorAll('.pitch .player-card').length;
            if (totalOnPitch >= 11 && draggedElement.parentNode.id === 'bench-zone') {
                alert("Maximum 11 joueurs sur le terrain !");
                return;
            }
            dropZone.appendChild(draggedElement);
        } 
        else if (dropZone.id === 'bench-zone') {
            dropZone.appendChild(draggedElement);
        }
        refreshAiAdvice();
    }

    function attachDragEvents() {
        document.querySelectorAll('.player-card').forEach(card => {
            card.setAttribute('draggable', 'true');
            card.removeEventListener('dragstart', drag);
            card.removeEventListener('dragend', dragEnd);
            card.addEventListener('dragstart', drag);
            card.addEventListener('dragend', dragEnd);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        attachDragEvents();
        document.querySelectorAll('.formation-line, #bench-zone').forEach(zone => {
            zone.addEventListener('dragover', allowDrop);
            zone.addEventListener('drop', drop);
        });
        // Ensure a toast exists if somehow missing (fallback)
        ensureToastExists();
    });

    const observer = new MutationObserver(() => attachDragEvents());
    const pitch = document.querySelector('.pitch');
    const bench = document.getElementById('bench-zone');
    if (pitch) observer.observe(pitch, { childList: true, subtree: true });
    if (bench) observer.observe(bench, { childList: true, subtree: true });

    // ------------------------------------------------------------
    // HELPER: Ensure a neutral toast is present
    // ------------------------------------------------------------
    function ensureToastExists() {
        if (!document.getElementById('aiToast')) {
            const neutralToast = `
                <div id="aiToast" class="ai-auto-card">
                    <span class="close-ai-toast" onclick="closeAiToast()">✕</span>
                    <h3>🤖 Analyse IA</h3>
                    <ul><li>✅ Équipe bien équilibrée, rien à signaler.</li></ul>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', neutralToast);
        }
    }

    // ------------------------------------------------------------
    // AI ADVICE REFRESH (after move, without save)
    // ------------------------------------------------------------
    function refreshAiAdvice() {
        const titulaireIds = Array.from(document.querySelectorAll('.pitch .player-card')).map(el => el.dataset.id);
        const remplacantIds = Array.from(document.querySelectorAll('#bench-zone .player-card')).map(el => el.dataset.id);

        fetch('update_squad.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ titulaires: titulaireIds, remplacants: remplacantIds })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                return fetch('get_ai_advice.php');
            } else {
                console.warn('Temp save failed');
                return null;
            }
        })
        .then(res => res ? res.text() : null)
        .then(html => {
            const oldToast = document.getElementById('aiToast');
            if (html && html.trim() !== '') {
                const temp = document.createElement('div');
                temp.innerHTML = html;
                const newToast = temp.firstElementChild;
                if (newToast && newToast.id === 'aiToast') {
                    if (oldToast) {
                        oldToast.parentNode.replaceChild(newToast, oldToast);
                    } else {
                        document.body.appendChild(newToast);
                    }
                    return;
                }
            }
            // If we reach here, response was invalid: keep old toast or create default
            if (!oldToast) {
                ensureToastExists();
            }
        })
        .catch(err => {
            console.warn('AI refresh error', err);
            ensureToastExists();
        });
    }

    // ------------------------------------------------------------
    // SAVE (permanent)
    // ------------------------------------------------------------
   function saveSquad() {
    // Optional: disable button to prevent double-click
    const saveBtn = document.querySelector('.btn-save');
    if (saveBtn) saveBtn.disabled = true;

    const titulaireIds = Array.from(document.querySelectorAll('.pitch .player-card')).map(el => el.dataset.id);
    const remplacantIds = Array.from(document.querySelectorAll('#bench-zone .player-card')).map(el => el.dataset.id);

    fetch('update_squad.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ titulaires: titulaireIds, remplacants: remplacantIds })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("✅ Équipe enregistrée !");
            // Refresh AI advice
            return fetch('get_ai_advice.php');
        } else {
            alert("❌ Erreur : " + (data.message || "Veuillez réessayer."));
            return null;
        }
    })
    .then(res => res ? res.text() : null)
    .then(html => {
        const oldToast = document.getElementById('aiToast');
        if (html && html.trim() !== '') {
            const temp = document.createElement('div');
            temp.innerHTML = html;
            const newToast = temp.firstElementChild;
            if (newToast && newToast.id === 'aiToast') {
                if (oldToast) {
                    oldToast.parentNode.replaceChild(newToast, oldToast);
                } else {
                    document.body.appendChild(newToast);
                }
                return;
            }
        }
        // If response invalid or no new toast, ensure a toast exists
        if (!oldToast) {
            ensureToastExists();
        }
    })
    .catch(err => {
        console.warn('Save AI refresh error', err);
        ensureToastExists();
    })
    .finally(() => {
        // Re-enable save button
        if (saveBtn) saveBtn.disabled = false;
    });
}
    // ------------------------------------------------------------
    // AUTO-PICK
    // ------------------------------------------------------------
    function autoPickBest() {
        if (confirm("Optimiser l'équipe avec les meilleurs joueurs ?")) {
            fetch('auto_pick.php')
            .then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
                else alert(data.message);
            });
        }
    }

    // ------------------------------------------------------------
    // TOAST HELPERS
    // ------------------------------------------------------------
    function closeAiToast() {
        const toast = document.getElementById('aiToast');
        if (toast) toast.remove();
        // Do NOT auto-recreate; user closed it intentionally.
        // But if later a refresh happens, ensureToastExists() will add it back.
    }

    function showComparisonToast(message) {
        const existing = document.getElementById('comparisonToast');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.id = 'comparisonToast';
        toast.className = 'ai-auto-card';
        toast.innerHTML = `
            <span class="close-ai-toast" onclick="this.parentElement.remove()">✕</span>
            <h3>⚡ Comparaison</h3>
            <p style="margin:0;">${escapeHtml(message)}</p>
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            if (toast && toast.parentNode) toast.remove();
        }, 5000);
    }

    // Simple escape for comparison message
    function escapeHtml(str) {
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
</script>
</body>
</html>