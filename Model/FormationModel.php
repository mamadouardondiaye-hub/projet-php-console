<?php
require_once __DIR__ . '/../config/database.php';

class FormationModel {
    
    // Récupère toutes les formations
    public function getAll() {
        $donnees = lireDonnees();
        return $donnees['formations'];
    }
    
    // Récupère une formation par son ID
    public function getById($id) {
        $donnees = lireDonnees();
        foreach ($donnees['formations'] as $formation) {
            if ($formation['id'] == $id) {
                return $formation;
            }
        }
        return null;
    }
    
    // Ajoute une formation
    public function add($titre, $description) {
        $donnees = lireDonnees();
        
        $nouvelId = count($donnees['formations']) + 1;
        $nouvelleFormation = [
            'id' => $nouvelId,
            'titre' => $titre,
            'description' => $description
        ];
        
        $donnees['formations'][] = $nouvelleFormation;
        sauvegarderDonnees($donnees);
        return true;
    }
    
    // Modifie une formation
    public function update($id, $titre, $description) {
        $donnees = lireDonnees();
        
        for ($i = 0; $i < count($donnees['formations']); $i++) {
            if ($donnees['formations'][$i]['id'] == $id) {
                if ($titre != "") $donnees['formations'][$i]['titre'] = $titre;
                if ($description != "") $donnees['formations'][$i]['description'] = $description;
                
                sauvegarderDonnees($donnees);
                return true;
            }
        }
        return false;
    }
    
    // Supprime une formation
    public function delete($id) {
        $donnees = lireDonnees();
        $nouvelleListe = [];
        $trouve = false;
        
        foreach ($donnees['formations'] as $f) {
            if ($f['id'] != $id) {
                $nouvelleListe[] = $f;
            } else {
                $trouve = true;
            }
        }
        
        if (!$trouve) {
            return false;
        }
        
        $donnees['formations'] = $nouvelleListe;
        sauvegarderDonnees($donnees);
        return true;
    }
    
    // Compte le nombre de formations
    public function count() {
        $donnees = lireDonnees();
        return count($donnees['formations']);
    }
}
?>