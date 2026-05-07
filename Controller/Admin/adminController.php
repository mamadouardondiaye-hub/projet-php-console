<?php
require_once __DIR__ . '/../Etudiant/etudiantController.php';
require_once __DIR__ . '/../Formation/formationController.php';
require_once __DIR__ . '/../../helpers/fonction_outils.php';

class AdminController {
    private $etudiantCtrl;
    private $formationCtrl;
    
    public function __construct() {
        $this->etudiantCtrl = new EtudiantController();
        $this->formationCtrl = new FormationController();
    }
    
    public function menu() {
        while (true) {
            echo "\n";
            echo "=========================================\n";
            echo "      ESPACE GESTIONNAIRE\n";
            echo "=========================================\n";
            echo "\n--- GESTION DES ÉTUDIANTS ---\n";
            echo "1 - Ajouter un étudiant\n";
            echo "2 - Lister les étudiants\n";
            echo "3 - Modifier un étudiant\n";
            echo "4 - Supprimer un étudiant\n";
            echo "\n--- GESTION DES FORMATIONS ---\n";
            echo "5 - Créer une formation\n";
            echo "6 - Modifier une formation\n";
            echo "7 - Supprimer une formation\n";
            echo "8 - Lister les formations\n";
            echo "\n0 - Retour au menu principal\n";
            echo "\nVotre choix : ";
            
            $choix = trim(fgets(STDIN));
            
            switch($choix) {
                case "1":
                    $this->etudiantCtrl->ajouter();
                    break;
                case "2":
                    $this->etudiantCtrl->lister();
                    break;
                case "3":
                    $this->etudiantCtrl->modifier();
                    break;
                case "4":
                    $this->etudiantCtrl->supprimer();
                    break;
                case "5":
                    $this->formationCtrl->creer();
                    break;
                case "6":
                    $this->formationCtrl->modifier();
                    break;
                case "7":
                    $this->formationCtrl->supprimer();
                    break;
                case "8":
                    $this->formationCtrl->lister();
                    break;
                case "0":
                    return;
                default:
                    afficherErreur("Choix invalide !");
            }
        }
    }
}
?>