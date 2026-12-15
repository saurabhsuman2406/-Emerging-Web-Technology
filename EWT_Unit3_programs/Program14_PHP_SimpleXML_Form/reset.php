<?php
// Program 14: reset.php - restore books_data.xml from books_original.xml
copy("books_original.xml", "books_data.xml");
header("Location: books.php?msg=" . urlencode("Data file reset to the original 4 books."));
exit;
?>
