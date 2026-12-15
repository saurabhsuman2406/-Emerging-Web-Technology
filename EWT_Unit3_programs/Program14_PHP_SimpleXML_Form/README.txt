Program 14: Server-side XML with PHP SimpleXML and a Form
=========================================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.6)

AIM
   Read, search and add XML data on the server, and refuse data that breaks the DTD.

CONCEPTS PRACTISED
   - simplexml_load_file, ->element, ["attribute"], xpath()
   - Form handling with $_GET and $_POST
   - DOMDocument createElement + validate() before save()

FILES IN THIS FOLDER
   books_data.xml                         the data file that the program changes
   books_original.xml                     a clean copy for reset.php
   library.dtd                            the grammar
   books.php                              list, search by author, add form
   add_book.php                           adds a book, validates, saves
   reset.php                              restores the data file
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Write books.php: load books_data.xml with SimpleXML and print a table; add a search form that uses xpath().
   2. Write add_book.php: read $_POST, create the <book> with DOM, call validate(), save only if valid, redirect back with a message.
   3. Write reset.php that copies books_original.xml over books_data.xml.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program14_PHP_SimpleXML_Form/books.php
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   A table of 4 books with value (price x copies) and a total of 14,392. Adding B105 shows "Book B105 saved. The file is still valid." Adding B101 again shows "NOT saved ... ID B101 already defined".

EXERCISE
   Add a "Delete" link for each book that removes it with DOM and saves the file.
