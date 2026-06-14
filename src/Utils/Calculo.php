<?php

namespace Engfabiodesalvi\PhpVariaveis\Utils;

class Calculo
{
    public static function lucro(
        string $combustivel,
        string $pedagios,
        string $receita): string
    {
        // Type Casting
        $combustivel = (float)$combustivel;
        $pedagios = (float)$pedagios;
        $receita = (float)$receita;

        $lucro = $receita - $combustivel - $pedagios;

        return "Lucro: {$lucro}";
    }

    // Using Union Types
    public static function lucro2(
        int|float $combustivel,
        int|float $pedagios,
        int|float $receita): string
    {

        $lucro = $receita - $combustivel - $pedagios;

        return "Lucro: {$lucro}";
    }    

    public static function totalVendas() : string {

        $vendas = [1500, 3000, 2500, 4200];

        $total = array_sum($vendas);

        $media = $total / count($vendas);

        $mensagemRetorno = "Total: {$total}</br>Média {$media}";


        return $mensagemRetorno;
    }
}