<?php

namespace Engfabiodesalvi\PhpVariaveis\Tipos;

class ArrayType
{
    public static function example(): string
    {
        $mensagemRetorno = "";

        // Lista de produtos
        $produtos = [
            "Notebook",
            "Mouse",
            "Monitor"
        ];

        $mensagemRetorno =  "Convencional: Produtos: [
            {$produtos[0]},
            {$produtos[1]},
            {$produtos[2]}
        ]</br>";

        // Lista de cursos
        $cursos = [
            'PHP',
            'Java',
            'Python'
        ];

        $totalCursos = count($cursos);
        
        // Concatenando os elementos
        $mensagemRetorno = $mensagemRetorno . "Convencional: Cursos: [ ";

        foreach ($cursos as $index => $curso) {

            $mensagemRetorno = $mensagemRetorno . $curso;

            if ($index < $totalCursos - 1) {
                $mensagemRetorno = $mensagemRetorno . ", ";
            }
        }

        $mensagemRetorno = $mensagemRetorno . " ]</br>";

        // Concatenando os elementos
        $mensagemRetorno = $mensagemRetorno . "Convencional: Cursos: [ ";

        foreach ($cursos as $index => $curso) {

            $mensagemRetorno = $mensagemRetorno . $curso . ", ";

        }

        // rtrim remove caracteres específicos do final da string
        $mensagemRetorno = rtrim($mensagemRetorno, ", ");

        $mensagemRetorno = $mensagemRetorno . " ]</br>";  
        
        // Concatenando os elementos
        $mensagemRetorno = $mensagemRetorno . "Convencional: Cursos: [ ";

        // O implode junta o array usando o primeiro parâmetro como cola
        $mensagemRetorno = $mensagemRetorno . implode(", ", $cursos);

        $mensagemRetorno = $mensagemRetorno . " ]</br>"; 

        // Array associativo
        $cliente = [
            'nome' => 'Fabio De Salvi',
            'email' => 'engfabiodesalvi@gmail.com'
        ];

        // $mensagemRetorno = $mensagemRetorno . "Associativo: Cliente: [
        //     'nome' => '{$cliente['nome']}',
        //     'email' => '{$cliente['email']}
        //     ]";

        $mensagemRetorno = $mensagemRetorno . "Associativo: Cliente: [
            {$cliente['nome']},
            {$cliente['email']}
            ]</br>";            

        // Exemplo profissional
        $pedido = [
            'numero' => 1001,
            'valor' => 599.09,
            'pago' => true
        ];

        $mensagemRetorno = $mensagemRetorno . "Exemplo Profissional: Pedido: [ 
            {$pedido['numero']},
            {$pedido['valor']},
            {$pedido['pago']},
            ]</br>";

        
        // Exemplo complexo
        $cliente2 = [
            'nome' => 'Fabio De Salvi',
            'cidade' => 'Araraquara'
        ];

        $template = "[
        Cliente: {$cliente2['nome']}, 
        Cidade: {$cliente2['cidade']}
        ]";

        $mensagemRetorno = $mensagemRetorno . "Exemplo Complexo: {$template}</br>";  

        // Exemplo complexo
        $clientes3 = [
            [
                'nome' => 'João',
                'idade' => 20
            ],
            [
                'nome' => 'Maria',
                'idade' => 25
            ]
        ];

        $totalClientes3 = count($clientes3);
        
        // Concatenando os elementos
        $mensagemRetorno = $mensagemRetorno . "Exemplo Complexo: Cliente: [ ";

        foreach ($clientes3 as $index => $cliente3) {

            $mensagemRetorno = $mensagemRetorno 
                . "[ {$cliente3['nome']} , {$cliente3['idade']} ]" ;

            if ($index < $totalClientes3 - 1) {
                $mensagemRetorno = $mensagemRetorno . ", ";
            }
        }
        
        $mensagemRetorno = $mensagemRetorno . " ]</br>";

        return $mensagemRetorno;
    }
}
