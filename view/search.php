<?php
session_start();
require_once __DIR__ . '/lib/Search_index.php';
require_once __DIR__ . '/../config/database.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$ajax = isset($_GET['ajax']) && $_GET['ajax'] === '1';

$docs = getAllDocuments($cnx);
list($doc_term_matrix, $doc_freq, $doc_info) = buildCombinedMatrix($docs);

function getSearchSuggestions($query, $doc_term_matrix, $doc_freq, $doc_info) {
    $query_tokens = preprocess_text($query);
    if (empty($query_tokens)) {
        return [];
    }

    $results = tfidfSearchCombined($query_tokens, $doc_term_matrix, $doc_freq, $doc_info);
    $suggestions = [];
    foreach ($results as $doc) {
        $suggestions[] = [
            'name' => $doc['name'],
            'type' => $doc['type'],
            'meta' => $doc['type'] === 'player'
                ? ($doc['poste'] . ' · ' . $doc['nation'])
                : ($doc['continent'] . ' · Coach ' . ($doc['coach'] ?: 'N/A')),
            'href' => $doc['type'] === 'player'
                ? "player_detail.php?id={$doc['id']}"
                : "nation_team_view.php?id={$doc['id']}",
            'image' => $doc['type'] === 'player' && !empty($doc['photo'])
                ? '../assets/players/' . $doc['photo']
                : null
        ];
        if (count($suggestions) >= 4) {
            break;
        }
    }
    return $suggestions;
}

if ($ajax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(getSearchSuggestions($query, $doc_term_matrix, $doc_freq, $doc_info));
    exit;
}

$results = [];
$mode = 'none';

if ($query !== '') {
    $upper = strtoupper($query);
    if (strpos($upper, ' AND ') !== false || strpos($upper, ' OR ') !== false || strpos($upper, ' NOT ') !== false) {
        $mode = 'boolean';
        $matched_ids = booleanSearchCombined($query, $doc_term_matrix, $doc_freq, $doc_info);
        foreach ($matched_ids as $id) {
            $results[$id] = $doc_info[$id];
            $results[$id]['score'] = 1;
        }
    } else {
        $mode = 'tfidf';
        $query_tokens = preprocess_text($query);
        if (!empty($query_tokens)) {
            $results = tfidfSearchCombined($query_tokens, $doc_term_matrix, $doc_freq, $doc_info);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Recherche - TactiX</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="stadium-overlay"></div>
<header>
    <a href="index.php" class="logo-link"><div class="logo">⚽ TactiX <span>2026</span></div></a>
    <nav>
        <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin')): ?>
            <a href="admin_dashboard.php">⚙️ Admin Panel</a>
        <?php endif; ?>
        <a href="dashboard.php">Mon équipe</a>
        <a href="equipes.php">Les Équipes</a>
        <a href="ranking.php">Classement</a>
        <a href="profile.php">Mon Profil</a>
        <a href="logout.php">Déconnexion</a>
    </nav>
    <?php include("search_bar.php"); ?>
</header>

<main class="content-wrapper">
    <h1 class="gold">Résultats pour "<?= htmlspecialchars($query) ?>"</h1>
    <?php if (empty($results)): ?>
        <p>Aucun résultat.</p>
    <?php else: ?>
        <div class="result-grid">
            <?php foreach ($results as $doc_id => $doc): ?>
                <?php $link = ($doc['type'] == 'player') ? "player_detail.php?id={$doc['id']}" : "nation_team_view.php?id={$doc['id']}"; ?>
                <a href="<?= $link ?>" class="result-link">
                    <div class="result-card">
                        <div class="result-card-thumbnail">
                            <?php if ($doc['type'] == 'player'): ?>
                                <img src="<?= htmlspecialchars('../assets/players/' . ($doc['photo'] ?: 'default.png')) ?>" alt="<?= htmlspecialchars($doc['name']) ?>">
                            <?php else: ?>
                                <div class="result-card-icon">🌍</div>
                            <?php endif; ?>
                        </div>
                        <div class="result-card-body">
                            <div class="result-card-header">
                                <span class="type-badge type-<?= $doc['type'] ?>"><?= $doc['type'] == 'player' ? '🏃 Joueur' : '🌍 Nation' ?></span>
                                <?php if ($mode == 'tfidf'): ?>
                                    <span class="result-score">score <?= $doc['score'] ?></span>
                                <?php endif; ?>
                            </div>
                            <h3><?= htmlspecialchars($doc['name']) ?></h3>
                            <?php if ($doc['type'] == 'player'): ?>
                                <p>Poste : <?= $doc['poste'] ?></p>
                                <p>Nation : <?= htmlspecialchars($doc['nation']) ?></p>
                                <p>Note : <strong><?= $doc['note'] ?></strong></p>
                            <?php else: ?>
                                <p>Continent : <?= htmlspecialchars($doc['continent']) ?></p>
                                <p>Coach : <?= htmlspecialchars($doc['coach']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php include("footer.php"); ?>
</body>
</html>