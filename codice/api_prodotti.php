<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
avviaSessioneSicura();

header('Content-Type: application/json; charset=utf-8');

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pdo = getConnessionePdo();

try {
    if ($metodo === 'GET') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare(
                'SELECT id_prodotto, nome_prodotto, prezzo_unitario, giacenza, id_categoria
                 FROM Prodotti WHERE id_prodotto = :id'
            );
            $stmt->execute([':id' => $id]);
            $prodotto = $stmt->fetch();

            if (!$prodotto) {
                http_response_code(404);
                echo json_encode(['errore' => 'Prodotto non trovato'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            echo json_encode(['prodotto' => $prodotto], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $righe = $pdo->query(
            'SELECT id_prodotto, nome_prodotto, prezzo_unitario, giacenza, id_categoria
             FROM Prodotti ORDER BY id_prodotto ASC'
        )->fetchAll();

        echo json_encode([
            'totale'   => count($righe),
            'prodotti' => $righe,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($metodo === 'POST') {
        if (($_SESSION['ruolo'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(['errore' => 'Richiesto ruolo admin'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode(['errore' => 'Payload JSON non valido'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $nome = trim((string) ($input['nome_prodotto'] ?? ''));
        $prezzo = filter_var($input['prezzo_unitario'] ?? null, FILTER_VALIDATE_FLOAT);
        $giacenza = filter_var($input['giacenza'] ?? 0, FILTER_VALIDATE_INT);
        $idCat = filter_var($input['id_categoria'] ?? 1, FILTER_VALIDATE_INT);

        if ($nome === '' || $prezzo === false || $prezzo < 0 || $giacenza === false || $giacenza < 0 || !$idCat) {
            http_response_code(422);
            echo json_encode(['errore' => 'Parametri del prodotto non validi'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO Prodotti (nome_prodotto, prezzo_unitario, giacenza, id_categoria)
             VALUES (:nome, :prezzo, :giacenza, :cat)'
        );
        $stmt->execute([
            ':nome'     => $nome,
            ':prezzo'   => $prezzo,
            ':giacenza' => $giacenza,
            ':cat'      => $idCat,
        ]);

        http_response_code(201);
        echo json_encode([
            'stato'       => 'creato',
            'id_prodotto' => (int) $pdo->lastInsertId(),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(405);
    echo json_encode(['errore' => 'Metodo HTTP non consentito'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $errore) {
    http_response_code(500);
    echo json_encode(['errore' => 'Errore interno del server'], JSON_UNESCAPED_UNICODE);
}
