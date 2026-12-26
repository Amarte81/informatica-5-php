<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
richiediAccesso('admin'); // Controllo RBAC obbligatorio

$pdo = getConnessionePdo();
$esito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificaTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token CSRF non valido.');
    }

    $azione = (string) ($_POST['azione'] ?? '');

    if ($azione === 'crea') {
        $nome = trim((string) ($_POST['nome_prodotto'] ?? ''));
        $prezzo = filter_input(INPUT_POST, 'prezzo_unitario', FILTER_VALIDATE_FLOAT);
        $giacenza = filter_input(INPUT_POST, 'giacenza', FILTER_VALIDATE_INT);
        $idCat = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
        $nomeImmagine = null;

        // Gestione upload immagine opzionale sicura (M4 + M8)
        if (isset($_FILES['immagine']) && $_FILES['immagine']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['immagine']['tmp_name'];
            $dimensione = (int) $_FILES['immagine']['size'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmp);
            $estensioniAmmesse = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

            if ($dimensione <= 2_000_000 && isset($estensioniAmmesse[$mime])) {
                $dirUpload = __DIR__ . '/uploads';
                if (!is_dir($dirUpload)) {
                    mkdir($dirUpload, 0755, true);
                }
                $nomeImmagine = bin2hex(random_bytes(8)) . '.' . $estensioniAmmesse[$mime];
                move_uploaded_file($tmp, $dirUpload . '/' . $nomeImmagine);
            }
        }

        if ($nome !== '' && $prezzo !== false && $prezzo >= 0 && $giacenza !== false && $giacenza >= 0 && $idCat) {
            $stmt = $pdo->prepare(
                'INSERT INTO Prodotti (nome_prodotto, prezzo_unitario, giacenza, immagine, id_categoria)
                 VALUES (:nome, :prezzo, :giacenza, :img, :cat)'
            );
            $stmt->execute([
                ':nome'     => $nome,
                ':prezzo'   => $prezzo,
                ':giacenza' => $giacenza,
                ':img'      => $nomeImmagine,
                ':cat'      => $idCat,
            ]);
            $esito = 'Prodotto inserito con ID #' . $pdo->lastInsertId();
        } else {
            $esito = 'Dati non validi: controlla nome, prezzo e giacenza.';
        }
    } elseif ($azione === 'elimina') {
        $idProd = filter_input(INPUT_POST, 'id_prodotto', FILTER_VALIDATE_INT);
        if ($idProd) {
            $pdo->prepare('DELETE FROM Prodotti WHERE id_prodotto = :id')->execute([':id' => $idProd]);
            $esito = 'Prodotto eliminato.';
        }
    }
}

$categorie = $pdo->query('SELECT id_categoria, nome_categoria FROM Categorie ORDER BY nome_categoria')->fetchAll();
$prodotti = $pdo->query('SELECT id_prodotto, nome_prodotto, prezzo_unitario, giacenza FROM Prodotti ORDER BY id_prodotto DESC')->fetchAll();
$csrf = getTokenCsrf();
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Area Admin — Gestione Prodotti</title>
</head>
<body>
  <h1>Area Admin (RBAC) — CRUD Prodotti e Upload Sicuro</h1>
  <p><a href="index.php">← Torna al catalogo</a></p>
  <?php if ($esito !== ''): ?><p><strong><?= e($esito) ?></strong></p><?php endif; ?>

  <h2>Inserisci nuovo prodotto</h2>
  <form method="post" action="admin_prodotti.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="azione" value="crea">
    <p><label>Nome: <input type="text" name="nome_prodotto" required></label></p>
    <p><label>Prezzo (€): <input type="number" step="0.01" min="0" name="prezzo_unitario" required></label></p>
    <p><label>Giacenza: <input type="number" min="0" name="giacenza" required></label></p>
    <p><label>Categoria:
      <select name="id_categoria">
        <?php foreach ($categorie as $c): ?>
          <option value="<?= (int) $c['id_categoria'] ?>"><?= e($c['nome_categoria']) ?></option>
        <?php endforeach; ?>
      </select>
    </label></p>
    <p><label>Immagine (JPG/PNG/WebP, max 2 MB): <input type="file" name="immagine" accept=".jpg,.jpeg,.png,.webp"></label></p>
    <button type="submit">Salva prodotto</button>
  </form>

  <h2>Elenco prodotti</h2>
  <ul>
    <?php foreach ($prodotti as $p): ?>
      <li>
        <?= e($p['nome_prodotto']) ?> — <?= number_format((float) $p['prezzo_unitario'], 2, ',', '.') ?> € (Giacenza: <?= (int) $p['giacenza'] ?>)
        <form method="post" action="admin_prodotti.php" style="display:inline">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="azione" value="elimina">
          <input type="hidden" name="id_prodotto" value="<?= (int) $p['id_prodotto'] ?>">
          <button type="submit">Elimina</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
