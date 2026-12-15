Program 11: Event-driven (SAX-style) Parsing in PHP
===================================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.5)

AIM
   Process XML as a stream of events instead of a tree.

CONCEPTS PRACTISED
   - xml_parser_create, xml_set_element_handler, xml_set_character_data_handler, xml_parse
   - Handlers (callbacks) and keeping your own state
   - Reading a file in chunks

FILES IN THIS FOLDER
   sax_trace.php                          11a: prints every event (Program 3.6)
   sax_library.php                        11b: lists books and totals copies (Program 3.7)
   sax_stats.php                          11c: counts elements, attributes and depth, with an event log
   library.xml, library.dtd, student.xml, style.css data and style

DEVELOP IT YOURSELF (suggested order)
   1. 11a: write three handler functions and register them; parse a one-line XML string.
   2. 11b: use global $text, $title, $total; read library.xml 4 KB at a time.
   3. 11c: count each element name in an array and track the depth in startElement/endElement.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program11_SAX_Event_Parsing/sax_trace.php
   http://localhost/Program11_SAX_Event_Parsing/sax_library.php
   http://localhost/Program11_SAX_Event_Parsing/sax_stats.php
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   11a: START book (id = B101) ... END book. 11b: four books with their copies and "Total copies = 24". 11c: 7 element names, 24 elements, 10 attributes, depth 3, and the event log.

EXERCISE
   Change sax_library.php to also print the total value of the library (price x copies).
