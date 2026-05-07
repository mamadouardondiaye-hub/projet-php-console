<?php
// ajouter de la fichier d'existance du donnéé
$fichierData = __DIR__ . '/../Data/data.json';  // ← SEUL CHANGEMENT : le chemin
// lire données
function lireDonnees() {
    global $fichierData;
    
    if (!file_exists($fichierData)) {
        return ['etudiants' => [], 'formations' => []];
    }
    
    $contenu = file_get_contents($fichierData);
    
    if (empty($contenu)) {
        return ['etudiants' => [], 'formations' => []];
    }
    
    $donnees = json_decode($contenu, true);
    
    if (!isset($donnees['etudiants']) || !isset($donnees['formations'])) {
        return ['etudiants' => [], 'formations' => []];
    }
    
    return $donnees;
}
// sauvegarde sauvegarderDonnees
function sauvegarderDonnees($donnees) {
    global $fichierData;
    
    if (!isset($donnees['etudiants'])) {
        $donnees['etudiants'] = [];
    }
    if (!isset($donnees['formations'])) {
        $donnees['formations'] = [];
    }
    
    $contenu = json_encode($donnees, JSON_PRETTY_PRINT);
    
    file_put_contents($fichierData, $contenu);
}
?>
