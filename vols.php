<?php
session_start();
require_once 'connexiondb.php';
$page_title = 'Mes Vols';

if (!isset($_SESSION['id_membre'])) { header('Location: index.php?erreur=session_expiree'); exit; }
if (in_array($_SESSION['droits'], ['administrateur','consulteur'])) { header('Location: dashboard_admin.php'); exit; }

$id = $_SESSION['id_membre'];

$filtre_type       = $_GET['type']       ?? '';
$filtre_date_debut = $_GET['date_debut'] ?? '';
$filtre_date_fin   = $_GET['date_fin']   ?? '';

$where  = ["v.id_pilote = ?"];
$params = [$id];

if (!empty($filtre_type))       { $where[] = "v.type_vol = ?";    $params[] = $filtre_type; }
if (!empty($filtre_date_debut)) { $where[] = "v.date_vol >= ?";   $params[] = $filtre_date_debut; }
if (!empty($filtre_date_fin))   { $where[] = "v.date_vol <= ?";   $params[] = $filtre_date_fin; }

$sql = "SELECT v.date_vol, v.heure_depart, v.heure_arrivee, a.immatriculation, a.modele,
               v.duree, v.type_vol, v.cout, v.statut
        FROM vols v
        JOIN avions a ON v.id_avion = a.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY v.date_vol DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vols = $stmt->fetchAll();

// Stats globales (sans filtres)
$stmt2 = $pdo->prepare("SELECT COUNT(*) as nb, COALESCE(SUM(duree),0) as total_h, COALESCE(SUM(cout),0) as total_cout FROM vols WHERE id_pilote = ? AND statut = 'termine'");
$stmt2->execute([$id]);
$stats = $stmt2->fetch();

include 'header.php';
?>

<div class="page-title">Mes Vols</div>
<div class="page-sub">Historique de vos séquences de vol</div>

<!-- Stats globales -->
<div class="stats-grid">
  <div class="card stat-card">
    <div class="stat-label">Total vols</div>
    <div class="stat-value"><?= $stats['nb'] ?></div>
    <div class="stat-unit">séquences enregistrées</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Heures totales</div>
    <div class="stat-value stat-acc"><?= number_format($stats['total_h'], 1, ',', ' ') ?></div>
    <div class="stat-unit">heures de vol</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Total dépensé</div>
    <div class="stat-value stat-neg"><?= number_format($stats['total_cout'], 0, ',', ' ') ?></div>
    <div class="stat-unit">euros</div>
  </div>
</div>

<!-- Filtres -->
<form method="GET" class="form-inline">
  <div>
    <label>Type de vol</label>
    <select name="type">
      <option value="">Tous les types</option>
      <option value="local"       <?= $filtre_type === 'local'       ? 'selected' : '' ?>>Local</option>
      <option value="navigation"  <?= $filtre_type === 'navigation'  ? 'selected' : '' ?>>Navigation</option>
      <option value="instruction" <?= $filtre_type === 'instruction' ? 'selected' : '' ?>>Instruction</option>
    </select>
  </div>
  <div>
    <label>Du</label>
    <input type="date" name="date_debut" value="<?= htmlspecialchars($filtre_date_debut) ?>">
  </div>
  <div>
    <label>Au</label>
    <input type="date" name="date_fin" value="<?= htmlspecialchars($filtre_date_fin) ?>">
  </div>
  <div style="display:flex;gap:8px;align-self:flex-end">
    <button type="submit" class="btn-filter">Filtrer</button>
    <a href="vols.php" class="btn-reset">Reset</a>
  </div>
</form>

<!-- Liste des vols -->
<?php if (empty($vols)): ?>
  <div class="card card-pad" style="color:var(--muted);font-size:13px;text-align:center">Aucun vol trouvé pour ces critères.</div>
<?php else: ?>
<div class="vol-list">
  <?php foreach ($vols as $v):
    $badge_class = match($v['statut']) { 'termine' => 'badge-success', 'annule' => 'badge-danger', default => 'badge-muted' };
  ?>
  <div class="vol-card">
    <div class="vol-date"><?= date('d M', strtotime($v['date_vol'])) ?><br><?= date('Y', strtotime($v['date_vol'])) ?></div>
    <div class="vol-sep"></div>
    <div class="vol-info">
      <div class="vol-avion"><?= htmlspecialchars($v['modele']) ?> — <?= htmlspecialchars($v['immatriculation']) ?></div>
      <div class="vol-detail">
        <?= substr($v['heure_depart'],0,5) ?> → <?= substr($v['heure_arrivee'],0,5) ?> &nbsp;·&nbsp;
        <?= ucfirst($v['type_vol']) ?> &nbsp;·&nbsp;
        <?= number_format($v['cout'], 2, ',', ' ') ?> €
        &nbsp;<span class="badge <?= $badge_class ?>"><?= $v['statut'] ?></span>
      </div>
    </div>
    <div>
      <div class="vol-duree"><?= number_format($v['duree'], 1, 'H', '') ?>H</div>
      <div class="vol-duree-label">durée</div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
