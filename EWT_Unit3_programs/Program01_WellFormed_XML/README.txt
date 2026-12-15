Program 1: A Well-formed XML Document
=====================================
Emerging Web Technology Lab, Unit 3 (book section 3.2.1 to 3.2.3)

AIM
   Write a well-formed XML document and learn to read the parser's error messages.

CONCEPTS PRACTISED
   - XML declaration, comment, root element, child elements, attributes, text, empty element
   - Nesting (last opened, first closed) and the XML tree
   - The 5 well-formedness rules

FILES IN THIS FOLDER
   student.xml                            the well-formed document
   errors/e1 ... e7 .xml                  seven broken files, one mistake each (the mistake is described in a comment inside the file)

DEVELOP IT YOURSELF (suggested order)
   1. Create a folder Program01_WellFormed_XML inside C:\xampp\htdocs\.
   2. Type student.xml: first the XML declaration, then a comment, then <students> with two <student> elements. Give each student a roll attribute, nested <address>, and an empty <hostel/> element in one of them.
   3. Make a sub-folder errors and create the seven small files e1 to e7 (each breaks one rule).

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program01_WellFormed_XML/student.xml
   http://localhost/Program01_WellFormed_XML/errors/e1_two_roots.xml (and e2 to e7)
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   student.xml shows as a collapsible tree ("This XML file does not appear to have any style information..."). Each errors/ file shows a red "This page contains the following errors" box with the line and column of the mistake.

EXERCISE
   Copy each error message into your lab file, fix the file, and reload until the tree appears.
