ALTER TABLE `extended_profiles`
    ADD COLUMN `IntellisistAtlas` VARCHAR(50) NOT NULL DEFAULT 'non_active' AFTER `SMSCredits`,
    ADD COLUMN `Whatsapp` VARCHAR(50) NOT NULL DEFAULT 'non_active' AFTER `IntellisistAtlas`,
    ADD COLUMN `WhatsappKey` TEXT NULL DEFAULT NULL AFTER `Whatsapp`;

-- If WhatsappKey already exists as VARCHAR, widen it:
-- ALTER TABLE `extended_profiles` MODIFY `WhatsappKey` TEXT NULL;
