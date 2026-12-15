Program 7: XML Validity Checker
===============================
Emerging Web Technology Lab, Unit 3 (book section 3.4.2)

AIM
   Check XML at two gates: well-formedness in the browser (JavaScript) and validity on the server (PHP, called by AJAX).

CONCEPTS PRACTISED
   - DOMParser and <parsererror>
   - PHP DOMDocument::loadXML(), validate(), libxml_get_errors()
   - AJAX POST with XMLHttpRequest; reply read with responseXML

FILES IN THIS FOLDER
   samples/                               XML files to test, with library.dtd
   validate.php                           checks four sample files and prints the result (Program 3.2 of the book)
   validate_api.php                       receives XML by POST and replies with an XML report
   validator.html                         the page: text box, sample loader, two buttons
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Put the sample files in a samples folder.
   2. Write validate.php and run it: it shows the two-gate idea with plain output.
   3. Write validate_api.php: same checks, but the XML comes from $_POST["xml"] and the answer is built as XML with DOM.
   4. Write validator.html: loadSample() (GET a sample as text), checkWellFormed() (DOMParser), checkValid() (POST to validate_api.php and show the <error> elements in a table).

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program07_Validity_Checker/validate.php
   http://localhost/Program07_Validity_Checker/validator.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   validate.php: library.xml VALID; bad_library.xml INVALID with 3 errors; e2_missing_end_tag.xml NOT well-formed; students_internal_invalid.xml INVALID with 3 errors. validator.html: "Well-formed: yes / Valid: no" with a table of line numbers and messages.

EXERCISE
   Paste your own XML and produce one fatal (well-formedness) error and one validity error.
