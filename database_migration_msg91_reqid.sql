-- Migration to add MSG91 OTP reqId column to user table
-- This stores the request ID returned by MSG91 Widget API for OTP verification

-- Add user_otp_reqid column to user table
ALTER TABLE `user` ADD COLUMN `user_otp_reqid` VARCHAR(255) NULL DEFAULT NULL AFTER `user_otpexpiry`;

-- Add index for faster lookups
ALTER TABLE `user` ADD INDEX `idx_user_otp_reqid` (`user_otp_reqid`);

-- Comment to describe the column
ALTER TABLE `user` MODIFY COLUMN `user_otp_reqid` VARCHAR(255) NULL DEFAULT NULL COMMENT 'MSG91 Widget API request ID for OTP verification';
