<?php
declare(strict_types=1);

/**
 * Configurazione PDO centralizzata e funzioni di sicurezza condivise.
 * Progetto Filo Rosso "Catalogo & Ordini" — Corso PHP 8+ (Classe 5a ITIS).
 */

const DB_HOST = '127.0.0.1';
const DB_NAME = 'catalogo_ordini';
const DB_USER = 'root';
const DB_PASS = ''; // In XAMPP di default la password di root è vuota

/**
 * Restituisce una connessione PDO pronta con eccezioni attive e prepared statements nativi.
 */
function getConnessionePdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $opzioni = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opzioni);
    return $pdo;
}

/**
 * Esegue l'escape HTML sicuro contro attacchi Cross-Site Scripting (XSS).
 */
function e(string|int|float|null $valore): string
{
    return htmlspecialchars((string) ($valore ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Avvia la sessione con parametri cookie sicuri (HttpOnly, SameSite=Lax).
 */
function avviaSessioneSicura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $usaHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $usaHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Genera (o restituisce) il token anti-CSRF salvato in sessione.
 */
function getTokenCsrf(): string
{
    avviaSessioneSicura();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica in tempo costante il token anti-CSRF ricevuto via POST.
 */
function verificaTokenCsrf(?string $tokenRicevuto): bool
{
    avviaSessioneSicura();
    $tokenAtteso = $_SESSION['csrf_token'] ?? '';
    return $tokenAtteso !== ''
        && $tokenRicevuto !== null
        && hash_equals($tokenAtteso, $tokenRicevuto);
}

/**
 * Impone l'autenticazione e (opzionalmente) un ruolo RBAC specifico.
 */
function richiediAccesso(?string $ruoloRichiesto = null): void
{
    avviaSessioneSicura();
    if (!isset($_SESSION['id_cliente'])) {
        header('Location: login.php');
        exit;
    }
    if ($ruoloRichiesto !== null && ($_SESSION['ruolo'] ?? '') !== $ruoloRichiesto) {
        http_response_code(403);
        exit('Accesso negato: privilegi insufficienti.');
    }
}
