<?php
/* 
Name: Manguera, Clark Lawrence N.
Date: 01/17/26
MDTM Hands-On Mod5
*/
$school = "HOLY ANGEL UNIVERSITY";

$name = "Clark Manguera";

$sampleText = "  PHP is powerful and flexible!  ";

$advancedText = "Learning PHP string functions is very useful.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>PHP Built-in String Functions</h1>


<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Lowercase (strtolower)</td>
        <td><?php echo strtolower($school); ?></td>
    </tr>
    <tr>
        <td>Uppercase (strtoupper)</td>
        <td><?php echo strtoupper($school); ?></td>
    </tr>
    <tr>
        <td>Capitalize (ucwords)</td>
        <td><?php echo ucwords(strtolower($school)); ?></td>
    </tr>
</table>


<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Number of Characters (strlen)</td>
        <td><?php echo strlen($name); ?></td>
    </tr>
    <tr>
        <td>Number of Words (str_word_count)</td>
        <td><?php echo str_word_count($name); ?></td>
    </tr>
</table>


<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left (ltrim)</td>
        <td><?php echo ltrim($sampleText); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right (rtrim)</td>
        <td><?php echo rtrim($sampleText); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from both sides (trim)</td>
        <td><?php echo trim($sampleText); ?></td>
    </tr>
    <tr>
        <td>String replace (str_replace)</td>
        <td><?php echo str_replace("powerful", "awesome", $sampleText); ?></td>
    </tr>
    <tr>
        <td>String ireplace (str_ireplace)</td>
        <td><?php echo str_ireplace("PHP", "Php", $sampleText); ?></td>
    </tr>
    <tr>
        <td>String repeat (str_repeat)</td>
        <td><?php echo str_repeat("PHP ", 3); ?></td>
    </tr>
</table>


<h2>Other Built-in String Functions</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Substring (substr)</td>
        <td><?php echo substr($advancedText, 0, 20); ?></td>
    </tr>
    <tr>
        <td>Find Position (strpos)</td>
        <td><?php echo strpos($advancedText, "PHP"); ?></td>
    </tr>
    <tr>
        <td>Shuffle String (str_shuffle)</td>
        <td><?php echo str_shuffle("HELLO"); ?></td>
    </tr>
    <tr>
        <td>HTML Entities (htmlentities)</td>
        <td><?php echo htmlentities("<b>Bold Text</b>"); ?></td>
    </tr>
    <tr>
        <td>Explode String (explode)</td>
        <td><?php print_r(explode(" ", "PHP is fun")); ?></td>
    </tr>
    <tr>
        <td>Implode Array (implode)</td>
        <td><?php echo implode(" | ", ["PHP", "HTML", "CSS"]); ?></td>
    </tr>
    <tr>
        <td>Word Wrap (wordwrap)</td>
        <td><?php echo wordwrap($advancedText, 15, "<br>"); ?></td>
    </tr>
    <tr>
        <td>String Compare (strcmp)</td>
        <td><?php echo strcmp("PHP", "php"); ?></td>
    </tr>
    <tr>
        <td>String Length (strlen)</td>
        <td><?php echo strlen($advancedText); ?></td>
    </tr>
</table>

</body>
</html>
