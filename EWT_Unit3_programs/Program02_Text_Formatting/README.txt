Program 2: XML Text and Text Formatting Elements
================================================
Emerging Web Technology Lab, Unit 3 (book section 3.2.4)

AIM
   Store text safely in XML and give your own elements a look with CSS.

CONCEPTS PRACTISED
   - Predefined entities &lt; &amp; and character references &#8377;
   - CDATA section
   - xml:space="preserve" and xml:lang
   - Own formatting elements (<strong>, <fine>, <sub>) styled with CSS through <?xml-stylesheet?>

FILES IN THIS FOLDER
   notice.xml                             the notice, with formatting elements
   notice.css                             the look of each element

DEVELOP IT YOURSELF (suggested order)
   1. Write notice.xml with the <?xml-stylesheet type="text/css" href="notice.css"?> line as the 2nd line.
   2. Add elements: heading, para (with strong, em, date, fine inside), code with a CDATA section, poem with xml:space="preserve", sign.
   3. Write notice.css: one rule per element name. Use display: block for heading, para, code, poem and sign.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program02_Text_Formatting/notice.xml
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   A boxed "Library Notice" with bold, italic, underlined and red text, H2O with a subscript, r squared with a superscript, the program code shown exactly as typed, and a two-line Hindi poem.

EXERCISE
   Add a <warning> element shown in red capitals, and the euro sign using &#8364;.
