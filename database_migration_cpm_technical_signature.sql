-- Add columns to track technical staff signature
ALTER TABLE `tblcpm_checklist` 
ADD COLUMN `technical_signed_file` VARCHAR(255) NULL AFTER `inspected_by`,
ADD COLUMN `technical_signature_data` TEXT NULL AFTER `technical_signed_file`,
ADD COLUMN `technical_signed_date` DATETIME NULL AFTER `technical_signature_data`,
ADD COLUMN `email_sent_to_employee` TINYINT(1) DEFAULT 0 AFTER `technical_signed_date`;

-- Add index for faster lookups
ALTER TABLE `tblcpm_checklist`
ADD INDEX `idx_email_sent` (`email_sent_to_employee`),
ADD INDEX `idx_technical_signed` (`technical_signed_date`);
