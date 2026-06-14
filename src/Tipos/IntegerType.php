<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class IntegerType
{
    public static function exemplo(): string
    {
        $quantidadeEstoque = 150;

        // Em sistemas financeiros não utiliza-se float para cálculos críticos
        // Utiliza-se int (ou bibliotecas expecíficas que recebem e retornam em ponto flutuante) para representar centavos para evitar erros de arredondamento
        $valorProduto = 19990;


        return "Estoque: {$quantidadeEstoque}</br>Valor do produto (para cálculos e evitar erros de arredondamento): {$valorProduto}";
        
    }
}
