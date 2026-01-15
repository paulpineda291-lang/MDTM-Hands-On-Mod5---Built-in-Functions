<?php
$school = "HOLY ANGEL UNIVERSITY";
$name   = "Paul Christian Pineda"; 
$text   = "   I love Butternut   ";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h2> PHP Built in Function</h2>
</body>
<table>
    <tr>
        <th colspan="2">Changing the Case of Characters</th>
    </tr>
    <tr>
        <td>Lowercase</td>
        <td><?= strtolower($school); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?= strtoupper($school); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?= ucwords(strtolower($school)); ?></td>
    </tr>

    <tr>
        <th colspan="2">Counting Characters and Words</th>
    </tr>
    <tr>
        <td>Number of Characters</td>
        <td><?= strlen($name); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?= str_word_count($name); ?></td>
    </tr>

    <tr>
        <th colspan="2">Removing and Replacing Characters</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left</td>
        <td>"<?= ltrim($text); ?>"</td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td>"<?= rtrim($text); ?>"</td>
    </tr>
    <tr>
        <td>Remove whitespaces from left and right</td>
        <td>"<?= trim($text); ?>"</td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?= str_replace("University", "College", $school); ?></td>
    </tr>
    <tr>
        <td>String repeat</td>
        <td><?= str_repeat("HAU ", 3); ?></td>
    </tr>

    <tr>
        <th colspan="2">Other Built-in Functions</th>
    </tr>
    <tr>
        <td>String length</td>
        <td><?= strlen($school); ?></td>
    </tr>
    <tr>
        <td>Substring</td>
        <td><?= substr($school, 0, 10); ?></td>
    </tr>
    <tr>
        <td>Find position of word</td>
        <td><?= strpos($school, "ANGEL"); ?></td>
    </tr>
    <tr>
        <td>Reverse string</td>
        <td><?= strrev($name); ?></td>
    </tr>
    <tr>
        <td>String shuffle</td>
        <td><?= str_shuffle("Candy Store"); ?></td>
    </tr>
    <tr>
        <td>Compare strings</td>
        <td><?= strcmp($school, "HOLY ANGEL UNIVERSITY"); ?></td>
    </tr>
    <tr>
        <td>Uppercase first character</td>
        <td><?= ucfirst(strtolower($school)); ?></td>
    </tr>
    <tr>
        <td>Lowercase first character</td>
        <td><?= lcfirst($school); ?></td>
    </tr>

    <tr>
        <td>String pad</td>
        <td><?= str_pad("HAU", 10, "*"); ?></td>
    </tr>
    <tr>
        <td> Character at position</td>
        <td><?= $school[0]; ?> </td>
    </tr>
    <tr>
        <td>String contains</td>
        <td><?= str_contains($school, "HOLY") ? "Yes" : "No"; ?></td>
    </tr>
<tr>
        <td>Starts with</td>
        <td><?= str_starts_with($school, "HOLY") ? "Yes" : "No"; ?></td>
    </tr>
    <tr>
        <td>Ends with</td>
        <td><?= str_ends_with($school, "UNIVERSITY") ? "Yes" : "No"; ?></td>
    </tr>
    <tr>
        <td>String to array (explode)</td>
        <td><?= implode(", ", explode(" ", $school)); ?></td>
    </tr>
    <tr>
    <tr>
        <td>Strip tags</td>
        <td><?= strip_tags("<b>HAU</b>"); ?></td>
    </tr>
    <tr>
        <td>Array pop (remove last element)</td>
        <td><?php $arr = explode(" ", $school); array_pop($arr); ?><?= implode(" ", $arr); ?></td>
    </tr>
    tr>
        <td>Array shift (remove first element)</td>
        <td><?php $arr = explode(" ", $school); array_shift($arr); ?><?= implode(" ", $arr); ?></td>
    </tr>
</table>
</body>
</html>