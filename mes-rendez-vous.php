<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";
exigerConnexion();
$requete = $pdo->prepare("SELECT r.*, m.nom AS medecin, m.specialite, m.ville FROM rendez_vous r JOIN medecins m ON r.medecin_id = m.id WHERE r.patient_id = ? ORDER BY r.date_rdv DESC, r.heure_rdv DESC");
$requete->execute([utilisateurConnecte()["id"]]);
$rendezVous = $requete->fetchAll();
$titrePage = "Mes rendez-vous";
require __DIR__ . "/includes/header.php";
?>
<section class="page-heading"><span class="eyebrow">MON ESPACE PATIENT</span><h1>Mes rendez-vous</h1><p>Retrouvez ici vos consultations et leur état.</p></section>
<div class="table-card">
<?php if ($rendezVous): ?><div class="table-responsive"><table><thead><tr><th>Médecin</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rendezVous as $rdv): ?><tr><td><strong><?= e($rdv["medecin"]) ?></strong><small><?= e($rdv["specialite"]) ?></small></td><td><?= formatDate($rdv["date_rdv"]) ?></td><td><?= e(substr($rdv["heure_rdv"],0,5)) ?></td><td><?= e($rdv["motif"] ?: "—") ?></td><td><span class="badge badge-<?= e($rdv["statut"]) ?>"><?= e(ucfirst($rdv["statut"])) ?></span></td><td><?php if ($rdv["statut"] !== "annule" && $rdv["date_rdv"] >= date("Y-m-d")): ?><form method="post" action="annuler-rendez-vous.php" onsubmit="return confirm('Annuler ce rendez-vous ?')"><?= champCsrf() ?><input type="hidden" name="id" value="<?= (int)$rdv["id"] ?>"><button class="link-button danger-text" type="submit">Annuler</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php else: ?><div class="empty-state"><div class="step-icon">▦</div><h3>Pas encore de rendez-vous</h3><p>Choisissez un médecin pour planifier votre première consultation.</p><a class="btn" href="medecins.php">Voir les médecins</a></div><?php endif; ?>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
