<?php
// Program 7 (file version, = Program 3.2 of the book): validate.php
// Run: http://localhost/Program07_Validity_Checker/validate.php
// Checks well-formedness (Gate 1) and validity against the DTD (Gate 2)
header("Content-Type: text/plain; charset=UTF-8");   // show plain text in the browser

function checkXML($file)
{
    libxml_use_internal_errors(true);   // collect errors instead of printing warnings
    $doc = new DOMDocument();

    // Gate 1: is the document well-formed?
    if (!$doc->load($file)) {
        $errors = libxml_get_errors();
        $e = $errors[0];
        echo "$file: NOT well-formed, line " . $e->line . ": " . trim($e->message) . "\n";
        libxml_clear_errors();
        return;
    }

    // Gate 2: does it follow the DTD named in <!DOCTYPE>?
    if ($doc->validate()) {
        echo "$file: well-formed and VALID\n";
    } else {
        echo "$file: well-formed but INVALID\n";
        foreach (libxml_get_errors() as $e) {
            echo "   line " . $e->line . ": " . trim($e->message) . "\n";
        }
    }
    libxml_clear_errors();
}

checkXML("samples/library.xml");
checkXML("samples/bad_library.xml");
checkXML("samples/e2_missing_end_tag.xml");
checkXML("samples/students_internal_invalid.xml");
?>
