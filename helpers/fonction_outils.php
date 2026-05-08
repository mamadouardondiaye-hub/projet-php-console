<?php
function afficherTitre($titre) {
    echo "\n=========================================\n";
    echo "  $titre\n";
    echo "=========================================\n";
}
// ajout de afficher afficherTitre
function afficherErreur($message) { 
    echo "\n ERREUR : $message\n";
}
// afficherErreur
function afficherSucces($message) {
    echo "\n SUCCÈS : $message\n";
}

function separateur() {
    echo "----------------------------------------\n";
}
// outils de séparateur
?>