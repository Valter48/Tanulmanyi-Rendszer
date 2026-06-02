-- Régi adatbázis törlése ha létezik
DROP DATABASE IF EXISTS egyetemi_rendszer;
-- Adatbázis létrehozása
CREATE DATABASE egyetemi_rendszer DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;
USE egyetemi_rendszer;

-- Felhasználók tábla
CREATE TABLE felhasznalok (
                              felhasznalo_id INT PRIMARY KEY AUTO_INCREMENT,
                              felhasznalonev VARCHAR(50) UNIQUE NOT NULL,
                              jelszo VARCHAR(255) NOT NULL,
                              nev VARCHAR(100) NOT NULL,
                              szuletesi_datum DATE NOT NULL,
                              szuletesi_hely VARCHAR(100) NOT NULL,
                              statusz ENUM('aktív', 'inaktív') DEFAULT 'aktív',
                              letrehozva TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hallgatók tábla
CREATE TABLE hallgatok (
                           hallgato_id INT PRIMARY KEY,
                           szak VARCHAR(100) NOT NULL,
                           FOREIGN KEY (hallgato_id) REFERENCES felhasznalok(felhasznalo_id)
);

-- Oktatók tábla
CREATE TABLE oktatok (
                         oktato_id INT PRIMARY KEY,
                         FOREIGN KEY (oktato_id) REFERENCES felhasznalok(felhasznalo_id)
);

-- Kurzusok tábla
CREATE TABLE kurzusok (
                          kurzus_id INT PRIMARY KEY AUTO_INCREMENT,
                          kod VARCHAR(20) UNIQUE NOT NULL,
                          cim VARCHAR(100) NOT NULL,
                          ferohely INT NOT NULL,
                          jelleg VARCHAR(50) NOT NULL,
                          szemeszter VARCHAR(20) NOT NULL,
                          heti_oraszam INT NOT NULL
);

-- Termek tábla
CREATE TABLE termek (
                        terem_id INT PRIMARY KEY AUTO_INCREMENT,
                        nev VARCHAR(50) NOT NULL,
                        emelet INT NOT NULL,
                        ajto VARCHAR(10) NOT NULL,
                        ferohely INT NOT NULL,
                        jelleg VARCHAR(50) NOT NULL
);

-- Vizsgák tábla
CREATE TABLE vizsgak (
                         vizsga_id INT PRIMARY KEY AUTO_INCREMENT,
                         kurzus_id INT NOT NULL,
                         terem_id INT NOT NULL,
                         jelleg VARCHAR(50) NOT NULL,
                         ferohely INT NOT NULL,
                         idopont DATETIME NOT NULL,
                         FOREIGN KEY (kurzus_id) REFERENCES kurzusok(kurzus_id),
                         FOREIGN KEY (terem_id) REFERENCES termek(terem_id)
);

-- Kurzus-Oktató kapcsolat
CREATE TABLE kurzus_oktatok (
                                kurzus_id INT,
                                oktato_id INT,
                                PRIMARY KEY (kurzus_id, oktato_id),
                                FOREIGN KEY (kurzus_id) REFERENCES kurzusok(kurzus_id),
                                FOREIGN KEY (oktato_id) REFERENCES oktatok(oktato_id)
);

-- Kurzus-Terem kapcsolat
CREATE TABLE kurzus_termek (
                               kurzus_id INT,
                               terem_id INT,
                               PRIMARY KEY (kurzus_id, terem_id),
                               FOREIGN KEY (kurzus_id) REFERENCES kurzusok(kurzus_id),
                               FOREIGN KEY (terem_id) REFERENCES termek(terem_id)
);

-- Vizsga jelentkezések
CREATE TABLE vizsga_jelentkezesek (
                                      hallgato_id INT,
                                      vizsga_id INT,
                                      jelentkezes_ideje TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                      PRIMARY KEY (hallgato_id, vizsga_id),
                                      FOREIGN KEY (hallgato_id) REFERENCES hallgatok(hallgato_id),
                                      FOREIGN KEY (vizsga_id) REFERENCES vizsgak(vizsga_id)
);