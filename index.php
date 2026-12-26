<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/fonctions.php";

$titrePage = "Accueil";
$nombreMedecins = (int) $pdo->query("SELECT COUNT(*) FROM medecins WHERE actif = 1")->fetchColumn();
require __DIR__ . "/includes/header.php";
?>
<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">VOTRE SANTÉ, NOTRE PRIORITÉ</span>
        <h1>Prenez soin de vous,<br><em>sans attendre.</em></h1>
        <p>Trouvez un médecin, choisissez un créneau disponible et confirmez votre rendez-vous en quelques clics.</p>
        <div class="hero-actions">
            <a class="btn" href="medecins.php">Trouver un médecin <span>→</span></a>
            <a class="text-link" href="inscription.php">Créer un compte</a>
        </div>
        <div class="hero-note"><span class="status-dot"></span> <?= $nombreMedecins ?> médecin(s) disponible(s) dans notre annuaire</div>
    </div>
    <div class="hero-visual">
        <div class="visual-card">
            <div class="visual-top"><span class="mini-cross">+</span><span>Votre santé en confiance</span><span class="online">● En ligne</span></div>
            <div class="visual-symbol">✚</div>
            <h3>Un rendez-vous<br>en toute simplicité.</h3>
            <p>Le bon spécialiste, au bon moment.</p>
            <div class="visual-bottom"><span>✓ Prise de rendez-vous</span><span>✓ Suivi facile</span></div>
        </div>
        <div class="floating-pill">♡ Prenez soin de vous</div>
    </div>
</section>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">COMMENT ÇA MARCHE ?</span><h2>Votre rendez-vous en 3 étapes</h2></div><p>Tout ce dont vous avez besoin pour organiser votre consultation.</p></div>
    <div class="steps">
        <article class="step-card"><span class="step-number">01</span><div class="step-icon">⌕</div><h3>Choisissez un médecin</h3><p>Parcourez les profils et trouvez le spécialiste qui correspond à votre besoin.</p></article>
        <article class="step-card"><span class="step-number">02</span><div class="step-icon">▦</div><h3>Sélectionnez un créneau</h3><p>Consultez les disponibilités et choisissez la date qui vous convient.</p></article>
        <article class="step-card"><span class="step-number">03</span><div class="step-icon">✓</div><h3>Confirmez le rendez-vous</h3><p>Retrouvez toutes les informations de votre rendez-vous dans votre espace.</p></article>
    </div>
</section>
<section class="cta-band"><div><span class="eyebrow">BESOIN D'UNE CONSULTATION ?</span><h2>Votre prochain rendez-vous commence ici.</h2></div><a class="btn btn-light" href="medecins.php">Voir les médecins →</a></section>
<?php require __DIR__ . "/includes/footer.php"; ?>
