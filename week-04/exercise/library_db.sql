-- =============================================================================
-- INS3064 - Week 04 - Exercise C: Library Management Database (Bonus)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- Books table
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(120) NOT NULL,
    published_year YEAR,
    total_copies INT NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Members table
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    joined_at DATE NOT NULL DEFAULT (CURRENT_DATE)
) ENGINE=InnoDB;

-- Borrowings junction/transaction table
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_book FOREIGN KEY (book_id)
        REFERENCES books(book_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_member FOREIGN KEY (member_id)
        REFERENCES members(member_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus: Insert 5 books, 3 members, and 5 borrowings
INSERT INTO books (isbn, title, author, published_year, total_copies, available_copies) VALUES
('9780132350884', 'Clean Code', 'Robert C. Martin', 2008, 4, 3),
('9780201633610', 'Design Patterns', 'Erich Gamma et al.', 1994, 3, 2),
('9781491950357', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 2017, 5, 4),
('9780135957059', 'The Pragmatic Programmer', 'David Thomas & Andrew Hunt', 2019, 3, 2),
('9781492057611', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 2021, 6, 5);

INSERT INTO members (full_name, email, phone, is_active, joined_at) VALUES
('Hoang Hoa Binh',  'binh.hoang@library.edu.vn',  '0912345678', 1, '2025-09-01'),
('Nguyen Tien Dat', 'dat.nguyen@library.edu.vn',  '0923456789', 1, '2025-09-05'),
('Cao Hoang Anh',   'anh.cao@library.edu.vn',     '0934567890', 1, '2025-09-10');

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-10-01', '2026-10-15', '2026-10-12', 'returned'),
(2, 1, '2026-10-10', '2026-10-24', NULL,         'borrowed'),
(3, 2, '2026-09-15', '2026-09-29', NULL,         'overdue'),
(4, 2, '2026-10-05', '2026-10-19', '2026-10-18', 'returned'),
(5, 3, '2026-10-12', '2026-10-26', NULL,         'borrowed');

DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;
