<?php
// Program 10c: notice_build.php (= Program 3.5 of the book)
// Carries out the <xi:include> elements (with XPointer) in notice.xml
// Run: http://localhost/Program10_XLink_XPointer/notice_build.php
header("Content-Type: application/xml; charset=UTF-8");

$doc = new DOMDocument();
$doc->preserveWhiteSpace = false;

// load the DTD of included files too, so that ID-based pointers such as "B102" work
$doc->load("notice.xml", LIBXML_DTDLOAD | LIBXML_DTDATTR);

$doc->xinclude();              // replace every <xi:include> with the part it points to
$doc->formatOutput = true;     // indent the result neatly
echo $doc->saveXML();
?>
