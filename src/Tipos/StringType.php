<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class StringType
{
    public static function exemplo(): string
    {
        $nomeCliente = "Fabio De Salvi";

        return "Cliente: {$nomeCliente}";
    }
}
