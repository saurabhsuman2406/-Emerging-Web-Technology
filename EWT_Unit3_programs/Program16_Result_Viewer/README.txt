Program 16: Mini Project - Student Result Viewer
================================================
Emerging Web Technology Lab, Unit 3 (book section 3.5)

AIM
   Build a small, complete application on top of an XML data file.

CONCEPTS PRACTISED
   - A DTD for result data
   - XPath search by roll number
   - Calculations in JavaScript (total, percentage, grade points, SGPA); printing

FILES IN THIS FOLDER
   results.dtd                            grammar of the result file
   results.xml                            sample marks of 6 students (made up)
   result.html                            the program
   style.css                              page style

DEVELOP IT YOURSELF (suggested order)
   1. Write results.dtd and results.xml (subjects as empty elements with attributes).
   2. Write grade() for the sample 10-point scale given in result.html.
   3. Write calculate(student) returning total, SGPA and failed subjects; write init() for the roll list and class summary; write showResult() using XPath.

HOW TO RUN
   Copy this folder into C:\xampp\htdocs\ and start Apache in the XAMPP Control Panel.
   Then open:
   http://localhost/Program16_Result_Viewer/result.html
   (Do not double-click the files: they must be opened through http://localhost/.)

EXPECTED OUTPUT
   A mark sheet for R22CSE41 Riya Kumari: 7 subjects, Total 500/700, 71.43%, SGPA 7.76, PASS. The class summary lists 6 students; R22CSE46 has a back paper in 1 subject.

EXERCISE
   Add a "Topper" line showing the student with the highest SGPA.
