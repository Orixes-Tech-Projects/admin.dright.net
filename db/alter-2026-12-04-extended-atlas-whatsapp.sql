ALTER TABLE `extended_profiles`
    ADD COLUMN `IntellisistAtlas` VARCHAR(50) NOT NULL DEFAULT 'non_active' AFTER `SMSCredits`,
    ADD COLUMN `Whatsapp` VARCHAR(50) NOT NULL DEFAULT 'non_active' AFTER `IntellisistAtlas`,
    ADD COLUMN `WhatsappInstanceId` VARCHAR(150) NULL DEFAULT NULL AFTER `Whatsapp`,
    ADD COLUMN `WhatsappKey` TEXT NULL DEFAULT NULL AFTER `WhatsappInstanceId`;

-- If columns already exist, run these as needed:
-- ALTER TABLE `extended_profiles` ADD COLUMN `WhatsappInstanceId` VARCHAR(150) NULL DEFAULT NULL AFTER `Whatsapp`;
-- ALTER TABLE `extended_profiles` MODIFY `WhatsappKey` TEXT NULL;
