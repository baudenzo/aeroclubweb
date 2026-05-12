<?php
session_start();
require_once 'connexiondb.php';
$page_title = 'Gestion des comptes';

if (!isset($_SESSION['id_membre'])) { header('Location: index.php?erreur=session_expiree'); exit; }
if (!in_array($_SESSION['droits'], ['administrateur', 'consulteur'])) { header('Location: dashboard_membre.php'); exit; }

// Actions verrouiller / déverrouiller
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id_membre'] ?? 0);

    if ($id > 0) {
        if ($action === 'deverrouiller') {
            $stmt = $pdo->prepare("UPDATE membres SET etat = 'deverrouille', compteur = 0, heure_blocage = NULL WHERE id = ?");
            $stmt->execute([$id]);
            $msg_succes = "Compte déverrouillé avec succès.";
        } elseif ($action === 'verrouiller') {
            $stmt = $pdo->prepare("UPDATE membres SET etat = 'verrouille' WHERE id = ?");
            $stmt->execute([$id]);
            $msg_succes = "Compte verrouillé avec succès.";
        }
    }
}

// Récupérer tous les membres avec leur état (sauf admins)
$membres = $pdo->query("
    SELECT id, nom, prenom, email, type_membre, compteur, etat, heure_blocage
    FROM membres
    WHERE statut = 'actif' AND droits_utilisateurs = 'utilisateur'
    AND (etat = 'verrouille' OR compteur >= 3)
    ORDER BY etat DESC, nom, prenom
")->fetchAll();

include 'header.php';
?>

<div class="page-title">Gestion des comptes</div>
<div class="page-sub">Verrouillage et déverrouillage des accès membres</div>

<?php if (isset($msg_succes)): ?>
    <div style="background:rgba(76,175,130,.12);border:1px solid rgba(76,175,130,.3);border-radius:10px;padding:14px 20px;margin-bottom:20px;color:var(--success);font-size:13px;">
        ✅ <?= htmlspecialchars($msg_succes) ?>
    </div>
<?php endif; ?>

<!-- Stats rapides -->
<div class="stats-grid" style="margin-bottom:24px">
    <?php
    $nb_ok          = count(array_filter($membres, fn($m) => $m['etat'] === 'deverrouille' && $m['compteur'] === 0));
    $nb_bloques_tmp = count(array_filter($membres, fn($m) => $m['etat'] === 'deverrouille' && $m['compteur'] >= 3));
    $nb_verrouilles = count(array_filter($membres, fn($m) => $m['etat'] === 'verrouille'));
    ?>
    <div class="card stat-card">
        <div class="stat-label">Comptes actifs</div>
        <div class="stat-value stat-pos"><?= $nb_ok ?></div>
        <div class="stat-unit">sans incident</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Blocages temporaires</div>
        <div class="stat-value stat-acc"><?= $nb_bloques_tmp ?></div>
        <div class="stat-unit">en attente</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Comptes verrouillés</div>
        <div class="stat-value stat-neg"><?= $nb_verrouilles ?></div>
        <div class="stat-unit">action requise</div>
    </div>
</div>

<!-- Tableau des membres -->
<div class="table-wrap">
    <div class="table-toolbar">
        <span class="table-toolbar-title">État des comptes membres</span>
        <span class="badge"><?= count($membres) ?> membre(s)</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Membre</th>
                <th>Email</th>
                <th>Type</th>
                <th>Tentatives</th>
                <th>État</th>
                <th>Blocage depuis</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($membres)): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--muted)">Aucun membre trouvé</td></tr>
            <?php else: foreach ($membres as $m):

                // Calcul état affiché
                $est_verrouille    = $m['etat'] === 'verrouille';
                $est_bloque_tmp    = !$est_verrouille && $m['compteur'] >= 3 && $m['heure_blocage'] !== null;
                $encore_bloque     = false;

                if ($est_bloque_tmp) {
                    $heure_deblocage = (new DateTime($m['heure_blocage']))->modify('+5 minutes');
                    $encore_bloque   = new DateTime() < $heure_deblocage;
                }
            ?>
            <tr>
                <td><strong style="color:var(--white)"><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></strong></td>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td><?= ucfirst($m['type_membre']) ?></td>
                <td>
                    <span style="font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;color:<?= $m['compteur'] >= 3 ? 'var(--danger)' : ($m['compteur'] > 0 ? 'var(--accent)' : 'var(--success)') ?>">
                        <?= $m['compteur'] ?> / 6
                    </span>
                </td>
                <td>
                    <?php if ($est_verrouille): ?>
                        <span class="badge badge-danger">Verrouillé</span>
                    <?php elseif ($encore_bloque): ?>
                        <span class="badge" style="background:rgba(240,165,0,.12);border-color:rgba(240,165,0,.3);color:var(--accent)">Bloqué 5 min</span>
                    <?php else: ?>
                        <span class="badge badge-success">Actif</span>
                    <?php endif; ?>
                </td>
                <td style="font-size:12px;color:var(--muted)">
                    <?= $m['heure_blocage'] ? date('d/m/Y H:i', strtotime($m['heure_blocage'])) : '—' ?>
                </td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="id_membre" value="<?= $m['id'] ?>">
                        <?php if ($est_verrouille): ?>
                            <input type="hidden" name="action" value="deverrouiller">
                            <button type="submit" class="btn-filter" style="font-size:11px;padding:6px 14px;">Déverrouiller</button>
                        <?php else: ?>
                            <input type="hidden" name="action" value="verrouiller">
                            <button type="submit" class="btn-reset" style="font-size:11px;padding:6px 14px;border-color:var(--danger);color:var(--danger);"
                                onclick="return confirm('Verrouiller le compte de <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?> ?')">
                                Verrouiller
                            </button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
