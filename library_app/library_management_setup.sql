-- ==========================================
-- UNIVERSITY LIBRARY MANAGEMENT DATABASE SYSTEM
-- ==========================================
CREATE DATABASE Library_Management;
-- ==========================================
-- 1. PUBLISHER TABLE
-- ==========================================
CREATE TABLE Publisher (
    Publisher_ID INT AUTO_INCREMENT PRIMARY KEY,
    Publisher_Name VARCHAR(150) NOT NULL,
    Address VARCHAR(255),
    Contact_Number VARCHAR(20), 
    Website VARCHAR(100)
);
-- ==========================================
-- 2. AUTHOR TABLE
-- ==========================================
CREATE TABLE Author (
    Author_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Nationality VARCHAR(50),
    Date_of_Birth DATE,
    Biography TEXT
);
-- ==========================================
-- 3. BOOK TABLE
-- ==========================================
CREATE TABLE Book (
    Book_ID INT AUTO_INCREMENT ,
    Title VARCHAR(200) NOT NULL,
    ISBN VARCHAR(20) NOT NULL,
    Publication_Year YEAR,       
    Category VARCHAR(100),
    Edition VARCHAR(20),
    Availability_Status ENUM('Available', 'Borrowed') DEFAULT 'Available',
    Publisher_ID INT,
    CONSTRAINT pk_book PRIMARY KEY (Book_ID), 
    CONSTRAINT uq_book_isbn UNIQUE (ISBN), 
    CONSTRAINT fk_book_publisher FOREIGN KEY (Publisher_ID) 
                      REFERENCES Publisher(Publisher_ID) 
                      ON DELETE SET NULL ON UPDATE CASCADE 
); 
-- ==========================================
-- 4. BOOK_AUTHOR TABLE
-- ==========================================
CREATE TABLE Book_Author (
    Book_ID INT,
    Author_ID INT,
    PRIMARY KEY (Book_ID, Author_ID),
    FOREIGN KEY (Book_ID) REFERENCES Book(Book_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (Author_ID) REFERENCES Author(Author_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE
);
-- ==========================================
-- 5. MEMBER TABLE
-- ==========================================
CREATE TABLE Member (
    Member_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Phone_Number VARCHAR(20),  
    Membership_Type ENUM('Student', 'Faculty') NOT NULL,
    Registration_Date DATE NOT NULL,
    Status ENUM('Active', 'Inactive') DEFAULT 'Active'
);
-- ==========================================
-- 6. BORROWING TABLE 
-- ==========================================
CREATE TABLE Borrowing (
    Borrowing_ID INT AUTO_INCREMENT ,
    Member_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    Issue_Date DATE NOT NULL,
    Due_Date DATE NOT NULL,
    Return_Date DATE DEFAULT NULL,
    Fine_Amount DECIMAL(8, 2) DEFAULT 0.00,
     CONSTRAINT pk_borrowing PRIMARY KEY (Borrowing_ID), 
     CONSTRAINT fk_borrowing_member FOREIGN KEY (Member_ID) 
                      REFERENCES Member(Member_ID) 
                      ON DELETE CASCADE ON UPDATE CASCADE, 
      CONSTRAINT fk_borrowing_book FOREIGN KEY (Book_ID) 
                     REFERENCES Book(Book_ID) 
                     ON DELETE CASCADE ON UPDATE CASCADE, 
CONSTRAINT chk_borrowing_dates CHECK (Due_Date >= Issue_Date), 
CONSTRAINT chk_borrowing_fine CHECK (Fine_Amount >= 0) 
);
-- ==========================================
-- 7. RESERVATION TABLE 
-- ==========================================
CREATE TABLE Reservation (
    Reservation_ID INT AUTO_INCREMENT,
    Member_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    Reservation_Date DATE NOT NULL,
    Expiry_Date DATE NOT NULL,
    Reservation_Status ENUM('Active', 'Expired', 'Fulfilled') DEFAULT 'Active',
    CONSTRAINT pk_reservation PRIMARY KEY (Reservation_ID), 
    CONSTRAINT fk_reservation_member FOREIGN KEY (Member_ID) 
           REFERENCES Member(Member_ID) 
          ON DELETE CASCADE ON UPDATE CASCADE, 
     CONSTRAINT fk_reservation_book FOREIGN KEY (Book_ID) 
           REFERENCES Book(Book_ID) 
        ON DELETE CASCADE ON UPDATE CASCADE, 
     CONSTRAINT chk_reservation_dates CHECK (Expiry_Date >= Reservation_Date) 
); 
-- ==========================================
-- 8. FINE TABLE (Weak Entity)
-- ==========================================
CREATE TABLE Fine (
    Fine_ID INT AUTO_INCREMENT,
    Borrowing_ID INT NOT NULL,
    Overdue_Days INT DEFAULT 0,
    Daily_Fine_Rate DECIMAL(8, 2) DEFAULT 0.00,
    Fine_Amount DECIMAL(8, 2) DEFAULT 0.00,
    Payment_Date DATE DEFAULT NULL,
    Payment_Status ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid',
    CONSTRAINT pk_fine PRIMARY KEY (Fine_ID), 
    CONSTRAINT uq_fine_borrowing UNIQUE (Borrowing_ID), 
    CONSTRAINT fk_fine_borrowing FOREIGN KEY (Borrowing_ID) 
                     REFERENCES Borrowing(Borrowing_ID) 
                     ON DELETE CASCADE ON UPDATE CASCADE, 
   CONSTRAINT chk_fine_values CHECK (Overdue_Days >= 0 AND Daily_Fine_Rate >= 0 AND Fine_Amount >= 0) 
); 
-- ==========================================
-- 9. RESERVATION_LOG TABLE 
-- ==========================================
CREATE TABLE Reservation_Log (
    Log_ID INT AUTO_INCREMENT PRIMARY KEY,
    Reservation_ID INT,
    Member_ID INT,
    Book_ID INT,
    Reservation_Date DATE,
    Expiry_Date DATE,
    Reservation_Status ENUM('Active', 'Expired', 'Fulfilled'),
    Deleted_At DATETIME DEFAULT CURRENT_TIMESTAMP
);
-- ==========================================
-- 10. USERS TABLE (for Task 6 login/registration)
-- ==========================================
CREATE TABLE Users (
    User_ID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Created_At DATETIME DEFAULT CURRENT_TIMESTAMP
);
-- ==========================================
-- SAMPLE DATA INSERTION 
-- ==========================================
INSERT INTO Publisher (Publisher_Name, Address, Contact_Number, Website) VALUES ('Pearson Education', '701 Brazos St, Austin, TX', '+1-800-631-1431', 'https://pearson.com'), ('McGraw-Hill', '1325 Avenue of the Americas, NY', '+1-800-338-3987', 'https://mheducation.com'), ('O\'Reilly Media', '1005 Gravenstein Hwy, Sebastopol, CA', '+1-800-998-9938', 'https://oreilly.com');

INSERT INTO Author (Full_Name, Nationality, Date_of_Birth, Biography) VALUES ('Robert C. Martin', 'American', '1952-12-05', 'Software engineer and author of Clean Code.'), ('Md. Abul Kalam', 'Bangladeshi', '1980-05-15', 'Professor and author of modern database systems.'), ('Abraham Silberschatz', 'American', '1952-05-01', 'Author of Database System Concepts.');

INSERT INTO Book (Title, ISBN, Publication_Year, Category, Edition, Availability_Status, Publisher_ID) VALUES ('Database System Concepts', '978-0078022159', 2019, 'Computer Science', '7th', 'Available', 2), ('Clean Code', '978-0132350884', 2008, 'Software Engineering', '1st', 'Borrowed', 1), ('Data Communication and Networking', '978-0073376226', 2021, 'Networking', '5th', 'Available', 2), ('Advanced Database Systems', '978-0123456789', 2022, 'Computer Science', '2nd', 'Available', 3);

INSERT INTO Book_Author (Book_ID, Author_ID) VALUES (1, 3), (2, 1), (3, 2), (4, 2), (4, 3); 

INSERT INTO Member (Full_Name, Email, Phone_Number, Membership_Type, Registration_Date, Status) VALUES ('Md. Rahim Uddin', 'rahim.md@example.com', '+8801711002233', 'Student', '2023-01-15', 'Active'), ('Tanvir Ahmed', 'tanvir.ahmed@example.com', '+8801819004455', 'Faculty', '2022-08-10', 'Active'), ('Md. Karima Sultana', 'karim.md@example.com', '+8801912006677', 'Student', '2024-02-01', 'Active');

INSERT INTO Borrowing (Member_ID, Book_ID, Issue_Date, Due_Date, Return_Date, Fine_Amount) VALUES (1, 1, '2026-10-01', '2026-10-15', '2026-10-14', 0.00), (2, 2, '2026-10-10', '2026-10-24', NULL, 0.00),               (3, 3, '2026-09-01', '2026-09-15', '2026-09-20', 50.00);        

INSERT INTO Reservation (Member_ID, Book_ID, Reservation_Date, Expiry_Date, Reservation_Status) VALUES (1, 2, '2026-11-01', '2026-11-08', 'Active'), (3, 1, '2026-10-05', '2026-10-12', 'Fulfilled');

INSERT INTO Fine (Borrowing_ID, Overdue_Days, Daily_Fine_Rate, Fine_Amount, Payment_Date, Payment_Status) VALUES (3, 5, 10.00, 50.00, '2026-09-20', 'Paid');