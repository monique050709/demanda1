<?php

session_start();

require "credentials.php";

$user = $_POST["user"];
$pass = $_POST["pass"];

$success = false;

foreach($users as $data)
{
    if($data["user"] == $user && $data["pass"] == $pass)
    {
        $_SESSION["user"] = $data["user"];
        $_SESSION["type"] = $data["type"];

        $success = true;
        break;
    }
}

if($success)
{
    header("Location: index.php");
} 
else
{
    echo "<h1>LOGIN INCORRETO</h1>";
    ?>
    <a href="index.php">Tente novamente</a>
<?php
}
?>

