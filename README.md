# Emerging Web Technology (EWT)

**Book chapters, notes, lab programs and exam practice for Emerging Web Technology (Theory + Lab)**
B.Tech 5th Semester, **CSE (AI)** and **CSE (Data Science)**, Bihar Engineering University (BEU), Patna
Syllabus: Session 2024–2028 onwards

> The same EWT syllabus (theory and lab) is prescribed for **CSE (AI) 5th Semester** and **CSE (DS) 5th Semester**, so this repository serves students of both branches.

**Author:** Dr. Saurabh Suman <!-- full name -->, Assistant Professor, Department of CSE, Government Engineering College (GEC), Munger

<!-- Badges (optional): replace <user>/<repo> once the repository name is final -->
<!-- ![License](https://img.shields.io/github/license/<user>/<repo>) ![Stars](https://img.shields.io/github/stars/<user>/<repo>) -->

---

## Contents

- [About this repository](#about-this-repository)
- [Course at a glance](#course-at-a-glance)
- [Theory syllabus (6 units)](#theory-syllabus-6-units)
- [Lab syllabus (12 experiments)](#lab-syllabus-12-experiments)
- [Chapter status and downloads](#chapter-status-and-downloads)
- [Repository structure](#repository-structure)
- [Lab setup (XAMPP)](#lab-setup-xampp)
- [How to run a lab program](#how-to-run-a-lab-program)
- [Recommended books](#recommended-books)
- [How students should use this repository](#how-students-should-use-this-repository)
- [Feedback and contributions](#feedback-and-contributions)
- [License](#license)

---

## About this repository

This repository holds a unit-wise textbook for **Emerging Web Technology**, written to follow the BEU syllabus topic by topic. Each chapter is written in simple language for students and includes:

- clear definitions with real-life (Indian context) examples
- diagrams, figures and tested code listings
- "Remember" points for quick revision
- hands-on lab activities
- exam practice: MCQs with answers, 2-mark short questions and 7/14-mark long questions in the BEU end-semester pattern (70 marks)

Every chapter that has practical work ships with a **ZIP of ready-to-run lab programs**. Each program is a separate, self-contained folder with its own data, CSS, SQL (where needed) and its own README (aim, concepts, files, step-by-step "develop it yourself", run URL, expected output and an exercise).

**Technology stack used in all programs:** HTML, CSS, JavaScript, PHP, MySQL and AJAX, run on **XAMPP** (Apache + PHP + MySQL).

---

## Course at a glance

| Course | Type | L-T-P | Credits | End-Sem (ESE) | Internal (IA) |
|---|---|---|---|---|---|
| Emerging Web Technology | Theory | 3-0-0 | 3 | 70 | 30 |
| Emerging Web Technology Lab | Practical | 0-0-2 | 1 | 30 | 20 |

Applies to: **B.Tech CSE (AI), Semester V** and **B.Tech CSE (DS), Semester V**, BEU Patna.

---

## Theory syllabus (6 units)

### Unit 1: Web Basics, Client/Server Computing and Markup Languages (6 hrs)
- **Web Basics:** Introduction, Concept of Internet, History of Internet, Protocols of Internet, World Wide Web, URL, Web Server, Web Browser
- **Recent Web technologies:** A case study on WWW, Web 2.0 etc.
- **Client/Server Computing:** C/S Computing, Middleware, Fat Client vs Fat Server, N-tiered Software Architecture
- **Markup Languages:** Markup languages and their grammars, SGML, DTD Resources, HTML, CSS, XML, XSL, Query Languages for XML

### Unit 2: HTML and Dynamic HTML (7 hrs)
- **HTML:** Introduction, History of HTML, Structure of HTML Document: Text Basics, Images and Multimedia, Links and Webs, Document Layout
- **Cascading Style Sheets:** HTML 4 style sheet features
- Creating Forms, Frames and Tables
- **Dynamic HTML:** Introduction of DHTML, HTML vs DHTML, Advantages of DHTML, CSS of DHTML, Event Handling, Data Binding, Browser Object Models

### Unit 3: XML Introduction and Programming (7 hrs)
- **Introduction of XML:** Some current applications of XML, Features of XML, Anatomy of an XML document, The XML Declaration, Element Tags (nesting and structure), XML text and text formatting elements, Table element, Markup Elements and Attributes
- **Document Type Definition (DTD)** and its types
- **XML Programming:** XML Objects, Checking Validity, Understanding XLinks, XPointer, Event-driven Programming, XML Scripting

### Unit 4: XML Presentation Technology, XML Processor, JavaScript and XMLHttpRequest (8 hrs)
- **XML with Style Sheet Technologies:** Concept of XSL
- **XML Schema:** Importance of XML Schema, Creating Elements in XML Schema, XML Schema Types
- **XML Processor:** Introduction, Components of an XML processor, Concept of DOM and SAX
- **JavaScript:** Introduction, JavaScript characteristics, Objects in JavaScript, Dynamic HTML with JavaScript
- **XMLHttpRequest:** Introduction, The XMLHttpRequest Object, Events for the XMLHttpRequest Object, Request Object, Response Object

### Unit 5: AJAX (7 hrs)
- **AJAX Introduction:** AJAX Components, Handling Dynamic HTML with AJAX, CSS to Define Look and Feel, Understanding the XML Markup, XMLHttpRequest
- **AJAX using XML and XMLHttpRequest:** Accessing, Creating and Modifying XML Nodes, Loading XML Data into an HTML Page, Receiving XML Responses, Handling Response XML

### Unit 6: PHP, AJAX with Database, and ASP (7 hrs)
- **PHP Introduction and AJAX with Database:** PHP Introduction, Structure of PHP, PHP Functions, AJAX with PHP, PHP Code and the Complete AJAX Example, AJAX Database, Working of AJAX with PHP, AJAX PHP Database Form, AJAX PHP MySQL Select Query
- **Active Server Pages (ASP) and ASP Database Connectivity:** Introduction of ASP, ASP Variables, ASP Control Structures, ASP Objects' Properties and Methods, ASP Components, ASP Database Connection, ASP Scripting Components

---

## Lab syllabus (12 experiments)

| No. | Experiment | Related unit |
|---|---|---|
| 1 | Design and develop a static website using HTML, incorporating headings, paragraphs, lists, hyperlinks, images and multimedia elements | 2 |
| 2 | Develop web pages using HTML forms, tables, frames and various input controls | 2 |
| 3 | Design and implement web pages using CSS, including selectors, layouts, styling and formatting | 2 |
| 4 | Develop interactive web pages using JavaScript, incorporating functions, objects, event handling and form validation | 4 |
| 5 | Develop a Dynamic HTML (DHTML) application using HTML, CSS, JavaScript and the Browser Object Model (BOM) | 2, 4 |
| 6 | Create well-formed and valid XML documents using Document Type Definition (DTD) and XML Schema | 3, 4 |
| 7 | Develop XML applications using DOM, SAX, XSL and XML parsing techniques | 3, 4 |
| 8 | Develop a web application using JavaScript and XMLHttpRequest to retrieve and display data dynamically | 4 |
| 9 | Design an AJAX-based application using XML for asynchronous data exchange and dynamic web page updates | 5 |
| 10 | Develop server-side web applications using PHP, implementing variables, functions, control structures and form handling | 6 |
| 11 | Develop a database-driven web application using PHP, MySQL and AJAX for inserting, retrieving, updating and deleting records | 6 |
| 12 | Develop a dynamic web application using ASP, incorporating scripting, ASP objects, components and database connectivity | 6 |

---

## Chapter status and downloads

| Unit | Chapter | Book (PDF) | Lab programs | Status |
|---|---|---|---|---|
| 1 | Web Basics, C/S Computing and Markup Languages | [EWT_Unit1_Web_Basics_CS_Computing_Markup.pdf](<!-- LINK -->) | Hands-on activities inside the chapter | ✅ Drafted |
| 2 | HTML and Dynamic HTML | _Coming soon_ | _Coming soon_ | ⏳ Upcoming |
| 3 | XML Introduction and Programming | [EWT_Unit3_XML_Introduction_and_Programming.pdf](<!-- LINK -->) | [EWT_Unit3_XML_Lab.zip](<!-- LINK -->) (16 programs) | ✅ Drafted |
| 4 | XML Presentation, XML Processor, JavaScript and XMLHttpRequest | _Coming soon_ | _Coming soon_ | ⏳ Upcoming |
| 5 | AJAX | _Coming soon_ | _Coming soon_ | ⏳ Upcoming |
| 6 | PHP, AJAX with Database, and ASP | _Coming soon_ | _Coming soon_ | ⏳ Upcoming |

### Unit 3 lab programs

All 16 programs run on XAMPP and use only HTML, CSS, JavaScript, PHP, MySQL and AJAX.

| Program | Topic | Book section | Lab experiment |
|---|---|---|---|
| Program01_WellFormed_XML | Well-formed XML document | 3.2.1–3.2.3 | 6 |
| Program02_Text_Formatting | XML text and text formatting elements | 3.2.4 | 6 |
| Program03_Table_Element | Table element | 3.2.5 | 6 |
| Program04_Elements_vs_Attributes | Elements vs attributes | 3.2.6 | 6 |
| Program05_Internal_DTD | Internal DTD | 3.3 | 6 |
| Program06_External_DTD | External DTD | 3.3.6 | 6 |
| Program07_Validity_Checker | Checking validity (PHP DOMDocument) | 3.4.2 | 6, 7, 9 |
| Program08_DOM_CRUD | DOM: create, read, update, delete nodes | 3.4.1 | 7, 8 |
| Program09_DOM_Node_Explorer | Exploring the DOM tree | 3.4.1 | 7 |
| Program10_XLink_XPointer | XLink and XPointer | 3.4.3–3.4.4 | 7 |
| Program11_SAX_Event_Parsing | Event-driven (SAX-style) parsing in PHP | 3.4.5 | 7 |
| Program12_XHR_Events | XMLHttpRequest events | 3.4.5 | 8 |
| Program13_XML_Scripting_Catalogue | XML scripting: book catalogue | 3.4.6 | 8 |
| Program14_PHP_SimpleXML_Form | PHP SimpleXML with a form | 3.4.6 | 7, 10 |
| Program15_AJAX_PHP_MySQL | AJAX + PHP + MySQL (database `gec_library`) | 3.4.6 | 9, 11 |
| Program16_Result_Viewer | Mini project: result viewer | 3.5 | 8 |

---

## Repository structure

<!-- Adjust to the final layout of the repository -->

```
EWT/
├── README.md
├── syllabus/
│   └── CSE_AI_DS_5th_Semester_EWT_Syllabus.pdf
├── Unit1_Web_Basics/
│   └── EWT_Unit1_Web_Basics_CS_Computing_Markup.pdf
├── Unit2_HTML_DHTML/                 (upcoming)
├── Unit3_XML/
│   ├── EWT_Unit3_XML_Introduction_and_Programming.pdf
│   └── EWT_Unit3_XML_Lab/            (also as EWT_Unit3_XML_Lab.zip)
│       ├── index.html                (home page for all programs)
│       ├── README.txt                (XAMPP setup and run order)
│       ├── Program01_WellFormed_XML/
│       ├── ...
│       ├── Program16_Result_Viewer/
│       └── single_program_zips/      (one ZIP per program, for one lab session)
├── Unit4_XML_Schema_JS_XHR/          (upcoming)
├── Unit5_AJAX/                       (upcoming)
└── Unit6_PHP_AJAX_DB_ASP/            (upcoming)
```

---

## Lab setup (XAMPP)

**You need:**
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP 8 + MySQL/MariaDB)
- A modern browser (Chrome, Edge or Firefox)
- A code editor (VS Code or Notepad++)

**Steps:**
1. Install XAMPP and open the **XAMPP Control Panel**.
2. Start **Apache**. Start **MySQL** too for programs that use a database.
3. Copy a program folder into `C:\xampp\htdocs\` (Linux: `/opt/lampp/htdocs/`).
4. Open it in the browser through `http://localhost/...`.

> **Important:** Do not double-click the HTML files. XML loaded by JavaScript and all PHP files work only through `http://localhost/...`, not `file://`.

---

## How to run a lab program

Example: Unit 3, Program 07

1. Copy `Program07_Validity_Checker` into `C:\xampp\htdocs\`.
2. Start Apache in XAMPP.
3. Read the program's `README.txt` and open the URL it gives, for example
   `http://localhost/Program07_Validity_Checker/validator.html`

**Programs with a database** (for example Unit 3, Program 15):
open phpMyAdmin (`http://localhost/phpmyadmin`) → **SQL** tab → paste the program's `setup.sql` → **Go**. If your MySQL `root` user has a password, update it in the program's `db.php`.

**Troubleshooting**

| Problem | Likely cause and fix |
|---|---|
| Page stuck on "Loading..." or empty table | Opened from disk (`file://`). Use `http://localhost/...` |
| PHP code shown as plain text | Apache is not running, or the URL is not `http://localhost/...` |
| "Database connection failed" | Start MySQL, run `setup.sql`, check `db.php` |
| Port 80 busy | Change Apache's port in XAMPP and use `http://localhost:8080/...` |

---

## Recommended books

1. Jeffrey C. Jackson, *Web Technologies: A Computer Science Perspective*, Pearson Education
2. Ralph Moseley and M. T. Savaliya, *Developing Web Applications*, Wiley-India
3. *Web Technologies, Black Book*, Dreamtech Press
4. Joel Sklar, *Web Design*, Cengage Learning
5. B. M. Harwani, *Developing Web Applications in PHP and AJAX*, McGraw Hill
6. Eric T. Freeman and Elisabeth Robson, *Head First JavaScript Programming*, O'Reilly Media
7. L. Beighley and Michael Morrison, *Head First PHP & MySQL*, O'Reilly Media
8. B. Basham, Kathy Sierra and Bert Bates, *Head First Servlets and JSP*, O'Reilly Media
9. R. M. Riordan, *Head First Ajax*, O'Reilly Media
10. Jon Duckett, *Web Design with HTML, CSS, JavaScript and jQuery Set*, Wiley

---

## How students should use this repository

1. **Read** the chapter PDF for the unit being taught in class.
2. **Practise** each lab program: first create an empty folder and build the files yourself using the "Develop it yourself" steps in the program's README, then compare with the given files.
3. **Do the exercise** given at the end of each program's README.
4. **Revise** with the "Remember" boxes and solve the exam-practice section (MCQs, short and long questions) at the end of each chapter.

---

## Feedback and contributions

Found a mistake, a broken program or have a suggestion? Please open an [issue](<!-- LINK: repo issues page -->) with the unit, page or program number. Students and teachers are welcome to suggest improvements.

---

## License

<!-- Choose one, for example:
     CC BY-NC-SA 4.0 for the book chapters (free to share and adapt for non-commercial use, with credit)
     MIT for the lab program code -->
_License to be decided._

© 2026 Saurabh <!-- full name -->, GEC Munger. Sample data used in programs (books, students, marks, trains) is made up for practice.

