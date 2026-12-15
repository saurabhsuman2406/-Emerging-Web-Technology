<?php
// Program 14: books.php
// Server-side XML scripting with PHP SimpleXML: read, search (XPath) and
// show a form that adds a book to books_data.xml (handled by add_book.php).
// Run: http://localhost/Program14_PHP_SimpleXML_Form/books.php

$lib = simplexml_load_file("books_data.xml") or die("Cannot load books_data.xml");

// optional search by author word: books.php?author=Prem
$author = isset($_GET["author"]) ? trim($_GET["author"]) : "";
if ($author != "") {
    $safe  = str_replace(array("'", '"'), "", $author);          // keep the XPath safe
    $books = $lib->xpath("//book[author[contains(., '$safe')]]");
} else {
    $books = $lib->book;
}

$message = isset($_GET["msg"]) ? $_GET["msg"] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Program 14: PHP SimpleXML</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1><?php echo htmlspecialchars($lib["name"]); ?></h1>
  <p>Program 14: reading and changing XML on the server with PHP</p>
</header>
<main>
<?php if ($message != "") { ?>
  <p class="note"><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="get">
  Author contains: <input name="author" value="<?php echo htmlspecialchars($author); ?>">
  <input type="submit" value="Search">
  <a href="books.php">Show all</a>
</form>

<table>
  <tr><th>ID</th><th>Title</th><th>Author(s)</th><th>Price</th><th>Copies</th><th>Value (Rs)</th></tr>
<?php
$total = 0;
foreach ($books as $b) {
    $authors = array();
    foreach ($b->author as $a) {
        $authors[] = (string) $a;
    }
    $value  = (float) $b->price * (int) $b->copies;
    $total += $value;
?>
  <tr>
    <td><?php echo htmlspecialchars($b["id"]); ?></td>
    <td><?php echo htmlspecialchars($b->title); ?></td>
    <td><?php echo htmlspecialchars(implode(", ", $authors)); ?></td>
    <td><?php echo htmlspecialchars($b->price); ?></td>
    <td><?php echo htmlspecialchars($b->copies); ?></td>
    <td><?php echo number_format($value); ?></td>
  </tr>
<?php } ?>
  <tr><th colspan="5">Total value of books shown</th><th><?php echo number_format($total); ?></th></tr>
</table>

<h2>Add a book</h2>
<form method="post" action="add_book.php">
  ID <input name="id" size="5" value="B105" required>
  Category <select name="category"><option>textbook</option><option>reference</option><option>novel</option></select><br>
  Title <input name="title" size="30" required>
  Author <input name="author" size="20" required><br>
  Price <input name="price" type="number" min="1" required>
  Copies <input name="copies" type="number" min="0" required>
  <input type="submit" value="Add book">
</form>
<p><small>The new book is checked against library.dtd before it is saved.
Try an ID that already exists (for example B101) to see validation reject it.
<a href="reset.php">Reset the data file</a></small></p>
</main>
</body>
</html>
