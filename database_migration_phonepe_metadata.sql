-- Database migration for PhonePe metadata storage
-- This is needed because PhonePe PRODUCTION does not return metaInfo in status check responses
-- while SANDBOX/DEV does. We must store customer metadata on our side.

-- Add new columns to phonepe_transactions table
ALTER TABLE `phonepe_transactions` 
ADD COLUMN `user_id` VARCHAR(64) DEFAULT NULL AFTER `user_number`,
ADD COLUMN `username` VARCHAR(128) DEFAULT NULL AFTER `user_id`,
ADD COLUMN `account_type` VARCHAR(64) DEFAULT NULL AFTER `username`,
ADD COLUMN `plan_id` VARCHAR(64) DEFAULT NULL AFTER `account_type`;

-- Create index for faster lookups
CREATE INDEX `idx_user_number` ON `phonepe_transactions` (`user_number`);
CREATE INDEX `idx_plan_id` ON `phonepe_transactions` (`plan_id`);

-- Notes:
-- 1. PhonePe sandbox returns metaInfo in status check response
-- 2. PhonePe production DOES NOT return metaInfo in status check response
-- 3. We store metaInfo (user_id, username, phone, account_type, plan_id) in our database during payment initiation
-- 4. We retrieve this data from database during callback instead of relying on API response
