<?php
$a=14;
$b=10;
$v=$a<=>$b;
/*switch($v)
{
    case 0:
        echo("$a = $b");
        break;
    case 1:
        echo("$a > $b");
        break;
    default:
        echo("$a < $b");
}*/
echo $a != $b ? ($a>$b ? "$a > $b" : "$a < $b" ) : "$a = $b";
?>