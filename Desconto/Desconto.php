<?php

$valor_compra = 120;
$possui_cupom = false;

if ($valor_compra > 150 || $possui_cupom == true) {
    $desconto = 0.10;
} else {
    $desconto = 0;
}

$valor_desconto = $valor_compra * $desconto;
$valor_final = $valor_compra - $valor_desconto;


echo "Valor original: R$ " . $valor_compra . "<br>";
echo "Desconto: R$ " . $valor_desconto . "<br>";
echo "Valor final: R$ " . $valor_final . "<br>";

if ($desconto > 0) {
    echo "Você ganhou 10% de desconto!";
} else {
    echo "Você não ganhou desconto.";
}

?>