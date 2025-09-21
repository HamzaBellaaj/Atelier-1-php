<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex4 1</title>
</head>
<body>
    <?php
    $Nom ="Bellaaj";
    $Pre ="Hamza";
    ?>
    <table border='3'>
    <tr><th>Nom</th><th>Prenom</th></tr>
    <tr><td><?=$Nom?></td><td><?=$Pre?></td></tr>
    </table>
    <script>
        alert("<?=$Nom." ".$Pre?>");
    </script>
</body>
</html>