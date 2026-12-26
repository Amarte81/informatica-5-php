<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
richiediAccesso(); // Qualsiasi cliente autenticato

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verificaTokenCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Richiesta non valida.');
}

$idProdotto = filter_input(INPUT_POST, 'id_prodotto', FILTER_VALIDATE_INT);
$quantita = filter_input(INPUT_POST, 'quantita', FILTER_VALIDATE_INT);

if (!$idProdotto || !$quantita || $quantita <= 0) {
    http_response_code(422);
    exit('Dati ordine non validi.');
}

$pdo = getConnessionePdo();

try {
    // Transazione ACID: o tutte le query riescono, o nessuna modifica viene salvata
    $pdo->beginTransaction();

    // 1. Legge prezzo e blocca la riga con FOR UPDATE per evitare race condition
    $stmtProd = $pdo->prepare(
        'SELECT nome_prodotto, prezzo_unitario, giacenza
         FROM Prodotti
         WHERE id_prodotto = :id
         FOR UPDATE'
    );
    $stmtProd->execute([':id' => $idProdotto]);
    $prodotto = $stmtProd->fetch();

    if (!$prodotto || (int) $prodotto['giacenza'] < $quantita) {
        throw new RuntimeException('Giacenza insufficiente per completare l\'ordine.');
    }

    $totale = round((float) $prodotto['prezzo_unitario'] * $quantita, 2);

    // 2. Inserisce testata Ordini
    $stmtOrd = $pdo->prepare(
        'INSERT INTO Ordini (id_cliente, stato, totale) VALUES (:cliente, :stato, :totale)'
    );
    $stmtOrd->execute([
        ':cliente' => (int) $_SESSION['id_cliente'],
        ':stato'   => 'confermato',
        ':totale'  => $totale,
    ]);
    $idOrdine = (int) $pdo->lastInsertId();

    // 3. Inserisce riga di dettaglio
    $stmtDet = $pdo->prepare(
        'INSERT INTO Dettagli_Ordine (id_ordine, id_prodotto, quantita, prezzo_applicato)
         VALUES (:ordine, :prodotto, :qta, :prezzo)'
    );
    $stmtDet->execute([
        ':ordine'   => $idOrdine,
        ':prodotto' => $idProdotto,
        ':qta'      => $quantita,
        ':prezzo'   => (float) $prodotto['prezzo_unitario'],
    ]);

    // 4. Scala la giacenza
    $stmtStock = $pdo->prepare(
        'UPDATE Prodotti SET giacenza = giacenza - :qta WHERE id_prodotto = :id'
    );
    $stmtStock->execute([':qta' => $quantita, ':id' => $idProdotto]);

    $pdo->commit();
    echo 'Ordine #' . e($idOrdine) . ' confermato per ' . e($prodotto['nome_prodotto'])
        . ' — Totale: ' . number_format($totale, 2, ',', '.') . ' €. <a href="index.php">Torna al catalogo</a>';
} catch (Throwable $errore) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(409);
    echo 'Ordine annullato: ' . e($errore->getMessage()) . ' <a href="index.php">Torna al catalogo</a>';
}
