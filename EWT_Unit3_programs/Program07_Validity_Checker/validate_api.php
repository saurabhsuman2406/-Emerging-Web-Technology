<?php
// Program 7 (server part): validate_api.php
// Receives XML text by AJAX POST, checks well-formedness and validity,
// and replies with an XML report like:
//   <result><wellformed>yes</wellformed><valid>no</valid><error line="4">...</error></result>
header("Content-Type: application/xml; charset=UTF-8");

$xmlText = isset($_POST["xml"]) ? $_POST["xml"] : "";

// the reply is built with DOM objects (Section 3.4.1)
$out  = new DOMDocument("1.0", "UTF-8");
$root = $out->createElement("result");
$out->appendChild($root);

function addChild($out, $parent, $name, $text, $line = null)
{
    $el = $out->createElement($name);
    $el->appendChild($out->createTextNode($text));
    if ($line !== null) {
        $el->setAttribute("line", $line);
    }
    $parent->appendChild($el);
}

libxml_use_internal_errors(true);
$doc = new DOMDocument();

// Gate 1: well-formed?  (LIBXML_NONET: never fetch DTDs from the Internet)
if (trim($xmlText) == "" || !$doc->loadXML($xmlText, LIBXML_NONET)) {
    addChild($out, $root, "wellformed", "no");
    foreach (libxml_get_errors() as $e) {
        addChild($out, $root, "error", trim($e->message), $e->line);
    }
    if (trim($xmlText) == "") {
        addChild($out, $root, "error", "No XML received", 0);
    }
} else {
    addChild($out, $root, "wellformed", "yes");
    libxml_clear_errors();

    // Gate 2: valid?  A relative DTD such as "library.dtd" is looked up
    // in the samples folder, where library.dtd is kept.
    $doc->documentURI = __DIR__ . "/samples/pasted.xml";
    if ($doc->doctype == null) {
        addChild($out, $root, "valid", "no DTD");
    } elseif ($doc->validate()) {
        addChild($out, $root, "valid", "yes");
    } else {
        addChild($out, $root, "valid", "no");
        foreach (libxml_get_errors() as $e) {
            addChild($out, $root, "error", trim($e->message), $e->line);
        }
    }
}
libxml_clear_errors();

$out->formatOutput = true;
echo $out->saveXML();
?>
