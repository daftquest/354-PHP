<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>PHP Loops Example</title>
        <link rel="stylesheet" href="../presentationstyle.css">

    </head>

<body>
<section class="maincontent">
    <h1>
        PHP Loops example
    </h1>
    <p>
        PHP allows you to write code, and echo results into the tag the PHP is embedded in.<br>
        Here, a for loop is ran to print results into a p tag.
    </p>
    <p class="codeoutput">
    <?php

    echo "<strong>A list of fruits to show a foreach loop.</strong><br>";
    $foods = ["apple", "banana", "coconut", "durian"];

    foreach ($foods as $value) {
        echo "$value<br>";
    }

    echo "<br><strong>Incrementing with a for loop.</strong><br>";

    $i = 0;
    for ($i = 0; $i < 5; $i++) {
        echo "I can count to $i<br>";
    }
    $i--;
    echo "I can only count to $i.<br>";
    ?>
    </p>
</section>
</body>
</html>