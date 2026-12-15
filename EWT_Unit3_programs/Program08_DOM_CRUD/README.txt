Program 8: XML DOM Objects (Create, Read, Update, Delete)
=========================================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.1)

AIM
   Load an XML file into a DOM tree and change it with DOM methods.

CONCEPTS PRACTISED
   - responseXML, getElementsByTagName, getAttribute, textContent
   - createElement, createTextNode, setAttribute, appendChild
   - removeChild, XMLSerializer, childNodes vs children

FILES IN THIS FOLDER
   library.xml, library.dtd               the data
   dom_crud.html                          the program
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Write load(): XMLHttpRequest GET library.xml, keep xhr.responseXML in xmlDoc.
   2. Write render(): loop over the <book> NodeList and build the HTML table.
   3. Write addBook(), issue() (copies minus 1) and removeBook(); call render() after each.
   4. Write showXML() with XMLSerializer.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program08_DOM_CRUD/dom_crud.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   A table of 4 books. "Add" appends B105, "Issue 1 copy" lowers the copies, "Delete" removes the row, and "Show current XML" prints the changed XML. DOM facts show 4 book elements and 9 child nodes of the root (whitespace text nodes included).

EXERCISE
   Add a button "Increase all prices by 10%".
