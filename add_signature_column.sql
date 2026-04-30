-- Add signature_file column to tblcpm_submissions table
-- Run this SQL script in your database if you're not using CodeIgniter migrations

ALTER TABLE `tblcpm_submissions` 
ADD COLUMN `signature_file` VARCHAR(255) NULL AFTER `submitted_file`;
