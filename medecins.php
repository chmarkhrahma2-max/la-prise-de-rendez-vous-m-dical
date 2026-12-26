<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";

$recherche = champ("recherche");
$specialite = champ("specialite");
$sql = "SELECT * FROM medecins WHERE actif = 1";
$parametres = [];
if ($recherche !== "") {
    $sql .= " AND (nom LIKE ? OR specialite LIKE ? OR ville LIKE ?)";
    $mot = "%" . $recherche . "%";
    $parametres = [$mot, $mot, $mot];
}
if ($specialite !== "") {
    $sql .= " AND specialite = ?";
    $parametres[] = $specialite;
}
$sql .= " ORDER BY nom";
$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$medecins = $requete->fetchAll();
$specialites = $pdo->query("SELECT DISTINCT specialite FROM medecins WHERE actif = 1 ORDER BY specialite")->fetchAll(PDO::FETCH_COLUMN);
$titrePage = "Nos médecins";
require __DIR__ . "/includes/header.php";
?>
<section class="page-heading"><span class="eyebrow">NOTRE ÉQUIPE MÉDICALE</span><h1>Trouvez le bon spécialiste.</h1><p>Découvrez les médecins et choisissez le créneau qui vous convient.</p></section>
<form method="get" class="search-bar">
    <input type="search" name="recherche" placeholder="Nom, spécialité ou ville..." value="<?= e($recherche) ?>">
    <select name="specialite"><option value="">Toutes les spécialités</option><?php foreach ($specialites as $s): ?><option value="<?= e($s) ?>" <?= $specialite === $s ? "selected" : "" ?>><?= e($s) ?></option><?php endforeach; ?></select>
    <button class="btn" type="submit">Rechercher</button>
</form>
<div class="results-line"><strong><?= count($medecins) ?> médecin(s)</strong><span>Des professionnels à votre écoute</span></div>
<div class="doctor-grid">
<?php foreach ($medecins as $medecin): ?>
    <article class="doctor-card">
        <div class="doctor-avatar"><?= e(strtoupper(substr($medecin["nom"], 0, 1))) ?></div>
        <div class="doctor-info"><span class="specialty"><?= e($medecin["specialite"]) ?></span><h3><?= e($medecin["nom"]) ?></h3><p>⌖ <?= e($medecin["ville"]) ?></p><p><?= e($medecin["description"] ?: "Médecin à votre écoute pour votre suivi médical.") ?></p></div>
        <div class="doctor-bottom"><span><?= number_format((float)$medecin["prix"], 0, ",", " ") ?> DH <small>/ consultation</small></span><a class="btn btn-small" href="prendre-rendez-vous.php?id=<?= (int)$medecin["id"] ?>">Prendre RDV →</a></div>
    </article>
<?php endforeach; ?>
</div>
<?php if (!$medecins): ?><div class="empty-state"><h3>Aucun médecin trouvé</h3><p>Essayez une autre recherche ou spécialité.</p><a href="medecins.php" class="text-link">Effacer les filtres</a></div><?php endif; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>
