<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>ex8</h1>
    <form method="post">
    <input type="text" name="tun">
    <button>=</button>
    </form>
    <?php
    $v="paire";
    if( isset($_POST["tun"]) && $_POST["tun"] % 2!= 0)
    {
        $v="impair";
    }
    ?>
    <h1>LE nombre est:<?=$v?></h1>
</body>
</html>