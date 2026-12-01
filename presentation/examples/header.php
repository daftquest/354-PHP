<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php 
        if (isset($title)){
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