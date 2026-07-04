USE esdlms_library;

SET @pwd_admin = '$2y$10$3nm0Jy42BZ0OtW1SK5vMIO5fyr2XRHBdlCeEQRyMF6LJmdklZvDa6';
SET @pwd_member = '$2y$10$zlv68872PLZrlgVIsi5xJutsJ1.1UAAvyeTEVLcsTNdKXiDyaXAN.';

UPDATE users
SET password = @pwd_admin
WHERE username = 'admin' OR email = 'admin@library.com';

UPDATE users
SET password = @pwd_member
WHERE username = 'suhair@gmail.com' OR email = 'suhair@gmail.com';
