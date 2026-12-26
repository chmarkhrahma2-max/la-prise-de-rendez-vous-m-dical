<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";
exigerAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $action = champ("action");
    if ($action === "statut") {
        $statut = champ("statut");
        if (in_array($statut, ["confirme", "annule", "termine"], true)) {
            $maj = $pdo->prepare("UPDATE rendez_vous SET statut = ? WHERE id = ?");
            $maj->execute([$statut, (int)($_POST["id"] ?? 0)]);
            flash("success", "Statut du rendez-vous mis à jour.");
        }
    } elseif ($action === "ajouter_medecin") {
        $nom = champ("nom"); $specialite = champ("specialite"); $ville = champ("ville");
        $prix = (float)($_POST["prix"] ?? 0);
        if ($nom !== "" && $specialite !== "" && $ville !== "" && $prix > 0) {
            $ajout = $pdo->prepare("INSERT INTO medecins (nom, specialite, ville, prix, description) VALUES (?, ?, ?, ?, ?)");
            $ajout->execute([$nom, $specialite, $ville, $prix, champ("description")]);
            flash("success", "Médecin ajouté.");
        } else {
            flash("danger", "Veuillez remplir les champs obligatoires.");
        }
    } elseif ($action === "desactiver_medecin") {
        $maj = $pdo->prepare("UPDATE medecins SET actif = 0 WHERE id = ?");
        $maj->execute([(int)($_POST["id"] ?? 0)]);
        flash("success", "Médecin retiré de la liste.");
    }
    header("Location: admin.php");
    exit;
}
$rendezVous = $pdo->query("SELECT r.*, u.nom AS patient, m.nom AS medecin, m.specialite FROM rendez_vous r JOIN utilisateurs u ON r.patient_id = u.id JOIN medecins m ON r.medecin_id = m.id ORDER BY r.date_rdv DESC, r.heure_rdv DESC")->fetchAll();
$medecins = $pdo->query("SELECT * FROM medecins ORDER BY actif DESC, nom")->fetchAll();
$nbPatients = (int)$pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role='patient'")->fetchColumn();
$titrePage = "Administration";
require __DIR__ . "/includes/header.php";
?>
<section class="page-heading"><span class="eyebrow">TABLEAU DE BORD</span><h1>Administration</h1><p>Gérez les médecins et suivez les rendez-vous des patients.</p></section>
<div class="stats-grid"><div class="stat-card"><span>Patients inscrits</span><strong><?= $nbPatients ?></strong></div><div class="stat-card"><span>Rendez-vous</span><strong><?= count($rendezVous) ?></strong></div><div class="stat-card"><span>Médecins référencés</span><strong><?= count(array_filter($medecins, fn($m) => (int)$m["actif"] === 1)) ?></strong></div></div>
<section class="admin-section"><div class="section-heading"><div><span class="eyebrow">SUIVI</span><h2>Tous les rendez-vous</h2></div></div>
<div class="table-card table-responsive"><table><thead><tr><th>Patient</th><th>Médecin</th><th>Date / heure</th><th>Motif</th><th>Statut</th><th>Modifier</th></tr></thead><tbody>
<?php foreach ($rendezVous as $r): ?><tr><td><?= e($r["patient"]) ?></td><td><?= e($r["medecin"]) ?><small><?= e($r["specialite"]) ?></small></td><td><?= formatDate($r["date_rdv"]) ?> · <?= e(substr($r["heure_rdv"],0,5)) ?></td><td><?= e($r["motif"] ?: "—") ?></td><td><span class="badge badge-<?= e($r["statut"]) ?>"><?= e(ucfirst($r["statut"])) ?></span></td><td><form method="post" class="inline-form"><?= champCsrf() ?><input type="hidden" name="action" value="statut"><input type="hidden" name="id" value="<?= (int)$r["id"] ?>"><select name="statut"><option value="confirme" <?= $r["statut"]==="confirme"?"selected":"" ?>>Confirmé</option><option value="annule" <?= $r["statut"]==="annule"?"selected":"" ?>>Annulé</option><option value="termine" <?= $r["statut"]==="termine"?"selected":"" ?>>Terminé</option></select><button class="btn btn-small" type="submit">OK</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<section class="admin-section"><div class="section-heading"><div><span class="eyebrow">ANNUAIRE</span><h2>Ajouter un médecin</h2></div></div>
<form method="post" class="form-card admin-form"><?= champCsrf() ?><input type="hidden" name="action" value="ajouter_medecin"><div class="form-grid"><label>Nom complet<input name="nom" required></label><label>Spécialité<input name="specialite" required></label><label>Ville<input name="ville" required></label><label>Prix (DH)<input type="number" name="prix" min="1" step="1" required></label></div><label>Description<textarea name="description" rows="2"></textarea></label><button class="btn" type="submit">Ajouter le médecin</button></form>
<div class="table-card table-responsive"><table><thead><tr><th>Médecin</th><th>Spécialité</th><th>Ville</th><th>Prix</th><th>État</th><th>Action</th></tr></thead><tbody><?php foreach ($medecins as $m): ?><tr><td><?= e($m["nom"]) ?></td><td><?= e($m["specialite"]) ?></td><td><?= e($m["ville"]) ?></td><td><?= e($m["prix"]) ?> DH</td><td><?= $m["actif"] ? "Actif" : "Inactif" ?></td><td><?php if ($m["actif"]): ?><form method="post"><?= champCsrf() ?><input type="hidden" name="action" value="desactiver_medecin"><input type="hidden" name="id" value="<?= (int)$m["id"] ?>"><button class="link-button danger-text" type="submit">Désactiver</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
