<?php
session_start();
require_once 'connexiondb.php';
$page_title = 'Dashboard Administration';

if (!isset($_SESSION['id_membre'])) { header('Location: index.php?erreur=session_expiree'); exit; }
if (!in_array($_SESSION['droits'], ['administrateur','consulteur'])) { header('Location: dashboard_membre.php'); exit; }

// Stats globales
$nb_membres = $pdo->query("SELECT COUNT(*) FROM membres WHERE statut = 'actif'")->fetchColumn();
$nb_vols    = $pdo->query("SELECT COUNT(*) FROM vols WHERE statut = 'termine'")->fetchColumn();
$total_h    = $pdo->query("SELECT COALESCE(SUM(duree),0) FROM vols WHERE statut = 'termine'")->fetchColumn();
$ca         = $pdo->query("SELECT COALESCE(SUM(cout),0) FROM vols WHERE statut = 'termine'")->fetchColumn();

// Alertes cotisations impayées
$alertes = $pdo->query("SELECT m.nom, m.prenom, m.email, c.type, c.montant
    FROM cotisations c JOIN membres m ON c.id_membre = m.id
    WHERE c.statut = 'impaye' ORDER BY m.nom")->fetchAll();

// Activité récente
$derniers_vols = $pdo->query("SELECT v.date_vol, m.nom, m.prenom, a.immatriculation, v.duree, v.cout, v.type_vol
    FROM vols v JOIN membres m ON v.id_pilote = m.id JOIN avions a ON v.id_avion = a.id
    ORDER BY v.date_vol DESC LIMIT 8")->fetchAll();

// Recherche membre
$recherche = trim($_GET['q'] ?? '');
$membres_recherche = [];
if (!empty($recherche)) {
    $stmt = $pdo->prepare("SELECT id, nom, prenom, email, type_membre, statut, solde_compte
        FROM membres WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? ORDER BY nom LIMIT 20");
    $like = "%$recherche%";
    $stmt->execute([$like, $like, $like]);
    $membres_recherche = $stmt->fetchAll();
}

include 'header.php';
?>

<div class="page-title">Dashboard</div>
<div class="page-sub">Vue d'ensemble de l'activité du club</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="card stat-card">
    <div class="stat-label">Membres actifs</div>
    <div class="stat-value stat-acc"><?= $nb_membres ?></div>
    <div class="stat-unit">membres</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Vols effectués</div>
    <div class="stat-value"><?= $nb_vols ?></div>
    <div class="stat-unit">séquences terminées</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Heures de vol</div>
    <div class="stat-value"><?= number_format($total_h, 1, ',', ' ') ?></div>
    <div class="stat-unit">heures totales</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Chiffre d'affaires</div>
    <div class="stat-value stat-pos"><?= number_format($ca, 0, ',', ' ') ?></div>
    <div class="stat-unit">euros</div>
  </div>
</div>

<!-- Alertes -->
<?php if (!empty($alertes)): ?>
<div class="alert-bar">
  ⚠️ <?= count($alertes) ?> cotisation(s) impayée(s) nécessitent votre attention
</div>
<div class="table-wrap" style="margin-bottom:32px">
  <div class="table-toolbar">
    <span class="table-toolbar-title">Cotisations impayées</span>
    <span class="badge badge-danger"><?= count($alertes) ?></span>
  </div>
  <table>
    <thead><tr><th>Membre</th><th>Email</th><th>Type</th><th>Montant</th></tr></thead>
    <tbody>
      <?php foreach ($alertes as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></td>
        <td><?= htmlspecialchars($a['email']) ?></td>
        <td><?= ucfirst($a['type']) ?></td>
        <td class="amount-neg"><?= number_format($a['montant'], 2, ',', ' ') ?> €</td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<!-- Activité récente -->
<div class="section-heading" style="margin-bottom:16px">Activité récente</div>
<div class="table-wrap" style="margin-bottom:32px">
  <div class="table-toolbar">
    <span class="table-toolbar-title">Derniers vols enregistrés</span>
  </div>
  <table>
    <thead><tr><th>Date</th><th>Membre</th><th>Avion</th><th>Type</th><th>Durée</th><th>Coût</th></tr></thead>
    <tbody>
      <?php if (empty($derniers_vols)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--muted)">Aucun vol enregistré</td></tr>
      <?php else: foreach ($derniers_vols as $v): ?>
      <tr>
        <td><?= date('d/m/Y', strtotime($v['date_vol'])) ?></td>
        <td><?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?></td>
        <td><?= htmlspecialchars($v['immatriculation']) ?></td>
        <td><span class="badge"><?= $v['type_vol'] ?></span></td>
        <td><?= $v['duree'] ?> h</td>
        <td class="amount-pos"><?= number_format($v['cout'], 2, ',', ' ') ?> €</td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<!-- Recherche membre -->
<div class="section-heading" style="margin-bottom:16px">Rechercher un membre</div>
<form method="GET" class="search-box">
  <input type="text" name="q" placeholder="Nom, prénom ou email..." value="<?= htmlspecialchars($recherche) ?>">
  <button type="submit" class="btn-filter">Rechercher</button>
  <?php if (!empty($recherche)): ?><a href="dashboard_admin.php" class="btn-reset">Reset</a><?php endif; ?>
</form>

<?php if (!empty($membres_recherche)): ?>
<div class="table-wrap">
  <div class="table-toolbar">
    <span class="table-toolbar-title">Résultats</span>
    <span class="badge"><?= count($membres_recherche) ?> membre(s)</span>
  </div>
  <table>
    <thead><tr><th>Nom</th><th>Email</th><th>Type</th><th>Solde</th><th>Statut</th></tr></thead>
    <tbody>
      <?php foreach ($membres_recherche as $m): ?>
      <tr>
        <td><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= ucfirst($m['type_membre']) ?></td>
        <td class="<?= $m['solde_compte'] >= 0 ? 'amount-pos' : 'amount-neg' ?>"><?= number_format($m['solde_compte'], 2, ',', ' ') ?> €</td>
        <td><span class="badge <?= $m['statut'] === 'actif' ? 'badge-success' : 'badge-muted' ?>"><?= $m['statut'] ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php elseif (!empty($recherche)): ?>
  <div class="card card-pad" style="color:var(--muted);font-size:13px">Aucun membre trouvé pour "<?= htmlspecialchars($recherche) ?>".</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
