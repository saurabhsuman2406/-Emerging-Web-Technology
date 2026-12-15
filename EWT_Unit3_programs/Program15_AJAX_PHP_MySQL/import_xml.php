<?php
// Program 15: import_xml.php
// Reads library.xml (kept in this folder) with SimpleXML and copies every book into MySQL.
// Run once after setup.sql: http://localhost/Program15_AJAX_PHP_MySQL/import_xml.php
require "db.php";
header("Content-Type: text/plain; charset=UTF-8");

$lib  = simplexml_load_file("library.xml") or die("Cannot load library.xml");
$stmt = $db->prepare("REPLACE INTO books (id, category, title, author, price, copies)
                      VALUES (?, ?, ?, ?, ?, ?)");
$n = 0;
foreach ($lib->book as $b) {
    $authors = array();
    foreach ($b->author as $a) {
        $authors[] = (string) $a;            // a book may have several <author> elements
    }
    $id     = (string) $b["id"];
    $cat    = (string) $b["category"];
    $title  = (string) $b->title;
    $author = implode(", ", $authors);
    $price  = (float) $b->price;
    $copies = (int) $b->copies;
    $stmt->bind_param("ssssdi", $id, $cat, $title, $author, $price, $copies);
    $stmt->execute();
    $n++;
    echo "Imported $id: $title\n";
}
echo "$n books imported into MySQL table gec_library.books\n";
echo "Now open books.html\n";
$stmt->close();
$db->close();
?>
