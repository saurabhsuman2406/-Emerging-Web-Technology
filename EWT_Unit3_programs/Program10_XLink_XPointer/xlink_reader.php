<?php
// Program 10b: xlink_reader.php
// Reads the extended XLink in courselinks.xml and prints its locators and arcs.
// Run: http://localhost/Program10_XLink_XPointer/xlink_reader.php
$XLINK = "http://www.w3.org/1999/xlink";   // the XLink namespace URI

$doc = new DOMDocument();
$doc->load("courselinks.xml") or die("Cannot load courselinks.xml");

$locators = array();   // label => element
$arcs     = array();
foreach ($doc->documentElement->childNodes as $node) {
    if ($node->nodeType != XML_ELEMENT_NODE) {
        continue;                                  // skip whitespace and comments
    }
    $type = $node->getAttributeNS($XLINK, "type");  // read a namespaced attribute
    if ($type == "locator") {
        $locators[$node->getAttributeNS($XLINK, "label")] = $node;
    } elseif ($type == "arc") {
        $arcs[] = $node;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Program 10b: Extended XLink reader</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Program 10b: Reading an Extended XLink with PHP</h1>
  <p>getAttributeNS() reads attributes from the XLink namespace</p>
</header>
<main>
<h2>Locators (resources)</h2>
<table>
  <tr><th>Element</th><th>xlink:label</th><th>xlink:title</th><th>xlink:href</th><th>File</th><th>XPointer</th></tr>
<?php foreach ($locators as $label => $loc) {
    $href  = $loc->getAttributeNS($XLINK, "href");
    $parts = explode("#", $href, 2);            // split "file.xml#pointer"
?>
  <tr>
    <td>&lt;<?php echo $loc->nodeName; ?>&gt;</td>
    <td><?php echo htmlspecialchars($label); ?></td>
    <td><?php echo htmlspecialchars($loc->getAttributeNS($XLINK, "title")); ?></td>
    <td><?php echo htmlspecialchars($href); ?></td>
    <td><?php echo htmlspecialchars($parts[0]); ?></td>
    <td><?php echo isset($parts[1]) ? htmlspecialchars($parts[1]) : "-"; ?></td>
  </tr>
<?php } ?>
</table>

<h2>Arcs (directions of travel)</h2>
<table>
  <tr><th>Arc</th><th>From</th><th></th><th>To</th><th>show</th><th>actuate</th></tr>
<?php foreach ($arcs as $arc) {
    $from = $arc->getAttributeNS($XLINK, "from");
    $to   = $arc->getAttributeNS($XLINK, "to");
?>
  <tr>
    <td>&lt;<?php echo $arc->nodeName; ?>&gt;</td>
    <td><?php echo htmlspecialchars($locators[$from]->getAttributeNS($XLINK, "title")); ?></td>
    <td>&rarr;</td>
    <td><?php echo htmlspecialchars($locators[$to]->getAttributeNS($XLINK, "title")); ?></td>
    <td><?php echo htmlspecialchars($arc->getAttributeNS($XLINK, "show")); ?></td>
    <td><?php echo htmlspecialchars($arc->getAttributeNS($XLINK, "actuate")); ?></td>
  </tr>
<?php } ?>
</table>
<p class="note">One link element connects <?php echo count($locators); ?> resources through
<?php echo count($arcs); ?> arcs. An HTML &lt;a&gt; link can join only two.</p>
</main>
</body>
</html>
