<?php
require_once __DIR__ . '/Controller/Admin/adminController.php';
require_once __DIR__ . '/Controller/Formation/formationController.php';
require_once __DIR__ . '/helpers/fonction_outils.php';
// création du menu principal
echo "\n";
echo "=========================================\n";
echo "   BIENVENUE DANS L'APPLICATION\n";
echo "   ÉCOLE 221 - GESTION DES INSCRIPTIONS\n";
echo "=========================================\n";

while (true) {
    echo "\n";
    echo "=========================================\n";
    echo "            MENU PRINCIPAL\n";
    echo "=========================================\n";
    echo "1 - Espace Gestionnaire (Administrateur)\n";
    echo "2 - Espace Étudiant\n";
    echo "0 - Quitter\n";
    echo "\nVotre choix : ";
    
    $choix = trim(fgets(STDIN));
    // ajout menu gestionnaire
    if ($choix == "1") {
        $admin = new AdminController();
        $admin->menu();
    }
    // ajout du menu etudiant
    elseif ($choix == "2") {
        $formationCtrl = new FormationController();
        
        while (true) {
            echo "\n";
            echo "=========================================\n";
            echo "        ESPACE ÉTUDIANT\n";
            echo "=========================================\n";
            echo "1 - Consulter les formations\n";
            echo "0 - Retour au menu principal\n";
            echo "\nVotre choix : ";
            
            $choixEtudiant = trim(fgets(STDIN));
            
            if ($choixEtudiant == "1") {
                $formationCtrl->consulter();
            }
            elseif ($choixEtudiant == "0") {
                break;
            }
            else {
                afficherErreur("Choix invalide !");
            }
        }
    }
    elseif ($choix == "0") {
        echo "\nMerci d'avoir utilisé l'application !\n";
        echo "Au revoir !\n\n";
        break;
    }
    else {
        afficherErreur("Choix invalide ! Veuillez taper 1, 2 ou 0.");
    }
}
?>