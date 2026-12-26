<?php
$utilisateur = utilisateurConnecte();
$flash = lireFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage ?? NOM_SITE) ?> | <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="logo" href="index.php"><span class="logo-icon">+</span> Medi<span>Rendez-vous</span></a>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="medecins.php">Médecins</a>
            <?php if ($utilisateur && $utilisateur["role"] === "patient"): ?>
                <a href="mes-rendez-vous.php">Mes rendez-vous</a>
            <?php endif; ?>
            <?php if ($utilisateur && $utilisateur["role"] === "admin"): ?>
                <a href="admin.php">Administration</a>
            <?php endif; ?>
        </nav>
        <div class="nav-actions">
            <?php if ($utilisateur): ?>
                <span class="welcome">Bonjour, <?= e($utilisateur["nom"]) ?></span>
                <a class="btn btn-small btn-outline" href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a class="btn btn-small btn-outline" href="connexion.php">Connexion</a>
                <a class="btn btn-small" href="inscription.php">Créer un compte</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="container main">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div>
    <?php endif; ?>
