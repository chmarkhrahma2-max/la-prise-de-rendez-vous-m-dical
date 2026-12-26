<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";
exigerConnexion();
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: mes-rendez-vous.php"); exit; }
verifierCsrf();
$requete = $pdo->prepare("UPDATE rendez_vous SET statut = 'annule' WHERE id = ? AND patient_id = ? AND date_rdv >= CURDATE() AND statut <> 'annule'");
$requete->execute([(int)($_POST["id"] ?? 0), utilisateurConnecte()["id"]]);
flash($requete->rowCount() ? "success" : "danger", $requete->rowCount() ? "Rendez-vous annulé." : "Impossible d'annuler ce rendez-vous.");
header("Location: mes-rendez-vous.php");
exit;
