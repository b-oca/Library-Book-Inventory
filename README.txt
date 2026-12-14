LIBRARY BOOK INVENTORY SYSTEM
Prelim Laboratory 2 - PHP + MySQL Full CRUD (CREATE, READ, UPDATE, DELETE)
CCS112 - Application Development and Emerging Technologies

Selected domain : Library Book Inventory
Database name   : library_inventory
Table           : books (id, title, genre, language, year_of_release, created_at)
Stack           : PHP (PDO), MySQL/MariaDB, HTML5, Bootstrap 5 + custom CSS3

========================================================================
1. SETUP INSTRUCTIONS
========================================================================
1. Install and start XAMPP (Apache and MySQL).
2. Copy this project folder (Library-Book-Inventory) into C:\xampp\htdocs\
   (or run it directly from any folder with PHP's built-in server).
3. Import the database:
   - Via phpMyAdmin: Open http://localhost/phpmyadmin -> Import tab ->
     select database/project.sql -> click Go.
   - Or via command line:
     C:\xampp\mysql\bin\mysql.exe -u root < database/project.sql
   This creates the "library_inventory" database, the "books" table, and
   5 sample book records.
4. Check db.php. Currently configured for host "127.0.0.1", port "3307"
   (matching this machine's XAMPP my.ini), user "root", and an empty
   password. Change $dbPort to "3306" if your XAMPP uses the default port.

========================================================================
2. RUNNING THE APPLICATION
========================================================================
Option A - XAMPP Apache:
- Records page (READ) : http://localhost/Library-Book-Inventory/index.php
- Add book (CREATE)   : http://localhost/Library-Book-Inventory/create.php
- Edit book (UPDATE)  : Click "Edit" on any row in index.php
- Delete book (DELETE): Click "Delete" on any row in index.php

Option B - PHP Built-in Server (with XAMPP MySQL running):
- Run in the project folder:
  C:\xampp\php\php.exe -S 127.0.0.1:8000
- Open http://127.0.0.1:8000/index.php in a web browser.

Note: Bootstrap 5 and Google Fonts are loaded from CDNs, so an internet
connection is recommended for full styling.

========================================================================
3. FEATURES (FULL CRUD)
========================================================================
- CREATE (create.php):
  Add a new book with server-side validation, CSRF token check, prepared
  INSERT statement, and flash success/error feedback.
- READ (index.php):
  Responsive table displaying all saved books, record count badge,
  "No records found." empty state, Edit/Delete actions per row, and XSS
  output escaping via htmlspecialchars().
- UPDATE (edit.php):
  Retrieves the selected book by primary key (id), displays a pre-filled
  form with a non-editable Book ID, validates changes on the server side,
  verifies the CSRF token, updates only the selected record using a
  prepared UPDATE statement, and shows feedback on index.php.
- DELETE (delete.php):
  Two-step confirmation flow: GET displays a confirmation page showing
  the book details (no deletion occurs on GET); POST verifies the CSRF
  token, validates the id, checks that the record exists, deletes only
  that record using a prepared DELETE statement, and redirects to
  index.php with a confirmation message.

========================================================================
4. RECORD IDENTIFICATION & PREPARED STATEMENTS EXPLANATION
========================================================================
How the application identifies the selected record (UPDATE & DELETE):
- Every row in the "books" table has an AUTO_INCREMENT primary key "id".
- On index.php, each row's Edit and Delete links pass that record's id
  (edit.php?id=<id> and delete.php?id=<id>).
- On the server side, clean_id() (in helpers.php) validates the id using
  FILTER_VALIDATE_INT with min_range => 1, rejecting missing, non-numeric,
  zero, or negative ids.
- find_book() queries the database for that exact id. If no matching row
  exists, the user is safely redirected to index.php with an error message.
- In edit.php, the Book ID is shown in a disabled field so it cannot be
  modified, and the id is passed as a hidden POST field during submission.
- In delete.php, GET only renders a confirmation page; actual deletion
  only runs on POST using the hidden "id" field after confirming the
  record exists.

How prepared statements are used:
- db.php configures PDO with PDO::ATTR_EMULATE_PREPARES => false so MySQL
  executes real server-side prepared statements.
- All user-supplied values are bound to named placeholders (:id, :title,
  :genre, :language, :year) instead of concatenating variables into SQL:
    * SELECT: SELECT ... FROM books WHERE id = :id
    * INSERT: INSERT INTO books (...) VALUES (:title, :genre, :language, :year)
    * UPDATE: UPDATE books SET title = :title, ... WHERE id = :id
    * DELETE: DELETE FROM books WHERE id = :id
- Using WHERE id = :id ensures UPDATE and DELETE affect only the single
  intended record, and binding parameters prevents SQL injection.
- All rendered database values are escaped with htmlspecialchars() via
  e() in helpers.php, and all POST forms include a session CSRF token.

========================================================================
5. PROJECT FILE STRUCTURE
========================================================================
index.php             READ: display all books with Edit/Delete actions
create.php            CREATE: form, server-side validation, prepared INSERT
edit.php              UPDATE: retrieve record, pre-filled form, prepared UPDATE
delete.php            DELETE: confirmation page (GET) and prepared DELETE (POST)
db.php                Reusable PDO database connection
helpers.php           Shared escaping, validation, id/lookup, flash, CSRF helpers
header.php            Shared HTML <head>, navbar, and page banner
footer.php            Shared page footer and Bootstrap JS bundle
assets/css/style.css  Custom bookstore theme layered on Bootstrap 5
database/project.sql  Database schema and 5 sample book records
README.txt            Project documentation and setup guide
