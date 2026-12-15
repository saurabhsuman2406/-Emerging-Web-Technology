<?php
// Program 15: db.php - one place for the database login (XAMPP defaults)
// Change these four values if your MySQL user or password is different.
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "gec_library";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // errors become exceptions
try {
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $db->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    header("Content-Type: application/xml; charset=UTF-8");
    echo "<?xml version=\"1.0\"?><response><status>error</status><message>" .
         htmlspecialchars("Database connection failed. Did you run setup.sql? " . $e->getMessage()) .
         "</message></response>";
    exit;
}
?>
