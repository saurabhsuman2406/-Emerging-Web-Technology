<?php
// Program 15: api.php
// The server side of the AJAX application. Every reply is XML.
//   GET  api.php?action=list&max=700&q=web   -> <library><book .../>...</library>
//   POST action=add     id,category,title,author,price,copies
//   POST action=update  id,copies
//   POST action=delete  id
//   GET  api.php?action=export               -> full table as a downloadable XML file
require "db.php";
header("Content-Type: application/xml; charset=UTF-8");

$action = isset($_REQUEST["action"]) ? $_REQUEST["action"] : "list";

// helper: send <response><status>..</status><message>..</message></response>
function reply($status, $message)
{
    $doc  = new DOMDocument("1.0", "UTF-8");
    $root = $doc->appendChild($doc->createElement("response"));
    $root->appendChild($doc->createElement("status"))->appendChild($doc->createTextNode($status));
    $root->appendChild($doc->createElement("message"))->appendChild($doc->createTextNode($message));
    echo $doc->saveXML();
    exit;
}

try {
    if ($action == "list" || $action == "export") {
        $max = isset($_GET["max"]) && $_GET["max"] !== "" ? (float) $_GET["max"] : 1000000;
        $q   = isset($_GET["q"]) ? "%" . $_GET["q"] . "%" : "%";
        $stmt = $db->prepare("SELECT id, category, title, author, price, copies FROM books
                              WHERE price <= ? AND (title LIKE ? OR author LIKE ?) ORDER BY id");
        $stmt->bind_param("dss", $max, $q, $q);
        $stmt->execute();
        $rows = $stmt->get_result();

        // MySQL rows -> XML with DOM objects
        $doc  = new DOMDocument("1.0", "UTF-8");
        $root = $doc->appendChild($doc->createElement("library"));
        $root->setAttribute("name", "GEC Munger Central Library");
        $root->setAttribute("count", $rows->num_rows);
        while ($r = $rows->fetch_assoc()) {
            $book = $root->appendChild($doc->createElement("book"));
            $book->setAttribute("id", $r["id"]);
            $book->setAttribute("category", $r["category"]);
            foreach (array("title", "author", "price", "copies") as $f) {
                $book->appendChild($doc->createElement($f))
                     ->appendChild($doc->createTextNode($r[$f]));
            }
        }
        if ($action == "export") {
            header("Content-Disposition: attachment; filename=books_export.xml");
        }
        $doc->formatOutput = true;
        echo $doc->saveXML();

    } elseif ($action == "add") {
        $id = trim($_POST["id"]);
        if ($id == "" || trim($_POST["title"]) == "") {
            reply("error", "ID and title are required");
        }
        $stmt = $db->prepare("INSERT INTO books VALUES (?, ?, ?, ?, ?, ?)");
        $price  = (float) $_POST["price"];
        $copies = (int) $_POST["copies"];
        $stmt->bind_param("ssssdi", $id, $_POST["category"], $_POST["title"], $_POST["author"], $price, $copies);
        $stmt->execute();
        reply("ok", "Book $id added");

    } elseif ($action == "update") {
        $copies = (int) $_POST["copies"];
        $stmt = $db->prepare("UPDATE books SET copies = ? WHERE id = ?");
        $stmt->bind_param("is", $copies, $_POST["id"]);
        $stmt->execute();
        reply("ok", "Copies of " . $_POST["id"] . " set to $copies");

    } elseif ($action == "delete") {
        $stmt = $db->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("s", $_POST["id"]);
        $stmt->execute();
        reply("ok", "Book " . $_POST["id"] . " deleted");

    } else {
        reply("error", "Unknown action");
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        reply("error", "A book with this ID already exists");   // duplicate primary key
    }
    reply("error", $e->getMessage());
}
?>
