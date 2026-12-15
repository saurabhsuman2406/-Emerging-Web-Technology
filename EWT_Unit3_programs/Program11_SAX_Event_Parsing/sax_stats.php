<?php
// Program 11c: sax_stats.php
// An event-driven "XML inspector": counts elements and attributes, finds the
// depth of the tree and logs every event, without ever building a DOM tree.
// Run: http://localhost/Program11_SAX_Event_Parsing/sax_stats.php
//      add ?file=student.xml to inspect another file

$allowed = array("library.xml", "student.xml");   // only these files may be inspected
$file = isset($_GET["file"]) && in_array($_GET["file"], $allowed) ? $_GET["file"] : $allowed[0];

$counts   = array();   // element name => how many times it started
$attrs    = 0;         // total attributes seen
$depth    = 0;         // current depth
$maxDepth = 0;
$events   = array();   // log of the first 40 events

function logEvent($text)
{
    global $events;
    if (count($events) < 40) {
        $events[] = $text;
    }
}

function onStart($parser, $name, $attributes)
{
    global $counts, $attrs, $depth, $maxDepth;
    $counts[$name] = isset($counts[$name]) ? $counts[$name] + 1 : 1;
    $attrs += count($attributes);
    $depth++;
    if ($depth > $maxDepth) {
        $maxDepth = $depth;
    }
    logEvent(str_repeat("&nbsp;&nbsp;", $depth) . "startElement(<b>$name</b>)" .
             (count($attributes) ? " attrs=" . htmlspecialchars(json_encode($attributes)) : ""));
}

function onEnd($parser, $name)
{
    global $depth;
    logEvent(str_repeat("&nbsp;&nbsp;", $depth) . "endElement($name)");
    $depth--;
}

function onText($parser, $text)
{
    global $depth;
    if (trim($text) != "") {
        logEvent(str_repeat("&nbsp;&nbsp;", $depth + 1) . "characters(\"" . htmlspecialchars(trim($text)) . "\")");
    }
}

$parser = xml_parser_create("UTF-8");
xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, false);
xml_set_element_handler($parser, "onStart", "onEnd");
xml_set_character_data_handler($parser, "onText");

$error = "";
if (!xml_parse($parser, file_get_contents($file), true)) {
    $error = xml_error_string(xml_get_error_code($parser)) .
             " at line " . xml_get_current_line_number($parser);
}
xml_parser_free($parser);
arsort($counts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Program 11c: SAX statistics</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Program 11c: Event-driven XML Inspector</h1>
  <p>File: <?php echo htmlspecialchars($file); ?></p>
</header>
<main>
<p>Inspect:
<?php foreach ($allowed as $f) { ?>
  <a href="?file=<?php echo urlencode($f); ?>"><?php echo htmlspecialchars(basename($f)); ?></a> &nbsp;
<?php } ?>
</p>
<?php if ($error != "") { ?>
  <p class="err">XML error: <?php echo htmlspecialchars($error); ?></p>
<?php } ?>
<h2>Summary</h2>
<p>Different element names: <b><?php echo count($counts); ?></b>,
   total elements: <b><?php echo array_sum($counts); ?></b>,
   attributes: <b><?php echo $attrs; ?></b>,
   maximum depth: <b><?php echo $maxDepth; ?></b></p>
<table>
  <tr><th>Element</th><th>Occurrences</th></tr>
<?php foreach ($counts as $name => $n) { ?>
  <tr><td>&lt;<?php echo htmlspecialchars($name); ?>&gt;</td><td><?php echo $n; ?></td></tr>
<?php } ?>
</table>
<h2>Event log (first 40 events, in the order they fired)</h2>
<pre><?php echo implode("\n", $events); ?></pre>
</main>
</body>
</html>
