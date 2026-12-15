EMERGING WEB TECHNOLOGY LAB - UNIT 3: XML INTRODUCTION AND PROGRAMMING
B.Tech CSE (AI), Semester V - companion programs for Chapter 3 of the EWT book
=========================================================================

This folder holds 16 SEPARATE programs. Each ProgramNN_... folder is complete
on its own: it has its own XML/DTD data, its own style.css, its own SQL file
(Program 15) and its own README.txt with:
   AIM - CONCEPTS - FILES - DEVELOP IT YOURSELF (step by step) - HOW TO RUN
   - EXPECTED OUTPUT - EXERCISE
No program uses files from another program folder.
The folder single_program_zips holds each program as its own ZIP file,
so one program can be handed out for one lab session.

Only HTML, CSS, JavaScript, PHP, MySQL and AJAX are used. Every PHP file is a
complete file that starts with <?php and ends with ?>.

WHAT YOU NEED
   XAMPP (Apache + PHP 8 + MySQL), a browser (Chrome/Edge/Firefox), VS Code or Notepad++.

HOW TO USE ONE PROGRAM (recommended for students)
   1. Copy ONE program folder, for example Program07_Validity_Checker,
      into C:\xampp\htdocs\
   2. Start Apache in the XAMPP Control Panel (and MySQL for Program 15).
   3. Read the program's README.txt and open the URL it gives, for example
      http://localhost/Program07_Validity_Checker/validator.html
   To practise, create an empty folder with the same name and build the files
   yourself in the order given under "DEVELOP IT YOURSELF"; use the given files
   only to compare.

   (If you copy this whole EWT_Unit3_XML_Lab folder instead, add the folder
    name to every URL: http://localhost/EWT_Unit3_XML_Lab/Program07_Validity_Checker/...)

   Do not double-click the files: XML loaded by JavaScript and all PHP files
   work only through http://localhost/...

THE 16 PROGRAMS                               Book section   Lab experiment
   Program01_WellFormed_XML                   3.2.1-3.2.3    6
   Program02_Text_Formatting                  3.2.4          6
   Program03_Table_Element                    3.2.5          6
   Program04_Elements_vs_Attributes           3.2.6          6
   Program05_Internal_DTD                     3.3            6
   Program06_External_DTD                     3.3.6          6
   Program07_Validity_Checker                 3.4.2          6, 7, 9
   Program08_DOM_CRUD                         3.4.1          7, 8
   Program09_DOM_Node_Explorer                3.4.1          7
   Program10_XLink_XPointer                   3.4.3-3.4.4    7
   Program11_SAX_Event_Parsing                3.4.5          7
   Program12_XHR_Events                       3.4.5          8
   Program13_XML_Scripting_Catalogue          3.4.6          8
   Program14_PHP_SimpleXML_Form               3.4.6          7, 10
   Program15_AJAX_PHP_MySQL                   3.4.6          9, 11
   Program16_Result_Viewer (mini project)     3.5            8

DATABASE (Program 15 only)
   Database gec_library, table books - the same names as Program 3.10 in the book.
   Create it with Program15_AJAX_PHP_MySQL/setup.sql (phpMyAdmin > SQL > Go).
   If your MySQL root user has a password, change it in that folder's db.php.

TROUBLESHOOTING
   - Page stuck on "Loading..." or an empty table: it was opened from disk (file://).
   - PHP code shown as text: Apache is not running, or the URL is not http://localhost/...
   - "Database connection failed": start MySQL, run setup.sql, check db.php.
   - Program 14 cannot save (Linux/macOS): chmod 666 books_data.xml. Use reset.php to restore.
   - Port 80 busy: change Apache's port in XAMPP and use http://localhost:8080/...

Sample data (books, students, marks, trains) is made up for practice.
