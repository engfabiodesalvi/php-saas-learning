<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class FloatType
{    

    public static function exemplo(): string
    {
        $valorProduto = 199.90;

        return "Valor: R$ {$valorProduto}";
    }
}