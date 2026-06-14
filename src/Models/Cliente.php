<?php

namespace Engfabiodesalvi\PhpVariaveis\Models;

class Cliente
{
    private string $nome;
    private string $cidade;

    // Example global scope
    private string $nomeExample;
    private string $cidadeExample;    

    public function __construct(string $nome, string|null $cidade)
    {
        //throw new \Exception('Not implemented');
        $this->nome = $nome; 
        $this->cidade = $cidade;

        // Example global scope (not recomended)
        global $nomeExample;
        $nomeExample = $nome;
        global $cidadeExample;
        $cidadeExample = $cidade;
        
    }

    public function getNome(): string
    {
        return $this->nome;
    }    

    public function getCidade(): string
    {
        return $this->cidade;
    }    

    public function getNomeExample(): string
    {
        // Using $GLOBALS Superglobal Array
        return $GLOBALS['nomeExample'];
    }

    public function getCidadeExample(): string
    {
        // Using $GLOBALS Superglobal Array
        return $GLOBALS['cidadeExample'];
    }    
}