<?php
require_once __DIR__ . '/../../Model/EtudiantModel.php';
require_once __DIR__ . '/../../helpers/fonction_outils.php';

class EtudiantController {
    private $model;
    
    public function __construct() {
        $this->model = new EtudiantModel();
    }
    // fonction ajouter etudiant
    public function ajouter() {
        afficherTitre("AJOUTER UN ÉTUDIANT");
        
        echo "Nom : ";
        $nom = trim(fgets(STDIN));
        
        echo "Prénom : ";
        $prenom = trim(fgets(STDIN));
        
        echo "Email : ";
        $email = trim(fgets(STDIN));
        // ajout validation champs obligatoire
        if ($nom == "") {
            afficherErreur("Le nom est obligatoire !");
            return;
        }
        
        if ($prenom == "") {
            afficherErreur("Le prénom est obligatoire !");
            return;
        }
        // vérification email unique
        if ($email == "") {
            afficherErreur("L'email est obligatoire !");
            return;
        }
        
        if ($this->model->add($nom, $prenom, $email)) {
            afficherSucces("L'étudiant $prenom $nom a été ajouté !");
        } else {
            afficherErreur("Cet email existe déjà !");
        }
    }
    // ajout génération automatique ID
    // lister etudiant
    public function lister() {
        afficherTitre("LISTE DES ÉTUDIANTS");
        
        $etudiants = $this->model->getAll();
        
        if (count($etudiants) == 0) {
            echo "Aucun étudiant pour le moment.\n";
            return;
        }
        // ajout formatage tableau avec printf
        printf("%-5s %-20s %-20s %-30s\n", "ID", "NOM", "PRÉNOM", "EMAIL");
        separateur();
        
        foreach ($etudiants as $e) {
            printf("%-5s %-20s %-20s %-30s\n", 
                $e['id'], $e['nom'], $e['prenom'], $e['email']);
        }
        
        echo "\nTotal : " . count($etudiants) . " étudiant(s)\n";
    }
    // modifier etudiant
    public function modifier() {
        afficherTitre("MODIFIER UN ÉTUDIANT");
        
        if ($this->model->count() == 0) {
            afficherErreur("Aucun étudiant à modifier !");
            return;
        }
        // ajout conservation valeur vide
        $this->lister();
        
        echo "\nEntrez l'ID de l'étudiant à modifier : ";
        $id = (int)trim(fgets(STDIN));
        
        $etudiant = $this->model->getById($id);
        
        if (!$etudiant) {
            afficherErreur("Aucun étudiant avec l'ID $id !");
            return;
        }
        
        echo "\n(Laissez vide pour garder la valeur actuelle)\n";
        
        echo "Nom (" . $etudiant['nom'] . ") : ";
        $nom = trim(fgets(STDIN));
        
        echo "Prénom (" . $etudiant['prenom'] . ") : ";
        $prenom = trim(fgets(STDIN));
        
        echo "Email (" . $etudiant['email'] . ") : ";
        $email = trim(fgets(STDIN));
        
        if ($this->model->update($id, $nom, $prenom, $email)) {
            afficherSucces("Étudiant modifié !");
        } else {
            afficherErreur("Erreur lors de la modification !");
        }
    }
    // supprimer etudiant
    public function supprimer() {
        afficherTitre("SUPPRIMER UN ÉTUDIANT");
        
        if ($this->model->count() == 0) {
            afficherErreur("Aucun étudiant à supprimer !");
            return;
        }
        
        $this->lister();
        
        echo "\nEntrez l'ID de l'étudiant à supprimer : ";
        $id = (int)trim(fgets(STDIN));
        // confirmation de suppression
        echo "Confirmer la suppression ? (oui/non) : ";
        $confirmation = trim(fgets(STDIN));
        
        if ($confirmation != "oui") {
            echo "\nSuppression annulée.\n";
            return;
        }
        
        if ($this->model->delete($id)) {
            afficherSucces("Étudiant supprimé !");
        } else {
            afficherErreur("Aucun étudiant avec l'ID $id !");
        }
    }
}
?>