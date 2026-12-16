-- Wandelt alle ENUM('Ja','Nein')-Spalten in BOOLEAN um (in MariaDB ein Alias für TINYINT(1)).
-- Ja -> 1, Nein -> 0 (NULL bleibt NULL, sofern die Spalte NULL erlaubt).
--
-- Vorgehen je Spalte: ENUM -> VARCHAR (Werte bleiben erhalten), Werte umschreiben, VARCHAR -> BOOLEAN.
-- Ein direktes ENUM -> BOOLEAN wuerde den Enum-Index (Ja=1, Nein=2) uebernehmen und waere falsch.
--
-- VOR dem Ausfuehren ein Backup der Datenbank anlegen!


-- schiri_ergebnis.bestanden (NULL = noch nicht ausgewertet)
ALTER TABLE `schiri_ergebnis` MODIFY `bestanden` VARCHAR(5) DEFAULT NULL;
UPDATE `schiri_ergebnis` SET `bestanden` = IF(`bestanden` = 'Ja', '1', '0') WHERE `bestanden` IS NOT NULL;
ALTER TABLE `schiri_ergebnis` MODIFY `bestanden` BOOLEAN DEFAULT NULL;

-- spieler.junior (bisher NULL oder 'Ja')
ALTER TABLE `spieler` MODIFY `junior` VARCHAR(5) DEFAULT NULL;
UPDATE `spieler` SET `junior` = IF(`junior` = 'Ja', '1', '0');
ALTER TABLE `spieler` MODIFY `junior` BOOLEAN NOT NULL DEFAULT 0;

-- teams_kontakt
ALTER TABLE `teams_kontakt` MODIFY `public` VARCHAR(5) NOT NULL DEFAULT 'Ja', MODIFY `get_info_mail` VARCHAR(5) NOT NULL DEFAULT 'Ja';
UPDATE `teams_kontakt` SET `public` = IF(`public` = 'Ja', '1', '0'), `get_info_mail` = IF(`get_info_mail` = 'Ja', '1', '0');
ALTER TABLE `teams_kontakt` MODIFY `public` BOOLEAN NOT NULL DEFAULT 1, MODIFY `get_info_mail` BOOLEAN NOT NULL DEFAULT 1;

-- teams_liga
ALTER TABLE `teams_liga`
    MODIFY `ligateam` VARCHAR(5) NOT NULL DEFAULT 'Ja',
    MODIFY `terminplaner` VARCHAR(5) NOT NULL DEFAULT 'Nein',
    MODIFY `passwort_geaendert` VARCHAR(5) NOT NULL DEFAULT 'Nein',
    MODIFY `aktiv` VARCHAR(5) NOT NULL DEFAULT 'Ja';
UPDATE `teams_liga` SET
    `ligateam` = IF(`ligateam` = 'Ja', '1', '0'),
    `terminplaner` = IF(`terminplaner` = 'Ja', '1', '0'),
    `passwort_geaendert` = IF(`passwort_geaendert` = 'Ja', '1', '0'),
    `aktiv` = IF(`aktiv` = 'Ja', '1', '0');
ALTER TABLE `teams_liga`
    MODIFY `ligateam` BOOLEAN NOT NULL DEFAULT 1,
    MODIFY `terminplaner` BOOLEAN NOT NULL DEFAULT 0,
    MODIFY `passwort_geaendert` BOOLEAN NOT NULL DEFAULT 0,
    MODIFY `aktiv` BOOLEAN NOT NULL DEFAULT 1;

-- teams_strafen.verwarnung
ALTER TABLE `teams_strafen` MODIFY `verwarnung` VARCHAR(5) NOT NULL;
UPDATE `teams_strafen` SET `verwarnung` = IF(`verwarnung` = 'Ja', '1', '0');
ALTER TABLE `teams_strafen` MODIFY `verwarnung` BOOLEAN NOT NULL;

-- turniere_berichte.kader_ueberprueft
ALTER TABLE `turniere_berichte` MODIFY `kader_ueberprueft` VARCHAR(5) NOT NULL DEFAULT 'Nein';
UPDATE `turniere_berichte` SET `kader_ueberprueft` = IF(`kader_ueberprueft` = 'Ja', '1', '0');
ALTER TABLE `turniere_berichte` MODIFY `kader_ueberprueft` BOOLEAN NOT NULL DEFAULT 0;

-- turniere_details.besprechung (bisher NULL erlaubt, NULL wird zu 0)
ALTER TABLE `turniere_details` MODIFY `besprechung` VARCHAR(5) DEFAULT NULL;
UPDATE `turniere_details` SET `besprechung` = IF(`besprechung` = 'Ja', '1', '0');
ALTER TABLE `turniere_details` MODIFY `besprechung` BOOLEAN NOT NULL DEFAULT 0;

-- turniere_liga.tblock_fixed (bisher NULL erlaubt, NULL wird zu 0)
ALTER TABLE `turniere_liga` MODIFY `tblock_fixed` VARCHAR(5) DEFAULT NULL;
UPDATE `turniere_liga` SET `tblock_fixed` = IF(`tblock_fixed` = 'Ja', '1', '0');
ALTER TABLE `turniere_liga` MODIFY `tblock_fixed` BOOLEAN NOT NULL DEFAULT 0;

-- turniere_liste.freilos_gesetzt
ALTER TABLE `turniere_liste` MODIFY `freilos_gesetzt` VARCHAR(5) NOT NULL DEFAULT 'Nein';
UPDATE `turniere_liste` SET `freilos_gesetzt` = IF(`freilos_gesetzt` = 'Ja', '1', '0');
ALTER TABLE `turniere_liste` MODIFY `freilos_gesetzt` BOOLEAN NOT NULL DEFAULT 0;
