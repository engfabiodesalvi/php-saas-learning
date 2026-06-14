<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class ConstantType
{

    // Forma moderna
    // Declaração no escopo da classe
    private const EMPRESA_2 = "Micrsoft";
    private const TAXA_JUROS = 0.12;

    public static function exemplo(): string
    {   

        $mensagemRetorno = "";

        // Forma antiga
        // Continua existindo em utros arquivos do projeto após o término da execução da função
        define("EMPRESA_1", "OpenAI");
        $mensagemRetorno = "Utilizando define: ". EMPRESA_1;

        // Forma moderna
        // Utilizar self:: para acessar a constante
        $mensagemRetorno = $mensagemRetorno . "</br>Utilizando const: " . self::EMPRESA_2;        

        $valor = 1000;

        $total = $valor + ($valor * self::TAXA_JUROS);

        $mensagemRetorno = $mensagemRetorno . "</br>Cálulo de taxa de juros: {$total}";

        return $mensagemRetorno;
    }
}