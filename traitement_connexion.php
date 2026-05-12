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
    $sql  = "SELECT id, nom, prenom, email, mot_de_passe, droits_utilisateurs, statut,
                    compteur, etat, heure_blocage
             FROM membres
             WHERE (email = ? OR numero_licence = ?) AND statut = 'actif'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$identifiant, $identifiant]);
    $membre = $stmt->fetch();

    if (!$membre) {
        header('Location: index.php?erreur=identifiants_incorrects');
        exit;
    }

    $est_admin = in_array($membre['droits_utilisateurs'], ['administrateur', 'consulteur']);

    if (!$est_admin) {

        // Compte verrouillé définitivement
        if ($membre['etat'] === 'verrouille') {
            header('Location: index.php?erreur=compte_verrouille');
            exit;
        }

        // Blocage temporaire 5 minutes
        if ($membre['compteur'] >= 3 && $membre['heure_blocage'] !== null) {
            $heure_deblocage = (new DateTime($membre['heure_blocage']))->modify('+5 minutes');
            $maintenant      = new DateTime();

            if ($maintenant < $heure_deblocage) {
                $secondes_restantes = $heure_deblocage->getTimestamp() - $maintenant->getTimestamp();
                $minutes_restantes  = ceil($secondes_restantes / 60);
                header('Location: index.php?erreur=compte_bloque&minutes=' . $minutes_restantes);
                exit;
            }
        }
    }

    // Vérification mot de passe
    if (password_verify($mot_de_passe, $membre['mot_de_passe'])) {

        // Connexion réussie — réinitialisation
        $pdo->prepare("UPDATE membres SET compteur = 0, etat = 'deverrouille', heure_blocage = NULL WHERE id = ?")->execute([$membre['id']]);

        $_SESSION['id_membre'] = $membre['id'];
        $_SESSION['prenom']    = $membre['prenom'];
        $_SESSION['nom']       = $membre['nom'];
        $_SESSION['droits']    = $membre['droits_utilisateurs'];

        header('Location: ' . (in_array($membre['droits_utilisateurs'], ['administrateur','consulteur']) ? 'dashboard_admin.php' : 'dashboard_membre.php'));
        exit;

    } else {

        if (!$est_admin) {
            $nouveau_compteur = $membre['compteur'] + 1;

            if ($nouveau_compteur >= 6) {
                // Verrouillage définitif
                $pdo->prepare("UPDATE membres SET compteur = ?, etat = 'verrouille', heure_blocage = NOW() WHERE id = ?")->execute([$nouveau_compteur, $membre['id']]);
                header('Location: index.php?erreur=compte_verrouille');
                exit;
            } elseif ($nouveau_compteur == 3) {
                // 3ème tentative — on enregistre l'heure de blocage
                $pdo->prepare("UPDATE membres SET compteur = ?, heure_blocage = NOW() WHERE id = ?")->execute([$nouveau_compteur, $membre['id']]);
                header('Location: index.php?erreur=compte_bloque&minutes=5');
                exit;
            } else {
                // Incrément simple
                $pdo->prepare("UPDATE membres SET compteur = ? WHERE id = ?")->execute([$nouveau_compteur, $membre['id']]);
            }
        }

        header('Location: index.php?erreur=identifiants_incorrects');
        exit;
    }

} catch (Exception $e) {
    header('Location: index.php?erreur=erreur_serveur');
    exit;
}
