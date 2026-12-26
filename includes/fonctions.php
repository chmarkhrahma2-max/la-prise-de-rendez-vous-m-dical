<?php
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, "UTF-8");
}

function champ(string $nom): string
{
    return trim((string) ($_POST[$nom] ?? ""));
}

function formatDate(string $date): string
{
    return date("d/m/Y", strtotime($date));
}
