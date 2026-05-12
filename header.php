<?php
if (!isset($_SESSION['id_membre'])) {
    header('Location: index.php?erreur=session_expiree');
    exit;
}
$initiales     = strtoupper(substr($_SESSION['prenom'], 0, 1) . substr($_SESSION['nom'], 0, 1));
$est_admin     = in_array($_SESSION['droits'], ['administrateur', 'consulteur']);
$page_actuelle = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aero-Club — <?= htmlspecialchars($page_title ?? 'Espace membres') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg"><div class="stars"></div></div>
<div id="app">
  <header class="site-header">
    <a class="logo" href="<?= $est_admin ? 'dashboard_admin.php' : 'dashboard_membre.php' ?>">
      <div class="logo-mark">
        <svg viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0 0 11.5 2 1.5 1.5 0 0 0 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z"/></svg>
      </div>
      <div>
        <div class="logo-main">Aero-Club</div>
        <div class="logo-sub">Lys et Artois — Portail Membres</div>
      </div>
    </a>
    <div class="header-right">
      <div class="user-chip">
        <div class="user-avatar"><?= $initiales ?></div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></div>
      </div>
      <a href="deconnexion.php" class="btn-ghost">Déconnexion</a>
    </div>
  </header>
  <nav class="site-nav">
    <?php if ($est_admin): ?>
      <a class="nav-link <?= $page_actuelle === 'dashboard_admin'  ? 'active' : '' ?>" href="dashboard_admin.php">Dashboard</a>
      <a class="nav-link <?= $page_actuelle === 'membres'          ? 'active' : '' ?>" href="membres.php">Membres</a>
      <a class="nav-link <?= $page_actuelle === 'gestion_comptes'  ? 'active' : '' ?>" href="gestion_comptes.php">Sécurité comptes</a>
    <?php else: ?>
      <a class="nav-link <?= $page_actuelle === 'dashboard_membre' ? 'active' : '' ?>" href="dashboard_membre.php">Mon compte</a>
      <a class="nav-link <?= $page_actuelle === 'vols'             ? 'active' : '' ?>" href="vols.php">Mes vols</a>
    <?php endif; ?>
  </nav>
  <main class="main-content">
