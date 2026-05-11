<?php
session_start();
require_once 'connexiondb.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$identifiant  = trim($_POST['identifiant'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';

if (empty($identifiant) || empty($mot_de_passe)) {
    header('Location: index.php?erreur=champs_vides');
    exit;
}

try {
    $sql  = "SELECT id, nom, prenom, email, mot_de_passe, droits_utilisateurs, statut, type_membre
             FROM membres
             WHERE (email = ? OR numero_licence = ?) AND statut = 'actif'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$identifiant, $identifiant]);
    $membre = $stmt->fetch();

    if ($membre && password_verify($mot_de_passe, $membre['mot_de_passe'])) {
        $_SESSION['id_membre']   = $membre['id'];
        $_SESSION['prenom']      = $membre['prenom'];
        $_SESSION['nom']         = $membre['nom'];
        $_SESSION['droits']      = $membre['droits_utilisateurs'];
        $_SESSION['type_membre'] = $membre['type_membre'];

        if (in_array($membre['droits_utilisateurs'], ['administrateur', 'consulteur'])) {
            header('Location: dashboard_admin.php');
        } else {
            header('Location: dashboard_membre.php');
        }
        exit;
    } else {
        header('Location: index.php?erreur=identifiants_incorrects');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php?erreur=erreur_serveur');
    exit;
}
