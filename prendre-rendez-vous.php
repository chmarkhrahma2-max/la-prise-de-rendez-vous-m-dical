<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";
exigerConnexion();
if (estAdmin()) { header("Location: admin.php"); exit; }

$idMedecin = (int) ($_GET["id"] ?? $_POST["medecin_id"] ?? 0);
$requete = $pdo->prepare("SELECT * FROM medecins WHERE id = ? AND actif = 1");
$requete->execute([$idMedecin]);
$medecin = $requete->fetch();
if (!$medecin) { http_response_code(404); exit("Médecin introuvable."); }

$erreur = "";
$date = champ("date_rdv");
$heure = champ("heure_rdv");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    if (!$date || $date < date("Y-m-d")) {
        $erreur = "Choisissez une date valide à partir d'aujourd'hui.";
    } elseif (!$heure || !preg_match('/^(09|10|11|12|14|15|16|17):00$/', $heure)) {
        $erreur = "Choisissez un horaire proposé.";
    } else {
        $verifier = $pdo->prepare("SELECT id FROM rendez_vous WHERE medecin_id = ? AND date_rdv = ? AND heure_rdv = ? AND statut <> 'annule'");
        $verifier->execute([$idMedecin, $date, $heure]);
        if ($verifier->fetch()) {
            $erreur = "Ce créneau vient d'être réservé. Choisissez un autre horaire.";
        } else {
            $ajouter = $pdo->prepare("INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, heure_rdv, motif) VALUES (?, ?, ?, ?, ?)");
            $ajouter->execute([utilisateurConnecte()["id"], $idMedecin, $date, $heure, champ("motif")]);
            flash("success", "Votre demande de rendez-vous a été enregistrée.");
            header("Location: mes-rendez-vous.php");
            exit;
        }
    }
}
$titrePage = "Prendre rendez-vous";
require __DIR__ . "/includes/header.php";
?>
<div class="booking-layout">
    <div class="booking-doctor"><span class="eyebrow">PRENDRE RENDEZ-VOUS</span><div class="doctor-avatar large"><?= e(strtoupper(substr($medecin["nom"],0,1))) ?></div><span class="specialty"><?= e($medecin["specialite"]) ?></span><h1><?= e($medecin["nom"]) ?></h1><p>⌖ <?= e($medecin["ville"]) ?></p><div class="price-box"><span>Tarif de consultation</span><strong><?= number_format((float)$medecin["prix"],0,","," ") ?> DH</strong></div></div>
    <form method="post" class="form-card booking-form">
        <?= champCsrf() ?><input type="hidden" name="medecin_id" value="<?= (int)$medecin["id"] ?>">
        <h2>Vos disponibilités</h2><p class="muted">Sélectionnez une date et un horaire.</p>
        <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
        <label>Date souhaitée<input type="date" name="date_rdv" min="<?= date("Y-m-d") ?>" value="<?= e($date) ?>" required></label>
        <label>Horaire<select name="heure_rdv" required><option value="">Choisir un horaire</option><?php foreach (["09:00","10:00","11:00","12:00","14:00","15:00","16:00","17:00"] as $h): ?><option value="<?= $h ?>" <?= $heure === $h ? "selected" : "" ?>><?= $h ?></option><?php endforeach; ?></select></label>
        <label>Motif de consultation <span class="optional">(facultatif)</span><textarea name="motif" rows="4" placeholder="Décrivez brièvement le motif de votre visite..."><?= e(champ("motif")) ?></textarea></label>
        <button class="btn btn-full" type="submit">Confirmer le rendez-vous →</button>
        <p class="hint">Votre rendez-vous sera enregistré dans votre espace patient.</p>
    </form>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
