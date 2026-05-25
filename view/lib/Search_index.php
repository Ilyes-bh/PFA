<?php
require_once 'search_utils.php';

// Returns all searchable documents: players + nations
function getAllDocuments($cnx) {
    $docs = [];
    
    // Players
    $stmt = $cnx->query("
        SELECT j.id_joueur as id, 'player' as type, 
               j.nom as name, j.poste, j.note_globale, 
               n.nom_nation as nation_name,
               j.photo
        FROM Joueurs j
        JOIN Nations n ON j.id_nation = n.id_nation
    ");
    $players = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($players as $p) {
        $docs[] = [
            'id' => $p['id'],
            'type' => 'player',
            'name' => $p['name'],
            'poste' => $p['poste'],
            'note' => $p['note_globale'],
            'nation' => $p['nation_name'],
            'photo' => $p['photo'],
            // text to index: name + poste + nation
            'text' => $p['name'] . ' ' . $p['poste'] . ' ' . $p['nation_name']
        ];
    }
    
    // Nations
    $stmt = $cnx->query("
        SELECT n.id_nation as id, 'nation' as type,
               n.nom_nation as name, n.continent,
               COALESCE(c.nom, '') as coach_name
        FROM Nations n
        LEFT JOIN coaches c ON n.id_nation = c.equipe_actuelle
    ");
    $nations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($nations as $n) {
        $docs[] = [
            'id' => $n['id'],
            'type' => 'nation',
            'name' => $n['name'],
            'continent' => $n['continent'],
            'coach' => $n['coach_name'],
            'text' => $n['name'] . ' ' . $n['continent'] . ' ' . $n['coach_name']
        ];
    }
    
    return $docs;
}

// Build term-document matrix for all documents
function buildCombinedMatrix($docs) {
    $doc_term_matrix = [];
    $doc_freq = [];
    $doc_info = []; // store id, type, name, etc.
    
    foreach ($docs as $idx => $doc) {
        $doc_id = $doc['type'] . '_' . $doc['id'];
        $doc_info[$doc_id] = $doc;
        $tokens = preprocess_text($doc['text']);
        $tf = array_count_values($tokens);
        $doc_term_matrix[$doc_id] = $tf;
        foreach (array_keys($tf) as $term) {
            $doc_freq[$term] = ($doc_freq[$term] ?? 0) + 1;
        }
    }
    return [$doc_term_matrix, $doc_freq, $doc_info];
}

// Boolean search across combined index
function booleanSearchCombined($query, $doc_term_matrix, $doc_freq, $doc_info) {
    $upper = strtoupper($query);
    $getDocs = function($term) use ($doc_term_matrix) {
        $term = preprocess_text($term)[0] ?? '';
        if (!$term) return [];
        $docs = [];
        foreach ($doc_term_matrix as $doc_id => $tf) {
            if (isset($tf[$term])) $docs[] = $doc_id;
        }
        return $docs;
    };
    
    if (strpos($upper, ' AND ') !== false) {
        $parts = preg_split('/\s+AND\s+/', $upper);
        if (count($parts) != 2) return [];
        return array_intersect($getDocs($parts[0]), $getDocs($parts[1]));
    }
    if (strpos($upper, ' OR ') !== false) {
        $parts = preg_split('/\s+OR\s+/', $upper);
        if (count($parts) != 2) return [];
        return array_unique(array_merge($getDocs($parts[0]), $getDocs($parts[1])));
    }
    if (strpos($upper, ' NOT ') !== false) {
        $parts = preg_split('/\s+NOT\s+/', $upper);
        if (count($parts) != 2) return [];
        return array_diff($getDocs($parts[0]), $getDocs($parts[1]));
    }
    return $getDocs($query);
}

// TF‑IDF search
function tfidfSearchCombined($query_tokens, $doc_term_matrix, $doc_freq, $doc_info) {
    $N = count($doc_term_matrix);
    $scores = [];
    foreach ($doc_term_matrix as $doc_id => $tf) {
        $score = 0;
        foreach ($query_tokens as $term) {
            $tf_val = isset($tf[$term]) ? $tf[$term] : 0;
            if ($tf_val === 0) {
                continue;
            }
            $df = isset($doc_freq[$term]) ? $doc_freq[$term] : 1;
            $idf = log($N / $df);
            $score += $tf_val * $idf;
        }
        if ($score > 0) {
            $scores[$doc_id] = $score;
        }
    }

    if (empty($scores)) {
        return fallbackSearchCombined(implode(' ', $query_tokens), $doc_info);
    }

    arsort($scores);
    $top_ids = array_slice(array_keys($scores), 0, 20);
    $results = [];
    foreach ($top_ids as $id) {
        $results[$id] = $doc_info[$id];
        $results[$id]['score'] = round($scores[$id], 4);
    }
    return $results;
}

function fallbackSearchCombined($query, $doc_info) {
    $query = remove_accents(strtolower(trim($query)));
    $matches = [];
    foreach ($doc_info as $doc_id => $doc) {
        $haystack = strtolower(remove_accents(
            implode(' ', [
                $doc['name'] ?? '',
                $doc['poste'] ?? '',
                $doc['nation'] ?? '',
                $doc['continent'] ?? '',
                $doc['coach'] ?? ''
            ])
        ));
        if ($query !== '' && strpos($haystack, $query) !== false) {
            $matches[$doc_id] = $doc;
        }
    }

    if (empty($matches)) {
        return [];
    }

    return array_slice($matches, 0, 20, true);
}
?>