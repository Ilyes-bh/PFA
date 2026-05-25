<?php
require_once 'search_utils.php';
$text = "Le gardien brésilien est très fort et agile";
$tokens = preprocess_text($text);
echo "Original: $text\n";
echo "Prétraité : " . implode(', ', $tokens) . "\n";