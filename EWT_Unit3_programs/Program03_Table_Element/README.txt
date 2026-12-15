Program 3: Table Element
========================
Emerging Web Technology Lab, Unit 3 (book section 3.2.5)

AIM
   Represent tabular data in XML and display it as a table.

CONCEPTS PRACTISED
   - Table modelled as parent -> row elements -> named cell elements
   - CSS display: table / table-row / table-cell / table-caption
   - HTML table tags inside XML through the XHTML namespace

FILES IN THIS FOLDER
   timetable.xml                          train departures (Method 1)
   timetable.css                          turns the XML into a table
   marks_xhtml.xml                        a mark list using h:table, h:tr, h:td (Method 2)

DEVELOP IT YOURSELF (suggested order)
   1. Write timetable.xml: <timetable> holding a <caption>, a <header> row and one <train> per row, each with <no>, <name>, <dep>, <pf>.
   2. Write timetable.css using the display: table family of values.
   3. Write marks_xhtml.xml: declare xmlns:h="http://www.w3.org/1999/xhtml" on the root and use h:table, h:tr, h:th, h:td.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program03_Table_Element/timetable.xml
   http://localhost/Program03_Table_Element/marks_xhtml.xml
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   A bordered departure board with a blue header row and striped rows; a small HTML table of subjects, marks and grades.

EXERCISE
   Add a <status> column (On time / Late) and show "Late" in red.
