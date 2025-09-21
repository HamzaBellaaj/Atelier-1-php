<?php
function CalculerTTC($PrixHT,$Qte,$TVA )
{
    $tHT=$PrixHT*$Qte;
    $Prix_TTC=$PrixHT*$Qte*(($TVA/100)+1);
    echo "<table border=3>
    <tr><th>Prix HT</th><th>Quantité</th><th>Total HT</th><th>Montant TVA</th><th>Total TTC</th></tr>
    <tr><td>$PrixHT</td><td>$Qte</td><td>$tHT</td><td>$TVA</td><td>$Prix_TTC</td></tr>
    </table>";
}
CalculerTTC(500,10,2 );
?>