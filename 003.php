<?php

//Hacemos un echo
echo "<h1>";
echo 2+2;
echo "</h1>";

/* Esto 
es
un
comentario
en
bloque */

$nombreUsuario= "olga3emes";//string

$edad= 18;



define('IVA', 0.21);

CONST IVA2 = 0.21;

//Operadores Matemáticos----------------------------------------------

$numero1 =1;
$numero2 =2;

$suma= $numero1+$numero2;
$resta= $numero2-$numero1;
$multiplicar= $numero1*6;
$multiplicar2= $numero1*$numero2;
$division=$numero2/2;
$modulo= 200 % 2;
$potencia = 2**2; //4
//Otra forma de potencia
pow($numero1,$numero2);
//raízcuadrada
sqrt($numero2);

//OPERADORES DE COMPARACIÓN ---------------------------

$paz= "paz";
$pan= "pan";



echo $paz;

echo $pan;

$compara=($pan==$paz);//false
$comparaNegativo = $pan <> $paz; //true
$producto=null;
echo("\n". ($producto ?? "No hay producto"));
echo("\n". (2 . "2"));

$numero3=3;

echo("\n". ($numero3++));//3
echo("\n". ($numero3));//4


