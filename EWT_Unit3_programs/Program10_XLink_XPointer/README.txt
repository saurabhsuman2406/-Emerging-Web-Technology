Program 10: XLink and XPointer
==============================
Emerging Web Technology Lab, Unit 3 (book section 3.4.3 and 3.4.4)

AIM
   Use XLink attributes, read an extended link, and resolve XPointer expressions.

CONCEPTS PRACTISED
   - xlink:href, xlink:title in SVG (simple links, embedding)
   - Extended link: locator, arc, label, from, to; getAttributeNS()
   - XPointer: shorthand, element(), xpointer(); XInclude

FILES IN THIS FOLDER
   xlink_svg.html                         10a: XLink working inside SVG
   courselinks.xml + xlink_reader.php     10b: an extended link and a PHP reader
   notice.xml + notice_build.php          10c: XInclude with XPointer (Program 3.5 of the book)
   xpointer_tester.html                   10d: try any pointer on library.xml
   library.xml, library.dtd, style.css    data and style

DEVELOP IT YOURSELF (suggested order)
   1. 10a: draw one icon in <defs>, reuse it with <use xlink:href="#icon">, add an <a xlink:href> button.
   2. 10b: write courselinks.xml, then xlink_reader.php that loops over the child elements and reads xlink:type, label, href, from, to with getAttributeNS().
   3. 10c: write notice.xml with three <xi:include> lines and notice_build.php that calls $doc->xinclude().
   4. 10d: write xpointer_tester.html with byId(), elementScheme() and xpathScheme().

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program10_XLink_XPointer/xlink_svg.html
   http://localhost/Program10_XLink_XPointer/xlink_reader.php
   http://localhost/Program10_XLink_XPointer/notice_build.php
   http://localhost/Program10_XLink_XPointer/xpointer_tester.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   10a: three book icons and a clickable button. 10b: a table of 3 locators and 3 arcs (Riya Kumari -> Emerging Web Technology, ...). 10c: XML containing book B102, the title "Godaan" (from element(/1/3/1)) and the titles of the two textbooks. 10d: the selected nodes, for example element(/1/3/1) gives <title>Godaan</title>.

EXERCISE
   In the tester, select (a) the 2nd author of B104, (b) all books under Rs 500.
