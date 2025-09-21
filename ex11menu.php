<?php
function display_menu($a)
{
    if(isset($a) && $a<=10 && $a>1)
    {
        include "ex$a.php";
    }
    else
    {
        "Les exs sont compris entre 1 et 10";
    }
}
?>