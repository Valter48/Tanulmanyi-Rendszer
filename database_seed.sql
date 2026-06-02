-- Először töröljük a meglévő adatokat a függőségek sorrendjében
DELETE FROM vizsga_jelentkezesek;
DELETE FROM kurzus_oktatok;
DELETE FROM kurzus_termek;
DELETE FROM vizsgak;
DELETE FROM hallgatok;
DELETE FROM oktatok;
DELETE FROM kurzusok;
DELETE FROM termek;
DELETE FROM felhasznalok;

-- Felhasználók feltöltése
INSERT INTO felhasznalok (felhasznalonev, jelszo, nev, szuletesi_datum, szuletesi_hely, statusz)
VALUES
    ('hallgato1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kovács János', '2000-01-15', 'Budapest', 'aktív'),
    ('hallgato2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nagy Éva', '2001-03-20', 'Debrecen', 'aktív'),
    ('oktato1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Kiss Péter', '1975-05-10', 'Szeged', 'aktív'),
    ('oktato2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Szabó Mária', '1980-08-22', 'Budapest', 'aktív');

-- Hallgatók feltöltése
INSERT INTO hallgatok (hallgato_id, szak)
SELECT felhasznalo_id, 'Programtervező informatikus'
FROM felhasznalok
WHERE felhasznalonev = 'hallgato1'
UNION ALL
SELECT felhasznalo_id, 'Mérnökinformatikus'
FROM felhasznalok
WHERE felhasznalonev = 'hallgato2';

-- Oktatók feltöltése
INSERT INTO oktatok (oktato_id)
SELECT felhasznalo_id
FROM felhasznalok
WHERE felhasznalonev LIKE 'oktato%';

-- Termek feltöltése
INSERT INTO termek (nev, emelet, ajto, ferohely, jelleg)
VALUES
    ('A101', 1, '101', 30, 'Előadó'),
    ('B205', 2, '205', 20, 'Labor');

-- Kurzusok feltöltése - most a termek után
INSERT INTO kurzusok (kod, cim, ferohely, jelleg, szemeszter, heti_oraszam)
VALUES
    ('IK-001', 'Programozás alapjai', 30, 'Előadás', '2023/24/1', 2),
    ('IK-002', 'Adatbázisok', 25, 'Gyakorlat', '2023/24/1', 4);

-- Kurzus-oktató kapcsolatok
INSERT INTO kurzus_oktatok (kurzus_id, oktato_id)
SELECT k.kurzus_id, o.oktato_id
FROM kurzusok k, oktatok o
WHERE k.kod = 'IK-001'
  AND o.oktato_id = (
    SELECT MIN(oktato_id)
    FROM oktatok
);

-- Kurzus-terem kapcsolatok
INSERT INTO kurzus_termek (kurzus_id, terem_id)
SELECT k.kurzus_id, t.terem_id
FROM kurzusok k
         CROSS JOIN termek t
WHERE k.kod IN ('IK-001', 'IK-002')
    LIMIT 2;

-- Vizsgák feltöltése - most a kurzusok és termek után
INSERT INTO vizsgak (kurzus_id, terem_id, jelleg, ferohely, idopont)
SELECT k.kurzus_id, t.terem_id,
       CASE WHEN k.kod = 'IK-001' THEN 'Írásbeli' ELSE 'Gyakorlati' END,
       CASE WHEN k.kod = 'IK-001' THEN 30 ELSE 20 END,
       CASE WHEN k.kod = 'IK-001' THEN '2024-01-10 10:00:00' ELSE '2024-01-12 14:00:00' END
FROM kurzusok k
         JOIN termek t ON t.nev = CASE WHEN k.kod = 'IK-001' THEN 'A101' ELSE 'B205' END
WHERE k.kod IN ('IK-001', 'IK-002');