<?php
require_once __DIR__ . '/../../Model/FormationModel.php';
require_once __DIR__ . '/../../helpers/fonction_outils.php';

class FormationController {
    private $model;
    
    public function __construct() {
        $this->model = new FormationModel();
    }
    // créer formation
    public function creer() {
        afficherTitre("CRÉER UNE FORMATION");
        
        echo "Titre de la formation : ";
        $titre = trim(fgets(STDIN));
        
        echo "Description (optionnelle) : ";
        $description = trim(fgets(STDIN));
        // ajout validation
        if ($titre == "") {
            afficherErreur("Le titre est obligatoire !");
            return;
        }
        
        if ($this->model->add($titre, $description)) {
            afficherSucces("La formation \"$titre\" a été créée !");
        }
    }
    // lister formation
    public function lister() {
        afficherTitre("LISTE DES FORMATIONS");
        
        $formations = $this->model->getAll();
        
        if (count($formations) == 0) {
            echo "Aucune formation pour le moment.\n";
            return;
        }
        
        printf("%-5s %-30s %-40s\n", "ID", "TITRE", "DESCRIPTION");
        separateur();
        // afficher description
        foreach ($formations as $f) {
            $description = $f['description'];
            if ($description == "") {
                $description = "(Pas de description)";
            }
            printf("%-5s %-30s %-40s\n", $f['id'], $f['titre'], $description);
        }
        
        echo "\nTotal : " . count($formations) . " formation(s)\n";
    }
    // fonction consulter
    public function consulter() {
        afficherTitre("FORMATIONS DISPONIBLES");
        
        $formations = $this->model->getAll();
        
        if (count($formations) == 0) {
            echo "Aucune formation disponible pour le moment.\n";
            echo "Veuillez revenir plus tard.\n";
            return;
        }
        
        echo "Voici les formations proposées :\n\n";
        
        foreach ($formations as $f) {
            echo "----------------------------------------\n";
            echo "FORMATION N°" . $f['id'] . "\n";
            echo "Titre : " . $f['titre'] . "\n";
            if ($f['description'] != "") {
                echo "Description : " . $f['description'] . "\n";
            }
            echo "----------------------------------------\n";
        }
        
        echo "\nTotal : " . count($formations) . " formation(s) disponible(s)\n";
    }
    // fonction modifier
    public function modifier() {
        afficherTitre("MODIFIER UNE FORMATION");
        
        if ($this->model->count() == 0) {
            afficherErreur("Aucune formation à modifier !");
            return;
        }
        
        $this->lister();
        
        echo "\nEntrez l'ID de la formation à modifier : ";
        $id = (int)trim(fgets(STDIN));
        
        $formation = $this->model->getById($id);
        
        if (!$formation) {
            afficherErreur("Aucune formation avec l'ID $id !");
            return;
        }
        
        echo "\n(Laissez vide pour garder la valeur actuelle)\n";
        
        echo "Titre (" . $formation['titre'] . ") : ";
        $titre = trim(fgets(STDIN));
        
        echo "Description (" . $formation['description'] . ") : ";
        $description = trim(fgets(STDIN));
        
        if ($this->model->update($id, $titre, $description)) {
            afficherSucces("Formation modifiée !");
        } else {
            afficherErreur("Erreur lors de la modification !");
        }
    }
    // fonction supprimer
    public function supprimer() {
        afficherTitre("SUPPRIMER UNE FORMATION");
        
        if ($this->model->count() == 0) {
            afficherErreur("Aucune formation à supprimer !");
            return;
        }
        
        $this->lister();
        
        echo "\nEntrez l'ID de la formation à supprimer : ";
        $id = (int)trim(fgets(STDIN));
        
        echo "Confirmer la suppression ? (oui/non) : ";
        $confirmation = trim(fgets(STDIN));
        
        if ($confirmation != "oui") {
            echo "\nSuppression annulée.\n";
            return;
        }
        
        if ($this->model->delete($id)) {
            afficherSucces("Formation supprimée !");
        } else {
            afficherErreur("Aucune formation avec l'ID $id !");
        }
    }
}
?>