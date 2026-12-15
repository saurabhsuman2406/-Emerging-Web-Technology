Program 15: Library Manager with AJAX, PHP and MySQL (XML replies)
==================================================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.6 (Program 3.10))

AIM
   Insert, retrieve, update and delete records in MySQL from a web page without reloading, with all replies in XML.

CONCEPTS PRACTISED
   - MySQL table + mysqli prepared statements
   - PHP building XML replies with DOMDocument
   - AJAX GET/POST, responseXML, DOM in the browser

FILES IN THIS FOLDER
   setup.sql                              creates database gec_library and table books
   db.php                                 database login (XAMPP default root / no password)
   import_xml.php                         copies library.xml into MySQL
   api.php                                list, add, update, delete, export; always replies in XML
   books.html                             the page
   library.xml, library.dtd, style.css    data and style

DEVELOP IT YOURSELF (suggested order)
   1. Run setup.sql in phpMyAdmin (SQL tab) to create gec_library.books.
   2. Write db.php, then import_xml.php; open import_xml.php once.
   3. Write api.php one action at a time: list first, then add, update, delete.
   4. Write books.html: an ajax() helper, then loadBooks(), addBook(), updateBook(), deleteBook().

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   Start Apache AND MySQL in XAMPP.
   http://localhost/phpmyadmin -> SQL -> paste setup.sql -> Go
   http://localhost/Program15_AJAX_PHP_MySQL/import_xml.php
   http://localhost/Program15_AJAX_PHP_MySQL/books.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   import_xml.php: "4 books imported into MySQL table gec_library.books". books.html: the 4 books; typing in the search box filters as you type; adding a book shows "Book B105 added"; the same ID again shows "A book with this ID already exists"; the raw XML reply is shown at the bottom.

EXERCISE
   Add a category drop-down filter to books.html and the matching "AND category = ?" in api.php.
