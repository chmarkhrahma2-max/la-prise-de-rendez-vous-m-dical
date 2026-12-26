<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";

if (utilisateurConnecte()) {
    header("Location: index.php");
    exit;
}
$erreur = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $email = strtolower(champ("email"));
    $motDePasse = $_POST["mot_de_passe"] ?? "";
    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);
    $utilisateur = $requete->fetch();

    if ($utilisateur && password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
        connecter($utilisateur);
        flash("success", "Heureux de vous revoir !");
        header("Location: " . ($utilisateur["role"] === "admin" ? "admin.php" : "medecins.php"));
        exit;
    }
    $erreur = "Email ou mot de passe incorrect.";
}
$titrePage = "Connexion";
require __DIR__ . "/includes/header.php";
?>
<div class="form-page"><div class="form-intro"><span class="eyebrow">VOTRE ESPACE</span><h1>Content de vous revoir.</h1><p>Connectez-vous pour gérer vos rendez-vous médicaux.</p></div>
<form method="post" class="form-card">
    <?= champCsrf() ?><h2>Connexion</h2>
    <?php if ($erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
    <label>Adresse email<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Mot de passe<input type="password" name="mot_de_passe" required></label>
    <button class="btn btn-full" type="submit">Se connecter</button>
    <p class="form-bottom">Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a></p>
    <p class="hint">Compte administrateur de démonstration : admin@medirendezvous.ma / Admin123!</p>
</form></div>
<?php require __DIR__ . "/includes/footer.php"; ?>
