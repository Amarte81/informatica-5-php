-- ============================================================================
-- Schema Database MySQL 8+ — Progetto Filo Rosso "Catalogo & Ordini"
-- Corso: PHP 8+: Guida e Lezioni per il Web Lato Server (Classe 5a ITIS)
-- Autore: Prof. Marco R. Cristaldi · Supporto: Google Gemini
-- ============================================================================

CREATE DATABASE IF NOT EXISTS catalogo_ordini
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE catalogo_ordini;

-- 1. Categorie di prodotti
CREATE TABLE IF NOT EXISTS Categorie (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nome_categoria VARCHAR(80) NOT NULL UNIQUE,
  descrizione VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- 2. Prodotti del catalogo
CREATE TABLE IF NOT EXISTS Prodotti (
  id_prodotto INT AUTO_INCREMENT PRIMARY KEY,
  nome_prodotto VARCHAR(120) NOT NULL,
  descrizione TEXT,
  prezzo_unitario DECIMAL(10, 2) NOT NULL CHECK (prezzo_unitario >= 0),
  giacenza INT NOT NULL DEFAULT 0 CHECK (giacenza >= 0),
  immagine VARCHAR(255) DEFAULT NULL,
  id_categoria INT NOT NULL,
  creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_prodotti_categoria
    FOREIGN KEY (id_categoria) REFERENCES Categorie(id_categoria)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 3. Clienti (con supporto RBAC e Autenticazione a 2 Fattori - 2FA)
CREATE TABLE IF NOT EXISTS Clienti (
  id_cliente INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL,
  cognome VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  citta VARCHAR(80) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  ruolo ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente',
  twofa_enabled BOOLEAN NOT NULL DEFAULT 0,
  twofa_secret VARCHAR(64) DEFAULT NULL,
  otp_hash VARCHAR(255) DEFAULT NULL,
  otp_scadenza DATETIME DEFAULT NULL,
  registrato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Ordini (testata)
CREATE TABLE IF NOT EXISTS Ordini (
  id_ordine INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL,
  data_ordine DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  stato ENUM('in_attesa', 'confermato', 'spedito', 'annullato') NOT NULL DEFAULT 'confermato',
  totale DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  CONSTRAINT fk_ordini_cliente
    FOREIGN KEY (id_cliente) REFERENCES Clienti(id_cliente)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Dettagli_Ordine (tabella di raccordo N:M tra Ordini e Prodotti)
CREATE TABLE IF NOT EXISTS Dettagli_Ordine (
  id_ordine INT NOT NULL,
  id_prodotto INT NOT NULL,
  quantita INT NOT NULL CHECK (quantita > 0),
  prezzo_applicato DECIMAL(10, 2) NOT NULL CHECK (prezzo_applicato >= 0),
  PRIMARY KEY (id_ordine, id_prodotto),
  CONSTRAINT fk_dettagli_ordine
    FOREIGN KEY (id_ordine) REFERENCES Ordini(id_ordine)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_dettagli_prodotto
    FOREIGN KEY (id_prodotto) REFERENCES Prodotti(id_prodotto)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 6. Tabella di audit/log operazioni sensibili
CREATE TABLE IF NOT EXISTS Log_Accessi (
  id_log INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT DEFAULT NULL,
  azione VARCHAR(80) NOT NULL,
  indirizzo_ip VARCHAR(45) NOT NULL,
  data_evento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_cliente
    FOREIGN KEY (id_cliente) REFERENCES Clienti(id_cliente)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================================
-- Dati dimostrativi iniziali (idempotenti)
-- Password demo per entrambi gli account: "Didattica2026!"
-- Rigenerabile in PHP con: password_hash('Didattica2026!', PASSWORD_DEFAULT)
-- ============================================================================

INSERT IGNORE INTO Categorie (id_categoria, nome_categoria, descrizione) VALUES
  (1, 'Periferiche', 'Mouse, tastiere, webcam e dispositivi di input'),
  (2, 'Archiviazione', 'SSD NVMe, chiavette USB e dischi esterni'),
  (3, 'Reti e IoT', 'Switch, schede di rete e kit microcontrollori');

INSERT IGNORE INTO Prodotti (id_prodotto, nome_prodotto, descrizione, prezzo_unitario, giacenza, id_categoria) VALUES
  (1, 'Mouse wireless ergonomico', 'Sensore ottico 2400 DPI, ricevitore USB-C e Bluetooth', 24.90, 18, 1),
  (2, 'Tastiera meccanica compatta', 'Layout italiano, retroilluminazione bianca, switch silenziosi', 69.50, 9, 1),
  (3, 'SSD NVMe 1 TB PCIe 4.0', 'Lettura sequenziale fino a 5000 MB/s per workstation', 84.00, 12, 2),
  (4, 'Chiavetta USB-C 128 GB', 'Corpo metallico, USB 3.2 Gen 1 per backup scolastici', 16.90, 35, 2),
  (5, 'Switch Gigabit 8 porte', 'Scocca metallica fanless per laboratorio informatico', 29.90, 14, 3),
  (6, 'Kit Arduino Uno R4 WiFi', 'Scheda didattica con matrice LED e modulo Wi-Fi integrato', 34.50, 11, 3);

-- Nota: gli hash bcrypt sono esempi validi per 'Didattica2026!'
INSERT IGNORE INTO Clienti (id_cliente, nome, cognome, email, citta, password_hash, ruolo, twofa_enabled) VALUES
  (1, 'Mario', 'Rossi', 'admin@scuola.it', 'Catania', '$2y$10$1khidMo6Up5iZeiQXRZnFeTeD./prXkdJMqvhB.1pZewVS6Ss4b2e', 'admin', 0),
  (2, 'Anna', 'Bianchi', 'anna.bianchi@scuola.it', 'Palermo', '$2y$10$1khidMo6Up5iZeiQXRZnFeTeD./prXkdJMqvhB.1pZewVS6Ss4b2e', 'cliente', 0),
  (3, 'Luca', 'Verdi', 'luca.verdi@scuola.it', 'Catania', '$2y$10$1khidMo6Up5iZeiQXRZnFeTeD./prXkdJMqvhB.1pZewVS6Ss4b2e', 'cliente', 1);
