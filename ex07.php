<?php
$nombre = 7;
echo" <h3> Table de multiplication de 7: </h3> <br>";
for($i=1;$i<=10;$i++) {
    $multiplication=$nombre*$i;
    echo "$nombre*$i =" ."".$multiplication ."<br>";
}
echo"<h2>Pyramide d'etoile </h2> <br>";
for ($ligne=1;$ligne<=6;$ligne++){
    for($etoile=1;$etoile<=$ligne;$etoile++){
        echo '*';
    }
    echo "<br>";
}
?> 