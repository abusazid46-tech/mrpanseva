-- NSDL Server 2 (DigiKolkata): run once on every database.
ALTER TABLE `ekycpancard`
  ADD COLUMN `server` TINYINT NOT NULL DEFAULT 1,
  ADD COLUMN `commission_done` TINYINT NOT NULL DEFAULT 0;
ALTER TABLE `loginusers`
  ADD COLUMN `pnsdlekyc_2` VARCHAR(10) NULL DEFAULT NULL;
