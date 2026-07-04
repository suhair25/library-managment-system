-- Library Management ERP System - Sample Data
-- Run AFTER schema.sql

USE esdlms_library;

-- Sample members
INSERT INTO members (member_code, full_name, email, phone, address, membership_start, membership_expiry, status) VALUES
('MEM-2026-0001', 'John Smith', 'john.smith@email.com', '9876543210', '123 Main St, City', '2025-01-15', '2027-01-15', 'active'),
('MEM-2026-0002', 'Sarah Johnson', 'sarah.j@email.com', '9876543211', '456 Oak Ave, City', '2025-03-20', '2026-03-20', 'active'),
('MEM-2026-0003', 'Michael Brown', 'michael.b@email.com', '9876543212', '789 Pine Rd, City', '2024-06-10', '2025-06-10', 'expired'),
('MEM-2026-0004', 'Emily Davis', 'emily.d@email.com', '9876543213', '321 Elm St, City', '2025-08-01', '2027-08-01', 'active'),
('MEM-2026-0005', 'Robert Wilson', 'robert.w@email.com', '9876543214', '654 Maple Dr, City', '2025-02-14', '2026-02-14', 'suspended');

-- Users
SET @pwd_admin = '$2y$10$3nm0Jy42BZ0OtW1SK5vMIO5fyr2XRHBdlCeEQRyMF6LJmdklZvDa6';
SET @pwd_member = '$2y$10$zlv68872PLZrlgVIsi5xJutsJ1.1UAAvyeTEVLcsTNdKXiDyaXAN.';

INSERT INTO users (username, email, password, role, member_id, is_active) VALUES
('admin', 'admin@library.com', @pwd_admin, 'admin', NULL, 1),
('librarian', 'librarian@library.com', @pwd_admin, 'librarian', NULL, 1),
('suhair@gmail.com', 'suhair@gmail.com', @pwd_member, 'member', 1, 1),
('sarah_member', 'sarah.j@email.com', @pwd_admin, 'member', 2, 1);

-- Sample books
INSERT INTO books (isbn, title, author, genre, publisher, publication_year, total_copies, available_copies, description) VALUES
('978-0134685991', 'Effective Java', 'Joshua Bloch', 'Technology', 'Addison-Wesley', 2018, 5, 3, 'Best practices for Java programming.'),
('978-0132350884', 'Clean Code', 'Robert C. Martin', 'Technology', 'Prentice Hall', 2008, 4, 2, 'A handbook of agile software craftsmanship.'),
('978-0141439518', 'Pride and Prejudice', 'Jane Austen', 'Fiction', 'Penguin Classics', 2003, 3, 2, 'Classic romance novel.'),
('978-0743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 'Scribner', 2004, 3, 3, 'American classic set in the Jazz Age.'),
('978-0061120084', 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', 'Harper Perennial', 2006, 4, 3, 'Southern Gothic novel.'),
('978-0451524935', '1984', 'George Orwell', 'Science Fiction', 'Signet Classic', 1961, 5, 4, 'Dystopian social science fiction.'),
('978-0316769488', 'The Catcher in the Rye', 'J.D. Salinger', 'Fiction', 'Little Brown', 1991, 2, 1, 'Coming-of-age story.'),
('978-0307474278', 'Sapiens', 'Yuval Noah Harari', 'Non-Fiction', 'Harper', 2015, 3, 2, 'Brief history of humankind.'),
('978-0062315007', 'The Alchemist', 'Paulo Coelho', 'Fiction', 'HarperOne', 2014, 4, 4, 'Philosophical novel about destiny.'),
('978-0143127748', 'The Girl on the Train', 'Paula Hawkins', 'Mystery', 'Riverhead Books', 2015, 3, 2, 'Psychological thriller.'),
('978-0385537858', 'The Martian', 'Andy Weir', 'Science Fiction', 'Crown', 2014, 3, 2, 'Survival story on Mars.'),
('978-0547928227', 'The Hobbit', 'J.R.R. Tolkien', 'Fantasy', 'Mariner Books', 2012, 5, 3, 'Fantasy adventure novel.'),
('978-0553213690', 'Brave New World', 'Aldous Huxley', 'Science Fiction', 'Bantam Classic', 1998, 2, 2, 'Dystopian novel.'),
('978-0140283334', 'The Odyssey', 'Homer', 'Classic', 'Penguin Classics', 1999, 2, 1, 'Epic Greek poem.'),
('978-0439023528', 'The Hunger Games', 'Suzanne Collins', 'Young Adult', 'Scholastic', 2008, 4, 3, 'Dystopian young adult novel.');

-- Sample borrowings
INSERT INTO borrowings (member_id, book_id, issue_date, due_date, return_date, status) VALUES
(1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), NULL, 'borrowed'),
(1, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 9 DAY), NULL, 'borrowed'),
(2, 3, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL, 'overdue'),
(2, 10, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 16 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'returned'),
(4, 12, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), NULL, 'borrowed'),
(1, 7, DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 31 DAY), DATE_SUB(CURDATE(), INTERVAL 25 DAY), 'returned');

-- Reservation (book unavailable)
INSERT INTO borrowings (member_id, book_id, issue_date, due_date, return_date, status, reserved_for_member_id) VALUES
(4, 14, NULL, NULL, NULL, 'reserved', 4);

-- Sample fines
INSERT INTO fines (borrowing_id, member_id, days_overdue, amount, status, paid_at) VALUES
(3, 2, 6, 30.00, 'unpaid', NULL),
(4, 2, 6, 30.00, 'paid', DATE_SUB(NOW(), INTERVAL 5 DAY));
