## header.php
```
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php 
        if (defined("title")){
            echo $title;
        } else {
            echo "PHP Example";
        }
        ?></title>
        <link rel="stylesheet" href="../presentationstyle.css">

    </head>

    <body>
        <header class="header">
            <section style="-ms-flex-align: center;">
                <p style="display: inline;">
                    My page
                </p>
                <p style="display: inline;">
                    <a href="mypage.php">About</a>
                </p>
                <p style="display: inline;">
                    <a href="mypage2.php">Images</a>
                </p>
                <div></div>
            </section>
        </header>
```

## mypage.php
```
<?php
    $title = "PHP Header Example";
    include('header.php')
?>
        <section class="maincontent">
            <h1>
                This is my page.
            </h1>
            <p>
                There is lots of content here, indeed.
            </p>
        </section>
    </body>
</html>
```

## mypage2.php
```
<?php
    $title = "PHP Horse Example";
    include('header.php')
?>
        <section class="maincontent">
            <h1>
                These are my horses.
            </h1>
            <img src="src/header-coastal-horses.jpg" width="80%">
        </section>
    </body>
</html>
```