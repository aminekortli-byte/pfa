<?php
class Medecin {
    // Récupérer les informations complètes du médecin
    public static function getInfos($cnx, $medecin_id) {
        $req = $cnx->prepare("SELECT u.*, m.specialite_id, m.hopital_id, 
                                     s.nom_fr as specialite_nom, h.nom_fr as hopital_nom
                              FROM users u
                              JOIN medecin m ON u.id = m.utilisateur_id
                              JOIN specialite s ON m.specialite_id = s.id
                              JOIN hopital h ON m.hopital_id = h.id
                              WHERE u.id = :id AND u.role = 'medecin'");
        $req->execute([':id' => $medecin_id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer les prochains rendez-vous du médecin
    public static function getProchainsRendezVous($cnx, $medecin_id) {
        $req = $cnx->prepare("SELECT r.*, u.nom as patient_nom, u.prenom as patient_prenom, u.telephone as patient_telephone
                              FROM rendezvous r
                              JOIN patient ON r.patient_id = patient.utilisateur_id
                              JOIN users u ON patient.utilisateur_id = u.id
                              WHERE r.medecin_id = :mid AND r.date_rendezvous >= CURDATE()
                              ORDER BY r.date_rendezvous ASC, r.heure_rendezvous ASC
                              LIMIT 20");
        $req->execute([':mid' => $medecin_id]);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>