<?php
// Program 14: add_book.php
// Receives the form, adds a <book> to books_data.xml with DOM methods,
// validates the result against the DTD, and saves only if it is valid.

$file = "books_data.xml";

if ($_SERVER["REQUEST_METHOD"] != "POST") {     // opened directly: go back to the form
    header("Location: books.php");
    exit;
}

// 1. read the form (trim spaces)
$id       = trim($_POST["id"]);
$category = trim($_POST["category"]);
$title    = trim($_POST["title"]);
$author   = trim($_POST["author"]);
$price    = trim($_POST["price"]);
$copies   = trim($_POST["copies"]);

// 2. load the XML into a DOM tree
$doc = new DOMDocument();
$doc->preserveWhiteSpace = false;
$doc->formatOutput = true;
$doc->load($file);

// 3. build the new element in the order the DTD expects
$book = $doc->createElement("book");
$book->setAttribute("id", $id);
$book->setAttribute("category", $category);
foreach (array("title" => $title, "author" => $author, "price" => $price, "copies" => $copies) as $tag => $value) {
    $el = $doc->createElement($tag);
    $el->appendChild($doc->createTextNode($value));    // escapes & and < safely
    $book->appendChild($el);
}
$doc->documentElement->appendChild($book);

// 4. validate before saving
libxml_use_internal_errors(true);
if ($doc->validate()) {
    $doc->save($file);
    $msg = "Book $id saved. The file is still valid.";
} else {
    $errors = array();
    foreach (libxml_get_errors() as $e) {
        $errors[] = trim($e->message);
    }
    $msg = "NOT saved, the new data breaks the DTD: " . implode(" | ", $errors);
}
libxml_clear_errors();

// 5. go back to the list and show the message
header("Location: books.php?msg=" . urlencode($msg));
exit;
?>
