Program 12: Event-driven Loading with XMLHttpRequest
====================================================
Emerging Web Technology Lab, Unit 3 (book section 3.4.5)

AIM
   Watch the events the browser fires while it downloads an XML file.

CONCEPTS PRACTISED
   - readyState 0 to 4 and onreadystatechange
   - loadstart, progress, load, error, loadend
   - responseXML is null for a broken XML file

FILES IN THIS FOLDER
   xhr_events.html                        the program
   library.xml, library.dtd               a good file
   broken.xml                             a file that is not well-formed
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Write log() that prints the time and a message.
   2. In request(url): create the XHR, attach all handlers, then open() and send().
   3. Add three buttons: good file, missing file (404), broken file.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program12_XHR_Events/xhr_events.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   For library.xml: readyState 1, loadstart, send() returned at once, then readyState 2, 3, progress, 4, load (status 200, root <library>, 24 elements), loadend. For missing.xml: status 404, nothing to parse. For broken.xml: responseXML is empty.

EXERCISE
   Explain why "send() returned at once" is printed before the load event.
