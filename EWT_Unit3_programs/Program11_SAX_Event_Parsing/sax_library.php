<?php
// Program 11b: sax_library.php (= Program 3.7 of the book)
// Run: http://localhost/Program11_SAX_Event_Parsing/sax_library.php
// Lists every book and totals the copies, using parser events
header("Content-Type: text/plain; charset=UTF-8");

$text  = "";   // text of the element being read
$title = "";   // title of the current book
$total = 0;    // running total of copies

function startTag($parser, $name, $attrs)
{
    global $text;
    $text = "";                                  // clear old text
    if ($name == "book") {
        echo "[" . $attrs["id"] . "] ";
    }
}

function endTag($parser, $name)
{
    global $text, $title, $total;
    if ($name == "title") {
        $title = trim($text);
    }
    if ($name == "copies") {
        $c = (int) trim($text);
        $total = $total + $c;
        echo "$title : $c copies\n";
    }
}

function textData($parser, $data)
{
    global $text;
    $text .= $data;                              // text may arrive in pieces
}

$parser = xml_parser_create();
xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, false);
xml_set_element_handler($parser, "startTag", "endTag");
xml_set_character_data_handler($parser, "textData");

echo "Reading catalogue...\n";
$fp = fopen("library.xml", "r") or die("Cannot open library.xml");
while (!feof($fp)) {
    $chunk = fread($fp, 4096);                   // feed the file 4 KB at a time
    if (!xml_parse($parser, $chunk, feof($fp))) {
        die("XML error: " . xml_error_string(xml_get_error_code($parser)) .
            " at line " . xml_get_current_line_number($parser));
    }
}
fclose($fp);
xml_parser_free($parser);
echo "Total copies = $total\n";
?>
