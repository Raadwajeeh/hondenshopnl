<?php
// Gedeelde functies voor sessies, admin-toegang en CSRF-beveiliging.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Stuurt bezoekers zonder adminrechten naar de loginpagina. */
function require_admin(): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
        header("Location: ../pages/login.php");
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verborgen formulierveld met het CSRF-token. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/** Stopt het verzoek als het CSRF-token ontbreekt of niet klopt. */
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Ongeldig verzoek. Ga terug en probeer het opnieuw.');
    }
}
