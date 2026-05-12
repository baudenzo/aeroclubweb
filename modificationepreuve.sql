ALTER TABLE `membres`
    ADD COLUMN `compteur` INT NOT NULL DEFAULT 0,
    ADD COLUMN `etat` ENUM('verrouille','deverrouille') NOT NULL DEFAULT 'deverrouille',
    ADD COLUMN `heure_blocage` DATETIME NULL DEFAULT NULL;
