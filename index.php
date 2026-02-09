<?php session_start() ?>

<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Untitled Document</title>
    </head>
    <body>

        <?php
        $rem = $_COOKIE['rem'];
        if ($rem == 1)
        {
            echo "rem";
            echo "Welcome Back!";
        }
        else
        {
            ?>

        <form action="welcome.php" method="post">
            Name: <input type="text" name="name" />
            Password: <input type="password" name="pwd" />
            Remember Me: <input type="checkbox" name="remember" value="ON" />
            <input type="submit" />
        </form>

        <?php
            }
        ?>
        
    </body>
</html>