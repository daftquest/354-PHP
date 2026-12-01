## variables.php

```
<p>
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
```