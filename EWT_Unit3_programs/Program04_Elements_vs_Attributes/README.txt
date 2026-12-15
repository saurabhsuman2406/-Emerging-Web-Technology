Program 4: Markup Elements and Attributes
=========================================
Emerging Web Technology Lab, Unit 3 (book section 3.2.6)

AIM
   Compare the same data written with elements, with attributes, and in a balanced way.

CONCEPTS PRACTISED
   - Attribute rules: quoted, unique per tag, unordered, no structure
   - Data in elements, metadata in attributes
   - Namespaces to avoid name clashes

FILES IN THIS FOLDER
   contacts_elements.xml                  style 1: all elements
   contacts_attributes.xml                style 2: all attributes
   contacts_balanced.xml                  style 3: recommended

DEVELOP IT YOURSELF (suggested order)
   1. Write the contact of one teacher in the three styles shown.
   2. In style 2, try to add a second phone attribute and note the error.
   3. In style 3, put id and phone type in attributes and the real data in elements.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program04_Elements_vs_Attributes/contacts_elements.xml (and the other two)
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   Three document trees with the same information. Adding a second phone="" attribute in style 2 gives the error "Attribute phone redefined".

EXERCISE
   Add an e-mail address to all three files. Which style could not hold two e-mail addresses?
