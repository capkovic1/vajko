-- 1. Počiatočné dáta pre workshopy (správny názov tabuľky 'workshops')
INSERT INTO workshops (nazov, cena, adresa) VALUES
    ('Workshop Bratislava', 39.99, 'Trnavecká cesta 4, Bratislava'),
    ('Workshop Košice', 39.99, 'Hlavná 12, Košice'),
    ('Workshop Nitra', 39.99, 'Štefánikova tr. 25, Nitra'),
    ('Tricking Camp 2024', 149.99, 'Športová hala, Banská Bystrica');

-- 2. Počiatočné dáta pre produkty (všetky s cestou k obrázku images/tshirt.png)
INSERT INTO products (nazov, cena, popis, mnozstvo, cesta_k_obrazku) VALUES
     ('Tričko Tricking', 19.99, 'Kvalitné tričko pre tréning', 10, 'images/tshirt.png'),
     ('Tepláky', 39.99, 'Pohodlné tepláky na voľný čas aj tréning', 5, 'images/tshirt.png'),
     ('Mikina Tricking', 49.99, 'Teplá mikina s kapucňou', 8, 'images/tshirt.png');