-- Run this in phpMyAdmin after registering your own account.
-- Replace the email with the address you registered with.
UPDATE users SET role='admin' WHERE email='YOUR_REGISTERED_EMAIL@example.com';
