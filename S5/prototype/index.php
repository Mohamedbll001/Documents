<?php



// Petite fonction
function e(string $text): string
{
    return htmlspecialchars($text);
}

require_once 'affichage.php';