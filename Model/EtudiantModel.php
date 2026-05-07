<?php
require_once __DIR__ . '/../config/database.php';

class EtudiantModel {
    
    // Récupère tous les étudiants
    public function getAll() {
        $donnees = lireDonnees();
        return $donnees['etudiants'];
    }
    
    // Récupère un étudiant par son ID
    public function getById($id) {
        $donnees = lireDonnees();
        foreach ($donnees['etudiants'] as $etudiant) {
            if ($etudiant['id'] == $id) {
                return $etudiant;
            }
        }
        return null;
    }
    
    // Ajoute un étudiant
    public function add($nom, $prenom, $email) {
        $donnees = lireDonnees();
        
        // Vérifier si email existe déjà
        foreach ($donnees['etudiants'] as $etudiant) {
            if ($etudiant['email'] == $email) {
                return false; // Email existe déjà
            }
        }
        
        $nouvelId = count($donnees['etudiants']) + 1;
        $nouvelEtudiant = [
            'id' => $nouvelId,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email
        ];
        
        $donnees['etudiants'][] = $nouvelEtudiant;
        sauvegarderDonnees($donnees);
        return true;
    }
    
    // Modifie un étudiant
    public function update($id, $nom, $prenom, $email) {
        $donnees = lireDonnees();
        
        for ($i = 0; $i < count($donnees['etudiants']); $i++) {
            if ($donnees['etudiants'][$i]['id'] == $id) {
                if ($nom != "") $donnees['etudiants'][$i]['nom'] = $nom;
                if ($prenom != "") $donnees['etudiants'][$i]['prenom'] = $prenom;
                if ($email != "") $donnees['etudiants'][$i]['email'] = $email;
                
                sauvegarderDonnees($donnees);
                return true;
            }
        }
        return false;
    }
    
    // Supprime un étudiant
    public function delete($id) {
        $donnees = lireDonnees();
        $nouvelleListe = [];
        $trouve = false;
        
        foreach ($donnees['etudiants'] as $e) {
            if ($e['id'] != $id) {
                $nouvelleListe[] = $e;
            } else {
                $trouve = true;
            }
        }
        
        if (!$trouve) {
            return false;
        }
        
        $donnees['etudiants'] = $nouvelleListe;
        sauvegarderDonnees($donnees);
        return true;
    }
    
    // Compte le nombre d'étudiants
    public function count() {
        $donnees = lireDonnees();
        return count($donnees['etudiants']);
    }
}
?>