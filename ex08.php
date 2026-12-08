<?php
echo " <h3> Partie 1:  </h3> <br>";
$i=0;
while ($i <= 20){
    if ($i===10){
        echo"<strong>".$i."</strong>" . "<br>";
    }
    else{
        echo $i . "<br>" ;
    }
    $i+=2;
}
echo " <h3> Partie 2:  </h3> <br>";


$compteurwhile=5;
$executionwhile=0;
while ($compteurwhile < 5){
    $compteurwhile ."<br>";
    echo  $executionwhile . "<br>";
     $compteurwhile++;
     $executionwhile++;
}
echo"Le nbr d'execution avec <code>while</code>:"." ".$executionwhile ."<br>";
$compteurdowhile=5;
$executiondowhile=0;
do {
    $compteurdowhile ."<br>";
    echo "Le nbr d'execution avec<code> do while </code>:"." ".$executiondowhile . "<br>";
     $compteurdowhile++;
     $executiondowhile++;
} while ($compteurdowhile < 5);

echo " <h3> Partie 3:  </h3> <br>";
for($n=1;$n<=20;$n++){
    if($n%3===0){
        continue;
    }
    if($n===16){
        break;
    }
echo $n." ";
}
?>
