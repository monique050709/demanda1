<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body{
    font-family: Arial, sans-serif;
}

header{
    height: 70px;
    background: gray;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
}

header h1{
    font-size: 30px;
    font-weight: normal;
}

.dashboard{
    display: flex;
    height: calc(100vh - 70px);
}

aside{
    width: 140px;
    background: #ddd;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    font-size: 25px;
}

main{
    flex: 1;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size: 30px;
}

.content{
    height: calc(100vh - 70px);
}
    </style>
</head>
</html>

<?php

if(!isset($_SESSION["user"]))
{
?>

<header>
    <h1>Header</h1>

    <form action="login.php" method="post">
        Login:
        <input type="text" name="user">

        Senha:
        <input type="password" name="pass">

        <input type="submit" value="Enviar">
    </form>
</header>


<main class="content">
    Conteúdo
</main>


<?php
}
else
{
    require "rules.php";
?>


<header style="background: <?= $color ?>">
    <h1>Header (<?= $_SESSION["type"] ?>)</h1>

    <nav>
        <a href="config.php">Configurações</a>
        <a href="logout.php">Deslogar</a>
    </nav>
</header>


<section class="dashboard">

    <aside>
        Menu
        (<?= $_SESSION["type"] ?>)
    </aside>


    <main>
        Conteúdo
        (<?= $_SESSION["type"] ?>)
    </main>

</section>


<?php
}
?>