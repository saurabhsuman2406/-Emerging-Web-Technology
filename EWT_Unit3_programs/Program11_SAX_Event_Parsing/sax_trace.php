<?php
// Program 11a: sax_trace.php (= Program 3.6 of the book)
// Run: http://localhost/Program11_SAX_Event_Parsing/sax_trace.php
// Shows the events fired by PHP's event-based (SAX-style) XML parser
header("Content-Type: text/plain; charset=UTF-8");

// Handler for a start tag: receives the tag name and its attributes
function onStart($parser, $name, $attrs)
{
    echo "START $name";
    foreach ($attrs as $key => $value) {
        echo "  ($key = $value)";
    }
    echo "\n";
}

// Handler for an end tag
function onEnd($parser, $name)
{
    echo "END   $name\n";
}

// Handler for text between tags
function onText($parser, $text)
{
    if (trim($text) != "") {               // skip pure whitespace
        echo "  TEXT '" . trim($text) . "'\n";
    }
}

$xml = '<book id="B101"><title>Web Technologies</title><price>650</price></book>';

$parser = xml_parser_create();                                     // 1. create the parser
xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, false);    // keep tag names as written
xml_set_element_handler($parser, "onStart", "onEnd");              // 2. register handlers
xml_set_character_data_handler($parser, "onText");

if (!xml_parse($parser, $xml, true)) {                             // 3. parse: events fire now
    echo "XML error: " . xml_error_string(xml_get_error_code($parser)) .
         " at line " . xml_get_current_line_number($parser) . "\n";
}
xml_parser_free($parser);                                          // 4. release memory
?>
