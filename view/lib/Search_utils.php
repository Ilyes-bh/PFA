<?php
/**
 * search_utils.php - Prétraitement texte pour la recherche (sans stemming agressif)
 */

function remove_accents($str) {
    $accents = array(
        'À'=>'A','Á'=>'A','Â'=>'A','Ã'=>'A','Ä'=>'A','Å'=>'A','Æ'=>'AE','Ç'=>'C',
        'È'=>'E','É'=>'E','Ê'=>'E','Ë'=>'E','Ì'=>'I','Í'=>'I','Î'=>'I','Ï'=>'I',
        'Ð'=>'D','Ñ'=>'N','Ò'=>'O','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ö'=>'O','Ø'=>'O',
        'Ù'=>'U','Ú'=>'U','Û'=>'U','Ü'=>'U','Ý'=>'Y','Þ'=>'TH','ß'=>'ss',
        'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a','æ'=>'ae','ç'=>'c',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e','ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ð'=>'d','ñ'=>'n','ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ø'=>'o',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u','ý'=>'y','þ'=>'th','ÿ'=>'y'
    );
    return strtr($str, $accents);
}

function get_french_stopwords() {
    return [
        'le','la','les','l','un','une','des','du','de','d','et','ou','donc','or','ni','car',
        'pour','par','sur','dans','avec','sans','sous','chez','a','au','aux','ce','ces','cet','cette',
        'il','elle','on','nous','vous','ils','elles','est','sont','etait','etaient','sera','seront',
        'que','qui','dont','ou','quoi','tres','fort','agile','je','tu','me','te','se','y','en'
    ];
}

function tokenize_french($text) {
    $text = preg_replace('/\'/', ' ', $text);
    $text = remove_accents($text);
    $text = strtolower($text);
    preg_match_all('/[a-z0-9]+/', $text, $matches);
    return $matches[0];
}

function remove_stopwords($tokens, $stopwords) {
    return array_values(array_diff($tokens, $stopwords));
}

function preprocess_text($text) {
    $tokens = tokenize_french($text);
    $stopwords = get_french_stopwords();
    return remove_stopwords($tokens, $stopwords);
}
?>