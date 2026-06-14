<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class BooleanType
{
    public static function exemplo(): string
    {
        $mensagemRetorno = "";
        
        $pedidoPago = true;        

        $mensagemRetorno =  "Pedido pago: {$pedidoPago}";

        if ($pedidoPago) {            
            $mensagemRetorno =  $mensagemRetorno ."</br>Pedido liberado";
        } else {
            $mensagemRetorno =  $mensagemRetorno ."</br>Pedido não liberado";
        }

        return $mensagemRetorno;
    }
}