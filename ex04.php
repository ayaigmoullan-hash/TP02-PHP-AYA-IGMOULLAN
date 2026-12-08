<?php
$nbr=42;
$string="42";
$float=15.8;
$bool1=true;
$bool2=false;
$NULL=null;
$zeroint=0;
$zerostr="0";
$zerotab= [];
$str2="PHP";

echo "<h3>Les variable et leurs types </h3>";
echo "<pre>";
var_dump($nbr, $string, $float, $bool1, $bool2, $NULL);
echo "</pre>";
$converstring=(int) $string;
$converfloat=(int) $float;
$converentier=(string) $nbr;
echo "<h3> convertion: </h3> <br>";
echo"<pre>";
echo "convertion string en entier: <br>";
var_dump($converstring);
echo "convertion float en entier: <br>";
var_dump($converfloat);
echo "convertion entier en string: <br>";
var_dump($converentier);
echo "</pre>";
echo"<h3> avec variable: </h3> <br>";
echo "true:".$bool1 ."<br>";
echo "false:".$bool2. "<br>";
echo "rien ne s'affiche dans false <br>"; 
echo"<h3> avec var_dump : </h3> <br>";
echo "<pre>";
var_dump(true);
var_dump(false);
echo "</pre";
$converenbool1=(bool) $zeroint ;
$converenbool2=(bool) $zerostr ;
$converenbool4=(bool) $str2 ;
$converenbool3=(bool) $zerotab ;

echo " <h3> convertion: </h3> <br>";
echo"<pre>";
echo "convertion string zero en bool: <br>";
var_dump($converenbool2);
echo "convertion entier en bool: <br>";
var_dump($converenbool2);
echo "convertion string en bool: <br>";
var_dump($converenbool4);
echo "convertion tableau en bool : <br>";
var_dump($converenbool3);
echo "</pre>";


?>