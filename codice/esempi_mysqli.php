<?php
declare(strict_types=1);

/**
 * Confronto didattico MySQLi (Stile Procedurale vs Stile Orientato agli Oggetti).
 * Allineato al Manuale Tecnico di Informatica — Riferimenti 2026 (Sezione 4.4).
 *
 * Nota: nei nuovi progetti multi-DBMS si preferisce PDO (vedi config/db.php),
 * ma all'Esame di Stato occorre saper leggere e scrivere anche MySQLi con Prepared Statements.
 */

require_once __DIR__ . '/config/db.php';

/**
 * Esempio 1 — MySQLi Procedurale con Prepared Statement (SELECT per città).
 *
 * @return array<int, array<string, mixed>>
 */
function cercaClientiMysqliProcedurale(string $citta): array
{
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        throw new RuntimeException('Errore connessione MySQLi: ' . mysqli_connect_error());
    }
    mysqli_set_charset($conn, 'utf8mb4');

    $stmt = mysqli_prepare($conn, 'SELECT id_cliente, nome, cognome FROM Clienti WHERE citta = ?');
    mysqli_stmt_bind_param($stmt, 's', $citta); // s=string, i=int, d=double, b=blob
    mysqli_stmt_execute($stmt);
    $risultato = mysqli_stmt_get_result($stmt);

    $elenco = [];
    while ($riga = mysqli_fetch_assoc($risultato)) {
        $elenco[] = $riga;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $elenco;
}

/**
 * Esempio 2 — MySQLi Orientato agli Oggetti (OO) con Prepared Statement e Transazione.
 *
 * @return array<int, array<string, mixed>>
 */
function cercaProdottiMysqliOO(int $idCategoria, float $prezzoMax): array
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');

    $stmt = $conn->prepare(
        'SELECT id_prodotto, nome_prodotto, prezzo_unitario
         FROM Prodotti
         WHERE id_categoria = ? AND prezzo_unitario <= ?
         ORDER BY prezzo_unitario ASC'
    );
    $stmt->bind_param('id', $idCategoria, $prezzoMax);
    $stmt->execute();
    $risultato = $stmt->get_result();

    $elenco = [];
    while ($riga = $risultato->fetch_assoc()) {
        $elenco[] = $riga;
    }

    $stmt->close();
    $conn->close();
    return $elenco;
}
