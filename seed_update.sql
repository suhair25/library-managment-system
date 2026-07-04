USE esdlms_library;

SET @pwd_member = '$2y$10$zlv68872PLZrlgVIsi5xJutsJ1.1UAAvyeTEVLcsTNdKXiDyaXAN.';

UPDATE users
SET username = 'suhair@gmail.com',
    email = 'suhair@gmail.com',
    password = @pwd_member,
    role = 'member'
WHERE username = 'john_member' OR email = 'john.smith@email.com';
