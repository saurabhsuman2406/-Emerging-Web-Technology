Program 9: DOM Node Types Explorer
==================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.1)

AIM
   See every node of an XML document, with its nodeType, nodeName and nodeValue.

CONCEPTS PRACTISED
   - Node types 1, 2, 3, 4, 7, 8, 9
   - Recursion over childNodes
   - Whitespace text nodes

FILES IN THIS FOLDER
   node_explorer.html                     the program (the XML is typed in the text box)
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Put a sample XML in a <textarea>.
   2. Write walk(node, depth): print the node, print its attributes, then call walk() for every child.
   3. Write explore(): parse the text with DOMParser and call walk(doc, 0).

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program09_DOM_Node_Explorer/node_explorer.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   An indented, colour-coded list starting with [9] #document, then [7] xml-stylesheet, [8] #comment, [1] library with @[2] name, the [3] #text whitespace nodes, and [4] #cdata-section. A count of nodes by type is printed at the end.

EXERCISE
   Tick "Hide whitespace-only text nodes" and count how many nodes disappear. Explain why they exist.
