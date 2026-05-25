<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo '<div id="aiToast" class="ai-auto-card"><h3>🤖 Analyse IA</h3><p>Veuillez vous connecter.</p></div>';
    exit;
}

include("../config/database.php");

$user_id = $_SESSION['user_id'];

// Get user's nation
$stmt = $cnx->prepare("SELECT id_nation_preferee FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$id_nation = $stmt->fetchColumn();

if (!$id_nation) {
    echo '<div id="aiToast" class="ai-auto-card"><h3>🤖 Analyse IA</h3><p>Choisissez d\'abord une nation.</p></div>';
    exit;
}

// 1. Fetch players with starter status
$query = "SELECT j.*, 
          CASE WHEN ut.id IS NOT NULL AND ut.is_substitute = 0 THEN 1 ELSE 0 END as est_titulaire
          FROM Joueurs j
          LEFT JOIN user_team ut ON j.id_joueur = ut.player_id AND ut.user_id = ? AND ut.is_substitute = 0
          WHERE j.id_nation = ?
          ORDER BY est_titulaire DESC, j.note_globale DESC";
$stmt = $cnx->prepare($query);
$stmt->execute([$user_id, $id_nation]);
$joueurs = $stmt->fetchAll();

// 2. Current starter IDs
$stmtTitu = $cnx->prepare("SELECT player_id FROM user_team WHERE user_id = ? AND is_substitute = 0");
$stmtTitu->execute([$user_id]);
$titulaires_ids = $stmtTitu->fetchAll(PDO::FETCH_COLUMN);

// 3. Separate starters and subs
$titulaires = [];
$remplacants = [];
foreach ($joueurs as $j) {
    if (in_array($j['id_joueur'], $titulaires_ids)) {
        $titulaires[] = $j;
    } else {
        $remplacants[] = $j;
    }
}

// ========== AI ADVICE LOGIC ==========
$advice_messages = [];

// Goalkeeper
$gk = array_filter($titulaires, fn($p) => $p['poste'] == 'Gardien');
if (count($gk) != 1) {
    $advice_messages[] = "🧤 Vous devez avoir exactement 1 gardien titulaire.";
} else {
    $gk_player = reset($gk);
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

// Defence
$defenders = array_filter($titulaires, fn($p) => $p['poste'] == 'Défenseur');
if (count($defenders) < 4) {
    $advice_messages[] = "🛡️ Vous avez moins de 4 défenseurs titulaires (" . count($defenders) . "). Ajoutez-en un.";
} else {
    $def_avg = array_sum(array_column($defenders, 'note_globale')) / count($defenders);
    if ($def_avg < 80) {
        $advice_messages[] = "🔒 Votre défense est faible (moyenne " . round($def_avg) . "). Faites entrer un meilleur défenseur.";
    }
}

// Midfield
$mids = array_filter($titulaires, fn($p) => $p['poste'] == 'Milieu');
if (count($mids) < 4) {
    $advice_messages[] = "⚙️ Votre milieu est trop léger (" . count($mids) . "). Un 4-4-2 ou 4-5-1 serait plus équilibré.";
} else {
    $mid_avg = array_sum(array_column($mids, 'note_globale')) / count($mids);
    if ($mid_avg < 75) {
        $advice_messages[] = "🎯 Améliorez votre entrejeu (moyenne " . round($mid_avg) . ").";
    }
}

// Attack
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

// Overall team power
$all_players = array_merge($titulaires, $remplacants);
if (count($all_players) > 0) {
    $global_avg = array_sum(array_column($all_players, 'note_globale')) / count($all_players);
    if ($global_avg < 75) {
        $advice_messages[] = "📉 Niveau général faible (" . round($global_avg) . "). Entraînez ou changez de nation.";
    } elseif ($global_avg > 85) {
        $advice_messages[] = "🔥 Votre équipe est redoutable (moyenne " . round($global_avg) . ") ! Prêt pour la compétition.";
    }
}

// Output HTML with id="aiToast"
if (empty($advice_messages)) {
    echo '<div id="aiToast" class="ai-auto-card">
        <span class="close-ai-toast" onclick="closeAiToast()">✕</span>
        <h3>🤖 Analyse IA</h3>
        <ul><li>✅ Équipe bien équilibrée, rien à signaler.</li></ul>
    </div>';
} else {
    echo '<div id="aiToast" class="ai-auto-card">
        <span class="close-ai-toast" onclick="closeAiToast()">✕</span>
        <h3>🤖 Analyse IA</h3>
        <ul>';
    foreach ($advice_messages as $msg) {
        echo '<li>' . htmlspecialchars($msg) . '</li>';
    }
    echo '</ul></div>';
}
?>