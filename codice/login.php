<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
avviaSessioneSicura();

$errore = '';
$avvisoOtp = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificaTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Richiesta non valida (token CSRF mancante o scaduto).');
    }

    $pdo = getConnessionePdo();

    // Fase 2 (opzionale): verifica codice OTP 2FA se l'utente è in attesa
    if (isset($_SESSION['attesa_2fa'], $_POST['codice_otp'])) {
        $codiceInserito = trim((string) $_POST['codice_otp']);
        $idAttesa = (int) $_SESSION['attesa_2fa'];

        $stmt = $pdo->prepare(
            'SELECT id_cliente, nome, ruolo, otp_hash, otp_scadenza
             FROM Clienti
             WHERE id_cliente = :id'
        );
        $stmt->execute([':id' => $idAttesa]);
        $utente = $stmt->fetch();

        $valido = $utente
            && !empty($utente['otp_hash'])
            && !empty($utente['otp_scadenza'])
            && strtotime($utente['otp_scadenza']) >= time()
            && password_verify($codiceInserito, $utente['otp_hash']);

        if ($valido) {
            // Invalida subito l'OTP monouso nel DB
            $pdo->prepare('UPDATE Clienti SET otp_hash = NULL, otp_scadenza = NULL WHERE id_cliente = :id')
                ->execute([':id' => $idAttesa]);
            unset($_SESSION['attesa_2fa']);
            session_regenerate_id(true);
            $_SESSION['id_cliente'] = (int) $utente['id_cliente'];
            $_SESSION['nome_utente'] = $utente['nome'];
            $_SESSION['ruolo'] = $utente['ruolo'];
            header('Location: index.php');
            exit;
        }
        $errore = 'Codice OTP non valido o scaduto.';
    } else {
        // Fase 1: verifica email e password
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if (!$email || $password === '') {
            $errore = 'Inserisci un indirizzo email valido e la password.';
        } else {
            $stmt = $pdo->prepare(
                'SELECT id_cliente, nome, password_hash, ruolo, twofa_enabled
                 FROM Clienti
                 WHERE email = :email'
            );
            $stmt->execute([':email' => $email]);
            $utente = $stmt->fetch();

            if ($utente && password_verify($password, $utente['password_hash'])) {
                if ((int) $utente['twofa_enabled'] === 1) {
                    // Genera OTP sicuro a 6 cifre valido 5 minuti
                    $otpChiaro = (string) random_int(100000, 999999);
                    $otpHash = password_hash($otpChiaro, PASSWORD_DEFAULT);
                    $scadenza = date('Y-m-d H:i:s', time() + 300);

                    $pdo->prepare(
                        'UPDATE Clienti SET otp_hash = :hash, otp_scadenza = :scad WHERE id_cliente = :id'
                    )->execute([
                        ':hash' => $otpHash,
                        ':scad' => $scadenza,
                        ':id'   => (int) $utente['id_cliente'],
                    ]);

                    $_SESSION['attesa_2fa'] = (int) $utente['id_cliente'];
                    // Solo in ambiente didattico locale mostriamo l'OTP; in produzione inviarlo via canale separato
                    $avvisoOtp = 'Modalità laboratorio locale — OTP generato: ' . $otpChiaro;
                } else {
                    session_regenerate_id(true);
                    $_SESSION['id_cliente'] = (int) $utente['id_cliente'];
                    $_SESSION['nome_utente'] = $utente['nome'];
                    $_SESSION['ruolo'] = $utente['ruolo'];

                    $pdo->prepare(
                        'INSERT INTO Log_Accessi (id_cliente, azione, indirizzo_ip) VALUES (:id, :azione, :ip)'
                    )->execute([
                        ':id'     => (int) $utente['id_cliente'],
                        ':azione' => 'login_riuscito',
                        ':ip'     => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                    ]);

                    header('Location: index.php');
                    exit;
                }
            } else {
                $errore = 'Credenziali non valide.';
            }
        }
    }
}

$csrf = getTokenCsrf();
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Accesso — Catalogo &amp; Ordini</title>
</head>
<body>
  <h1>Accesso sicuro (Sessioni + RBAC + 2FA)</h1>
  <?php if ($errore !== ''): ?>
    <p style="color:#b91c1c"><strong><?= e($errore) ?></strong></p>
  <?php endif; ?>
  <?php if ($avvisoOtp !== ''): ?>
    <p style="color:#0369a1"><strong><?= e($avvisoOtp) ?></strong></p>
  <?php endif; ?>

  <?php if (isset($_SESSION['attesa_2fa'])): ?>
    <form method="post" action="login.php">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <label>Codice OTP (6 cifre): <input type="text" name="codice_otp" required maxlength="6"></label>
      <button type="submit">Verifica 2FA</button>
    </form>
  <?php else: ?>
    <form method="post" action="login.php">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <p><label>Email: <input type="email" name="email" required></label></p>
      <p><label>Password: <input type="password" name="password" required></label></p>
      <button type="submit">Accedi</button>
    </form>
  <?php endif; ?>
  <p><a href="index.php">Torna al catalogo</a></p>
</body>
</html>
