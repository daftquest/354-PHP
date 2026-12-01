<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>PHP Variable Example</title>
        <link rel="stylesheet" href="../presentationstyle.css">

    </head>

<body>
<section class="maincontent">
<h1>
    PHP Type Conversions
</h1>
<p>
    Similarly to Python, PHP uses implicit type conversions. Types are automatically converted without the programmer needing to ever explicitly define their type.<br>
    This conversion is done during runtime, PHP calls this <a href="www.php.net/manual/en/language.types.type-juggling.php" target="_blank">type juggling.</a>
</p>
<p class="codeoutput">
<?php
    //We first assign myvalue to a string
    $myvalue = "Jacob";
    echo "$myvalue<br>";
    //Then change its type to an integer
    $myvalue = 4;
    echo "$myvalue<br>";
    $myvalue = $myvalue + 2;
    echo "$myvalue<br>";

    //This automatic conversion also works in the middle of an operation.
    $myvalue = 1 + "1";
    echo "<br>1 + \"1\" is $myvalue";
?>
</p>