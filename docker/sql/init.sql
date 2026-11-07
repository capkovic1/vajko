-- Tabuľka pre produkty (zmenené na jednotné 'products')
CREATE TABLE IF NOT EXISTS products (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        nazov VARCHAR(255) NOT NULL,
    popis TEXT,
    cena DECIMAL(10, 2) NOT NULL,
    mnozstvo INT NOT NULL DEFAULT 0,
    cesta_k_obrazku VARCHAR(255)
    );

CREATE TABLE IF NOT EXISTS workshops (
                                         id INT AUTO_INCREMENT PRIMARY KEY,
                                         nazov VARCHAR(255) NOT NULL,
    cena DECIMAL(10, 2) NOT NULL,
    adresa VARCHAR(255) NOT NULL
    );
-- Tabuľka pre recenzie (prepojená na správnu tabuľku 'products')
CREATE TABLE IF NOT EXISTS recenzie (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        produkt_id INT NOT NULL,
                                        autor VARCHAR(100) NOT NULL,
    hodnotenie INT NOT NULL,
    komentar TEXT,
    datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produkt_id) REFERENCES products(id) ON DELETE CASCADE
    );