<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulaire d'addition</h1>
    <form method="post">
    <input type="text" name="first">
    <input type="text" name="second">
    <button>=</button>
    </form>
    <?php
    $v=0;
    if(isset($_POST["second"]) && isset($_POST["first"]))
    {
        $v=$_POST["second"]+$_POST["first"];
    }
    ?>
    <p>Le Resultat est: "<?=$v?>"</p>
</body>
</html>