<?php
const TAUX_TVA=20;
define("DEVISE","MAD");
$prix_unitaire=60;
$quantité=3;
$totalHT=$prix_unitaire*$quantité;
$montantTVA=$totalHT*(TAUX_TVA/100) ;
$totalTTC=$totalHT+$montantTVA;
$fraislivraison=15;
$totalTTC += $fraislivraison;
$Tauxexiste = defined("TAUX_TVA")? "oui (definie)" :"Non";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recap</title>
</head>
<body>
    <h2>Récapitulatif de la commande</h2>
    <ul>
        <li><strong>Constante TAUX_TVA définie :</strong> <?=$Tauxexiste  ?> (<?= TAUX_TVA ?> %)</li>
        <li><strong>Prix unitaire HT :</strong> <?= $prix_unitaire ?> <?= DEVISE ?></li>
        <li><strong>Quantité :</strong> <?= $quantité ?></li>
        <li><strong>Total HT :</strong> <?= $totalHT ?> <?= DEVISE ?></li>
        <li><strong>Montant TVA :</strong> <?= $montantTVA ?> <?= DEVISE ?></li>
        <li><strong>Total TTC (avant livraison) :</strong> <?= $totalHT + $montantTVA ?> <?= DEVISE ?></li>
        <li><strong>Frais de livraison :</strong> <?= $fraislivraison ?> <?= DEVISE ?></li>
        <li><strong>Montant final TTC :</strong> <?= $totalTTC ?> <?= DEVISE ?></li>
</body>
</html>

