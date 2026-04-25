<?php
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../model/Utilisateur.php";

// ── Connexion ────────────────────────────────────────────────
function ConnectUser($cnx, $data) {
    $req = $cnx->prepare("SELECT * FROM utilisateurs WHERE email = :email LIMIT 1");
    $req->execute([':email' => $data['email']]);
    $user = $req->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($data['password'], $user['mot_de_passe'])) {
        return $user;
    }
    return false;
}

// ── Inscription patient ──────────────────────────────────────
function AddPatient($cnx, $data) {
    $check = $cnx->prepare("SELECT id FROM utilisateurs WHERE email = :email");
    $check->execute([':email' => $data['email']]);
    if ($check->fetch()) return 'email_exists';

    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $req  = $cnx->prepare(
        "INSERT INTO utilisateurs (nom, email, mot_de_passe, role, telephone)
         VALUES (:nom, :email, :pwd, 'PATIENT', :tel)"
    );
    $ok = $req->execute([
        ':nom'   => $data['nom'],
        ':email' => $data['email'],
        ':pwd'   => $hash,
        ':tel'   => $data['telephone'] ?? null,
    ]);
    return $ok ? true : false;
}

// ── Créer médecin (admin) ────────────────────────────────────
function AddMedecin($cnx, $data) {
    $check = $cnx->prepare("SELECT id FROM utilisateurs WHERE email = :email");
    $check->execute([':email' => $data['email']]);
    if ($check->fetch()) return 'email_exists';

    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $req  = $cnx->prepare(
        "INSERT INTO utilisateurs (nom, email, mot_de_passe, role, specialite, poste)
         VALUES (:nom, :email, :pwd, 'MEDECIN', :spe, :poste)"
    );
    $ok = $req->execute([
        ':nom'   => $data['nom'],
        ':email' => $data['email'],
        ':pwd'   => $hash,
        ':spe'   => $data['specialite'] ?? 'Généraliste',
        ':poste' => $data['poste'] ?? null,
    ]);
    return $ok ? true : false;
}

// ── Liste tous les utilisateurs ──────────────────────────────
function getAllUsers($cnx) {
    $req = $cnx->query("SELECT * FROM utilisateurs ORDER BY id DESC");
    $users = [];
    foreach ($req->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $u             = new Utilisateur($row['nom'], $row['email'], $row['mot_de_passe'], $row['role']);
        $u->id         = $row['id'];
        $u->telephone  = $row['telephone'];
        $u->specialite = $row['specialite'];
        $u->poste      = $row['poste'];
        $u->created_at = $row['created_at'];
        $users[]       = $u;
    }
    return $users;
}

// ── Recherche utilisateurs ───────────────────────────────────
function searchUsers($cnx, $terme) {
    $req = $cnx->prepare(
        "SELECT * FROM utilisateurs
         WHERE nom LIKE :t OR email LIKE :t
         ORDER BY id DESC"
    );
    $req->execute([':t' => "%$terme%"]);
    $users = [];
    foreach ($req->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $u             = new Utilisateur($row['nom'], $row['email'], $row['mot_de_passe'], $row['role']);
        $u->id         = $row['id'];
        $u->telephone  = $row['telephone'];
        $u->specialite = $row['specialite'];
        $u->poste      = $row['poste'];
        $users[]       = $u;
    }
    return $users;
}

// ── Stats pour le dashboard admin ───────────────────────────
function getStats($cnx) {
    return [
        'total'    => $cnx->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn(),
        'medecins' => $cnx->query("SELECT COUNT(*) FROM utilisateurs WHERE role='MEDECIN'")->fetchColumn(),
        'patients' => $cnx->query("SELECT COUNT(*) FROM utilisateurs WHERE role='PATIENT'")->fetchColumn(),
        'rdv'      => $cnx->query("SELECT COUNT(*) FROM rendez_vous")->fetchColumn(),
    ];
}

// ── Récupérer un user par id ─────────────────────────────────
function getUserById($cnx, $id) {
    $req = $cnx->prepare("SELECT * FROM utilisateurs WHERE id = :id LIMIT 1");
    $req->execute([':id' => $id]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

// ── Rendez-vous d'un patient ─────────────────────────────────
function getRdvPatient($cnx, $patient_id) {
    $req = $cnx->prepare(
        "SELECT r.*, u.nom AS nom_medecin, u.specialite
         FROM rendez_vous r
         JOIN utilisateurs u ON u.id = r.medecin_id
         WHERE r.patient_id = :id
         ORDER BY r.date DESC, r.heure_debut DESC"
    );
    $req->execute([':id' => $patient_id]);
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

// ── Rendez-vous d'un médecin ─────────────────────────────────
function getRdvMedecin($cnx, $medecin_id) {
    $req = $cnx->prepare(
        "SELECT r.*, u.nom AS nom_patient, u.telephone
         FROM rendez_vous r
         JOIN utilisateurs u ON u.id = r.patient_id
         WHERE r.medecin_id = :id
         ORDER BY r.date ASC, r.heure_debut ASC"
    );
    $req->execute([':id' => $medecin_id]);
    return $req->fetchAll(PDO::FETCH_ASSOC);
}
?>
