<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>PHP Parameter Passing Example</title>
        <link rel="stylesheet" href="../presentationstyle.css">

    </head>

<body>
<section class="maincontent">
    <h1>
        PHP Parameter Passing Example
    </h1>
    <p>
        By default, PHP passes variables by value. The value of the actual is copied and assigned to the formal. At return time, the formal is deallocated.<br>
        However, you can use the & tag in a function's parameters to instead force PHP to pass by reference.
    </p>
    <p class="codeoutput">
    <?php
        $foods = ["apple", "banana", "coconut", "durian"];

        //Returns the next list item from index i
        function peek($list, $i){
            $i++;
            return $list[$i];
        }

        function nextItem($list, &$i){
            $i++;
            return $list[$i];
        }
        
        $iterator = -1;
        //peek gets the next element of the list
        echo(peek($foods, $iterator));
        echo "<br>";
        //nextItem gets the next item of the list and moves the iterator forward
        echo(nextItem($foods, $iterator));
        echo "<br>";
        //the next time peek is called, iterator has been incremented.
        echo(peek($foods, $iterator));

    ?>