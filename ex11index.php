<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>EX 11</h1>
    <form method="post">
        <h2>Ecrivez le numero de l'ex:</h2>
        <input type="text" name="ind">
    </form>
    <?php
        $a=$_POST["ind"];
        include "ex11menu.php";
        display_menu($a);
    ?>
</body>
</html>