<?php

//strlen: Comando do PHP para contar quantos caracteres existem dentro da Variável ou Parâmetro!


//#exemplo
function SomarExemplo($valor1, $valor2)
{
    if ($valor1 == '' || $valor2 == '') {
        return 0;
    } else {
        $soma = $valor1 + $valor2;

        return $soma;
    }
}

//#1
function ContarNome($nome)
{

    if (strlen($nome) < 3) {

        return -1;
    }
}

function ContarDescr($descricao)
{

    if (strlen($descricao) < 25) {

        return -2;
    }
}

function ContarSenha($senha)
{

    if (strlen($senha) < 6 || strlen($senha) > 8) {

        return -3;
    }
}

function CompararSenha($senha, $reSenha)
{

    if ($senha != $reSenha) {

        return -4;
    }
}

//#2

function CalcularSalario($salario, $aumento){
    if($salario == '' ||$aumento == ''){
        return 0;
    }else{

        $totalAumento = $salario + (($salario/100)* $aumento);

        return $totalAumento;
    }
}

//#3

function SomarNumeros($v1, $v2, $v3, $v4, $v5){
    if($v1 == ''|| $v2 == ''|| $v3 == ''|| $v4 == ''|| $v5 == ''){
        return 0;
    }else{
        $total = $v1 + $v2 + $v3 + ($v4 * $v5);
        return $total;
    }
}

//#4

function GanhoAno($m1, $m2, $m3, $m4, $m5, $m6, $m7, $m8, $m9, $m10, $m11, $m12){
    if($m1 == '' || $m2 == '' || $m3 == '' || $m4 == '' || $m5 == '' || $m6 == '' || $m7 == '' || $m8 == '' || $m9 == '' || $m10 == '' ||$m11 == ''||$m12 == ''){
        return 0;
    }else{
        $SomaTotal = $m1 + $m2 + $m3 + $m4 + $m5 + $m6 + $m7 + $m8 + $m9 + $m10 + $m11 + $m12;
        return $SomaTotal;
    }
}

//#5

function ValorTotal($valor, $quant){
    if($valor == ''||$quant == ''){
        return 0;
    }else{
        $ValorFinal = $quant * $valor;
        return $ValorFinal;
    }
}

//#6

function Divisao10($n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8, $n9, $n10){
    if($n1 ==''|| $n2 ==''|| $n3 ==''|| $n4 ==''|| $n5 ==''|| $n6 ==''|| $n7 ==''|| $n8 ==''|| $n9 ==''|| $n10 ==''){
        return 0;
    }else{
        $divisao = ($n1 + $n2 + $n3 + $n4 + $n5 + $n6 + $n7 + $n8 + $n9)/ $n10;
        return $divisao;
    }
}