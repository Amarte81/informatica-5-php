<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
avviaSessioneSicura();

$errori = [];
$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificaTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token CSRF non valido.');
    }

    $nome = trim((string) ($_POST['nome'] ?? ''));
    $cognome = trim((string) ($_POST['cognome'] ?? ''));
    $citta = trim((string) ($_POST['citta'] ?? ''));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');

    if ($nome === '' || $cognome === '' || $citta === '') {
        $errori[] = 'Compila nome, cognome e città.';
    }
    if (!$email) {
        $errori[] = 'Inserisci un indirizzo email valido.';
    }
    if (strlen($password) < 8) {
        $errori[] = 'La password deve contenere almeno 8 caratteri.';
    }

    if ($errori === []) {
        $pdo = getConnessionePdo();
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO Clienti (nome, cognome, email, citta, password_hash, ruolo)
                 VALUES (:nome, :cognome, :email, :citta, :hash, :ruolo)'
            );
            $stmt->execute([
                ':nome'    => $nome,
                ':cognome' => $cognome,
                ':email'   => $email,
                ':citta'   => $citta,
                ':hash'    => $hash,
                ':ruolo'   => 'cliente',
            ]);
            $messaggio = 'Registrazione completata! Ora puoi effettuare il login.';
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errori[] = 'Questa email è già registrata.';
            } else {
                $errori[] = 'Errore tecnico durante il salvataggio.';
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
  <title>Registrazione — Catalogo &amp; Ordini</title>
</head>
<body>
  <h1>Nuovo cliente</h1>
  <?php foreach ($errori as $err): ?>
    <p style="color:#b91c1c"><?= e($err) ?></p>
  <?php endforeach; ?>
  <?php if ($messaggio !== ''): ?>
    <p style="color:#047857"><strong><?= e($messaggio) ?></strong></p>
  <?php endif; ?>

  <form method="post" action="registrazione.php">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <p><label>Nome: <input type="text" name="nome" required></label></p>
    <p><label>Cognome: <input type="text" name="cognome" required></label></p>
    <p><label>Città: <input type="text" name="citta" required></label></p>
    <p><label>Email: <input type="email" name="email" required></label></p>
    <p><label>Password (min. 8 caratteri): <input type="password" name="password" required minlength="8"></label></p>
    <button type="submit">Crea account</button>
  </form>
  <p><a href="login.php">Vai al login</a> · <a href="index.php">Catalogo</a></p>
</body>
</html>
