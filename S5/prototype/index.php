<?php

// profil

function get_profile_data(){
    $fichier = 'data/data.json';
    if (!file_exists($fichier)) {
        return []; 
    } 
    $json_file = file_get_contents($fichier);
    $profile = json_decode($json_file, true); 
    return is_array($profile) ? $profile : [];
}

function get_social_data(){
    $fichier = 'data/social.json';
    if (!file_exists($fichier)) {
        return []; 
    } 
    $json_file = file_get_contents($fichier);
    $socials = json_decode($json_file, true); 
    return is_array($socials) ? $socials : [];
}
    
// projets

function get_projects_data(){
    $fichier = 'data/projects.json';
    if (!file_exists($fichier)) {
        return []; 
    } 
    $json_file = file_get_contents($fichier);
    $projects = json_decode($json_file, true); 
    return is_array($projects) ? $projects : [];
}

// Petite fonction
function e(string $text): string
{
    return htmlspecialchars($text);
}

require_once 'affichage.php';