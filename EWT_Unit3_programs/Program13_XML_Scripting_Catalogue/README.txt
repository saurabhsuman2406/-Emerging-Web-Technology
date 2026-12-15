Program 13: XML Scripting - Library Catalogue
=============================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.6)

AIM
   Load XML with JavaScript, query it with XPath and build an HTML table.

CONCEPTS PRACTISED
   - XMLHttpRequest and responseXML
   - document.evaluate() with an XPath built from a form
   - ORDERED_NODE_SNAPSHOT_TYPE results

FILES IN THIS FOLDER
   catalogue.html                         the program (Program 3.8 of the book, extended)
   library.xml, library.dtd               the data
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Write loadCatalogue() that loads library.xml on window.onload.
   2. Write show(): build the XPath //book[price <= max][@category=...][contains(title, ...)] and evaluate it.
   3. Loop over the snapshot and add a row per book; colour rows with fewer than 5 copies.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program13_XML_Scripting_Catalogue/catalogue.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   "GEC Munger Central Library" with 4 books. Max price 700 leaves Web Technologies and Godaan; the XPath used is shown under the form.

EXERCISE
   Add sorting by price (ascending / descending).
