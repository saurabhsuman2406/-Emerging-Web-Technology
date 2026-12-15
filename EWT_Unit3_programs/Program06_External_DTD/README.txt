Program 6: External and Mixed DTD
=================================
Emerging Web Technology Lab, Unit 3 (book section 3.3.6)

AIM
   Keep the grammar in a separate .dtd file that many documents can share.

CONCEPTS PRACTISED
   - <!DOCTYPE library SYSTEM "library.dtd">
   - Mixed DTD: external file plus an internal subset
   - A well-formed but invalid document

FILES IN THIS FOLDER
   library.dtd                            the grammar
   library.xml                            the running example (4 books)
   library_mixed.xml                      external DTD + internal additions
   bad_library.xml                        well-formed but invalid

DEVELOP IT YOURSELF (suggested order)
   1. Write library.dtd (Section 3.3.4).
   2. Write library.xml with the SYSTEM doctype; keep both files in the same folder.
   3. Write library_mixed.xml adding an entity and a new attribute "shelf" in [ ].
   4. Write bad_library.xml: drop one <price>, repeat an id and use category="magazine".

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program06_External_DTD/library.xml
   Check validity with Program 7 (paste the file) or VS Code.
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   All four files open as trees. A validator reports library.xml and library_mixed.xml as VALID and bad_library.xml with 3 errors.

EXERCISE
   Add <!ELEMENT isbn (#PCDATA)> as an optional element after title, and add ISBNs to two books.
