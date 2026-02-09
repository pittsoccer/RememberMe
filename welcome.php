<?php

$usr = $_POST["name"];
$pwd = $_POST["pwd"];

if ($pwd == "bar")
{
    echo "ok";
    if (isset($_POST["remember"]) && $_POST["remember"] == 'ON')
    {
        echo "<br>on";
        setcookie("rem", true, time()+60*5);
    }
    else
    {
        echo "<br>off";
    }
}
else
{
    echo "bad";
}

?>
