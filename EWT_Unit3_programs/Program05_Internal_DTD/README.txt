Program 5: Internal DTD
=======================
Emerging Web Technology Lab, Unit 3 (book section 3.3)

AIM
   Write the grammar of a document inside the document itself.

CONCEPTS PRACTISED
   - <!ELEMENT> with sequence , choice | and ? * +
   - <!ATTLIST> with ID, IDREF, enumerated values, #REQUIRED, #IMPLIED, #FIXED, default
   - <!ENTITY> used as &college;

FILES IN THIS FOLDER
   students_internal.xml                  valid document with an internal DTD
   students_internal_invalid.xml          the same DTD with 4 deliberate mistakes

DEVELOP IT YOURSELF (suggested order)
   1. Write the <!DOCTYPE students [ ... ]> block first: one <!ELEMENT> per element, then the <!ATTLIST> lines and the entity.
   2. Write the data below it so that it follows every rule.
   3. Copy the file and break four rules on purpose (see the comment in the invalid file).

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program05_Internal_DTD/students_internal.xml
   To check validity, paste the file into the validator of Program 7, or use the XML extension of VS Code.
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   Browsers only check well-formedness, so both files open. A validator reports the valid file as VALID and lists 3 errors for the invalid file (wrong order / missing contact, gender "X" not allowed, mentor "R99" unknown).

EXERCISE
   Make <cgpa> compulsory and add an attribute hostel (yes|no) "no" to <student>. Re-validate both files.
