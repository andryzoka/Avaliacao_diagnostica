<?php

echo "QUESTÃO 01 <br><br>";
/*
Um sistema de climatização registra temperaturas em uma 
fábrica durante 5 horas consecutivas.
• Defina 5 variáveis com os valores de temperatura.
• Exiba cada temperatura na tela.
• Para cada temperatura:
o Se for maior que 30, exiba "Alerta: temperatura alta!".
o Se for menor que 15, exiba "Alerta: temperatura baixa!".
o Caso contrário, exiba "Temperatura normal."
• Ao final, exiba a média das temperaturas.
*/

$temp1 = 27;
$temp2 = 40;
$temp3 = 1;
$temp4 = 25;
$temp5 = 31;

$temperaturas = [$temp1, $temp2, $temp3, $temp4, $temp5];

$soma = 0;

foreach ($temperaturas as $temp) {
    echo "Temperatura registrada: {$temp}°C<br>";

    if ($temp > 30) {
        echo "Alerta: temperatura alta!<br>";
    } elseif ($temp < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal!<br>";
    }
    echo "<br>";

    $soma += $temp;
}

$media = $soma / count($temperaturas);
echo "Média das temperaturas: {$media}°C <br><br>";




echo "QUESTÃO 02 <br><br>";
/*
Uma escola deseja exibir a tabuada de um número 
específico e informar se o resultado é par ou ímpar. 
• Defina uma variável com um número inteiro entre 1 e 10. 
• Use um loop para multiplicar esse número por 1 até 10. 
• Para cada resultado, exiba: 
    o O cálculo (Ex: 3 x 4 = 12) 
    o Se o resultado é par ou ímpar. 
*/


$numero = 5; 
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;

    if ($resultado % 2 == 0) {
        $tipo = "par";
    } else {
        $tipo = "ímpar";
    }
    
    echo "{$numero} x {$i} = {$resultado} - {$tipo}<br><br>";
}



echo "QUESTÃO 03 <br><br>";
/*
Uma loja deseja calcular o valor total de uma compra de 5 
produtos com preços fixos definidos no código. 
• Defina 5 variáveis com o valor de cada produto. 
• Calcule o total da compra. 
• Se o total for maior que 200, aplique 10% de desconto e exiba também o 
valor final com desconto. 
• Caso contrário, exiba apenas o total da compra.
*/

$produto1 = 50;
$produto2 = 35;
$produto3 = 22;
$produto4 = 40;
$produto5 = 80;

$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

echo "Total da compra: R$ {$total}<br><br>";

if ($total > 200) {
    $desconto = $total * 0.10;
    $final = $total - $desconto;
    echo "Desconto aplicado: R$ {$desconto}<br>";
    echo "Valor final com desconto: R$ {$final}<br><br>";
}


echo "QUESTÃO 04 <br><br>";
/*
Um grupo de pessoas tem suas idades definidas no 
código. O objetivo é classificar cada pessoa. 
• Defina 5 variáveis com idades diferentes. 
• Use um loop para verificar cada idade: 
    o Se a idade for menor que 13, exiba "Criança". 
    o Se estiver entre 13 e 19, exiba "Adolescente". 
    o Se estiver entre 20 e 59, exiba "Adulto". 
    o Se for 60 ou mais, exiba "Idoso". 
• Ao final, exiba a quantidade de pessoas em cada categoria.
*/

$idade1 = 11;
$idade2 = 16;
$idade3 = 21;
$idade4 = 61;
$idade5 = 22;

$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];

$criancas = 0;
$adolescentes = 0;
$adultos = 0;
$idosos = 0;

foreach ($idades as $idade) {
    echo "Idade: {$idade} - ";
    
    if ($idade < 13) {
        echo "Criança<br>";
        $criancas++;
    } elseif ($idade >= 13 && $idade <= 19) {
        echo "Adolescente<br>";
        $adolescentes++;
    } elseif ($idade >= 20 && $idade <= 59) {
        echo "Adulto<br>";
        $adultos++;
    } else {
        echo "Idoso<br>";
        $idosos++;
    }
}

echo "<br>Resumo:<br>";
echo "Crianças: {$criancas}<br>";
echo "Adolescentes: {$adolescentes}<br>";
echo "Adultos: {$adultos}<br>";
echo "Idosos: {$idosos}<br>";

?>

