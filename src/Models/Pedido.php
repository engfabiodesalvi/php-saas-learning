<?php

namespace Engfabiodesalvi\PhpVariaveis\Models;

use DateTimeImmutable;
use Ramsey\Uuid\Uuid;

class Pedido
{

    private string $id;

    public function __construct(
        public Cliente $cliente,
        public int $numero,
        public array $itens,
        public DateTimeImmutable $dataCriacao
    ) {
        // Não estava reconhecendo
        // /** @var \Ramsey\Uuid\UuidInterface $uuid */
        // $uuid = Uuid::uuid4();  
        // $this->id = $uuid->toString();  
        
        // Caso corra novamente
        // VS Code tracks this method path perfectly
        //$this->id = Uuid::getFactory()->uuid4()->toString();


        $this->id = Uuid::uuid4()->toString();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function getDataCriacao(): DateTimeImmutable
    {
        return $this->dataCriacao;
    }

    // Array multidimensionaiss
    public function getArray(): array
    {

        $pedidoArray = [
            'cliente' => [
                'nome' => "{$this->getCliente()->getNome()}",
                'cidade' => "{$this->getCliente()->getCidade()}"
            ],
            'numero' => "{$this->getNumero()}",
            'itens' => $this->getItens(),
            'dataCriacao' => $this->getDataCriacao()
        ];
        return $pedidoArray;
    }

    public function toString(): string    
    {
        $temp = "ID: " 
            . $this->getId() 
            . "</br>";
        $temp = $temp 
            . "CLIENTE: " 
            . $this->getCliente()->getNome()
            . "</br>";
        $temp = $temp 
            . "CIDADE: " 
            . $this->getCliente()->getCidade() 
            . "</br>";            
        $temp = $temp 
            . "NUMERO: " 
            . $this->getNumero() 
            . "</br>";
        // 'e' exibe o fuso horário (ex: America/New_York)
        // 'd/m/Y H:i:s' exibe a data e hora padrão        
        $temp = $temp 
            . "DATA CRIAÇÃO: " 
            . $this->getDataCriacao()->format('e d/m/Y H:i:s')
            . "</br>";
        $temp = $temp 
            . "ITENS:"
            . "</br>";
        //&nbsp; (Non-Breaking Space)
        $space = "&nbsp;&nbsp;&nbsp;&nbsp;";
        $total = 0.0;
        foreach ( $this->getItens() as $index => $item) {
            
            $temp = $temp . $space 
                . "ID: " . $item['id']. "</br>";
            $temp = $temp . $space . $space 
                . "NOME: " . $item['nome']. "</br>";
            $temp = $temp . $space . $space 
                . "CATEGORIA: " . $item['categoria']. "</br>";
            $temp = $temp . $space . $space 
                . "DESCRIÇÃO: " . $item['descricao']. "</br>";
            $temp = $temp . $space . $space 
                . "QUANTIDADE: " . $item['quantidade']. "</br>";
            $temp = $temp . $space . $space 
                . "PREÇO: R$ " . $item['preco']. "</br>";

            $total = $total + $item['preco'];
        }
        $temp = $temp . "TOTAL: R$ " . $total;

        return $temp;
    }
}