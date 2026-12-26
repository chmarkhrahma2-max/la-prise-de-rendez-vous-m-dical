<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";

if (utilisateurConnecte()) {
    header("Location: index.php");
    exit;
}
$erreurs = [];
$nom = $email = $telephone = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $nom = champ("nom");
    $email = strtolower(champ("email"));
    $telephone = champ("telephone");
    $motDePasse = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if (strlen($nom) < 2) $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Adresse email invalide.";
    if (strlen($motDePasse) < 8) $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    if ($motDePasse !== $confirmation) $erreurs[] = "Les mots de passe ne correspondent pas.";

    $verifier = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $verifier->execute([$email]);
    if ($verifier->fetch()) $erreurs[] = "Cette adresse email est déjà utilisée.";

    if (!$erreurs) {
        $requete = $pdo->prepare("INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, 'patient')");
        $requete->execute([$nom, $email, $telephone, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        connecter(["id" => $pdo->lastInsertId(), "nom" => $nom, "email" => $email, "role" => "patient"]);
        flash("success", "Votre compte a été créé. Bienvenue !");
        header("Location: medecins.php");
        exit;
    }
}
$titrePage = "Inscription";
require __DIR__ . "/includes/header.php";
?>
<div class="form-page"><div class="form-intro"><span class="eyebrow">BIENVENUE</span><h1>Créez votre espace patient</h1><p>Inscrivez-vous pour prendre et suivre vos rendez-vous médicaux.</p></div>
<form method="post" class="form-card">
    <?= champCsrf() ?>
    <h2>Créer un compte</h2>
    <?php foreach ($erreurs as $erreur): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endforeach; ?>
    <label>Nom complet<input type="text" name="nom" value="<?= e($nom) ?>" required></label>
    <label>Adresse email<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Téléphone <span class="optional">(facultatif)</span><input type="tel" name="telephone" value="<?= e($telephone) ?>"></label>
    <label>Mot de passe<input type="password" name="mot_de_passe" minlength="8" required></label>
    <label>Confirmer le mot de passe<input type="password" name="confirmation" minlength="8" required></label>
    <button class="btn btn-full" type="submit">Créer mon compte</button>
    <p class="form-bottom">Vous avez déjà un compte ? <a href="connexion.php">Connectez-vous</a></p>
</form></div>
<?php require __DIR__ . "/includes/footer.php"; ?>
