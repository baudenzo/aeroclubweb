<?php
session_start();
require_once 'connexiondb.php';
$page_title = 'Mon Compte';

if (!isset($_SESSION['id_membre'])) { header('Location: index.php?erreur=session_expiree'); exit; }
if (in_array($_SESSION['droits'], ['administrateur','consulteur'])) { header('Location: dashboard_admin.php'); exit; }

$id = $_SESSION['id_membre'];

// Infos membre
$stmt = $pdo->prepare("SELECT nom, prenom, solde_compte, type_membre, numero_licence, email FROM membres WHERE id = ?");
$stmt->execute([$id]);
$membre = $stmt->fetch();

// Stats vols
$stmt = $pdo->prepare("SELECT COUNT(*) as nb_vols, COALESCE(SUM(duree),0) as heures, COALESCE(SUM(cout),0) as total_cout FROM vols WHERE id_pilote = ? AND statut = 'termine'");
$stmt->execute([$id]);
$stats_vols = $stmt->fetch();

// Cotisations
$stmt = $pdo->prepare("SELECT type, montant, statut, date_fin FROM cotisations WHERE id_membre = ? ORDER BY date_fin DESC");
$stmt->execute([$id]);
$cotisations = $stmt->fetchAll();

// Opérations (relevé)
$stmt = $pdo->prepare("SELECT type, montant, libelle, date_operation FROM operations WHERE id_membre = ? ORDER BY date_operation DESC LIMIT 10");
$stmt->execute([$id]);
$operations = $stmt->fetchAll();

// Derniers vols
$stmt = $pdo->prepare("SELECT v.date_vol, a.immatriculation, a.modele, v.duree, v.type_vol, v.cout FROM vols v JOIN avions a ON v.id_avion = a.id WHERE v.id_pilote = ? ORDER BY v.date_vol DESC LIMIT 5");
$stmt->execute([$id]);
$derniers_vols = $stmt->fetchAll();

$cotis_ok = !in_array('impaye', array_column($cotisations, 'statut'));

include 'header.php';
?>

<div class="page-title">Mon Compte</div>
<div class="page-sub">Suivi financier et activité de vol</div>

<?php if (!$cotis_ok): ?>
<div class="alert-bar">⚠️ Vous avez des cotisations impayées. Contactez l'administration.</div>
<?php endif; ?>

<!-- Solde bar -->
<div class="solde-bar">
  <div class="solde-block">
    <div class="solde-block-label">Solde actuel</div>
    <div class="solde-block-value <?= $membre['solde_compte'] >= 0 ? 'stat-pos' : 'stat-neg' ?>">
      <?= ($membre['solde_compte'] >= 0 ? '+' : '') . number_format($membre['solde_compte'], 2, ',', ' ') ?> EUR
    </div>
  </div>
  <div class="solde-block">
    <div class="solde-block-label">Type de membre</div>
    <div class="solde-block-value stat-acc" style="font-size:20px;font-family:'Barlow Condensed';font-weight:700">
      <?= ucfirst($membre['type_membre']) ?>
    </div>
  </div>
  <div class="solde-block">
    <div class="solde-block-label">Licence</div>
    <div class="solde-block-value" style="font-size:20px;font-family:'Barlow Condensed';font-weight:600">
      <?= htmlspecialchars($membre['numero_licence'] ?? 'Non renseignée') ?>
    </div>
  </div>
  <div class="solde-block">
    <div class="solde-block-label">Cotisations</div>
    <div class="solde-block-value <?= $cotis_ok ? 'stat-pos' : 'stat-neg' ?>" style="font-size:22px">
      <?= $cotis_ok ? 'À jour' : 'Impayées' ?>
    </div>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="card stat-card">
    <div class="stat-label">Vols effectués</div>
    <div class="stat-value stat-acc"><?= $stats_vols['nb_vols'] ?></div>
    <div class="stat-unit">cette année</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Heures de vol</div>
    <div class="stat-value"><?= number_format($stats_vols['heures'], 1, ',', ' ') ?></div>
    <div class="stat-unit">heures totales</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Total dépensé</div>
    <div class="stat-value stat-neg"><?= number_format($stats_vols['total_cout'], 0, ',', ' ') ?></div>
    <div class="stat-unit">euros (vols)</div>
  </div>
</div>

<!-- Derniers vols -->
<div class="section-heading" style="margin-bottom:16px">Derniers vols <a href="vols.php" style="font-size:11px;color:var(--accent);float:right;letter-spacing:1px">Voir tout →</a></div>
<div class="vol-list" style="margin-bottom:32px">
  <?php if (empty($derniers_vols)): ?>
    <div class="card card-pad" style="color:var(--muted);font-size:13px">Aucun vol enregistré.</div>
  <?php else: foreach ($derniers_vols as $v): ?>
  <div class="vol-card">
    <div class="vol-date"><?= date('d M', strtotime($v['date_vol'])) ?><br><?= date('Y', strtotime($v['date_vol'])) ?></div>
    <div class="vol-sep"></div>
    <div class="vol-info">
      <div class="vol-avion"><?= htmlspecialchars($v['modele']) ?> — <?= htmlspecialchars($v['immatriculation']) ?></div>
      <div class="vol-detail"><?= ucfirst($v['type_vol']) ?> — <?= number_format($v['cout'], 2, ',', ' ') ?> €</div>
    </div>
    <div>
      <div class="vol-duree"><?= number_format($v['duree'], 1, 'H', '') ?>H</div>
      <div class="vol-duree-label">durée</div>
    </div>
  </div>
  <?php endforeach; endif; ?>
</div>

<!-- Relevé de compte -->
<div class="table-wrap">
  <div class="table-toolbar">
    <span class="table-toolbar-title">Relevé de compte</span>
    <span class="badge"><?= date('Y') ?></span>
  </div>
  <table>
    <thead><tr><th>Date</th><th>Libellé</th><th>Type</th><th>Montant</th></tr></thead>
    <tbody>
      <?php if (empty($operations)): ?>
        <tr><td colspan="4" style="text-align:center;color:var(--muted)">Aucune opération enregistrée</td></tr>
      <?php else: foreach ($operations as $op): ?>
      <tr>
        <td><?= date('d/m/Y', strtotime($op['date_operation'])) ?></td>
        <td><?= htmlspecialchars($op['libelle'] ?? '—') ?></td>
        <td><span class="badge <?= $op['type'] === 'credit' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($op['type']) ?></span></td>
        <td class="<?= $op['type'] === 'credit' ? 'amount-pos' : 'amount-neg' ?>">
          <?= ($op['type'] === 'credit' ? '+' : '-') . number_format($op['montant'], 2, ',', ' ') ?> €
        </td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
