<?php
class Disponibilite {
    public $id;
    public $medecin_id;
    public $jour_semaine;
    public $heure_debut;
    public $heure_fin;

    public function __construct($medecin_id, $jour_semaine, $heure_debut, $heure_fin) {
        $this->medecin_id = $medecin_id;
        $this->jour_semaine = $jour_semaine;
        $this->heure_debut = $heure_debut;
        $this->heure_fin = $heure_fin;
    }

    // Sauvegarder un horaire
    public function save($cnx) {
        $req = $cnx->prepare("INSERT INTO disponibilite (medecin_id, jour_semaine, heure_debut, heure_fin, est_active) 
                              VALUES (:mid, :jour, :deb, :fin, 1)");
        return $req->execute([
            ':mid' => $this->medecin_id,
            ':jour' => $this->jour_semaine,
            ':deb' => $this->heure_debut,
            ':fin' => $this->heure_fin
        ]);
    }

    // Supprimer un horaire
    public static function delete($cnx, $id, $medecin_id) {
        $req = $cnx->prepare("DELETE FROM disponibilite WHERE id = :id AND medecin_id = :mid");
        return $req->execute([':id' => $id, ':mid' => $medecin_id]);
    }

    // Récupérer tous les horaires d'un médecin
    public static function getByMedecin($cnx, $medecin_id) {
        $req = $cnx->prepare("SELECT * FROM disponibilite WHERE medecin_id = :mid AND est_active = 1 
                              ORDER BY FIELD(jour_semaine, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'), heure_debut");
        $req->execute([':mid' => $medecin_id]);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vérifier si un horaire existe déjà
    public static function existe($cnx, $medecin_id, $jour, $debut, $fin) {
        $req = $cnx->prepare("SELECT COUNT(*) FROM disponibilite WHERE medecin_id = :mid AND jour_semaine = :jour AND heure_debut = :deb AND heure_fin = :fin");
        $req->execute([':mid' => $medecin_id, ':jour' => $jour, ':deb' => $debut, ':fin' => $fin]);
        return $req->fetchColumn() > 0;
    }
}
?>