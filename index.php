<?php
session_start();
if (isset($_SESSION['id_membre'])) {
    header('Location: ' . (in_array($_SESSION['droits'], ['administrateur','consulteur']) ? 'dashboard_admin.php' : 'dashboard_membre.php'));
    exit;
}
$erreur  = $_GET['erreur']  ?? '';
$minutes = (int)($_GET['minutes'] ?? 5);
$messages = [
    'champs_vides'            => 'Veuillez remplir tous les champs.',
    'identifiants_incorrects' => 'Identifiant ou mot de passe incorrect.',
    'erreur_serveur'          => 'Une erreur serveur est survenue. Réessayez.',
    'session_expiree'         => 'Votre session a expiré. Reconnectez-vous.',
    'compte_verrouille'       => 'Votre compte a été verrouillé suite à trop de tentatives échouées. Contactez un administrateur.',
];
if ($erreur === 'compte_bloque') {
    $msg = "Trop de tentatives échouées. Votre accès est suspendu pendant $minutes minute(s). Réessayez plus tard.";
} else {
    $msg = $messages[$erreur] ?? '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aero-Club — Connexion</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg"><div class="stars"></div></div>
<div id="app" style="display:flex;flex-direction:column;min-height:100vh">

  <header class="site-header">
    <div class="logo">
      <div class="logo-mark">
        <svg viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0 0 11.5 2 1.5 1.5 0 0 0 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z"/></svg>
      </div>
      <div>
        <div class="logo-main">Aero-Club</div>
        <div class="logo-sub">Lys et Artois</div>
      </div>
    </div>
  </header>

  <div class="login-wrap">
    <div class="login-card">
      <div class="login-title">Connexion</div>
      <div class="login-sub">Espace membres — Aero-Club de la Lys et de l'Artois</div>

      <?php if ($msg): ?>
        <div class="error-msg"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <form method="POST" action="traitement_connexion.php">
        <div class="form-field">
          <label>Identifiant membre ou email</label>
          <input type="text" name="identifiant" placeholder="ex: jean.dupont@email.com" required autofocus>
        </div>
        <div class="form-field">
          <label>Mot de passe</label>
          <input type="password" name="mot_de_passe" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-primary">Se connecter</button>
      </form>
    </div>
  </div>

  <footer class="site-footer">
    <span>Aero-Club de la Lys et de l'Artois — Association loi 1901</span>
    <span>Portail membres v2.0</span>
  </footer>

</div>
</body>
</html>
