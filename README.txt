LIBRARY BOOK INVENTORY SYSTEM
Laboratory 1 - PHP + MySQL (CREATE and READ)

Selected domain : Library Book Inventory
Database name   : library_inventory
Table           : books (id, title, genre, language, year_of_release, created_at)
Stack           : PHP (PDO), MySQL/MariaDB, HTML5, Bootstrap 5 + custom CSS3

SETUP
1. Install and start XAMPP (Apache and MySQL).
2. Copy this folder (library_inventory) into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin -> Import tab -> choose database/project.sql -> Go.
   This creates the "library_inventory" database, the "books" table, and 5 sample records.
4. Check db.php. Defaults are user "root" with an empty password (XAMPP). Change if yours differ.

RUNNING THE APPLICATION
- Records page : http://localhost/library_inventory/index.php
- Add book form: http://localhost/library_inventory/create.php
Note: Bootstrap is loaded from a CDN, so an internet connection is needed for full styling.

FEATURES (Laboratory 1 scope)
- CREATE: form with server-side validation, prepared INSERT, success/error messages.
- READ  : responsive table of all books, "No records found." message when empty,
          all output escaped with htmlspecialchars().
- UPDATE and DELETE are intentionally not included.

FILES
index.php          READ page
create.php         CREATE form, validation, insertion
db.php             PDO database connection
assets/css/style.css  custom styles
database/project.sql  structure + sample data