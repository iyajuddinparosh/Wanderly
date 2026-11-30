USE wanderly;
ALTER TABLE users ADD COLUMN reset_otp_hash VARCHAR(255) NULL, ADD COLUMN reset_otp_expires DATETIME NULL;
