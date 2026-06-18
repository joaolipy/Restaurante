<?php

function aplicarDesconto($preco, $desconto) {
    return $preco - ($preco * ($desconto / 100));
}


function filtrarPratos($arrayPratos, $precoMax) {
    $filtrado = [];
    foreach ($arrayPratos as $p) {
        if ($p['preco'] <= $precoMax) {
            $filtrado[] = $p;
        }
    }
    return $filtrado;
}


function validarCardapio($arrayPratos) {
    if (empty($arrayPratos)) return false; 
    foreach ($arrayPratos as $p) {
        if ($p['preco'] < 0) return false; 
    }
    return true;
}
?>