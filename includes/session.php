<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utilisateurConnecte(): ?array
{
    return $_SESSION["utilisateur"] ?? null;
}

function estAdmin(): bool
{
    return (utilisateurConnecte()["role"] ?? "") === "admin";
}

function connecter(array $utilisateur): void
{
    session_regenerate_id(true);
    $_SESSION["utilisateur"] = [
        "id" => (int) $utilisateur["id"],
        "nom" => $utilisateur["nom"],
        "email" => $utilisateur["email"],
        "role" => $utilisateur["role"]
    ];
}

function deconnecter(): void
{
    $_SESSION = [];
    session_destroy();
}

function exigerConnexion(): void
{
    if (utilisateurConnecte() === null) {
        flash("danger", "Connectez-vous pour continuer.");
        header("Location: connexion.php");
        exit;
    }
}

function exigerAdmin(): void
{
    exigerConnexion();
    if (!estAdmin()) {
        http_response_code(403);
        exit("Accès réservé à l'administrateur.");
    }
}

function flash(string $type, string $message): void
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function lireFlash(): ?array
{
    $message = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $message;
}

function jetonCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(jetonCsrf(), ENT_QUOTES, "UTF-8") . '">';
}

function verifierCsrf(): void
{
    $jeton = $_POST["csrf"] ?? "";
    if (!is_string($jeton) || !hash_equals(jetonCsrf(), $jeton)) {
        http_response_code(403);
        exit("Requête invalide. Rechargez la page.");
    }
}
