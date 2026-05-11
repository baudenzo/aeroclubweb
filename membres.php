<?php
session_start();
require_once 'connexiondb.php';
$page_title = 'Membres';

if (!isset($_SESSION['id_membre'])) { header('Location: index.php?erreur=session_expiree'); exit; }
if (!in_array($_SESSION['droits'], ['administrateur','consulteur'])) { header('Location: dashboard_membre.php'); exit; }

// Filtre statut
$filtre_statut = $_GET['statut'] ?? 'actif';
$filtre_type   = $_GET['type']   ?? '';

$where  = ["1=1"];
$params = [];

if ($filtre_statut !== 'tous') { $where[] = "statut = ?"; $params[] = $filtre_statut; }
if (!empty($filtre_type))      { $where[] = "type_membre = ?"; $params[] = $filtre_type; }

$stmt = $pdo->prepare("SELECT id, nom, prenom, email, telephone, type_membre, statut, solde_compte, numero_licence, created_at
    FROM membres WHERE " . implode(' AND ', $where) . " ORDER BY nom, prenom");
$stmt->execute($params);
$membres = $stmt->fetchAll();

include 'header.php';
?>

<div class="page-title">Membres</div>
<div class="page-sub">Liste des membres de l'Aéroclub</div>

<!-- Filtres -->
<form method="GET" class="form-inline" style="margin-bottom:24px">
  <div>
    <label>Statut</label>
    <select name="statut">
      <option value="actif" <?= $filtre_statut === 'actif' ? 'selected' : '' ?>>Actifs</option>
      <option value="inactif" <?= $filtre_statut === 'inactif' ? 'selected' : '' ?>>Inactifs</option>
      <option value="tous" <?= $filtre_statut === 'tous' ? 'selected' : '' ?>>Tous</option>
    </select>
  </div>
  <div>
    <label>Type</label>
    <select name="type">
      <option value="">Tous les types</option>
      <option value="pilote"      <?= $filtre_type === 'pilote'      ? 'selected' : '' ?>>Pilote</option>
      <option value="eleve"       <?= $filtre_type === 'eleve'       ? 'selected' : '' ?>>Élève</option>
      <option value="instructeur" <?= $filtre_type === 'instructeur' ? 'selected' : '' ?>>Instructeur</option>
      <option value="admin"       <?= $filtre_type === 'admin'       ? 'selected' : '' ?>>Admin</option>
    </select>
  </div>
  <div style="display:flex;gap:8px;align-self:flex-end">
    <button type="submit" class="btn-filter">Filtrer</button>
    <a href="membres.php" class="btn-reset">Reset</a>
  </div>
</form>

<!-- Stats rapides -->
<div class="stats-grid" style="margin-bottom:24px">
  <?php
  $nb_actifs      = $pdo->query("SELECT COUNT(*) FROM membres WHERE statut='actif'")->fetchColumn();
  $nb_pilotes     = $pdo->query("SELECT COUNT(*) FROM membres WHERE type_membre='pilote' AND statut='actif'")->fetchColumn();
  $nb_eleves      = $pdo->query("SELECT COUNT(*) FROM membres WHERE type_membre='eleve' AND statut='actif'")->fetchColumn();
  $nb_instructeurs= $pdo->query("SELECT COUNT(*) FROM membres WHERE type_membre='instructeur' AND statut='actif'")->fetchColumn();
  ?>
  <div class="card stat-card"><div class="stat-label">Membres actifs</div><div class="stat-value stat-acc"><?= $nb_actifs ?></div></div>
  <div class="card stat-card"><div class="stat-label">Pilotes</div><div class="stat-value"><?= $nb_pilotes ?></div></div>
  <div class="card stat-card"><div class="stat-label">Élèves</div><div class="stat-value"><?= $nb_eleves ?></div></div>
  <div class="card stat-card"><div class="stat-label">Instructeurs</div><div class="stat-value"><?= $nb_instructeurs ?></div></div>
</div>

<!-- Tableau -->
<div class="table-wrap">
  <div class="table-toolbar">
    <span class="table-toolbar-title">Liste des membres</span>
    <span class="badge"><?= count($membres) ?> résultat(s)</span>
  </div>
  <table>
    <thead>
      <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Type</th>
        <th>Licence</th>
        <th>Solde</th>
        <th>Statut</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($membres)): ?>
        <tr><td colspan="7" style="text-align:center;color:var(--muted)">Aucun membre trouvé</td></tr>
      <?php else: foreach ($membres as $m): ?>
      <tr>
        <td><strong style="color:var(--white)"><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></strong></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['telephone'] ?? '—') ?></td>
        <td><span class="badge"><?= ucfirst($m['type_membre']) ?></span></td>
        <td><?= htmlspecialchars($m['numero_licence'] ?? '—') ?></td>
        <td class="<?= $m['solde_compte'] >= 0 ? 'amount-pos' : 'amount-neg' ?>"><?= number_format($m['solde_compte'], 2, ',', ' ') ?> €</td>
        <td><span class="badge <?= $m['statut'] === 'actif' ? 'badge-success' : 'badge-muted' ?>"><?= $m['statut'] ?></span></td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
