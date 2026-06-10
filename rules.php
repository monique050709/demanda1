<?php

$type = $_SESSION["type"];

if($type == "USER")
{
    $color = "red";
}
elseif($type == "MOD")
{
    $color = "orange";
}
elseif($type == "DEV")
{
    $color = "yellow";
}
else
{
    $color = "gray";
}

?>