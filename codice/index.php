<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
avviaSessioneSicura();

$pdo = getConnessionePdo();

// Filtri GET sicuri: ricerca testuale e categoria numerica
$ricerca = trim((string) ($_GET['q'] ?? ''));
$idCategoria = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT) ?: 0;

$categorie = $pdo->query('SELECT id_categoria, nome_categoria FROM Categorie ORDER BY nome_categoria')->fetchAll();

$sql = 'SELECT p.id_prodotto, p.nome_prodotto, p.prezzo_unitario, p.giacenza, c.nome_categoria
        FROM Prodotti p
        INNER JOIN Categorie c ON p.id_categoria = c.id_categoria
        WHERE 1 = 1';
$parametri = [];

if ($ricerca !== '') {
    $sql .= ' AND p.nome_prodotto LIKE :ricerca';
    $parametri[':ricerca'] = '%' . $ricerca . '%';
}
if ($idCategoria > 0) {
    $sql .= ' AND p.id_categoria = :cat';
    $parametri[':cat'] = $idCategoria;
}
$sql .= ' ORDER BY p.nome_prodotto ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($parametri);
$prodotti = $stmt->fetchAll();
$csrf = getTokenCsrf();
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catalogo &amp; Ordini — Laboratorio PHP 8+</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 960px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
    header, nav { display: flex; gap: 1rem; align-items: center; justify-content: space-between; flex-wrap: wrap; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { border: 1px solid #cbd5e1; padding: 0.6rem; text-align: left; }
    th { background: #f1f5f9; }
    .filtro { display: flex; gap: 0.5rem; margin: 1rem 0; flex-wrap: wrap; }
    .badge { padding: 0.2rem 0.5rem; border-radius: 4px; background: #e0f2fe; color: #0369a1; font-size: 0.85rem; }
  </style>
</head>
<body>
  <header>
    <h1>Catalogo &amp; Ordini (PHP 8+ / PDO)</h1>
    <nav>
      <?php if (isset($_SESSION['id_cliente'])): ?>
        <span class="badge"><?= e($_SESSION['nome_utente'] ?? 'Utente') ?> (<?= e($_SESSION['ruolo'] ?? 'cliente') ?>)</span>
        <?php if (($_SESSION['ruolo'] ?? '') === 'admin'): ?>
          <a href="admin_prodotti.php">Gestione Admin</a>
        <?php endif; ?>
        <a href="logout.php">Esci</a>
      <?php else: ?>
        <a href="login.php">Accedi</a>
        <a href="registrazione.php">Registrati</a>
      <?php endif; ?>
    </nav>
  </header>

  <form class="filtro" method="get" action="index.php">
    <input type="text" name="q" value="<?= e($ricerca) ?>" placeholder="Cerca prodotto...">
    <select name="cat">
      <option value="0">Tutte le categorie</option>
      <?php foreach ($categorie as $cat): ?>
        <option value="<?= (int) $cat['id_categoria'] ?>" <?= $idCategoria === (int) $cat['id_categoria'] ? 'selected' : '' ?>>
          <?= e($cat['nome_categoria']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filtra</button>
    <button type="button" id="btnFetch">Aggiorna via API JSON (fetch)</button>
  </form>

  <table>
    <thead>
      <tr><th>Prodotto</th><th>Categoria</th><th>Prezzo</th><th>Giacenza</th><th>Ordina</th></tr>
    </thead>
    <tbody id="tabella-prodotti">
      <?php if ($prodotti === []): ?>
        <tr><td colspan="5">Nessun prodotto trovato con i criteri scelti.</td></tr>
      <?php else: ?>
        <?php foreach ($prodotti as $p): ?>
          <tr>
            <td><?= e($p['nome_prodotto']) ?></td>
            <td><?= e($p['nome_categoria']) ?></td>
            <td><?= number_format((float) $p['prezzo_unitario'], 2, ',', '.') ?> €</td>
            <td><?= (int) $p['giacenza'] ?></td>
            <td>
              <?php if (isset($_SESSION['id_cliente']) && (int) $p['giacenza'] > 0): ?>
                <form method="post" action="ordine_nuovo.php" style="display:inline">
                  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                  <input type="hidden" name="id_prodotto" value="<?= (int) $p['id_prodotto'] ?>">
                  <input type="number" name="quantita" value="1" min="1" max="<?= (int) $p['giacenza'] ?>" style="width:4rem">
                  <button type="submit">Acquista</button>
                </form>
              <?php elseif (!isset($_SESSION['id_cliente'])): ?>
                <a href="login.php">Accedi per ordinare</a>
              <?php else: ?>
                Esaurito
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <script>
    // Esempio di chiamata asincrona (M9) verso api_prodotti.php
    document.getElementById('btnFetch').addEventListener('click', async () => {
      const resp = await fetch('api_prodotti.php');
      const payload = await resp.json();
      alert('API JSON attiva: ' + payload.totale + ' prodotti ricevuti dal server.');
    });
  </script>
</body>
</html>
